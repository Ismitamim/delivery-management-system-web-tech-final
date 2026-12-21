<?php
class AuthController extends Controller
{
    public function login(): void
    {
        if (!empty($_SESSION['staff'])) $this->redirect('c=dashboard&a=index');
        $errors = []; $old = ['email' => $_COOKIE['ds_last_email'] ?? ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $_POST;
            $v = (new Validator($_POST))->required('email', 'Email')->email('email')->required('password', 'Password');
            if (!$v->fails()) {
                $m = new StaffModel();
                $s = $m->findByEmail(trim($_POST['email']));
                if (!$s || !password_verify($_POST['password'], $s['password'])) {
                    $v->addError('password', 'Incorrect email or password.');
                } else {
                    session_regenerate_id(true);
                    $_SESSION['staff'] = StaffModel::publicData($s);
                    setcookie('ds_last_email', $s['email'], time() + 30 * 86400, BASE_URL);
                    if (!empty($_POST['remember'])) {
                        $token = bin2hex(random_bytes(32));
                        $m->update($s['staff_id'], ['remember_token' => hash('sha256', $token)]);
                        setcookie(REMEMBER_COOKIE, $token, ['expires' => time() + 7 * 86400, 'path' => BASE_URL, 'httponly' => true, 'samesite' => 'Lax']);
                    }
                    $this->redirect('c=dashboard&a=index');
                }
            }
            $errors = $v->errors();
        }
        $this->view('auth/login', ['title' => 'Login', 'errors' => $errors, 'old' => $old]);
    }

    public function register(): void
    {
        $errors = []; $old = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $_POST;
            $v = (new Validator($_POST))
                ->required('name', 'Name')->name('name')
                ->required('email', 'Email')->email('email')
                ->required('phone', 'Phone')->phone('phone')
                ->required('address', 'Address')
                ->required('password', 'Password')->password('password')
                ->required('confirm', 'Confirm password')->matches('confirm', 'password', 'Passwords do not match.');
            $m = new StaffModel();
            if (!$v->fails() && $m->findByEmail(trim($_POST['email']))) $v->addError('email', 'This email is already registered.');
            if (!$v->fails()) {
                $id = $m->create(array_map('trim', $_POST));
                (new DeliveryModel())->seedFor($id);
                $this->flash('Account created. Please log in.');
                $this->redirect('c=auth&a=login');
            }
            $errors = $v->errors();
        }
        $this->view('auth/register', ['title' => 'Register', 'errors' => $errors, 'old' => $old]);
    }

    /** AJAX: live check whether an email is already taken (used on the register form). */
    public function checkEmail(): void
    {
        $email = trim($_GET['email'] ?? '');
        $this->json(['available' => filter_var($email, FILTER_VALIDATE_EMAIL) && !(new StaffModel())->findByEmail($email)]);
    }

    /** Reset a forgotten password by confirming the email + phone on the account. */
    public function forgot(): void
    {
        $errors = []; $old = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $_POST;
            $v = (new Validator($_POST))
                ->required('email', 'Email')->email('email')
                ->required('phone', 'Phone')->phone('phone')
                ->required('password', 'New password')->password('password')
                ->required('confirm', 'Confirm password')->matches('confirm', 'password', 'Passwords do not match.');
            if (!$v->fails()) {
                $m = new StaffModel();
                $s = $m->findByEmail(trim($_POST['email']));
                if (!$s || $s['phone'] !== $_POST['phone']) {
                    $v->addError('phone', 'Email and phone do not match any account.');
                } else {
                    $m->update($s['staff_id'], ['password' => password_hash($_POST['password'], PASSWORD_DEFAULT), 'remember_token' => '']);
                    $this->flash('Password reset. You can log in now.');
                    $this->redirect('c=auth&a=login');
                }
            }
            $errors = $v->errors();
        }
        $this->view('auth/forgot', ['title' => 'Reset Password', 'errors' => $errors, 'old' => $old]);
    }

    public function logout(): void
    {
        if (!empty($_SESSION['staff'])) (new StaffModel())->update($_SESSION['staff']['staff_id'], ['remember_token' => '']);
        setcookie(REMEMBER_COOKIE, '', time() - 3600, BASE_URL);
        $_SESSION = [];
        session_destroy();
        session_start();
        $this->flash('You have been logged out.');
        $this->redirect('c=auth&a=login');
    }
}
