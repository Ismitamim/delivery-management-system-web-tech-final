<?php
abstract class Controller
{
    protected function view(string $view, array $data = []): void
    {
        extract($data);
        $staff = $_SESSION['staff'] ?? null;
        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . "/../views/$view.php";
        require __DIR__ . '/../views/layout/footer.php';
    }

    protected function json($data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function redirect(string $route): void
    {
        header('Location: ' . BASE_URL . 'index.php?' . $route);
        exit;
    }

    protected function isAjax(): bool
    {
        return ($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'XMLHttpRequest';
    }

    /** Only logged-in delivery staff may continue. Restores the session from the remember-me cookie. */
    protected function requireLogin(): array
    {
        if (empty($_SESSION['staff']) && !empty($_COOKIE[REMEMBER_COOKIE])) {
            $s = (new StaffModel())->findByToken($_COOKIE[REMEMBER_COOKIE]);
            if ($s) $_SESSION['staff'] = StaffModel::publicData($s);
        }
        if (empty($_SESSION['staff'])) {
            if ($this->isAjax()) $this->json(['ok' => false, 'message' => 'Session expired. Please log in again.'], 401);
            $this->redirect('c=auth&a=login');
        }
        return $_SESSION['staff'];
    }

    protected function flash(string $msg, string $type = 'success'): void
    {
        $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
    }
}
