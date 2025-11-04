<?php
require 'config.php';
$msg=null; $err=null;
if($_SERVER['REQUEST_METHOD']==='POST'){
$email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
if(!$email){ $err='Email tidak valid.'; }
if(!$err){
$stmt = $pdo->prepare('SELECT id FROM users WHERE email=?');
$stmt->execute([$email]); $u = $stmt->fetch();
if(!$u){ $err='Email tidak ditemukan.'; }
else{
$token = random_token(16);
$stmt = $pdo->prepare('UPDATE users SET reset_token=? WHERE id=?');
$stmt->execute([$token,$u['id']]);
$reset_link = sprintf("http://%s/utsadmingudang/reset_password.php?token=%s", $_SERVER['HTTP_HOST'], $token);
$msg = 'Link reset password telah dikirim (simulasi).';
}
}
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Forgot Password</title></head><body>
<h2>Lupa Password</h2>
<?php if($err) echo '<p style="color:red">'.htmlspecialchars($err).'</p>';?>
<?php if($msg) echo '<p style="color:green">'.htmlspecialchars($msg).'</p><p>Link reset (simulasi): <a href="'.htmlspecialchars($reset_link).'">'.htmlspecialchars($reset_link).'</a></p>';?>
<form method="post">
<label>Email: <input type="email" name="email" required></label><br>
<button type="submit">Kirim Link Reset</button>
</form>
<p><a href="login.php">Kembali ke login</a></p>
</body></html>