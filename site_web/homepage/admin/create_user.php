<?php
session_start();
include("../../Outils/session_check.php");
//Cek login
if (!isset($_SESSION["user"])) {
    header("Location: ../../../index.php");
    exit();
}


// Cek role 
if ($_SESSION["role"] != "admin" && $_SESSION["role"] != "super_admin") {
    header("Location: ../dashboard.php");
    exit();
}

include("../../../database/connexion.php");
$req = $pdo->query("SELECT id_util, nom_util, ROLE, is_blocked, must_set_password FROM users ORDER BY nom_util ASC");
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

        <?php if($_GET['success'] == '1'): ?>
            <div class="alert alert-success">
                ✔ Utilisateur créé avec succès
            </div>
        <?php elseif($_GET['success'] == 'reset'): ?>
            <div class="alert alert-success">
                ✔ Mot de passe réinitialisé
            </div>
        <?php endif; ?>

    <?php endif; ?>

    <?php if(isset($_GET['code'])): ?>
        <div class="alert alert-success">
            Code d’activation : <strong><?php echo htmlspecialchars($_GET['code']); ?></strong>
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
                <?php elseif($user['must_set_password'] == 1): ?>
                <td style="color: orange;">En attente activation</td>
                <?php else: ?>
                <td style="color: green;">Actif</td>
                <?php endif; ?>

                <!-- Actions -->
                    <td>
                        <?php if($user['ROLE'] != 'super_admin'): ?>
                            <a href="reset_password.php?id=<?php echo urlencode($user['id_util']); ?>"
                                class="action-link"
                                onclick="return confirm('Réinitialiser le mot de passe ?');">
                                Réinitialiser
                            </a>

                            |

                            <a href="delete_user.php?login=<?php echo urlencode($user['nom_util']); ?>"
                                class="action-link"
                                onclick="return confirm('Supprimer cet utilisateur ?');">
                                Supprimer
                            </a>

                            <?php if($user['is_blocked'] == 1): ?>
                            |
                            <a href="unblock_user.php?login=<?php echo urlencode($user['nom_util']); ?>"
                                 class="action-link">
                                Débloquer
                            </a>
                            <?php endif; ?>

                        <?php else: ?>
                            <span style="color: gray; font-size: 12px;">
                                (Aucune action disponible)
                            </span>
                        <?php endif; ?>
                </td>

            </tr>
        <?php endforeach; ?>
    </table>
    </div>
</main>

</body>
</html>