<div class="auth-card">
  <h1>Register as Delivery Staff</h1>
  <form method="post" class="validate" novalidate>
    <label>Full name <input name="name" value="<?= e($old['name'] ?? '') ?>" data-rules="required|name"></label><?= err($errors, 'name') ?>
    <label>Email <input type="email" name="email" id="regEmail" value="<?= e($old['email'] ?? '') ?>" data-rules="required|email"></label><?= err($errors, 'email') ?>
    <label>Phone <input name="phone" value="<?= e($old['phone'] ?? '') ?>" placeholder="01XXXXXXXXX" data-rules="required|phone"></label><?= err($errors, 'phone') ?>
    <label>Address <textarea name="address" rows="2" data-rules="required"><?= e($old['address'] ?? '') ?></textarea></label><?= err($errors, 'address') ?>
    <label>Password <input type="password" name="password" data-rules="required|password"></label><?= err($errors, 'password') ?>
    <label>Confirm password <input type="password" name="confirm" data-rules="required|match:password"></label><?= err($errors, 'confirm') ?>
    <button class="btn">Create account</button>
  </form>
  <p class="links">Already registered? <a href="<?= url('c=auth&a=login') ?>">Login</a></p>
</div>
