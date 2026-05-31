<?php
$host = 'localhost';
$dbname = 'thales17';
$username = 'root';
$password = '';

try {
    // connect without selecting DB
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // create DB if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");

    // use DB
    $pdo->exec("USE $dbname");

    // auto create tables
    include(__DIR__ . "/init_db.php");

} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
?>