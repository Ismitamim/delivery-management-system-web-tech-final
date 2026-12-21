<?php
class DashboardController extends Controller
{
    public function index(): void
    {
        $staff = $this->requireLogin();
        $m = new DeliveryModel();
        $this->view('dashboard/index', [
            'title' => 'Dashboard',
            'stats' => $m->stats($staff['staff_id']),
            'recent' => array_slice($m->forStaff($staff['staff_id'], ['active' => 1]), 0, 5),
        ]);
    }
}
