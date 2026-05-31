<?php

//Cek login
if (!isset($_SESSION["user"])) {
    header("Location: ../../../index.php");
    exit();
}

// Cek role 
if ($_SESSION["role"] != "admin" && $_SESSION["role"] != "super_admin") {
    header("Location: ../index.php");
    exit();
}

include("../../../database/connexion.php");
$req = $pdo->query("SELECT nom_util, ROLE, is_blocked FROM users ORDER BY nom_util ASC");
$users = $req->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des utilisateurs</title>

    
    <link rel="stylesheet" href="../../Outils/style2.css">
</head>

<body>

<?php include("../../Outils/navbar.php"); ?>

<main class="container users-layout">
    <div class="glass-box small">

    <h1>Créer un nouvel utilisateur</h1>
    <?php if(isset($_GET['success'])): ?>
     <div class="alert alert-success">
         ✔ Utilisateur créé avec succès
    </div>
    <?php endif; ?>

    <?php if(isset($_GET['error'])): ?>
        <div class="alert alert-error">
            <?php if($_GET['error'] == 'confirm'): ?>
                ❌ Les mots de passe ne correspondent pas
            <?php elseif($_GET['error'] == 'password'): ?>
                ❌ Mot de passe invalide
            <?php elseif($_GET['error'] == 'exists'): ?>
                ❌ Utilisateur déjà existant
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <form action="create_user_process.php" method="POST">

        <!-- Username -->
        <input type="text" name="login" placeholder="Nom utilisateur" required>

        <!-- Password -->
        <div class="password-wrapper">
            <input type="password" id="password" name="mdp" placeholder="Mot de passe" required>

                <div id="password-bubble" class="hidden">
                    <p id="length">❌ 8 caractères minimum</p>
                    <p id="uppercase">❌ Une majuscule</p>
                    <p id="lowercase">❌ Une minuscule</p>
                    <p id="number">❌ Un chiffre</p>
                    <p id="special">❌ Un caractère spécial</p>
                </div>
        </div>

         <!-- Confirm Password -->
        <input type="password" name="confirm_mdp" placeholder="Confirmer mot de passe" required>

         <!-- Role -->
         <select name="role">
            <option value="operator">Opérateur</option>
            <option value="admin">Administrateur</option>
        </select>

             <!-- Button -->
        <button type="submit">Créer</button>


    </form>
    </div>

    <div class="glass-box">
    <h2 style="margin-top: 30px;">Liste des utilisateurs</h2>

    <table class="user-table">
        <tr>
            <th>Nom utilisateur</th>
            <th>Rôle</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>

        <?php foreach($users as $user): ?>
            <tr>    
             <!-- Username -->
                <td><?php echo htmlspecialchars($user['nom_util']); ?></td>

                <!-- Role -->
                <td><?php echo htmlspecialchars($user['ROLE']); ?></td>

                <!-- Status -->
                <?php if($user['is_blocked'] == 1): ?>
                    <td style="color: red;">Bloqué</td> 
                <?php else: ?>
                    <td style="color: green;">Actif</td>
                <?php endif; ?>

                <!-- Actions -->
                <td>
                    <!-- Delete -->
                    <a href="delete_user.php?login=<?php echo urlencode($user['nom_util']); ?>" class="action-link">
                        Supprimer
                    </a>

                    <!-- Unblock -->
                    <?php if($user['is_blocked'] == 1): ?>
                        |
                        <a href="unblock_user.php?login=<?php echo urlencode($user['nom_util']); ?>" class="action-link">
                            Débloquer
                        </a>
                    <?php endif; ?>
                </td>

            </tr>
        <?php endforeach; ?>
    </table>
    </div>
</main>

<!-- JS untuk validate password real time -->
<!-- l'aide D'IA pour le password bubble et validation -->
<script>
const password = document.getElementById("password");
const bubble = document.getElementById("password-bubble");

// AUTO POSITION (left/right)
function positionBubble() {
    bubble.classList.remove("left");

    const rect = bubble.getBoundingClientRect();
    const screenWidth = window.innerWidth;

    if (rect.right > screenWidth) {
        bubble.classList.add("left");
    }
}

// SHOW
password.addEventListener("focus", function() {
    bubble.classList.remove("hidden");
    positionBubble();

    setTimeout(() => {
        bubble.classList.add("show");
    }, 10);
});

// HIDE
password.addEventListener("blur", function() {
    bubble.classList.remove("show");

    setTimeout(() => {
        bubble.classList.add("hidden");
    }, 200);
});

// LIVE VALIDATION
password.addEventListener("input", function() {
    const value = password.value;

    document.getElementById("length").innerHTML =
        value.length >= 8 ? "✅ 8 caractères minimum" : "❌ 8 caractères minimum";

    document.getElementById("uppercase").innerHTML =
        /[A-Z]/.test(value) ? "✅ Une majuscule" : "❌ Une majuscule";

    document.getElementById("lowercase").innerHTML =
        /[a-z]/.test(value) ? "✅ Une minuscule" : "❌ Une minuscule";

    document.getElementById("number").innerHTML =
        /[0-9]/.test(value) ? "✅ Un chiffre" : "❌ Un chiffre";

    document.getElementById("special").innerHTML =
        /[^A-Za-z0-9]/.test(value) ? "✅ Un caractère spécial" : "❌ Un caractère spécial";
});

// FORM VALIDATION
document.querySelector("form").addEventListener("submit", function(e) {
    const value = password.value;
    const confirm = document.querySelector('input[name="confirm_mdp"]').value;

    if (value !== confirm) {
        e.preventDefault();
        alert("Les mots de passe ne correspondent pas !");
        return;
    }

    if (
        value.length < 8 ||
        !/[A-Z]/.test(value) ||
        !/[a-z]/.test(value) ||
        !/[0-9]/.test(value) ||
        !/[^A-Za-z0-9]/.test(value)
    ) {
        e.preventDefault();
        alert("Mot de passe invalide !");
    }
});

window.addEventListener("resize", positionBubble);
</script>

</body>
</html>