document.addEventListener('DOMContentLoaded', function() {
    const scrollButtons = document.querySelectorAll('.scroll-btn');

    scrollButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Ambil ID slider yang ditargetkan dari atribut data-target
            const targetId = this.getAttribute('data-target');
            const slider = document.getElementById(targetId);

            if (slider) {
                // Tentukan jarak scroll (misalnya, lebar 3 kartu)
                const scrollDistance = slider.offsetWidth / 3; 

                if (this.classList.contains('right')) {
                    // Geser ke Kanan
                    slider.scrollBy({
                        left: scrollDistance,
                        behavior: 'smooth'
                    });
                } else if (this.classList.contains('left')) {
                    // Geser ke Kiri
                    slider.scrollBy({
                        left: -scrollDistance,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });
});