jQuery(window).on('elementor/frontend/init', function () {
    
    elementorFrontend.hooks.addAction('frontend/element_ready/meu_acordeon.default', function ($scope, $) {
        
        const slider = $scope.find('.acordeon-container')[0];
        if (!slider) return;

        let isDown = false;
        let startX;
        let scrollLeft;
        let autoPlayInterval;
        const isMobile = window.innerWidth < 768;

        function pauseAutoPlay() {
            if (!isMobile) return;
            clearInterval(autoPlayInterval);
            setTimeout(startAutoPlay, 5000);
        }

        function startAutoPlay() {
            clearInterval(autoPlayInterval);
            if (isMobile) {
                autoPlayInterval = setInterval(() => {
                    moveSlide('next');
                }, 3500);
            }
        }

        function moveSlide(direction) {
            const scrollAmount = isMobile ? window.innerWidth : slider.clientWidth;
            
            if (direction === 'next') {
                if (slider.scrollLeft + slider.clientWidth >= slider.scrollWidth - 20) {
                     slider.scrollTo({ left: 0, behavior: 'smooth' });
                } else {
                     slider.scrollBy({ left: scrollAmount, behavior: 'smooth' });
                }
            } else {
                slider.scrollBy({ left: -scrollAmount, behavior: 'smooth' });
            }
        }

        // --- INJETAR SETAS NO MOBILE ---
        if (isMobile) {
            // Verifica se as setas já existem para não duplicar no editor
            if ($scope.find('.nav-arrow-mobile').length === 0) {
                const sliderParent = slider.parentElement;
                
                // Criação das setas usando jQuery
                const $prevBtn = $('<div class="nav-arrow-mobile nav-prev">&#10094;</div>');
                const $nextBtn = $('<div class="nav-arrow-mobile nav-next">&#10095;</div>');

                $(sliderParent).append($prevBtn).append($nextBtn);

                $prevBtn.on('click', function(e) {
                    e.stopPropagation();
                    pauseAutoPlay();
                    moveSlide('prev');
                });

                $nextBtn.on('click', function(e) {
                    e.stopPropagation();
                    pauseAutoPlay();
                    moveSlide('next');
                });
            }
        }

        startAutoPlay();

        // Eventos
        slider.addEventListener('touchstart', () => clearInterval(autoPlayInterval), {passive: true});
        slider.addEventListener('touchend', pauseAutoPlay, {passive: true});

        slider.addEventListener('mousedown', (e) => {
            isDown = true;
            slider.classList.add('active');
            startX = e.pageX - slider.offsetLeft;
            scrollLeft = slider.scrollLeft;
            slider.style.cursor = 'grabbing';
        });
        slider.addEventListener('mouseleave', () => { isDown = false; slider.style.cursor = 'grab'; });
        slider.addEventListener('mouseup', () => { isDown = false; slider.style.cursor = 'grab'; });
        slider.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - slider.offsetLeft;
            const walk = (x - startX) * 2;
            slider.scrollLeft = scrollLeft - walk;
        });
    });
});