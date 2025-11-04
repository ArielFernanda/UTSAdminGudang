<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
require 'config.php';
$err=null;
if($_SERVER['REQUEST_METHOD']==='POST'){
$email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
$password = $_POST['password'] ?? '';
if(!$email) $err='Email tidak valid.';
if(!$err){
$stmt = $pdo->prepare('SELECT id,password_hash,is_active FROM users WHERE email=?');
$stmt->execute([$email]);
$u = $stmt->fetch();
if(!$u || !password_verify($password, $u['password_hash'])){
$err='Email atau password salah.';
}elseif(!$u['is_active']){
$err='Akun belum aktif. Cek email untuk link aktivasi.';
}else{
// login sukses
$_SESSION['user_id'] = $u['id'];
header('Location: dashboard.php'); exit;
}
}
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Login</title></head><body>
<h2>Login</h2>
<?php if($err) echo '<p style="color:red">'.htmlspecialchars($err).'</p>'; ?>
<form method="post">
<label>Email: <input type="email" name="email" required></label><br>
<label>Password: <input type="password" name="password" required></label><br>
<button type="submit">Login</button>
</form>
<p><a href="forgot_password.php">Lupa Password?</a></p>
<p><a href="register.php">Daftar</a></p>
</body></html>