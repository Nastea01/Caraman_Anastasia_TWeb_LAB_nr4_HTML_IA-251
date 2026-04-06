document.addEventListener("DOMContentLoaded", function () {
    const registerForm = document.getElementById("registerForm");
    const loginForm = document.getElementById("loginForm");

    if (registerForm) {
        registerForm.addEventListener("submit", function (e) {
            const email = document.getElementById("email").value.trim();
            const phone = document.getElementById("phone").value.trim();
            const password = document.getElementById("password").value;
            const confirmPassword = document.getElementById("confirm_password").value;

            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            const phoneRegex = /^(\+373|0)[0-9]{8}$/;

            let errors = [];

            if (!emailRegex.test(email)) {
                errors.push("Email invalid.");
            }

            if (!phoneRegex.test(phone)) {
                errors.push("Număr de telefon invalid.");
            }

            if (password.length < 6) {
                errors.push("Parola trebuie să aibă minimum 6 caractere.");
            }

            if (password !== confirmPassword) {
                errors.push("Parolele nu coincid.");
            }

            if (errors.length > 0) {
                e.preventDefault();
                alert(errors.join("\n"));
            }
        });
    }

    if (loginForm) {
        loginForm.addEventListener("submit", function (e) {
            const email = document.getElementById("login_email").value.trim();
            const password = document.getElementById("login_password").value;

            if (email === "" || password === "") {
                e.preventDefault();
                alert("Completează emailul și parola.");
            }
        });
    }
});