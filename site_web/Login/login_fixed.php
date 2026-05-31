<?php
session_start();
include("../../database/connexion.php");

if(isset($_POST['login']) && isset($_POST['mdp'])) {

    $login = $_POST['login'];
    $mdp = $_POST['mdp'];

    $req = $pdo->prepare("SELECT * FROM users WHERE nom_util = :login");
    $req->execute(['login' => $login]);
    $result = $req->fetch();

    if($result) {

        // 1. If account is already blocked
        if($result["is_blocked"] == 1) {

            $pdo->prepare("
                INSERT INTO logs (user, action)
                VALUES (:user, :action)
            ")->execute([
                'user' => $login,
                'action' => "Tentative de connexion sur compte déjà bloqué : $login"
            ]);

            header("Location: ../../index.php?erreur=blocked");
            exit();
        }
        // User must create password first
        if($result["must_set_password"] == 1) {

            header("Location: first_login.php?login=" . urlencode($login));
            exit();
        }

        // 2. If password is correct
        if(password_verify($mdp, $result["motdp"])) {

            $pdo->prepare("
                UPDATE users 
                SET failed_attempts = 0 
                WHERE nom_util = :login
            ")->execute(['login' => $login]);

            $_SESSION["user"] = $login;
            $_SESSION["role"] = $result["ROLE"];

            $pdo->prepare("
                INSERT INTO logs (user, action)
                VALUES (:user, :action)
            ")->execute([
                'user' => $login,
                'action' => "Connexion réussie : $login"
            ]);

            header("Location: ../homepage/dashboard.php");
            exit();

        } else {

            // 3. If password is wrong
            $newAttempts = $result["failed_attempts"] + 1;

            $pdo->prepare("
                UPDATE users 
                SET failed_attempts = :attempts 
                WHERE nom_util = :login
            ")->execute([
                'attempts' => $newAttempts,
                'login' => $login
            ]);

            $configReq = $pdo->prepare("
                SELECT config_value
                FROM config
                WHERE config_key = 'max_login_attempts'
                ");
            $configReq->execute();
            $maxAttempts = $configReq->fetchColumn();

            if (!$maxAttempts) {
                $maxAttempts = 3;
            }

            // 4. If this wrong attempt blocks the account
            if($newAttempts >= $maxAttempts) {

                $pdo->prepare("
                    UPDATE users 
                    SET is_blocked = 1 
                    WHERE nom_util = :login
                ")->execute(['login' => $login]);

                $pdo->prepare("
                    INSERT INTO logs (user, action)
                    VALUES (:user, :action)
                ")->execute([
                    'user' => $login,
                    'action' => "Compte bloqué après $maxAttempts tentatives : $login"
                ]);

                header("Location: ../../login.php?erreur=blocked");
                exit();

            } else {

                $pdo->prepare("
                    INSERT INTO logs (user, action)
                    VALUES (:user, :action)
                ")->execute([
                    'user' => $login,
                    'action' => "Mot de passe incorrect : $login"
                ]);

                header("Location: ../../login.php?erreur=wrong_password");
                exit();
            }
        }

    } else {

        // 5. User does not exist
        $pdo->prepare("
            INSERT INTO logs (user, action)
            VALUES (:user, :action)
        ")->execute([
            'user' => $login,
            'action' => "Utilisateur introuvable : $login"
        ]);

        header("Location: ../../login.php?erreur=user_not_found");
        exit();
    }
}
?>