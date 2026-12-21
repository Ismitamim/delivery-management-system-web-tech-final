<h1>My Profile</h1>
<div class="grid2">
  <section class="card profile">
    <img id="avatarPreview" class="avatar" src="<?= $p['photo'] ? BASE_URL . 'uploads/' . e($p['photo']) : 'data:image/svg+xml,' . rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><rect width="100" height="100" fill="#e2e8f0"/><circle cx="50" cy="38" r="18" fill="#94a3b8"/><rect x="20" y="62" width="60" height="30" rx="15" fill="#94a3b8"/></svg>') ?>" alt="Profile photo">
    <form method="post" enctype="multipart/form-data" class="validate" novalidate>
      <label>Profile picture <input type="file" name="photo" id="photoInput" accept="image/jpeg,image/png,image/webp"></label><?= err($errors, 'photo') ?>
      <label>Full name <input name="name" value="<?= e($p['name']) ?>" data-rules="required|name"></label><?= err($errors, 'name') ?>
      <label>Email <input type="email" name="email" value="<?= e($p['email']) ?>" data-rules="required|email"></label><?= err($errors, 'email') ?>
      <label>Phone <input name="phone" value="<?= e($p['phone']) ?>" data-rules="required|phone"></label><?= err($errors, 'phone') ?>
      <label>Address <textarea name="address" rows="2" data-rules="required"><?= e($p['address']) ?></textarea></label><?= err($errors, 'address') ?>
      <button class="btn">Save changes</button>
    </form>
  </section>
  <section>
    <div class="card">
      <h2>Security</h2>
      <p><a class="btn ghost" href="<?= url('c=profile&a=password') ?>">Change password</a></p>
      <p class="muted">Member since <?= e(date('d M Y', strtotime($staff['created_at']))) ?></p>
    </div>
    <div class="card danger">
      <h2>Delete account</h2>
      <p class="muted">This permanently removes your account. Enter your password to confirm.</p>
      <form method="post" action="<?= url('c=profile&a=delete') ?>" onsubmit="return confirm('Delete your account permanently?')">
        <input type="hidden" name="csrf" value="<?= csrf() ?>">
        <input type="password" name="password" placeholder="Your password" required>
        <button class="btn red">Delete my account</button>
      </form>
    </div>
  </section>
</div>
