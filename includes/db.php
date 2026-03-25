<?php

// $host = 'localhost';
// $db = 'iddizsec_crystal_mm';
// $user = 'iddizsec_db_admin'; // Default XAMPP user
// $pass = 'y|/79jt7!4X:0Q0CPc7YX=D3WAhW=A£87$';     // Default XAMPP password
// $charset = 'utf8mb4';

// Configuration
$host = 'localhost';
$db = 'crystal_mm';
$user = 'root'; // Default XAMPP user
$pass = '';     // Default XAMPP password
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
     PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
     PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
     PDO::ATTR_EMULATE_PREPARES => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     // For development, show error. For production, log it.
     die("Database connection failed: " . $e->getMessage());
}
?>