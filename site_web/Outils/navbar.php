<header class="navbar">
    <div class="logo">THALES17</div>

    <nav class="nav-links">

        <?php if(isset($_SESSION["user"])): ?>

            <!-- Logged users -->
            <a href="/SAE_Thales17/site_web/homepage/dashboard.php">Accueil</a>
            <a href="/SAE_Thales17/site_web/homepage/user-gallery.php">Galerie</a>

            <?php if($_SESSION["role"] == "admin" || $_SESSION["role"] == "super_admin"): ?>
                <a href="/SAE_Thales17/site_web/homepage/admin/create_user.php">Gestion des utilisateurs</a>
                <a href="/SAE_Thales17/site_web/homepage/admin/event-log.php">Journal des événements</a>
                <a href="/SAE_Thales17/site_web/homepage/admin/configurations.php">Configuration</a>
            <?php endif; ?>
            <a href="/SAE_Thales17/site_web/homepage/change_password.php">Changer mot de passe</a>
            <a href="/SAE_Thales17/site_web/homepage/logout.php">Se déconnecter</a>

        <?php else: ?>

            <!-- Guests -->
            <a href="/SAE_Thales17/login.php">Se connecter</a>
            <a href="/SAE_Thales17/site_web/Login/first_login.php">Première connexion</a>

        <?php endif; ?>

    </nav>
</header>

<script src="/SAE_Thales17/site_web/Outils/script.js"></script>