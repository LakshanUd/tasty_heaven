document.addEventListener('DOMContentLoaded', () => {

    const name = document.getElementById('fullname');
    const uname = document.getElementById('username');
    const email = document.getElementById('email');
    const number = document.getElementById('contact');
    const fPassword = document.getElementById('password');
    const lPassword = document.getElementById('repeat_password');
    const passwordMessage = document.getElementById('password-message');
    const submitButton = document.getElementById('register-btn');

    function checkFormValidity() {
        if (
            name.value.trim() === '' ||
            uname.value.trim() === '' ||
            email.value.trim() === '' ||
            number.value.trim() === '' ||
            fPassword.value.trim() === '' ||
            lPassword.value.trim() === '' ||
            number.value.length !== 10 ||
            fPassword.value !== lPassword.value
        ) {
            submitButton.disabled = true;
        } else {
            submitButton.disabled = false;
        }
    }

    // Add event listeners to input fields
    [name, uname, email, number, fPassword, lPassword].forEach(field => {
        field.addEventListener('input', checkFormValidity);
    });

    // Initial check on page load
    checkFormValidity();


    // Function to check if passwords match
    function checkPasswords() {
        if (fPassword.value !== lPassword.value) {
            passwordMessage.textContent = 'Passwords do not match!';
        } else {
            passwordMessage.textContent = '';
        }
    }
    // Add input event listeners to password fields
    fPassword.addEventListener('input', checkPasswords);
    lPassword.addEventListener('input', checkPasswords);
});
