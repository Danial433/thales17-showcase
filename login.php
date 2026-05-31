<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>THALES17 - Se Connecter</title>
    <link rel="stylesheet" href="./site_web/style.css">
</head>
<body>

    <!-- Header -->
    <header class="navbar">
        <div class="logo">THALES17</div>
        <nav class="nav-links">
            <a href="./index.php">Prendre photo</a>
        </nav>
    </header>

    <!-- Main content -->
    <main class="container">
        <div class="login-box">
            <h1>Se Connecter</h1>

            <?php if(isset($_GET['success']) && $_GET['success'] == 'activated'): ?>
                <p style="color:green;">✔ Compte activé, vous pouvez vous connecter</p>
            <?php endif; ?>
            <?php
                if(isset($_GET["erreur"])) {
                    if($_GET["erreur"] == "wrong_password") {
                        echo "<p style='color:red;'>Nom d'utilisateur ou mot de passe incorrecte.</p>";
                    }
                    elseif($_GET["erreur"] == "user_not_found") {
                        echo "<p style='color:red;'>Utilisateur introuvable</p>";
                    }
                    elseif($_GET["erreur"] == "blocked") {
                    echo "<p style='color:red;'>Compte bloqué après plusieurs tentatives</p>";
                    }
                }
            ?>

            <form action="./site_web/Login/login_fixed.php" method="POST">
                <input type ="text" name="login" placeholder="Nom d'utilisateur" required>
                <input type="password" name="mdp" placeholder="Mot de passe" required>

                <button type="submit"> Se Connecter</button>
                <a href="./site_web/Login/first_login.php" class="text-link">
                    Première connexion?
                </a>

            </form>

        
        </div>
    </main>

</body>
</html>
