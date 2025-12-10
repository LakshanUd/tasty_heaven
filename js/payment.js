// JavaScript for Payment Form Validation and Formatting

document.addEventListener('DOMContentLoaded', () => {
    const cardNumberInput = document.getElementById('card-number');
    const expiryDateInput = document.getElementById('expiry-date');
    const cvvInput = document.getElementById('cvv');
    const paymentForm = document.getElementById('payment-form');

    // Format card number input (e.g., 4242 4242 4242 4242)
    cardNumberInput.addEventListener('input', (e) => {
        let value = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
        let formattedValue = '';
        for (let i = 0; i < value.length; i += 4) {
            formattedValue += value.substr(i, 4) + ' ';
        }
        e.target.value = formattedValue.trim();
    });

    // Format expiry date input (MM/YY)
    expiryDateInput.addEventListener('input', (e) => {
        let value = e.target.value.replace(/[^0-9]/g, '');
        if (value.length > 2) {
            value = value.substr(0, 2) + '/' + value.substr(2, 2);
        }
        e.target.value = value;
    });

    // Restrict CVV input to numbers only
    cvvInput.addEventListener('input', (e) => {
        e.target.value = e.target.value.replace(/[^0-9]/g, '');
    });

    // Form submission handler
    paymentForm.addEventListener('submit', (e) => {
        // Perform client-side validation if needed
        // For example, check if the card number is valid using Luhn algorithm
        // Since actual payment processing is not implemented, we'll allow the form to submit
    });
});
