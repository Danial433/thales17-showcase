// =====================
// PASSWORD BUBBLE
// =====================
function initPasswordBubble() {
    const password = document.getElementById("password");
    const bubble = document.getElementById("password-bubble");

    if (!password || !bubble) return;

    function positionBubble() {
        bubble.classList.remove("left");

        const rect = bubble.getBoundingClientRect();
        const screenWidth = window.innerWidth;

        if (rect.right > screenWidth) {
            bubble.classList.add("left");
        }
    }

    password.addEventListener("focus", function () {
        bubble.classList.remove("hidden");
        positionBubble();

        setTimeout(function () {
            bubble.classList.add("show");
        }, 10);
    });

    password.addEventListener("blur", function () {
        bubble.classList.remove("show");

        setTimeout(function () {
            bubble.classList.add("hidden");
        }, 200);
    });
    password.addEventListener("input", function () {
        const value = password.value;
        const minLength = window.passwordConfig?.minLength || 8;

        const length = document.getElementById("length");
        const uppercase = document.getElementById("uppercase");
        const lowercase = document.getElementById("lowercase");
        const number = document.getElementById("number");
        const special = document.getElementById("special");

        if (length) {
            length.innerHTML =
                value.length >= minLength
                    ? "✅ " + minLength + " caractères minimum"
                    : "❌ " + minLength + " caractères minimum";
        }

        if (uppercase) {
            uppercase.innerHTML =
                /[A-Z]/.test(value) ? "✅ Une majuscule" : "❌ Une majuscule";
        }

        if (lowercase) {
            lowercase.innerHTML =
                /[a-z]/.test(value) ? "✅ Une minuscule" : "❌ Une minuscule";
        }

        if (number) {
            number.innerHTML =
                /[0-9]/.test(value) ? "✅ Un chiffre" : "❌ Un chiffre";
        }

        if (special) {
            special.innerHTML =
                /[^A-Za-z0-9]/.test(value)
                    ? "✅ Un caractère spécial"
                    : "❌ Un caractère spécial";
        }
    });

    window.addEventListener("resize", positionBubble);
}

function initPasswordFormValidation() {
    const password = document.getElementById("password");
    const form = document.querySelector("form");
    const confirmInput = document.querySelector('input[name="confirm_mdp"]');

    if (!password || !form || !confirmInput) return;

    form.addEventListener("submit", function (e) {
        const value = password.value;
        const confirm = confirmInput.value;

        const config = window.passwordConfig || {};

        const minLength = config.minLength || 8;
        const requireUppercase = config.requireUppercase ?? 1;
        const requireLowercase = config.requireLowercase ?? 1;
        const requireNumber = config.requireNumber ?? 1;
        const requireSpecial = config.requireSpecial ?? 1;

        if (value !== confirm) {
            e.preventDefault();
            alert("Les mots de passe ne correspondent pas !");
            return;
        }

        if (
            value.length < minLength ||
            (requireUppercase == 1 && !/[A-Z]/.test(value)) ||
            (requireLowercase == 1 && !/[a-z]/.test(value)) ||
            (requireNumber == 1 && !/[0-9]/.test(value)) ||
            (requireSpecial == 1 && !/[^A-Za-z0-9]/.test(value))
        ) {
            e.preventDefault();
            alert("Mot de passe invalide !");
        }
    });
}


// =====================
// IMAGE MODAL
// =====================
function initImageModal() {
    const modal = document.getElementById("imageModal");
    const fullImage = document.getElementById("fullImage");

    if (!modal || !fullImage) return;

    window.openModal = function(img) {
        modal.style.display = "flex";
        fullImage.src = img.src;
    };

    window.closeModal = function() {
        modal.style.display = "none";
    };

    modal.addEventListener("click", function(e) {
        if (e.target === modal) {
            closeModal();
        }
    });
}


// =====================
// IMAGE MODAL
// =====================
function initImageModal() {
    const modal = document.getElementById("imageModal");
    const fullImage = document.getElementById("fullImage");
    const closeBtn = document.querySelector(".close");

    if (!modal || !fullImage) return;

    window.openModal = function (img) {
        modal.style.display = "block";
        fullImage.src = img.src;
    };

    function closeModal() {
        modal.style.display = "none";
    }

    if (closeBtn) {
        closeBtn.addEventListener("click", closeModal);
    }

    modal.addEventListener("click", function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });
}

// =====================
// DRAG DELETE PHOTO
// =====================
function initDragDelete() {
    let selectedImage = "";

    const images = document.querySelectorAll(".photo-img");
    const bin = document.getElementById("bin");

    if (!bin || images.length === 0) return;

    images.forEach(function (img) {
        img.addEventListener("dragstart", function () {
            selectedImage = img.dataset.img;
        });
    });

    bin.addEventListener("dragover", function (e) {
        e.preventDefault();
        bin.classList.add("bin-hover");
    });

    bin.addEventListener("dragleave", function () {
        bin.classList.remove("bin-hover");
    });

    bin.addEventListener("drop", function (e) {
        e.preventDefault();
        bin.classList.remove("bin-hover");

        if (selectedImage !== "") {
            if (confirm("Supprimer cette photo ?")) {
                const date = window.galleryConfig?.date || "";

                window.location.href =
                    "delete_photo.php?img=" + encodeURIComponent(selectedImage) +
                    "&date=" + date;
            }
        }
    });
}

// =====================
// INIT
// =====================
document.addEventListener("DOMContentLoaded", function () {
    initPasswordBubble();
    initPasswordFormValidation();
    initImageModal();
    initDragDelete();
});


