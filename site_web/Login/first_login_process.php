<?php
session_start();
include("../../database/connexion.php");

$login = $_POST["login"] ?? "";
$mdp = $_POST["mdp"] ?? "";
$confirm = $_POST["confirm_mdp"] ?? "";
$activationCode = $_POST["activation_code"] ?? "";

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
if ($mdp !== $confirm) {
    header("Location: first_login.php?error=confirm");
    exit();
}

// 2. Password rules based on configuration
if (
    strlen($mdp) < $minLength ||
    ($requireUppercase == 1 && !preg_match('/[A-Z]/', $mdp)) ||
    ($requireLowercase == 1 && !preg_match('/[a-z]/', $mdp)) ||
    ($requireNumber == 1 && !preg_match('/[0-9]/', $mdp)) ||
    ($requireSpecial == 1 && !preg_match('/[^A-Za-z0-9]/', $mdp))
) {
    header("Location: first_login.php?error=password");
    exit();
}

// 3. Check user exists
$req = $pdo->prepare("
    SELECT * FROM users
    WHERE nom_util = :login
");
$req->execute([
    'login' => $login
]);

$user = $req->fetch();

if (!$user) {
    header("Location: first_login.php?error=notfound");
    exit();
}

// 4. Check if user actually needs to set password
if ($user["must_set_password"] == 0) {
    header("Location: first_login.php?error=already");
    exit();
}

// 5. Check activation code
if (!password_verify($activationCode, $user["activation_code"])) {
    header("Location: first_login.php?error=code");
    exit();
}

// 6. Hash new password
$hash = password_hash($mdp, PASSWORD_DEFAULT);

// 7. Save password + activate account
$update = $pdo->prepare("
    UPDATE users
    SET motdp = :mdp,
        must_set_password = 0,
        activation_code = NULL,
        failed_attempts = 0,
        is_blocked = 0
    WHERE nom_util = :login
");

$update->execute([
    'mdp' => $hash,
    'login' => $login
]);

// 8. Log
$pdo->prepare("
    INSERT INTO logs (user, action)
    VALUES (:user, :action)
")->execute([
    'user' => $login,
    'action' => "Première connexion : mot de passe défini"
]);

// 9. Redirect to login
header("Location: ../../login.php?success=activated");
exit();
?>
