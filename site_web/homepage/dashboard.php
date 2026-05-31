<?php
session_start();
include("../Outils/session_check.php");
if(!isset($_SESSION["user"])) {
    header("Location: ../../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>THALES17 - Accueil</title>
    <link rel="stylesheet" href="../Outils/style2.css">
</head>

<body>

<?php include("../Outils/navbar.php"); ?>

<main class="container">
    <div class="camera-container">

        <h1 class="camera-title">Prendre Photo</h1>

        <p>
            Connecté en tant que :
            <strong><?php echo htmlspecialchars($_SESSION['user']); ?></strong>
        </p>

        <div class="camera-btn-wrapper">
            <button id="captureBtn" class="capture-btn" onclick="capturePhoto()">
                📷 Prendre la photo
            </button>
        </div>

        <div id="statusMsg" class="alert" style="display:none; margin-top:20px;"></div>

        <br>

        <img id="previewImg"
             style="display:none; max-width:500px; width:100%; border-radius:10px; margin-top:15px;">

        <br>

        <a id="galleryLink"
           style="display:none;"
           class="return-link">
           Voir la galerie
        </a>

    </div>
</main>

<script>
async function capturePhoto() {
    const btn = document.getElementById("captureBtn");
    const statusEl = document.getElementById("statusMsg");
    const previewEl = document.getElementById("previewImg");
    const linkEl = document.getElementById("galleryLink");

    // Reset state
    statusEl.style.display = "none";
    statusEl.className = "alert";
    previewEl.style.display = "none";
    linkEl.style.display = "none";

    // Loading state
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner"></span>Capture en cours…';

    try {
        const response = await fetch("upload_process.php", {
            method: "POST",
            headers: {
                "X-Requested-With": "XMLHttpRequest"
            }
        });

        const data = await response.json();

        if (!response.ok || !data.ok) {
            throw new Error(data.error || "Échec de la capture");
        }

        // Success message
        statusEl.textContent = "✅ Photo enregistrée : " + data.filename;
        statusEl.classList.add("alert-success");
        statusEl.style.display = "block";

        // Preview image
        previewEl.src = "../uploads/" + data.date + "/" + data.filename;
        previewEl.style.display = "block";

        // Gallery link
        linkEl.href = "view-image.php?date=" + encodeURIComponent(data.date);
        linkEl.style.display = "inline-block";

    } catch (err) {
        statusEl.textContent = "❌ Erreur : " + err.message;
        statusEl.classList.add("alert-error");
        statusEl.style.display = "block";

    } finally {
        btn.disabled = false;
        btn.innerHTML = "📷 Prendre la photo";
    }
}
</script>

</body>
</html>