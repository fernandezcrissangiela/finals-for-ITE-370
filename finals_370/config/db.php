<?php
$conn = new mysqli("localhost", "root", "", "secure_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

session_start();

/* =========================
   EMAIL ENCRYPTION SETTINGS
========================= */
define('SECRET_KEY', 'mySuperSecretKey123');
define('SECRET_IV', 'mySecretIV123');

/* =========================
   ENCRYPT FUNCTION
========================= */
function encryptEmail($email) {
    $key = hash('sha256', SECRET_KEY);
    $iv = substr(hash('sha256', SECRET_IV), 0, 16);
    return base64_encode(openssl_encrypt($email, 'AES-256-CBC', $key, 0, $iv));
}

/* =========================
   DECRYPT FUNCTION
========================= */
function decryptEmail($email) {
    $key = hash('sha256', SECRET_KEY);
    $iv = substr(hash('sha256', SECRET_IV), 0, 16);
    return openssl_decrypt(base64_decode($email), 'AES-256-CBC', $key, 0, $iv);
}
?>