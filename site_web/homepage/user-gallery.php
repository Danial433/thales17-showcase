<?php
session_start();
include("../Outils/session_check.php");
?>
    <meta charset="UTF-8">
    <title>THALES17 - Galerie</title>
    <link rel="stylesheet" href="../Outils/style2.css">
</head>
<body>
    <?php 
    include("../Outils/navbar.php");  
    ?>

    <main class="gallery-report-container">
        <div class="gallery-report-content">
            <h1 id="galleryTitle">Galerie</h1>
        <div class="gallery-grid">
        <?php
        $baseDir = "../uploads/";
        $folders = array_filter(glob($baseDir . "*"), 'is_dir');

        // newest first
        rsort($folders);

        foreach ($folders as $folder):
            $folderName = basename($folder);
        ?>
            <a href="view-image.php?date=<?php echo $folderName; ?>" class="folder-item">
        
            <!-- Folder icon -->
                <img src="../Outils/image/folder.png" class="folder-icon">

                <!-- Date -->
                <span class="folder-date">
                    <?php echo date("d/m/Y", strtotime($folderName)); ?>
                </span>
            </a>
        <?php endforeach; ?>
        </div>
        </div>
    </main>
</body>
</html>