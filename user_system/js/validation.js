/* =================================
   REGISTRATION FORM VALIDATION
================================= */

const registerForm = document.querySelector(".register-form");

if (registerForm) {

    registerForm.addEventListener("submit", function (event) {

        // Retrieve form values
        const firstName = document.getElementById("first_name");
        const lastName = document.getElementById("last_name");
        const email = document.getElementById("email");
        const password = document.getElementById("password");
        const confirmPassword = document.getElementById("confirm_password");
        const age = document.getElementById("age");

        // Check full name
        if (
            firstName.value.trim() === "" ||
            lastName.value.trim() === ""
        ) {
            event.preventDefault();
            alert("Please enter your full name.");
            firstName.focus();
            return;
        }

        // Check email
        if (
            email.value.trim() === "" ||
            !email.checkValidity()
        ) {
            event.preventDefault();
            alert("Please enter a valid email address.");
            email.focus();
            return;
        }

        // Check password
        if (password.value === "") {
            event.preventDefault();
            alert("Please enter a password.");
            password.focus();
            return;
        }

        // Check password confirmation
        if (confirmPassword.value === "") {
            event.preventDefault();
            alert("Please confirm your password.");
            confirmPassword.focus();
            return;
        }

        if (password.value !== confirmPassword.value) {
            event.preventDefault();
            alert("Your passwords do not match.");
            confirmPassword.focus();
            return;
        }

        // Check gender
        const gender = document.querySelector(
            'input[name="gender"]:checked'
        );

        if (!gender) {
            event.preventDefault();
            alert("Please select your gender.");
            return;
        }

        // Check age
        if (
            age.value.trim() === "" ||
            !Number.isFinite(Number(age.value)) ||
            Number(age.value) <= 0
        ) {
            event.preventDefault();
            alert("Please enter a valid age.");
            age.focus();
            return;
        }

    });

}

/* =================================
   LOGIN FORM VALIDATION
================================= */

const loginForm = document.querySelector(".login-form");

if (loginForm) {

    loginForm.addEventListener("submit", function (event) {

        // Retrieve form values
        const email = document.getElementById("email");
        const password = document.getElementById("password");

        // Check email
        if (email.value.trim() === "") {

            event.preventDefault();

            alert("Please enter your email address.");

            email.focus();

            return;
        }

        // Check email format
        if (!email.checkValidity()) {

            event.preventDefault();

            alert("Please enter a valid email address.");

            email.focus();

            return;
        }

        // Check password
        if (password.value === "") {

            event.preventDefault();

            alert("Please enter your password.");

            password.focus();

            return;
        }

    });

}
