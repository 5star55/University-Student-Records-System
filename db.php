<?php
$host = 'sql310.infinityfree.com'; 
$db   = 'if0_40578421_student_db';       
$user = 'if0_40578421';                  
$pass = 'zBdC8Anis1NIkVc';          

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>

