document.addEventListener('DOMContentLoaded', function () {
    const telInput = document.getElementById('contactNumber');

    telInput.addEventListener('input', function () {
        const value = telInput.value.trim();
        const isNumeric = /^\d+$/.test(value);
        const isValidLength = value.length === 10;

        if (isNumeric && isValidLength) {
                telInput.classList.remove('error');
                telInput.classList.add('valid');
        } else {
                telInput.classList.remove('valid');
                telInput.classList.add('error');
        }
    });
});
