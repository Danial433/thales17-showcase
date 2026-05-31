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

include("../../Outils/session_check.php");
include("../../../database/connexion.php");

// DATA RECOVERY
$maxAttempts = (int)$_POST["max_attempts"];
$minLength = (int)$_POST["min_length"];

$requireUppercase = isset($_POST["require_uppercase"]) ? 1 : 0;
$requireLowercase = isset($_POST["require_lowercase"]) ? 1 : 0;
$requireNumber = isset($_POST["require_number"]) ? 1 : 0;
$requireSpecial = isset($_POST["require_special"]) ? 1 : 0;

$luminosityThreshold = (int)$_POST["luminosity_threshold"];
$autoCaptureHours = (int)$_POST["auto_capture_hours"];
$minimumFreeDiskGb = (int)$_POST["minimum_free_disk_gb"];

$checkDiskSpace = isset($_POST["check_disk_space"]) ? 1 : 0;
$blockIfDiskInsufficient = isset($_POST["block_if_disk_insufficient"]) ? 1 : 0;
$triggerAlarmLowLight = isset($_POST["trigger_alarm_low_light"]) ? 1 : 0;
$detectSensorFailure = isset($_POST["detect_sensor_failure"]) ? 1 : 0;

// VALIDATION
if ($maxAttempts < 1 || $maxAttempts > 10) {
    header("Location: configurations.php?error=attempts");
    exit();
}

if ($minLength < 4 || $minLength > 30) {
    header("Location: configurations.php?error=length");
    exit();
}

if (
    $luminosityThreshold < 0 || $luminosityThreshold > 1000 ||
    $autoCaptureHours < 1 || $autoCaptureHours > 168 ||
    $minimumFreeDiskGb < 1 || $minimumFreeDiskGb > 500
) {
    header("Location: configurations.php?error=capture");
    exit();
}


// HELPER FUNCTION
function saveConfig($pdo, $key, $value) {
    $req = $pdo->prepare("
        INSERT INTO config (config_key, config_value)
        VALUES (:key, :value)
        ON DUPLICATE KEY UPDATE config_value = :value
    ");

    $req->execute([
        "key" => $key,
        "value" => $value
    ]);
}

// SAVE SECURITY CONFIG
saveConfig($pdo, "max_login_attempts", $maxAttempts);
saveConfig($pdo, "password_min_length", $minLength);
saveConfig($pdo, "require_uppercase", $requireUppercase);
saveConfig($pdo, "require_lowercase", $requireLowercase);
saveConfig($pdo, "require_number", $requireNumber);
saveConfig($pdo, "require_special", $requireSpecial);

// SAVE CAMERA CONFIG
saveConfig($pdo, "luminosity_threshold", $luminosityThreshold);
saveConfig($pdo, "auto_capture_hours", $autoCaptureHours);
saveConfig($pdo, "minimum_free_disk_gb", $minimumFreeDiskGb);
saveConfig($pdo, "check_disk_space", $checkDiskSpace);
saveConfig($pdo, "block_if_disk_insufficient", $blockIfDiskInsufficient);
saveConfig($pdo, "trigger_alarm_low_light", $triggerAlarmLowLight);
saveConfig($pdo, "detect_sensor_failure", $detectSensorFailure);

// LOG ACTION
$pdo->prepare("
    INSERT INTO logs (user, action)
    VALUES (:user, :action)
")->execute([
    "user" => $_SESSION["user"],
    "action" => "Modification des paramètres de configuration"
]);

header("Location: configurations.php?success=1");
exit();
?>
