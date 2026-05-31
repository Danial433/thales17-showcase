<?php

if (!isset($pdo)) {
    include(__DIR__ . "/connexion.php");
}
// =======================
// USERS TABLE
// =======================
$pdo->exec("
CREATE TABLE IF NOT EXISTS users (
    id_util INT AUTO_INCREMENT PRIMARY KEY,
    nom_util VARCHAR(50) NOT NULL UNIQUE,
    motdp VARCHAR(255) NULL,
    ROLE ENUM('operator','admin','super_admin') NOT NULL DEFAULT 'operator',
    is_blocked BOOLEAN DEFAULT 0,
    failed_attempts INT DEFAULT 0,
    must_set_password BOOLEAN DEFAULT 1,
    activation_code VARCHAR(255) NULL,
    creer_a TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
");

// Add missing columns if table already existed
try {
    $pdo->exec("ALTER TABLE users MODIFY motdp VARCHAR(255) NULL");
} catch (PDOException $e) {}

try {
    $pdo->exec("ALTER TABLE users ADD must_set_password BOOLEAN DEFAULT 1");
} catch (PDOException $e) {}

try {
    $pdo->exec("ALTER TABLE users ADD activation_code VARCHAR(255) NULL");
} catch (PDOException $e) {}


// =======================
// LOGS TABLE
// =======================
$pdo->exec("
CREATE TABLE IF NOT EXISTS logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user VARCHAR(50),
    action VARCHAR(255),
    date_event TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
");

// =======================
// CONFIG TABLE
// =======================
$pdo->exec("
CREATE TABLE IF NOT EXISTS config (
    config_key VARCHAR(50) PRIMARY KEY,
    config_value VARCHAR(255) NOT NULL
)");

// =======================
// CONFIG DEFAULT VALUES
// =======================
$pdo->exec("
INSERT IGNORE INTO config (config_key, config_value) VALUES
('password_min_length', '8'),
('max_login_attempts', '3'),
('require_uppercase', '1'),
('require_lowercase', '1'),
('require_number', '1'),
('require_special', '1'),
('luminosity_threshold', '147'),
('auto_capture_hours', '24'),
('minimum_free_disk_gb', '5'),
('check_disk_space', '1'),
('block_if_disk_insufficient', '1'),
('trigger_alarm_low_light', '1'),
('detect_sensor_failure', '1')
");
// =======================
// DEFAULT SUPER ADMIN
// =======================
$check = $pdo->prepare("SELECT COUNT(*) FROM users WHERE ROLE = 'super_admin'");
$check->execute();

if ($check->fetchColumn() == 0) {

    $defaultLogin = "superadmin";
    $defaultPassword = password_hash("Admin123!", PASSWORD_DEFAULT);

    $req = $pdo->prepare("
        INSERT INTO users (nom_util, motdp, ROLE, is_blocked, failed_attempts, must_set_password, activation_code)
        VALUES (:login, :mdp, 'super_admin', 0, 0, 0, NULL)
    ");

    $req->execute([
        "login" => $defaultLogin,
        "mdp" => $defaultPassword
    ]);

    $pdo->prepare("
        INSERT INTO logs (user, action)
        VALUES (:user, :action)
    ")->execute([
        "user" => "system",
        "action" => "Création automatique du super administrateur"
    ]);
}

?>