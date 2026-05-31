<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>THALES17 - Prendre Photo</title>
    <link rel="stylesheet" href="../Outils/style2.css">
</head>
<body>
    <?php 
    include("../Outils/navbar.php");  
    ?>

    <main class="container">
        <div class="camera-container">
            <h1 class="camera-title">Prendre Photo<br>Sans connecter</h1>
            
            <div class="camera-btn-wrapper">
                
                <button id="captureBtn"  class="capture-btn" onclick="takePhoto()">touchez-moi</button>
            </div>
	    <div id="statusMsg" class="alert" style="display:none;"></div>
	    <br>
	      <img id="previewImg" 
			style="display:none; max-width:500px; border-radius:10px;">
            <br>
	    <br><br>
	    <a id="galleryLink"
		style="display:none;"
		class="return-link">
		Voir Galerie
	   </a>
            <a href="index.php" class="return-link">Retour</a>
        </div>
    </main>

    <script src="script.js"></script>
    <script>
        updateNav(); 

        async function takePhoto() {
            const btn       = document.getElementById("captureBtn");
            const statusEl  = document.getElementById("statusMsg");
            const previewEl = document.getElementById("previewImg");
            const linkEl    = document.getElementById("galleryLink");
 
            // Reset state
            statusEl.style.display = "none";
            statusEl.className     = "alert";
            previewEl.style.display = "none";
            linkEl.style.display    = "none";
 
            // Loading state
            btn.disabled  = true;
            btn.innerHTML = '<span class="spinner"></span>Capture en cours…';
 
            try {
                const response = await fetch("upload_process.php", {
                    method: "POST",
                    headers: { "X-Requested-With": "XMLHttpRequest" }
                });
 
                const data = await response.json();
 
                if (!response.ok || !data.ok) {
                    throw new Error(data.error || "Échec de la capture");
                }
 
                // Success — .alert-success matches style2.css
                statusEl.textContent = "✅ Photo enregistrée : " + data.filename;
                statusEl.classList.add("alert-success");
                statusEl.style.display = "block";
 
                // Show preview
                previewEl.src          = "../uploads/" + data.date + "/" + data.filename;
                previewEl.style.display = "block";
 
                // Show gallery link
                linkEl.href          = "view-image.php?date=" + encodeURIComponent(data.date);
                linkEl.style.display = "inline-block";
 
            } catch (err) {
                // Error — .alert-error matches style2.css
                statusEl.textContent = "❌ Erreur : " + err.message;
                statusEl.classList.add("alert-error");
                statusEl.style.display = "block";
 
            } finally {
                btn.disabled  = false;
                btn.innerHTML = "📷 Prendre la photo";
            }
        }
    </script>
</body>
</html>
