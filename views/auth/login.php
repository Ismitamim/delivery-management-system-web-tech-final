<div class="auth-card">
  <h1>Delivery Staff Login</h1>
  <form method="post" class="validate" novalidate>
    <label>Email <input type="email" name="email" value="<?= e($old['email'] ?? '') ?>" data-rules="required|email"></label>
    <?= err($errors, 'email') ?>
    <label>Password <input type="password" name="password" data-rules="required"></label>
    <?= err($errors, 'password') ?>
    <label class="check"><input type="checkbox" name="remember" value="1"> Remember me for 7 days</label>
    <button class="btn">Login</button>
  </form>
  <p class="links"><a href="<?= url('c=auth&a=forgot') ?>">Forgot password?</a> &middot; <a href="<?= url('c=auth&a=register') ?>">Create an account</a></p>
  <p class="hint">Demo: <code>staff@shop.com</code> / <code>Staff@123</code></p>
</div>
