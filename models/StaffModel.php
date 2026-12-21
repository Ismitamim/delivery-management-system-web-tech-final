<?php
class StaffModel extends Model
{
    private const FIELDS = ['name', 'email', 'phone', 'address', 'password', 'photo', 'remember_token'];

    public static function publicData(array $s): array
    {
        unset($s['password'], $s['remember_token']);
        return $s;
    }

    public function find(int $id): ?array
    {
        return $this->query('SELECT * FROM delivery_staff WHERE staff_id = ?', [$id])->fetch() ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        return $this->query('SELECT * FROM delivery_staff WHERE email = ?', [strtolower(trim($email))])->fetch() ?: null;
    }

    public function findByToken(string $token): ?array
    {
        return $this->query("SELECT * FROM delivery_staff WHERE remember_token <> '' AND remember_token = ?", [hash('sha256', $token)])->fetch() ?: null;
    }

    public function create(array $d): int
    {
        $this->query('INSERT INTO delivery_staff (name, email, phone, address, password) VALUES (?, ?, ?, ?, ?)', [
            $d['name'], strtolower($d['email']), $d['phone'], $d['address'] ?? '', password_hash($d['password'], PASSWORD_DEFAULT),
        ]);
        return (int)$this->db()->lastInsertId();
    }

    public function update(int $id, array $fields): void
    {
        $fields = array_intersect_key($fields, array_flip(self::FIELDS));   // whitelist column names
        if (!$fields) return;
        $set = implode(', ', array_map(fn($k) => "$k = ?", array_keys($fields)));
        $this->query("UPDATE delivery_staff SET $set WHERE staff_id = ?", [...array_values($fields), $id]);
    }

    public function delete(int $id): void
    {
        $this->query('DELETE FROM delivery_staff WHERE staff_id = ?', [$id]);
    }
}
