document.addEventListener('DOMContentLoaded', () => {
    const header = document.querySelector('header');
    if (!header) return;
    window.addEventListener('scroll', () => {
        if (window.scrollY > 0) {
            header.classList.add('scroll-top');
        } else {
            header.classList.remove('scroll-top');
        }
    });
});

const btn = document.getElementById('btnToggleConteudo');
const collapse = document.getElementById('maisConteudo');

collapse.addEventListener('shown.bs.collapse', function () {
    btn.textContent = 'Ver menos';
});

collapse.addEventListener('hidden.bs.collapse', function () {
    btn.textContent = 'Saiba Mais sobre o Lucas Santos';
});

document.addEventListener('DOMContentLoaded', function () {

    const carouselEl = document.getElementById('carouselStacks');
    if (!carouselEl) return;

    // 🔥 Inicializa o carousel manualmente
    const carousel = new bootstrap.Carousel(carouselEl, {
        interval: 3000,
        pause: false,
        wrap: true,
        touch: true
    });

    let startX = 0;
    let isDown = false;

    carouselEl.addEventListener('mousedown', (e) => {
        isDown = true;
        startX = e.pageX;
    });

    carouselEl.addEventListener('mouseup', (e) => {
        if (!isDown) return;
        isDown = false;

        const diff = startX - e.pageX;

        if (diff > 60) {
            carousel.next();
        } else if (diff < -60) {
            carousel.prev();
        }
    });

    carouselEl.addEventListener('mouseleave', () => {
        isDown = false;
    });

});

$('html, body').animate({ scrollTop: $(this).offset().top - 100 }, 'slow');

document.addEventListener('DOMContentLoaded', function () {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    tooltipTriggerList.forEach(function (tooltipTriggerEl) {
        new bootstrap.Tooltip(tooltipTriggerEl)
    })
});