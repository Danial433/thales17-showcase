<?php
session_start();
include("../Outils/session_check.php");
$date = $_GET["date"] ?? "";
$dir = "../uploads/" . $date . "/";

$images = glob($dir . "*.{jpg,jpeg,png,JPG,JPEG,PNG}", GLOB_BRACE);
$imageCount = count($images);
$displayMode = ($imageCount > 9) ? "list" : "grid";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Galerie Photos</title>
    <link rel="stylesheet" href="../Outils/style2.css">
</head>

<body>

<?php include("../Outils/navbar.php"); ?>

<!-- MAIN -->
<div class="gallery-report-container">
    <div class="gallery-report-content">

        <h1>Galerie du <?php echo date("d/m/Y", strtotime($date)); ?></h1>
        <a href="user-gallery.php" class="back-gallery-btn">
            ← Retour à la galerie
        </a>

        <div class="<?php echo ($displayMode == 'list') ? 'photo-list' : 'gallery-grid'; ?>">

            <?php if(empty($images)): ?>

                <p class="empty-message">📂 Aucune photo disponible</p>

            <?php else: ?>

                <?php 
                $i = 1;
                foreach ($images as $img): 
                ?>

                    <div class="<?php echo ($displayMode == 'list') ? 'photo-row' : 'photo-item'; ?>">

                        <?php if($displayMode == "list"): ?>
                            <span class="photo-icon">📷</span>
                        <?php endif; ?>
                        
                        <p class="photo-title">PHOTO #<?php echo $i++; ?></p>

                        <img src="<?php echo $img; ?>"
                             class="photo-img"
                             draggable="true"
                             data-img="<?php echo htmlspecialchars($img); ?>"
                             onclick="openModal(this)">

                        <span class="folder-date">
                            <?php echo date("d/m/Y", strtotime($date)); ?>
                        </span>

                        <!-- ACTIONS -->
                        <div class="photo-actions">

                            <?php if(isset($_SESSION["role"]) && ($_SESSION["role"] == "admin" || $_SESSION["role"] == "super_admin")): ?>

                                <!-- RENAME -->
                                <a href="rename_photo.php?img=<?php echo urlencode($img); ?>&date=<?php echo urlencode($date); ?>"
                                   class="photo-action-btn"
                                   title="Renommer">

                                    <svg viewBox="0 0 24 24">
                                        <path d="M4 20h4l10-10-4-4L4 16v4zM14 6l4 4" />
                                    </svg>

                                </a>

                            <?php endif; ?>

                            <!-- DOWNLOAD -->
                            <a href="<?php echo $img; ?>" download
                               class="photo-action-btn"
                               title="Télécharger">

                                <svg viewBox="0 0 24 24">
                                    <path d="M12 3v12M12 15l4-4M12 15l-4-4M5 21h14" />
                                </svg>

                            </a>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

    </div>
</div>

<!-- BIN (admin only) -->
<?php if(isset($_SESSION["role"]) && ($_SESSION["role"] == "admin" || $_SESSION["role"] == "super_admin")): ?>
    <div id="bin">🗑️</div>
<?php endif; ?>

<!-- MODAL -->
<div id="imageModal" class="modal">
    <span class="close">&times;</span>
    <img class="modal-content" id="fullImage">
</div>

<script>
window.galleryConfig = {
    date: "<?php echo urlencode($date); ?>"
};
</script>
</body>
</html>