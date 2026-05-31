<?php
session_start();
include("../Outils/session_check.php");
header("Content-type: application/json");
include("../../database/connexion.php");

$user = isset($_SESSION["user"]) ? $_SESSION["user"] : "Guest";

// --- Setup directories ---
$baseDir = __DIR__ . "/../uploads";

if (!file_exists($baseDir)) {
    mkdir($baseDir, 0775, true);
}

$date      = date("Y-m-d");
$targetDir = $baseDir . "/" . $date . "/";

if (!file_exists($targetDir)) {
    mkdir($targetDir, 0775, true);
}

$filename   = "photo_" . time() . ".jpg";
$targetPath = $targetDir . $filename;

$configReq = $pdo->query("
    SELECT config_key, config_value
    FROM config
");

$configRows = $configReq->fetchAll();

$config = [];

foreach ($configRows as $row) {
    $config[$row["config_key"]] = $row["config_value"];
}

$resolution = $config["camera_resolution"] ?? "1920x1080";
$skipFrames = (int)($config["camera_skip_frames"] ?? 60);
$delay = (int)($config["camera_delay"] ?? 2);

// --- Build fswebcam command ---
// -r 1920x1080   : resolution
// -p YUYV        : pixel format (your webcam's native format)
// -S 60          : skip 60 frames so the webcam auto-adjusts exposure before capturing
// -D 2           : wait 2 seconds before capture (extra stabilisation)
// -F 2           : average 2 frames together (reduces noise)
// --no-banner    : removes the fswebcam timestamp banner burned into the image


$cmd = "fswebcam -r " . escapeshellarg($resolution) .
       " -p YUYV -S " . $skipFrames .
       " -D " . $delay .
       " -F 2 --no-banner " .
       escapeshellarg($targetPath) .
       " 2>&1";


// --- Run the capture ---
exec($cmd, $execOutput, $exitCode);

if ($exitCode !== 0 || !file_exists($targetPath)) {
    http_response_code(500);
    echo json_encode([
        "error"  => "Échec de la capture (code $exitCode)",
        "detail" => implode("\n", $execOutput),
        "baseDir" => $baseDir,
        "targetDir" => $targetDir,
        "targetPath" => $targetPath,
        "fileExists" => file_exists($targetPath)
    ]);
    exit();
}

// --- Log the capture ---
try {
    $pdo->prepare("
        INSERT INTO logs (user, action)
        VALUES (:user, :action)
    ")->execute([
        "user"   => $user,
        "action" => "Prise de photo : " . $filename,
    ]);
} catch (Exception $e) {
    error_log("DB log failed: " . $e->getMessage());
}

// --- Return success ---
echo json_encode([
    "ok"       => true,
    "filename" => $filename,
    "date"     => $date,
    "path"     => "uploads/" . $date . "/" . $filename,
]);
