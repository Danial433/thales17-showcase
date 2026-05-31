<?php
session_start();
include("../../../database/connexion.php");
include("../../Outils/session_check.php");
$login = $_POST["login"];
$role = $_POST["role"];

// check duplicate
$check = $pdo->prepare("SELECT * FROM users WHERE nom_util = :login");
$check->execute(['login' => $login]);

if($check->fetch()) {
    header("Location: create_user.php?error=exists");
    exit();
}

// Generate activation code
$activationCode = bin2hex(random_bytes(4));
$activationHash = password_hash($activationCode, PASSWORD_DEFAULT);

// insert user WITHOUT password + with activation code
$pdo->prepare("
    INSERT INTO users (nom_util, motdp, ROLE, must_set_password, activation_code)
    VALUES (:login, NULL, :role, 1, :activation_code)
")->execute([
    'login' => $login,
    'role' => $role,
    'activation_code' => $activationHash
]);

// log action
$pdo->prepare("
    INSERT INTO logs (user, action)
    VALUES (:user, :action)
")->execute([
    'user' => $_SESSION["user"],
    'action' => "Création utilisateur sans mot de passe : $login avec le rôle $role"
]);

header("Location: create_user.php?success=1&code=" . urlencode($activationCode));
exit();
?>