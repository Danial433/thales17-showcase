<?php
session_start();
include("../Outils/session_check.php");
if (!isset($_SESSION["user"])) {
    header("Location: ../../login.php");
    exit();
}

include("../../database/connexion.php");

$user = $_SESSION["user"];

$old = $_POST["old_mdp"] ?? "";
$new = $_POST["new_mdp"] ?? "";
$confirm = $_POST["confirm_mdp"] ?? "";

// Load password configuration
$configReq = $pdo->query("SELECT config_key, config_value FROM config");
$configRows = $configReq->fetchAll();

$config = [];
foreach ($configRows as $row) {
    $config[$row["config_key"]] = $row["config_value"];
}

$minLength = (int)($config["password_min_length"] ?? 8);
$requireUppercase = (int)($config["require_uppercase"] ?? 1);
$requireLowercase = (int)($config["require_lowercase"] ?? 1);
$requireNumber = (int)($config["require_number"] ?? 1);
$requireSpecial = (int)($config["require_special"] ?? 1);

// 1. Confirm password
if ($new !== $confirm) {
    header("Location: change_password.php?error=confirm");
    exit();
}

// 2. Password rules based on configuration
if (
    strlen($new) < $minLength ||
    ($requireUppercase == 1 && !preg_match('/[A-Z]/', $new)) ||
    ($requireLowercase == 1 && !preg_match('/[a-z]/', $new)) ||
    ($requireNumber == 1 && !preg_match('/[0-9]/', $new)) ||
    ($requireSpecial == 1 && !preg_match('/[^A-Za-z0-9]/', $new))
) {
    header("Location: change_password.php?error=password");
    exit();
}

// 3. Get current user
$req = $pdo->prepare("
    SELECT * FROM users
    WHERE nom_util = :user
");

$req->execute([
    'user' => $user
]);

$result = $req->fetch();

if (!$result) {
    header("Location: ../../login.php");
    exit();
}

// 4. Verify old password
if (!password_verify($old, $result["motdp"])) {
    header("Location: change_password.php?error=old");
    exit();
}

// 5. Hash new password
$hash = password_hash($new, PASSWORD_DEFAULT);

// 6. Update password
$update = $pdo->prepare("
    UPDATE users
    SET motdp = :mdp
    WHERE nom_util = :user
");

$update->execute([
    'mdp' => $hash,
    'user' => $user
]);

// 7. Log
$pdo->prepare("
    INSERT INTO logs (user, action)
    VALUES (:user, :action)
")->execute([
    'user' => $user,
    'action' => "Changement de mot de passe"
]);

header("Location: change_password.php?success=1");
exit();
?>
