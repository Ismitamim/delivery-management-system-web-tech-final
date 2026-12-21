<?php
class DeliveryController extends Controller
{
    /** Reads filters from the query string, falling back to the saved filter cookie. */
    private function filters(string $page): array
    {
        $saved = json_decode($_COOKIE[FILTER_COOKIE] ?? '{}', true) ?: [];
        $keys = ['status', 'area', 'from', 'to'];
        if (isset($_GET['filter'])) {
            $f = [];
            foreach ($keys as $k) $f[$k] = trim($_GET[$k] ?? '');
            if (!in_array($f['status'], DeliveryModel::STATUSES, true)) $f['status'] = '';
            foreach (['from', 'to'] as $k) if ($f[$k] && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $f[$k])) $f[$k] = '';
            $saved[$page] = $f;
            setcookie(FILTER_COOKIE, json_encode($saved), time() + 30 * 86400, BASE_URL);
        } elseif (isset($_GET['reset'])) {
            unset($saved[$page]);
            setcookie(FILTER_COOKIE, json_encode($saved), time() + 30 * 86400, BASE_URL);
        }
        return array_merge(array_fill_keys($keys, ''), $saved[$page] ?? []);
    }

    public function assigned(): void
    {
        $staff = $this->requireLogin();
        $m = new DeliveryModel();
        $f = $this->filters('assigned');
        $this->view('delivery/assigned', [
            'title' => 'Assigned Orders', 'f' => $f, 'areas' => $m->areas($staff['staff_id']),
            'rows' => $m->forStaff($staff['staff_id'], $f + ['active' => 1]),
        ]);
    }

    public function history(): void
    {
        $staff = $this->requireLogin();
        $m = new DeliveryModel();
        $f = $this->filters('history');
        $rows = $m->forStaff($staff['staff_id'], $f + ['history' => 1]);
        $this->view('delivery/history', [
            'title' => 'Delivery History', 'f' => $f, 'areas' => $m->areas($staff['staff_id']),
            'rows' => $rows, 'total' => array_sum(array_column($rows, 'total_amount')),
        ]);
    }

    public function details(): void
    {
        $staff = $this->requireLogin();
        $d = (new DeliveryModel())->findForStaff((int)($_GET['id'] ?? 0), $staff['staff_id']);
        if (!$d && $this->isAjax()) $this->json(['ok' => false, 'message' => 'Order not found.'], 404);
        if (!$d) { $this->flash('Order not found or not assigned to you.', 'error'); $this->redirect('c=delivery&a=assigned'); }
        if ($this->isAjax()) $this->json(['ok' => true, 'delivery' => $d]);
        $this->view('delivery/details', ['title' => 'Order #' . $d['order_id'], 'd' => $d]);
    }

    /** AJAX (POST, JSON response): update the delivery status. */
    public function updateStatus(): void
    {
        $staff = $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->json(['ok' => false, 'message' => 'POST required.'], 405);
        if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) $this->json(['ok' => false, 'message' => 'Invalid request token.'], 403);

        $v = (new Validator($_POST))->required('id', 'Delivery')->required('status', 'Status')->in('status', DeliveryModel::STATUSES, 'status');
        $note = trim($_POST['note'] ?? '');
        if (strlen($note) > 200) $v->addError('note', 'Note must be 200 characters or less.');
        if ($v->fails()) $this->json(['ok' => false, 'errors' => $v->errors(), 'message' => implode(' ', $v->errors())], 422);

        $m = new DeliveryModel();
        $d = $m->findForStaff((int)$_POST['id'], $staff['staff_id']);
        if (!$d) $this->json(['ok' => false, 'message' => 'Order not found.'], 404);
        if (!DeliveryModel::canMove($d['status'], $_POST['status']))
            $this->json(['ok' => false, 'message' => "Cannot change status from \"{$d['status']}\" to \"{$_POST['status']}\"."], 422);

        $updated = $m->updateStatus($d['delivery_id'], $_POST['status'], $note);
        $this->json(['ok' => true, 'message' => "Order #{$d['order_id']} marked as {$_POST['status']}.", 'delivery' => $updated, 'stats' => $m->stats($staff['staff_id'])]);
    }
}
