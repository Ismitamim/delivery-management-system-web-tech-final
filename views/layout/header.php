<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf" content="<?= csrf() ?>">
<title><?= e($title ?? 'Delivery') ?> | Electric Shop Delivery</title>
<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/style.css">
</head>
<body>
<header class="topbar">
  <a class="brand" href="<?= url($staff ? 'c=dashboard&a=index' : '') ?>">⚡ Electric Shop <span>Delivery</span></a>
  <?php if ($staff): ?>
  <nav>
    <a href="<?= url('c=dashboard&a=index') ?>">Dashboard</a>
    <a href="<?= url('c=delivery&a=assigned') ?>">Assigned Orders</a>
    <a href="<?= url('c=delivery&a=history') ?>">History</a>
    <a href="<?= url('c=profile&a=index') ?>">Profile</a>
    <a href="<?= url('c=auth&a=logout') ?>" class="logout">Logout</a>
  </nav>
  <?php endif; ?>
</header>
<main class="container">
<?php if (!empty($_SESSION['flash'])): $fl = $_SESSION['flash']; unset($_SESSION['flash']); ?>
  <div class="alert <?= e($fl['type']) ?>"><?= e($fl['msg']) ?></div>
<?php endif; ?>
<div id="toast" class="toast"></div>
