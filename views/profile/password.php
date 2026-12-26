<div class="auth-card">
  <h1>Change Password</h1>
  <form method="post" class="validate" novalidate>
    <input type="hidden" name="csrf" value="<?= csrf() ?>">
    <label>Current password <input type="password" name="current" data-rules="required"></label><?= err($errors, 'current') ?>
    <label>New password <input type="password" name="password" data-rules="required|password"></label><?= err($errors, 'password') ?>
    <label>Confirm new password <input type="password" name="confirm" data-rules="required|match:password"></label><?= err($errors, 'confirm') ?>
    <button class="btn">Update password</button>
  </form>
  <p class="links"><a href="<?= url('c=profile&a=index') ?>">Back to profile</a></p>
</div>
