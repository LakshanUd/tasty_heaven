document.addEventListener('DOMContentLoaded', () => {
    const detailButtons = document.querySelectorAll('.details-btn');

    detailButtons.forEach(button => {
        button.addEventListener('click', () => {
            const plan = button.closest('.plan');
            const details = plan.querySelector('.plan-details');
            if (details.style.display === 'none' || details.style.display === '') {
                details.style.display = 'block';
                button.textContent = 'Hide Details';
            } else {
                details.style.display = 'none';
                button.textContent = 'Details';
            }
        });
    });
});
