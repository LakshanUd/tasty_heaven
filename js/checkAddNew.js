document.addEventListener('DOMContentLoaded', function () {
    const titleInput = document.getElementById('fullname');
    const titleMessage = document.getElementById('titleMessage');

    // Define minimum and maximum lengths
    const minLength = 15;  // Minimum number of characters
    const maxLength = 50; // Maximum number of characters

    titleInput.addEventListener('input', function () {
        const value = titleInput.value.trim();
        const length = value.length;

        if (length === 0) {
            titleMessage.textContent = ''; // No message when empty
            titleInput.classList.remove('error', 'valid');
        } else if (length < minLength) {
            titleMessage.textContent = 'Too short';
            titleMessage.style.color = 'red';
            titleInput.classList.add('error');
            titleInput.classList.remove('valid');
        } else if (length <= maxLength) {
            titleMessage.textContent = 'Perfect';
            titleMessage.style.color = 'green';
            titleInput.classList.add('valid');
            titleInput.classList.remove('error');
        } else {
            titleMessage.textContent = 'Too long';
            titleMessage.style.color = 'red';
            titleInput.classList.add('error');
            titleInput.classList.remove('valid');
        }
    });
});
