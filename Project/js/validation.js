
// Status Messages

let urlParameters = new URLSearchParams(window.location.search);
let status = urlParameters.get("status");

if (status == "success") {

    if (window.location.pathname.includes("login.html")) {
        alert("Login successful! Your credentials are correct.");
    } else {
        alert("Account created successfully! You can now login.");
    }

}
else if (status == "exists") {
    alert("Account already exists! Please use another email.");
}
else if (status == "invalid") {
    alert("Incorrect email or password. Please check your details.");
}
else if (status == "error") {
    alert("Something went wrong. Please try again.");
}
else if (status == "empty") {
    alert("Please fill in all fields.");
}
else if (status == "email") {
    alert("Please enter a valid email address.");
}

if (status != null) {
    window.history.replaceState({}, document.title, window.location.pathname);
}


// Registration Form Validation

let registerForm = document.getElementById("registerForm");

if (registerForm != null) {

    let name = document.getElementById("name");
    let email = document.getElementById("email");
    let phone = document.getElementById("phone");
    let password = document.getElementById("password");
    let confirmPassword = document.getElementById("confirm-password");

    function validateName() {
        if (name.value.trim().length < 3) {
            name.setCustomValidity("Name must contain at least 3 characters.");
        } else {
            name.setCustomValidity("");
        }
    }

    function validateEmail() {
        let emailValue = email.value.trim();

        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailValue)) {
            email.setCustomValidity("Enter a valid email address.");
        }
        else if (/@(gmial\.com|gmai\.com|yaho\.com|outlok\.com)$/i.test(emailValue)) {
            email.setCustomValidity("Check your email domain spelling.");
        }
        else {
            email.setCustomValidity("");
        }
    }

    function validatePhone() {
        if (!/^[0-9+\-\s()]{7,20}$/.test(phone.value.trim())) {
            phone.setCustomValidity("Enter a valid phone number.");
        } else {
            phone.setCustomValidity("");
        }
    }

    function validatePassword() {
        if (password.value.length < 8) {
            password.setCustomValidity("Password must contain at least 8 characters.");
        } else {
            password.setCustomValidity("");
        }

        validateConfirmPassword();
    }

    function validateConfirmPassword() {
        if (confirmPassword.value !== password.value) {
            confirmPassword.setCustomValidity("Passwords do not match.");
        } else {
            confirmPassword.setCustomValidity("");
        }
    }

    name.addEventListener("input", validateName);
    email.addEventListener("input", validateEmail);
    phone.addEventListener("input", validatePhone);
    password.addEventListener("input", validatePassword);
    confirmPassword.addEventListener("input", validateConfirmPassword);

    registerForm.addEventListener("submit", function(event) {

        validateName();
        validateEmail();
        validatePhone();
        validatePassword();
        validateConfirmPassword();

        if (!registerForm.checkValidity()) {
            event.preventDefault();
            registerForm.reportValidity();
        }

    });
}


// Login Form Validation

let loginForm = document.getElementById("loginForm");

if (loginForm != null) {

    let email = document.getElementById("email");
    let password = document.getElementById("password");

    loginForm.addEventListener("submit", function(event) {

        if (email.value.trim() == "") {
            event.preventDefault();
            alert("Please enter your email address.");
        }
        else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {
            event.preventDefault();
            alert("Please enter a valid email address.");
        }
        else if (password.value == "") {
            event.preventDefault();
            alert("Please enter your password.");
        }

        else if (status == "logout") {
    alert("You have successfully logged out.");
}
    });
}
