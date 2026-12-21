<div class="auth-card">
  <h1>Reset Password</h1>
  <p class="muted">Confirm the email and phone number on your account, then choose a new password.</p>
  <form method="post" class="validate" novalidate>
    <label>Email <input type="email" name="email" value="<?= e($old['email'] ?? '') ?>" data-rules="required|email"></label><?= err($errors, 'email') ?>
    <label>Phone <input name="phone" value="<?= e($old['phone'] ?? '') ?>" data-rules="required|phone"></label><?= err($errors, 'phone') ?>
    <label>New password <input type="password" name="password" data-rules="required|password"></label><?= err($errors, 'password') ?>
    <label>Confirm password <input type="password" name="confirm" data-rules="required|match:password"></label><?= err($errors, 'confirm') ?>
    <button class="btn">Reset password</button>
  </form>
  <p class="links"><a href="<?= url('c=auth&a=login') ?>">Back to login</a></p>
</div>
