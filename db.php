<?php
// Hostinger Database Credentials
$host     = "localhost"; 
$dbname   = "sensitive";
$username = "sensitive";
$password = "sensitive";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
} catch (PDOException $e) {
    die("<div style='color:#e11d48; background:#ffe4e6; padding:15px; border-radius:10px; font-family:sans-serif; text-align:center; max-width:500px; margin:50px auto;'>
            <strong>Database Connection Error:</strong><br>" . $e->getMessage() . "
         </div>");
}
?>