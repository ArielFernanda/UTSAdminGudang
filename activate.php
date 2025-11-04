<?php
require 'config.php';
$token = $_GET['token'] ?? '';
$msg = 'Token tidak valid.';
if($token){
$stmt = $pdo->prepare('SELECT id FROM users WHERE activation_token=? AND is_active=0');
$stmt->execute([$token]);
$u = $stmt->fetch();
if($u){
$stmt = $pdo->prepare('UPDATE users SET is_active=1, activation_token=NULL WHERE id=?');
$stmt->execute([$u['id']]);
$msg = 'Aktivasi berhasil. Silakan login.';
}else{
$msg = 'Token sudah dipakai atau tidak ditemukan.';
}
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Aktivasi</title></head><body>
<p><?=htmlspecialchars($msg)?></p>
<p><a href="login.php">Ke Login</a></p>
</body></html>