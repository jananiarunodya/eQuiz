
/* ========================================
   E-QUIZ REGISTRATION INTERACTIONS
======================================== */

document.addEventListener("DOMContentLoaded", function () {

    const registerForm = document.getElementById("registerForm");

    if (!registerForm) return;

    const passwordInput = document.getElementById("regPassword");
    const confirmInput = document.getElementById("regConfirm");
    const messageBox = document.getElementById("registerMessage");

    const submitButton = registerForm.querySelector(
        'button[type="submit"]'
    );

    function showMessage(message, type) {
        messageBox.textContent = message;
        messageBox.className = "register-message " + type;
    }

    // Password confirmation validation
    confirmInput.addEventListener("input", function () {

        messageBox.textContent = "";
        confirmInput.setCustomValidity("");

        if (confirmInput.value.length > 0 &&
            passwordInput.value !== confirmInput.value) {

            confirmInput.setCustomValidity("Passwords do not match.");
        }
    });

    passwordInput.addEventListener("input", function () {

        confirmInput.setCustomValidity("");

        if (confirmInput.value.length > 0 &&
            passwordInput.value !== confirmInput.value) {

            confirmInput.setCustomValidity("Passwords do not match.");
        }
    });

    // Registration submission to PHP
    registerForm.addEventListener("submit", async function (event) {

        event.preventDefault();

        messageBox.textContent = "";

        if (!registerForm.checkValidity()) {
            registerForm.reportValidity();
            return;
        }

        if (passwordInput.value !== confirmInput.value) {
            confirmInput.setCustomValidity("Passwords do not match.");
            confirmInput.reportValidity();
            return;
        }

        confirmInput.setCustomValidity("");

        if (submitButton) {
            submitButton.disabled = true;
            submitButton.textContent = "Registering...";
        }

        try {

            const response = await fetch("backend/register.php", {
                method: "POST",
                body: new FormData(registerForm)
            });

            const result = await response.text();

            if (!response.ok) {
                throw new Error(result || "Registration failed.");
            }

            if (result.trim() === "Registration successful!") {

    showMessage(
        "Registration successful! Redirecting to login...",
        "success"
    );

    registerForm.reset();

    setTimeout(function () {
        window.location.href = "stuLogin.html";
    }, 1500);

} else {

                showMessage(result, "error");
            }

        } catch (error) {

            showMessage(
                "Registration error: " + error.message,
                "error"
            );

        } finally {

            if (submitButton) {
                submitButton.disabled = false;
                submitButton.textContent = "Register";
            }
        }
    });

});
