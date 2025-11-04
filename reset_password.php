<?php
require 'config.php';
$token = $_GET['token'] ?? '';
$msg=null; $err=null;
if(!$token) { $err='Token tidak ditemukan.'; }
else{
$stmt = $pdo->prepare('SELECT id FROM users WHERE reset_token=?');
$stmt->execute([$token]); $u = $stmt->fetch();
if(!$u) $err='Token tidak valid.';
}


if($_SERVER['REQUEST_METHOD']==='POST' && !$err){
$password = $_POST['password'] ?? '';
$password2 = $_POST['password2'] ?? '';
if(strlen($password)<6) $err='Password minimal 6 karakter.';
if($password!==$password2) $err='Konfirmasi password tidak sama.';
if(!$err){
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare('UPDATE users SET password_hash=?, reset_token=NULL WHERE id=?');
$stmt->execute([$hash,$u['id']]);
$msg='Password berhasil diubah. Silakan login.';
}
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Reset Password</title></head><body>
<h2>Reset Password</h2>
<?php if($err) echo '<p style="color:red">'.htmlspecialchars($err).'</p>'; ?>
<?php if($msg) echo '<p style="color:green">'.htmlspecialchars($msg).'</p><p><a href="login.php">Login</a></p>'; ?>
<?php if(!$msg && !$err): ?>
<form method="post">
<label>Password baru: <input type="password" name="password" required></label><br>
<label>Konfirmasi: <input type="password" name="password2" required></label><br>
<button type="submit">Simpan</button>
</form>
<?php endif; ?>
</body></html>