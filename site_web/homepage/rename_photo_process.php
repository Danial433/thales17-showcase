<?php
session_start();
include("../Outils/session_check.php");
include("../../database/connexion.php");

// Admin / super_admin only
if (!isset($_SESSION["user"]) ||
   ($_SESSION["role"] != "admin" && $_SESSION["role"] != "super_admin")) {
    header("Location: user-gallery.php");
    exit();
}

if (!isset($_POST["old_img"], $_POST["new_name"], $_POST["date"], $_POST["ext"])) {
    header("Location: user-gallery.php");
    exit();
}

$oldImg = $_POST["old_img"];
$newName = trim($_POST["new_name"]);
$date = $_POST["date"];
$ext = $_POST["ext"];

// Clean filename: letters, numbers, underscore, dash only
$newName = preg_replace("/[^a-zA-Z0-9_-]/", "_", $newName);

if ($newName == "") {
    header("Location: view-image.php?date=" . urlencode($date));
    exit();
}

// Security paths
$realOldPath = realpath($oldImg);
$uploadPath = realpath("../uploads");

if (!$realOldPath || strpos($realOldPath, $uploadPath) !== 0) {
    header("Location: view-image.php?date=" . urlencode($date));
    exit();
}

$folder = dirname($realOldPath);
$newPath = $folder . "/" . $newName . "." . $ext;

// Avoid overwriting existing file
if (file_exists($newPath)) {
    header("Location: view-image.php?date=" . urlencode($date));
    exit();
}

// Rename file
rename($realOldPath, $newPath);

// Log action
$pdo->prepare("
    INSERT INTO logs (user, action)
    VALUES (:user, :action)
")->execute([
    "user" => $_SESSION["user"],
    "action" => "Renommage photo : " . basename($realOldPath) . " -> " . basename($newPath)
]);

header("Location: view-image.php?date=" . urlencode($date));
exit();
?>