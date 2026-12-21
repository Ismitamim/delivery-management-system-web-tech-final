<form method="get" class="filters">
  <input type="hidden" name="c" value="delivery"><input type="hidden" name="a" value="<?= e($action) ?>"><input type="hidden" name="filter" value="1">
  <?php if ($action === 'assigned'): ?>
  <label>Status <select name="status"><option value="">All</option>
    <?php foreach (['Pending', 'Out for Delivery'] as $s): ?><option <?= $f['status'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?>
  </select></label>
  <?php endif; ?>
  <label>Location <input name="area" list="areas" value="<?= e($f['area']) ?>" placeholder="e.g. Mirpur"></label>
  <datalist id="areas"><?php foreach ($areas as $a): ?><option value="<?= e($a) ?>"><?php endforeach; ?></datalist>
  <label>From <input type="date" name="from" value="<?= e($f['from']) ?>"></label>
  <label>To <input type="date" name="to" value="<?= e($f['to']) ?>"></label>
  <button class="btn sm">Filter</button>
  <a class="btn sm ghost" href="<?= url("c=delivery&a=$action&reset=1") ?>">Clear</a>
</form>
<small class="muted">Your filters are saved in a cookie for 30 days.</small>
