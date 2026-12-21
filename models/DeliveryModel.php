<?php
class DeliveryModel extends Model
{
    public const STATUSES = ['Pending', 'Out for Delivery', 'Delivered'];

    private const SELECT = "SELECT d.delivery_id, d.order_id, d.staff_id, d.delivery_address, d.area, d.status,
            d.assigned_date, COALESCE(d.delivery_date, '') AS delivery_date,
            u.name AS customer_name, u.phone AS customer_phone, o.total_amount,
            p.payment_method, p.payment_status
        FROM deliveries d
        JOIN orders o ON o.order_id = d.order_id
        JOIN users u ON u.user_id = o.user_id
        LEFT JOIN payments p ON p.order_id = d.order_id";

    public function forStaff(int $staffId, array $f = []): array
    {
        $where = ['d.staff_id = ?']; $p = [$staffId];
        if (!empty($f['status']))  { $where[] = 'd.status = ?'; $p[] = $f['status']; }
        if (!empty($f['history'])) $where[] = "d.status = 'Delivered'";
        if (!empty($f['active']))  $where[] = "d.status <> 'Delivered'";
        if (!empty($f['area']))    { $where[] = '(d.area LIKE ? OR d.delivery_address LIKE ?)'; $p[] = "%{$f['area']}%"; $p[] = "%{$f['area']}%"; }
        if (!empty($f['from']))    { $where[] = 'DATE(COALESCE(d.delivery_date, d.assigned_date)) >= ?'; $p[] = $f['from']; }
        if (!empty($f['to']))      { $where[] = 'DATE(COALESCE(d.delivery_date, d.assigned_date)) <= ?'; $p[] = $f['to']; }
        return $this->query(self::SELECT . ' WHERE ' . implode(' AND ', $where) . ' ORDER BY d.assigned_date DESC', $p)->fetchAll();
    }

    public function findForStaff(int $deliveryId, int $staffId): ?array
    {
        $d = $this->query(self::SELECT . ' WHERE d.delivery_id = ? AND d.staff_id = ?', [$deliveryId, $staffId])->fetch();
        if (!$d) return null;
        $d['items'] = $this->query('SELECT pr.name AS product, oi.quantity, oi.unit_price FROM order_items oi
            JOIN products pr ON pr.product_id = oi.product_id WHERE oi.order_id = ?', [$d['order_id']])->fetchAll();
        $d['status_log'] = $this->query('SELECT status, note, time FROM delivery_status_log WHERE delivery_id = ? ORDER BY time, log_id', [$deliveryId])->fetchAll();
        return $d;
    }

    /** Status may only move forward: Pending -> Out for Delivery -> Delivered */
    public static function canMove(string $from, string $to): bool
    {
        return array_search($to, self::STATUSES) === array_search($from, self::STATUSES) + 1;
    }

    public function updateStatus(int $deliveryId, string $status, string $note): array
    {
        $db = $this->db();
        $db->beginTransaction();
        try {
            if ($status === 'Delivered') {
                $this->query("UPDATE deliveries SET status = ?, delivery_date = NOW() WHERE delivery_id = ?", [$status, $deliveryId]);
                $this->query("UPDATE orders o JOIN deliveries d ON d.order_id = o.order_id SET o.status = 'Delivered' WHERE d.delivery_id = ?", [$deliveryId]);
                $this->query("UPDATE payments p JOIN deliveries d ON d.order_id = p.order_id
                    SET p.payment_status = 'Paid', p.payment_date = NOW()
                    WHERE d.delivery_id = ? AND p.payment_method = 'Cash on Delivery'", [$deliveryId]);
            } else {
                $this->query('UPDATE deliveries SET status = ? WHERE delivery_id = ?', [$status, $deliveryId]);
                $this->query("UPDATE orders o JOIN deliveries d ON d.order_id = o.order_id SET o.status = 'Shipped' WHERE d.delivery_id = ?", [$deliveryId]);
            }
            $this->query('INSERT INTO delivery_status_log (delivery_id, status, note) VALUES (?, ?, ?)', [$deliveryId, $status, $note]);
            $db->commit();
        } catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        }
        $staffId = $this->query('SELECT staff_id FROM deliveries WHERE delivery_id = ?', [$deliveryId])->fetchColumn();
        return $this->findForStaff($deliveryId, (int)$staffId);
    }

    public function stats(int $staffId): array
    {
        $r = $this->query("SELECT
            SUM(d.status = 'Pending') AS pending, SUM(d.status = 'Out for Delivery') AS out_for, SUM(d.status = 'Delivered') AS delivered,
            SUM(d.status = 'Delivered' AND DATE(d.delivery_date) = CURDATE()) AS today,
            COALESCE(SUM(CASE WHEN d.status <> 'Delivered' AND p.payment_method = 'Cash on Delivery' THEN o.total_amount END), 0) AS cod
            FROM deliveries d JOIN orders o ON o.order_id = d.order_id LEFT JOIN payments p ON p.order_id = d.order_id
            WHERE d.staff_id = ?", [$staffId])->fetch();
        return ['Pending' => (int)$r['pending'], 'Out for Delivery' => (int)$r['out_for'], 'Delivered' => (int)$r['delivered'],
                'today' => (int)$r['today'], 'cod' => (float)$r['cod']];
    }

    public function areas(int $staffId): array
    {
        return $this->query('SELECT DISTINCT area FROM deliveries WHERE staff_id = ? ORDER BY area', [$staffId])->fetchAll(PDO::FETCH_COLUMN);
    }

    /** Demo data: creates sample customer orders and assigns them to the staff member (stands in for the admin module). */
    public function seedFor(int $staffId): void
    {
        $samples = [
            ['Rahim Uddin', '01711223344', 'House 12, Road 5', 'Dhanmondi', [['LED Bulb 12W', 'Lighting', 4, 180], ['Wall Switch 2-Gang', 'Switches', 2, 120]], 'Cash on Delivery', 'Pending'],
            ['Nusrat Jahan', '01822334455', 'Flat 4B, Block C', 'Mirpur', [['Ceiling Fan 56"', 'Fans', 1, 3850]], 'bKash', 'Pending'],
            ['Karim Hasan', '01933445566', 'Plot 8, Sector 7', 'Uttara', [['Copper Cable 1.5mm (90m)', 'Cables', 1, 2900], ['Multi Socket 4-Port', 'Sockets', 2, 450]], 'Cash on Delivery', 'Out for Delivery'],
            ['Farhana Akter', '01644556677', 'House 22, Road 11', 'Banani', [['Circuit Breaker 32A', 'Accessories', 2, 650]], 'Card', 'Delivered'],
            ['Tanvir Ahmed', '01555667788', '15/A Green Road', 'Farmgate', [['LED Tube Light 20W', 'Lighting', 6, 320], ['Extension Board', 'Sockets', 1, 550]], 'Cash on Delivery', 'Delivered'],
            ['Sadia Islam', '01366778899', 'House 3, Lane 2', 'Mohammadpur', [['Exhaust Fan 8"', 'Fans', 1, 1250]], 'Nagad', 'Pending'],
        ];
        $db = $this->db();
        $db->beginTransaction();
        foreach ($samples as $i => [$cust, $phone, $addr, $area, $items, $pay, $status]) {
            $email = strtolower(str_replace(' ', '.', $cust)) . '@example.com';
            $uid = $this->query('SELECT user_id FROM users WHERE email = ?', [$email])->fetchColumn();
            if (!$uid) {
                $this->query("INSERT INTO users (name, email, phone, password, address) VALUES (?, ?, ?, ?, ?)",
                    [$cust, $email, $phone, password_hash('Customer@123', PASSWORD_DEFAULT), "$addr, $area, Dhaka"]);
                $uid = $db->lastInsertId();
            }
            $assigned = date('Y-m-d H:i:s', strtotime("-$i day -" . (2 + $i) . ' hour'));
            $total = array_sum(array_map(fn($it) => $it[2] * $it[3], $items));
            $this->query('INSERT INTO orders (user_id, order_date, total_amount, status) VALUES (?, ?, ?, ?)',
                [$uid, $assigned, $total, $status === 'Delivered' ? 'Delivered' : ($status === 'Pending' ? 'Processing' : 'Shipped')]);
            $oid = $db->lastInsertId();
            foreach ($items as [$name, $cat, $qty, $price]) {
                $pid = $this->query('SELECT product_id FROM products WHERE name = ?', [$name])->fetchColumn();
                if (!$pid) {
                    $cid = $this->query('SELECT category_id FROM categories WHERE name = ?', [$cat])->fetchColumn();
                    if (!$cid) { $this->query('INSERT INTO categories (name) VALUES (?)', [$cat]); $cid = $db->lastInsertId(); }
                    $this->query('INSERT INTO products (category_id, name, price, stock_quantity) VALUES (?, ?, ?, 50)', [$cid, $name, $price]);
                    $pid = $db->lastInsertId();
                }
                $this->query('INSERT INTO order_items (order_id, product_id, quantity, unit_price) VALUES (?, ?, ?, ?)', [$oid, $pid, $qty, $price]);
            }
            $paid = !($pay === 'Cash on Delivery' && $status !== 'Delivered');
            $this->query('INSERT INTO payments (order_id, payment_method, amount, payment_status, payment_date) VALUES (?, ?, ?, ?, ?)',
                [$oid, $pay, $total, $paid ? 'Paid' : 'Unpaid', $paid ? $assigned : null]);

            $delivered = $status === 'Delivered' ? date('Y-m-d H:i:s', strtotime("$assigned +3 hour")) : null;
            $this->query('INSERT INTO deliveries (order_id, staff_id, delivery_address, area, status, assigned_date, delivery_date) VALUES (?, ?, ?, ?, ?, ?, ?)',
                [$oid, $staffId, "$addr, $area, Dhaka", $area, $status, $assigned, $delivered]);
            $did = $db->lastInsertId();
            $log = [['Pending', 'Assigned by admin', $assigned]];
            if ($status !== 'Pending') $log[] = ['Out for Delivery', 'Picked up from shop', date('Y-m-d H:i:s', strtotime("$assigned +1 hour"))];
            if ($delivered) $log[] = ['Delivered', 'Handed to customer', $delivered];
            foreach ($log as [$s, $n, $t]) $this->query('INSERT INTO delivery_status_log (delivery_id, status, note, time) VALUES (?, ?, ?, ?)', [$did, $s, $n, $t]);
        }
        $db->commit();
    }
}
