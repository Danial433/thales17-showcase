<?php
session_start();
include("../../Outils/session_check.php");
if (!isset($_SESSION["user"])) {
    header("Location: ../../../login.php");
    exit();
}

if ($_SESSION["role"] != "admin" && $_SESSION["role"] != "super_admin") {
    header("Location: ../dashboard.php");
    exit();
}

include("../../../database/connexion.php");

if (!isset($_GET["id"])) {
    header("Location: create_user.php");
    exit();
}

$id = $_GET["id"];

// Get target user
$req = $pdo->prepare("
    SELECT *
    FROM users
    WHERE id_util = :id
");

$req->execute([
    "id" => $id
]);

$user = $req->fetch();

if (!$user) {
    header("Location: create_user.php?error=notfound");
    exit();
}

// Protect super_admin
if ($user["ROLE"] == "super_admin") {
    header("Location: create_user.php?error=superadmin");
    exit();
}

// Generate new activation code
$activationCode = bin2hex(random_bytes(4));
$activationHash = password_hash($activationCode, PASSWORD_DEFAULT);

// Reset password
$update = $pdo->prepare("
    UPDATE users
    SET motdp = NULL,
        must_set_password = 1,
        activation_code = :activation_code,
        failed_attempts = 0,
        is_blocked = 0
    WHERE id_util = :id
");

$update->execute([
    "id" => $id,
    "activation_code" => $activationHash
]);

// Log action
$pdo->prepare("
    INSERT INTO logs (user, action)
    VALUES (:user, :action)
")->execute([
    "user" => $_SESSION["user"],
    "action" => "Réinitialisation du mot de passe pour " . $user["nom_util"]
]);

header("Location: create_user.php?success=reset&code=" . urlencode($activationCode));
exit();
?>