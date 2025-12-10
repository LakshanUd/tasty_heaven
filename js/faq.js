// JavaScript for FAQ Toggle Functionality

document.addEventListener('DOMContentLoaded', () => {
    const faqItems = document.querySelectorAll('.faq-item');

    faqItems.forEach(item => {
        const question = item.querySelector('.question');

        question.addEventListener('click', () => {
            item.classList.toggle('active');
        });
    });
});
