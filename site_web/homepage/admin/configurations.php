<?php
session_start();
include("../../Outils/session_check.php");
// Cek login
if (!isset($_SESSION["user"])) {
    header("Location: ../../../login.php");
    exit();
}

// Cek role
if ($_SESSION["role"] != "admin" && $_SESSION["role"] != "super_admin") {
    header("Location: ../dashboard.php");
    exit();
}

include("../../Outils/session_check.php");
include("../../../database/connexion.php");

$req = $pdo->query("SELECT config_key, config_value FROM config");
$configRows = $req->fetchAll();

$config = [];

foreach ($configRows as $row) {
    $config[$row["config_key"]] = $row["config_value"];
}

// Fallback values if config is missing
$config["max_login_attempts"] = $config["max_login_attempts"] ?? 3;
$config["password_min_length"] = $config["password_min_length"] ?? 8;
$config["require_uppercase"] = $config["require_uppercase"] ?? 1;
$config["require_lowercase"] = $config["require_lowercase"] ?? 1;
$config["require_number"] = $config["require_number"] ?? 1;
$config["require_special"] = $config["require_special"] ?? 1;
$config["luminosity_threshold"] = $config["luminosity_threshold"] ?? 147;
$config["auto_capture_hours"] = $config["auto_capture_hours"] ?? 24;
$config["minimum_free_disk_gb"] = $config["minimum_free_disk_gb"] ?? 5;
$config["check_disk_space"] = $config["check_disk_space"] ?? 1;
$config["block_if_disk_insufficient"] = $config["block_if_disk_insufficient"] ?? 1;
$config["trigger_alarm_low_light"] = $config["trigger_alarm_low_light"] ?? 1;
$config["detect_sensor_failure"] = $config["detect_sensor_failure"] ?? 1;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Configuration</title>
    <link rel="stylesheet" href="../../Outils/style2.css">
</head>

<body>

<?php include("../../Outils/navbar.php"); ?>

<main class="container">
    <div class="glass-box config-box">

        <h1>Configuration</h1>

        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success">
                ✔ Configuration enregistrée
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-error">
                <?php if($_GET['error'] == 'attempts'): ?>
                    ❌ Le nombre de tentatives doit être entre 1 et 10
                <?php elseif($_GET['error'] == 'length'): ?>
                    ❌ La longueur du mot de passe doit être entre 4 et 30
                <?php elseif($_GET['error'] == 'camera'): ?>
                    ❌ Configuration des règles de capture invalide
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="save_config.php">

            <div class="config-grid">

                <div class="config-section">
                    <h2>Sécurité</h2>

                    <label>Nombre de tentatives de connexion :</label>
                    <input type="number"
                           name="max_attempts"
                           min="1"
                           max="10"
                           value="<?php echo htmlspecialchars($config['max_login_attempts']); ?>">

                    <label>Longueur minimale du mot de passe :</label>
                    <input type="number"
                           name="min_length"
                           min="4"
                           max="30"
                           value="<?php echo htmlspecialchars($config['password_min_length']); ?>">

                    <label class="switch-row">
                        <span>Majuscule obligatoire</span>
                        <input type="checkbox"
                               name="require_uppercase"
                               value="1"
                               <?php if($config['require_uppercase'] == 1) echo "checked"; ?>>
                    </label>

                    <label class="switch-row">
                        <span>Minuscule obligatoire</span>
                        <input type="checkbox"
                               name="require_lowercase"
                               value="1"
                               <?php if($config['require_lowercase'] == 1) echo "checked"; ?>>
                    </label>

                    <label class="switch-row">
                        <span>Chiffre obligatoire</span>
                        <input type="checkbox"
                               name="require_number"
                               value="1"
                               <?php if($config['require_number'] == 1) echo "checked"; ?>>
                    </label>

                    <label class="switch-row">
                        <span>Caractère spécial obligatoire</span>
                        <input type="checkbox"
                               name="require_special"
                               value="1"
                               <?php if($config['require_special'] == 1) echo "checked"; ?>>
                    </label>
                </div>

                <div class="config-section">
                    <h2>Capteurs et règles de capture</h2>

                    <label>Seuil de luminosité (lux) :</label>
                    <input type="number"
                        name="luminosity_threshold"
                        min="0"
                        max="1000"
                        value="<?php echo htmlspecialchars($config['luminosity_threshold']); ?>">

                    <label>Capture automatique si aucune photo depuis (heures) :</label>
                    <input type="number"
                        name="auto_capture_hours"
                        min="1"
                        max="168"
                        value="<?php echo htmlspecialchars($config['auto_capture_hours']); ?>">

                    <label>Espace disque minimum (Go) :</label>
                    <input type="number"
                        name="minimum_free_disk_gb"
                        min="1"
                        max="500"
                        value="<?php echo htmlspecialchars($config['minimum_free_disk_gb']); ?>">

                    <label class="switch-row">
                        <span>Vérifier l’espace disque avant capture</span>
                        <input type="checkbox"
                            name="check_disk_space"
                            value="1"
                            <?php if($config['check_disk_space'] == 1) echo "checked"; ?>>
                    </label>

                    <label class="switch-row">
                        <span>Bloquer la capture si espace insuffisant</span>
                        <input type="checkbox"
                            name="block_if_disk_insufficient"
                            value="1"
                            <?php if($config['block_if_disk_insufficient'] == 1) echo "checked"; ?>>
                    </label>

                    <label class="switch-row">
                        <span>Déclencher une alarme si luminosité basse</span>
                        <input type="checkbox"
                            name="trigger_alarm_low_light"
                            value="1"
                            <?php if($config['trigger_alarm_low_light'] == 1) echo "checked"; ?>>
                    </label>

                    <label class="switch-row">
                        <span>Détecter une panne capteur</span>
                        <input type="checkbox"
                            name="detect_sensor_failure"
                            value="1"
                            <?php if($config['detect_sensor_failure'] == 1) echo "checked"; ?>>
                    </label>

                </div>

            </div>

            <button type="submit">Enregistrer</button>

        </form>

    </div>
</main>

</body>
</html>
