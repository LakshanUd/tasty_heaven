// JavaScript for Image Slider
document.addEventListener('DOMContentLoaded', () => {
    const images = [
        'images/image1.jpg',
        'images/image2.jpg',
        'images/image3.jpg'
    ];

    let currentIndex = 0;
    const sliderImage = document.getElementById('slider-image');
    const prevButton = document.querySelector('.prev');
    const nextButton = document.querySelector('.next');

    // Function to update the image source
    function updateImage(index) {
        sliderImage.src = images[index];
    }

    // Event listeners for buttons
    prevButton.addEventListener('click', () => {
        currentIndex = (currentIndex === 0) ? images.length - 1 : currentIndex - 1;
        updateImage(currentIndex);
    });

    nextButton.addEventListener('click', () => {
        currentIndex = (currentIndex === images.length - 1) ? 0 : currentIndex + 1;
        updateImage(currentIndex);
    });
});
