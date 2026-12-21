<?php
class ProfileController extends Controller
{
    public function index(): void
    {
        $staff = $this->requireLogin();
        $m = new StaffModel();
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $v = (new Validator($_POST))
                ->required('name', 'Name')->name('name')
                ->required('email', 'Email')->email('email')
                ->required('phone', 'Phone')->phone('phone')
                ->required('address', 'Address');
            $other = $m->findByEmail(trim($_POST['email'] ?? ''));
            if ($other && $other['staff_id'] !== $staff['staff_id']) $v->addError('email', 'Email already used by another account.');
            if ($err = Validator::image($_FILES['photo'] ?? [])) $v->addError('photo', $err);

            if (!$v->fails()) {
                $fields = ['name' => trim($_POST['name']), 'email' => strtolower(trim($_POST['email'])), 'phone' => $_POST['phone'], 'address' => trim($_POST['address'])];
                if (!empty($_FILES['photo']['tmp_name'])) {
                    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][mime_content_type($_FILES['photo']['tmp_name'])];
                    $name = 'staff_' . $staff['staff_id'] . '_' . time() . ".$ext";
                    move_uploaded_file($_FILES['photo']['tmp_name'], UPLOAD_DIR . $name);
                    if ($staff['photo'] && is_file(UPLOAD_DIR . $staff['photo'])) unlink(UPLOAD_DIR . $staff['photo']);
                    $fields['photo'] = $name;
                }
                $m->update($staff['staff_id'], $fields);
                $_SESSION['staff'] = StaffModel::publicData($m->find($staff['staff_id']));
                $this->flash('Profile updated.');
                $this->redirect('c=profile&a=index');
            }
            $errors = $v->errors();
        }
        $this->view('profile/index', ['title' => 'My Profile', 'errors' => $errors, 'p' => $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST + $staff : $staff]);
    }

    public function password(): void
    {
        $staff = $this->requireLogin();
        $errors = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $m = new StaffModel();
            $v = (new Validator($_POST))
                ->required('current', 'Current password')
                ->required('password', 'New password')->password('password')
                ->required('confirm', 'Confirm password')->matches('confirm', 'password', 'Passwords do not match.');
            if (!$v->fails() && !password_verify($_POST['current'], $m->find($staff['staff_id'])['password'])) $v->addError('current', 'Current password is wrong.');
            if (!$v->fails()) {
                $m->update($staff['staff_id'], ['password' => password_hash($_POST['password'], PASSWORD_DEFAULT)]);
                $this->flash('Password changed.');
                $this->redirect('c=profile&a=index');
            }
            $errors = $v->errors();
        }
        $this->view('profile/password', ['title' => 'Change Password', 'errors' => $errors]);
    }

    public function delete(): void
    {
        $staff = $this->requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) $this->redirect('c=profile&a=index');
        $m = new StaffModel();
        if (!password_verify($_POST['password'] ?? '', $m->find($staff['staff_id'])['password'])) {
            $this->flash('Password incorrect. Account not deleted.', 'error');
            $this->redirect('c=profile&a=index');
        }
        if ($staff['photo'] && is_file(UPLOAD_DIR . $staff['photo'])) unlink(UPLOAD_DIR . $staff['photo']);
        $m->delete($staff['staff_id']);
        setcookie(REMEMBER_COOKIE, '', time() - 3600, BASE_URL);
        $_SESSION = [];
        $this->flash('Your account has been deleted.');
        $this->redirect('c=auth&a=login');
    }
}
