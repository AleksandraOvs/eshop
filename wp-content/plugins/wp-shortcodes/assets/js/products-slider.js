document.addEventListener('DOMContentLoaded', () => {
    if (typeof Swiper === 'undefined') return;

    document.querySelectorAll('.products-slider').forEach(slider => {

        if (slider.dataset.init === '1') return;
        slider.dataset.init = '1';

        const pagination = slider.querySelector('.swiper-pagination');

        const isOneRow = slider.classList.contains('products-slider--one-row');

        new Swiper(slider, {
            slidesPerView: 1.2,
            spaceBetween: 20,
            watchOverflow: true,

            grid: {
                rows: isOneRow ? 1 : 2,
                fill: 'row'
            },

            breakpoints: {
                1024: {
                    slidesPerView: 4,
                },
                768: {
                    slidesPerView: 2,
                },
                480: {
                    slidesPerView: 1.2,
                }
            },

            pagination: pagination ? {
                el: pagination,
                clickable: true,
            } : false,
        });

    });
});