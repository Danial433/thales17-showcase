<?php
session_start();
include("../../Outils/session_check.php");
include("../../../database/connexion.php");

if (!isset($_SESSION["user"]) ||
   ($_SESSION["role"] != "admin" && $_SESSION["role"] != "super_admin")) {
    header("Location: ../dashboard.php");
    exit();
}


if (!isset($_GET["login"])) {
    header("Location: create_user.php");
    exit();
}

$login = $_GET["login"];

// Prevent deleting super_admin for now
$check = $pdo->prepare("SELECT ROLE FROM users WHERE nom_util = :login");
$check->execute(["login" => $login]);
$user = $check->fetch();

if (!$user || $user["ROLE"] == "super_admin") {
    header("Location: create_user.php");
    exit();
}

$req = $pdo->prepare("DELETE FROM users WHERE nom_util = :login");
$req->execute(["login" => $login]);

// log action
$pdo->prepare("
    INSERT INTO logs (user,action)
    VALUES (:user, :action)
")->execute([
    'user' => $_SESSION["user"],
    'action' => "Suppression utilisateur $login"
]);

header("Location: create_user.php");
exit();
?>