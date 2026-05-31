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

$req = $pdo->prepare("
    UPDATE users
    SET is_blocked = 0, failed_attempts = 0
    WHERE nom_util = :login
");

$req->execute(["login" => $login]);

header("Location: create_user.php");
exit();
?>