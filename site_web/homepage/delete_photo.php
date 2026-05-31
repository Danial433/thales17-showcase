<?php
session_start();
include("../Outils/session_check.php");
include("../../database/connexion.php");

if (!isset($_SESSION["user"]) ||
   ($_SESSION["role"] != "admin" && $_SESSION["role"] != "super_admin")) {
    header("Location: user-gallery.php");
    exit();
}

if (!isset($_GET["img"]) || !isset($_GET["date"])) {
    header("Location: user-gallery.php");
    exit();
}

$img = $_GET["img"];
$date = $_GET["date"];

$realPath = realpath($img);
$uploadPath = realpath("../uploads"); 


if ($realPath && strpos($realPath, $uploadPath) === 0 && file_exists($realPath)) {
    unlink($realPath);

    $pdo->prepare("
        INSERT INTO logs (user, action)
        VALUES (:user, :action)
    ")->execute([
        'user' => $_SESSION["user"],
        'action' => "Suppression photo : " . basename($realPath)
    ]);
}

header("Location: view-image.php?date=" . urlencode($date));
exit();
?>