<?php
session_start();
include("../Outils/session_check.php");
if (!isset($_SESSION["user"]) ||
   ($_SESSION["role"] != "admin" && $_SESSION["role"] != "super_admin")) {
    header("Location: user-gallery.php");
    exit();
}

if (!isset($_GET["img"]) || !isset($_GET["date"])) {
    header("Location: user-gallery.php");
    exit();
}

$img = $_GET["img"];
$date = $_GET["date"];

$filename = basename($img); // current name
$nameWithoutExt = pathinfo($filename, PATHINFO_FILENAME);
$extension = pathinfo($filename, PATHINFO_EXTENSION);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Renommer Photo</title>
    <link rel="stylesheet" href="../Outils/style2.css">
</head>

<body>

<?php include("../Outils/navbar.php"); ?>

<main class="container">
    <div class="glass-box small">

        <h1>Renommer la photo</h1>

        <form action="rename_photo_process.php" method="POST">

            <input type="hidden" name="old_img" value="<?php echo htmlspecialchars($img); ?>">
            <input type="hidden" name="date" value="<?php echo htmlspecialchars($date); ?>">
            <input type="hidden" name="ext" value="<?php echo htmlspecialchars($extension); ?>">

            <input type="text" name="new_name"
                   value="<?php echo htmlspecialchars($nameWithoutExt); ?>"
                   required>

            <button type="submit">Renommer</button>

        </form>

    </div>
</main>

</body>
</html>