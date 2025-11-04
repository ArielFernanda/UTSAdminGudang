<?php
// config.php - koneksi DB & helper dasar
session_start();


// Ubah sesuai environment XAMPP mu
define('DB_HOST','127.0.0.1');
define('DB_NAME','db_gudang');
define('DB_USER','root');
define('DB_PASS','');


$options = [
PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];
try{
$pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS, $options);
}catch(PDOException $e){
die('DB Connection failed: '.$e->getMessage());
}


function is_logged_in(){
return !empty($_SESSION['user_id']);
}


function require_login(){
if(!is_logged_in()){
header('Location: login.php'); exit;
}
}


function current_user($pdo){
if(!is_logged_in()) return null;
$stmt = $pdo->prepare('SELECT id,email,name,role FROM users WHERE id=?');
$stmt->execute([$_SESSION['user_id']]);
return $stmt->fetch();
}


// Utility: generate token
function random_token($length=32){
return bin2hex(random_bytes($length));
}