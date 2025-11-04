<?php
require 'config.php';


$errors = [];
$success = null;


if($_SERVER['REQUEST_METHOD'] === 'POST'){
$email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
$name = trim($_POST['name'] ?? '');
$password = $_POST['password'] ?? '';
$password2 = $_POST['password2'] ?? '';
if(!$email) $errors[]='Email tidak valid.';
if(strlen($password) < 6) $errors[]='Password minimal 6 karakter.';
if($password !== $password2) $errors[]='Konfirmasi password tidak sama.';


// cek email terdaftar
if(empty($errors)){
$stmt = $pdo->prepare('SELECT id FROM users WHERE email=?');
$stmt->execute([$email]);
if($stmt->fetch()){
$errors[]='Email sudah terdaftar.';
}
}


if(empty($errors)){
$hash = password_hash($password, PASSWORD_DEFAULT);
$token = random_token(16);
$stmt = $pdo->prepare('INSERT INTO users (email,name,password_hash,activation_token,is_active) VALUES (?,?,?,?,0)');
$stmt->execute([$email,$name,$hash,$token]);


// Simulasi pengiriman email: tampilkan link aktivasi
$activation_link = sprintf("http://%s/utsadmingudang/activate.php?token=%s", $_SERVER['HTTP_HOST'], $token);
$success = 'Registrasi sukses. Link aktivasi dikirim (disimulasikan).';
}
}
?>
<!doctype html>
<html><head><meta charset="utf-8"><title>Register</title></head><body>
<h2>Register Admin Gudang</h2>
<?php if($errors): ?>
<ul style="color:red"><?php foreach($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?></ul>
<?php endif; ?>
<?php if($success): ?>
<p style="color:green"><?=htmlspecialchars($success)?></p>
<p>Link aktivasi (simulasi): <a href="<?=htmlspecialchars($activation_link)?>"><?=htmlspecialchars($activation_link)?></a></p>
<p>-- Jika ingin kirim email sungguhan, konfigurasi SMTP dan gunakan PHPMailer. --</p>
<?php endif; ?>
<form method="post">
<label>Email (username): <input type="email" name="email" required></label><br>
<label>Nama: <input type="text" name="name"></label><br>
<label>Password: <input type="password" name="password" required></label><br>
<label>Konfirmasi Password: <input type="password" name="password2" required></label><br>
<button type="submit">Register</button>
</form>
<p><a href="login.php">Sudah punya akun? Login</a></p>
</body></html>