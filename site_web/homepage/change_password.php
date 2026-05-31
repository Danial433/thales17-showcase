<?php
session_start();
include("../Outils/session_check.php");
if (!isset($_SESSION["user"])) {
    header("Location: ../../login.php");
    exit();
}

include("../../database/connexion.php");

// Load password configuration for the password bubble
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
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Changer mot de passe</title>
    <link rel="stylesheet" href="../Outils/style2.css">
</head>

<body>

<?php include("../Outils/navbar.php"); ?>

<main class="container">
    <div class="glass-box small">

        <h1>Changer mot de passe</h1>

        <?php if(isset($_GET['success'])): ?>
            <div class="alert alert-success">
                ✔ Mot de passe modifié avec succès
            </div>
        <?php endif; ?>

        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-error">
                <?php if($_GET['error'] == 'confirm'): ?>
                    ❌ Les mots de passe ne correspondent pas
                <?php elseif($_GET['error'] == 'password'): ?>
                    ❌ Mot de passe invalide
                <?php elseif($_GET['error'] == 'old'): ?>
                    ❌ Ancien mot de passe incorrect
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <form action="change_password_process.php" method="POST">

            <input type="password"
                   name="old_mdp"
                   placeholder="Ancien mot de passe"
                   required>

            <div class="password-wrapper">
                <input type="password"
                       id="password"
                       name="new_mdp"
                       placeholder="Nouveau mot de passe"
                       required>

                <div id="password-bubble" class="hidden">
                    <p id="length">❌ <?php echo $minLength; ?> caractères minimum</p>

                    <?php if($requireUppercase == 1): ?>
                        <p id="uppercase">❌ Une majuscule</p>
                    <?php endif; ?>

                    <?php if($requireLowercase == 1): ?>
                        <p id="lowercase">❌ Une minuscule</p>
                    <?php endif; ?>

                    <?php if($requireNumber == 1): ?>
                        <p id="number">❌ Un chiffre</p>
                    <?php endif; ?>

                    <?php if($requireSpecial == 1): ?>
                        <p id="special">❌ Un caractère spécial</p>
                    <?php endif; ?>
                </div>
            </div>

            <input type="password"
                   name="confirm_mdp"
                   placeholder="Confirmer nouveau mot de passe"
                   required>

            <button type="submit">Modifier</button>

        </form>

    </div>
</main>

<script>
window.passwordConfig = {
    minLength: <?php echo (int)$minLength; ?>,
    requireUppercase: <?php echo (int)$requireUppercase; ?>,
    requireLowercase: <?php echo (int)$requireLowercase; ?>,
    requireNumber: <?php echo (int)$requireNumber; ?>,
    requireSpecial: <?php echo (int)$requireSpecial; ?>
};

</script>

</body>
</html>
