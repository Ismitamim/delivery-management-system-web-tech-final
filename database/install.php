<?php
// One-time setup: creates the electric_shop database + tables and a demo delivery staff account.
// Run from the browser (http://localhost/web-tech-final/delivery/database/install.php) or: php database/install.php
require __DIR__ . '/../config/config.php';
require __DIR__ . '/../core/Model.php';
require __DIR__ . '/../models/StaffModel.php';
require __DIR__ . '/../models/DeliveryModel.php';

$pdo = new PDO('mysql:host=' . DB_HOST . ';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$pdo->exec(file_get_contents(__DIR__ . '/electric_shop.sql'));
echo "Database '" . DB_NAME . "' and tables are ready.\n";

$staff = new StaffModel();
if (!$staff->findByEmail('staff@shop.com')) {
    $id = $staff->create(['name' => 'Karim Delivery', 'email' => 'staff@shop.com', 'phone' => '01712345678', 'address' => 'Mirpur 10, Dhaka', 'password' => 'Staff@123']);
    (new DeliveryModel())->seedFor($id);
    echo "Demo account created: staff@shop.com / Staff@123 (with sample orders).\n";
} else {
    echo "Demo account already exists.\n";
}
