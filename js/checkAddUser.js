document.addEventListener('DOMContentLoaded', function () {
    // Select form elements
    const emailInput = document.getElementById('email');
    const emailMessage = document.getElementById('emailMessage');

    const numberInput = document.getElementById('number');
    const numberMessage = document.getElementById('numberMessage');

    const passwordInput = document.getElementById('password');
    const passwordMessage = document.getElementById('passwordMessage');

    // Email Validation
    emailInput.addEventListener('input', function () {
        const emailValue = emailInput.value.trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (emailValue === "") {
            emailMessage.textContent = "";
            emailInput.classList.remove('error', 'valid');
        } else if (!emailRegex.test(emailValue)) {
            emailMessage.textContent = "Invalid email format.";
            emailMessage.style.color = "red";
            emailInput.classList.add('error');
            emailInput.classList.remove('valid');
        } else {
            emailMessage.textContent = "Valid email.";
            emailMessage.style.color = "green";
            emailInput.classList.add('valid');
            emailInput.classList.remove('error');
        }
    });

    // Contact Number Validation
    numberInput.addEventListener('input', function () {
        const numberValue = numberInput.value.trim();
        const numberRegex = /^\d{10}$/; // Assuming 10-digit numbers

        if (numberValue === "") {
            numberMessage.textContent = "";
            numberInput.classList.remove('error', 'valid');
        } else if (!numberRegex.test(numberValue)) {
            numberMessage.textContent = "Contact number must be exactly 10 digits.";
            numberMessage.style.color = "red";
            numberInput.classList.add('error');
            numberInput.classList.remove('valid');
        } else {
            numberMessage.textContent = "Valid contact number.";
            numberMessage.style.color = "green";
            numberInput.classList.add('valid');
            numberInput.classList.remove('error');
        }
    });

    // Password Strength Validation
    passwordInput.addEventListener('input', function () {
        const passwordValue = passwordInput.value;
        let strength = "Weak";
        let color = "red";

        // Password strength criteria
        const hasLetters = /[A-Za-z]/.test(passwordValue);
        const hasNumbers = /[0-9]/.test(passwordValue);
        const hasSpecialChars = /[!@#$%^&*(),.?":{}|<>]/.test(passwordValue);

        if (passwordValue.length >= 8 && hasLetters && hasNumbers && hasSpecialChars) {
            strength = "Strong";
            color = "green";
        } else if (passwordValue.length >= 6 && hasLetters && hasNumbers) {
            strength = "Perfect";
            color = "orange";
        }

        if (passwordValue === "") {
            passwordMessage.textContent = "";
            passwordInput.classList.remove('error', 'valid');
        } else if (strength === "Weak") {
            passwordMessage.textContent = "Weak password.";
            passwordMessage.style.color = "red";
            passwordInput.classList.add('error');
            passwordInput.classList.remove('valid');
        } else if (strength === "Perfect") {
            passwordMessage.textContent = "Perfect password.";
            passwordMessage.style.color = "orange";
            passwordInput.classList.remove('error');
            passwordInput.classList.add('valid');
        } else if (strength === "Strong") {
            passwordMessage.textContent = "Strong password.";
            passwordMessage.style.color = "green";
            passwordInput.classList.remove('error');
            passwordInput.classList.add('valid');
        }
    });
});
