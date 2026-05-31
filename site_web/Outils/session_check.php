<?php
// Session timeout check
// Must be included after session_start()

$timeout = 900; // 15 minutes

if (isset($_SESSION["last_activity"])) {
    if (time() - $_SESSION["last_activity"] > $timeout) {
        session_unset();
        session_destroy();

        header("Location: /SAE_Thales17/login.php?erreur=timeout");
        exit();
    }
}

$_SESSION["last_activity"] = time();
?>
