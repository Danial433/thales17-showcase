<?php
session_start();
include("../../Outils/session_check.php");
include("../../../database/connexion.php");

// Protect page: only admin / super_admin
if (
    !isset($_SESSION["user"]) ||
    ($_SESSION["role"] != "admin" && $_SESSION["role"] != "super_admin")
) {
    header("Location: ../dashboard.php");
    exit();
}

// Get all existing users from logs
$usersReq = $pdo->query("
    SELECT DISTINCT user 
    FROM logs 
    WHERE user IS NOT NULL AND user != '' 
    ORDER BY user ASC
");

$users = $usersReq->fetchAll(PDO::FETCH_COLUMN);

// Action filters must match real log text
$actions = [
    "Connexion réussie",
    "Mot de passe incorrect",
    "Compte bloqué",
    "Prise de photo",
    "Photo supprimée",
    "Création utilisateur",
    "Utilisateur supprimé",
    "Réinitialisation du mot de passe",
    "Première connexion",
    "Changement de mot de passe"
];

// Build SQL filter
$sql = "SELECT * FROM logs WHERE 1=1";
$params = [];

if (!empty($_GET["user"])) {
    $sql .= " AND user = :user";
    $params["user"] = $_GET["user"];
}

if (!empty($_GET["action"])) {
    $sql .= " AND action LIKE :action";
    $params["action"] = "%" . $_GET["action"] . "%";
}

if (!empty($_GET["date"])) {
    $sql .= " AND DATE(date_event) = :date";
    $params["date"] = $_GET["date"];
}

$sql .= " ORDER BY date_event DESC";

$req = $pdo->prepare($sql);
$req->execute($params);
$logs = $req->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Journal des événements</title>
    <link rel="stylesheet" href="../../Outils/style2.css">
</head>

<body>

<?php include("../../Outils/navbar.php"); ?>

<main class="container">
    <div class="glass-box">

        <h1>Journal des événements</h1>

        <form method="GET" class="log-filter-form">

            <select name="user">
                <option value="">Tous les utilisateurs</option>

                <?php foreach ($users as $userOption): ?>
                    <option value="<?php echo htmlspecialchars($userOption); ?>"
                        <?php echo (isset($_GET['user']) && $_GET['user'] === $userOption) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($userOption); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="action">
                <option value="">Toutes les actions</option>

                <?php foreach ($actions as $actionOption): ?>
                    <option value="<?php echo htmlspecialchars($actionOption); ?>"
                        <?php echo (isset($_GET['action']) && $_GET['action'] === $actionOption) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($actionOption); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <input type="date"
                   name="date"
                   value="<?php echo isset($_GET['date']) ? htmlspecialchars($_GET['date']) : ''; ?>">

            <button type="submit">Filtrer</button>

            <a href="event-log.php" class="text-link">Réinitialiser</a>

        </form>

        <div class="table-container">
            <table class="user-table">
                <tr>
                    <th>Date</th>
                    <th>Utilisateur</th>
                    <th>Action</th>
                </tr>

                <?php if(empty($logs)): ?>

                    <tr>
                        <td colspan="3" style="text-align:center;">
                            Aucun événement trouvé
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach($logs as $log): ?>
                        <tr>
                            <td>
                                <?php echo date("d/m/Y H:i", strtotime($log['date_event'])); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($log['user']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($log['action']); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                <?php endif; ?>

            </table>
        </div>

    </div>
</main>

</body>
</html>