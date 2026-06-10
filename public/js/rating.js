document.addEventListener('DOMContentLoaded', () => {
    const ratingContainers = document.querySelectorAll('.star-rating');

    ratingContainers.forEach(container => {
        const stars = container.querySelectorAll('.star');
        let currentRating = 0; 

        stars.forEach(star => {
            star.addEventListener('mouseover', function() {
                const hoverValue = this.getAttribute('data-value');
                highlightStars(stars, hoverValue);
            });

            star.addEventListener('mouseout', function() {
                highlightStars(stars, currentRating);
            });

            star.addEventListener('click', function() {
                currentRating = this.getAttribute('data-value');
                highlightStars(stars, currentRating);
                
                console.log(`Produk dinilai: ${currentRating} Bintang`);
            });
        });
    });

    function highlightStars(stars, value) {
        stars.forEach(star => {
            if (star.getAttribute('data-value') <= value) {
                star.classList.add('active');
            } else {
                star.classList.remove('active');
            }
        });
    }
});