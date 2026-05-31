<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>THALES17 - Prendre Photo</title>
    <link rel="stylesheet" href="site_web/Outils/style2.css">
</head>
<body>

    <header class="navbar">
        <div class="logo">THALES17</div>
        <nav class="nav-links">
            <a href="./login.php">Se Connecter</a>
        </nav>
    </header>

    <main class="container">
        <div class="camera-container">
            <h1 class="camera-title">Prendre Photo<br>Mode Invité</h1>
            <div class="camera-btn-wrapper">
                <button id="captureBtn" class="capture-btn" onclick="captureAndSave()">touchez-moi</button>
            </div>
	    <div id="statusMsg" class="alert" style="display:none;"></div>
	    <br>
            <img id="previewImg" style="display:none; max-width:500px; border-radius:10px;">
	    <br><r>
	    <a id="galleryLink" style="display:none;"
		class="return-link">
		Voir Galerie
	    </a>
        </div>
    </main>

    <script>
        async function captureAndSave() {
            const btn       = document.getElementById("captureBtn");
            const statusEl  = document.getElementById("statusMsg");
            const previewEl = document.getElementById("previewImg");
 
            // Reset
            statusEl.style.display  = "none";
            statusEl.className      = "alert";
            previewEl.style.display = "none";
 
            // Loading state
            btn.disabled  = true;
            btn.innerHTML = '<span class="spinner"></span>Capture en cours…';
 
            try {
                const response = await fetch("site_web/homepage/upload_process.php", {
                    method: "POST",
                    headers: { "X-Requested-With": "XMLHttpRequest" }
                });
 
                const data = await response.json();
 
                if (!response.ok || !data.ok) {
                    throw new Error(data.error || "Échec de la capture");
                }
 
                // Success
                statusEl.textContent = "✅ Photo enregistrée : " + data.filename;
                statusEl.classList.add("alert-success");
                statusEl.style.display = "block";
 
                // Preview
                previewEl.src           = "site_web/uploads/" + data.date + "/" + data.filename;
                previewEl.style.display = "block";
 
            } catch (err) {
                statusEl.textContent = "❌ Erreur : " + err.message;
                statusEl.classList.add("alert-error");
                statusEl.style.display = "block";
 
            } finally {
                btn.disabled  = false;
                btn.innerHTML = "📷 touchez-moi";
            }
        }
    </script>
</body>
</html>
