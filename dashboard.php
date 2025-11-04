<?php
require 'config.php';
require_login();
$user = current_user($pdo);
?>
<!doctype html><html><head><meta charset="utf-8"><title>Dashboard</title></head><body>
<h2>Dashboard Admin Gudang</h2>
<p>Halo, <?=htmlspecialchars($user['name'] ?? $user['email'])?> | <a href="products.php">Kelola Produk</a> | <a href="logout.php">Logout</a></p>
</body></html>