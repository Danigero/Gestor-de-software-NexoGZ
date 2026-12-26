const slide = document.querySelector('[data-learning-slide]');
const dots = [...document.querySelectorAll('[data-slide-to]')];
const counter = document.querySelector('[data-slide-count]');
const progress = document.querySelector('[data-slide-progress]');
const carousel = document.querySelector('.login-learning-card');
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
const slideIndex = document.querySelector('[data-slide-index]');
const slideTitle = document.querySelector('[data-slide-title]');
const slideDescription = document.querySelector('[data-slide-description]');
const slideTags = document.querySelector('[data-slide-tags]');
const slideImage = slide?.querySelector('img');
const slideImages = carousel?.dataset.learningImages ? JSON.parse(carousel.dataset.learningImages) : [];
const slides = [
    {
        category: 'METODOLOGÍAS',
        title: 'Elige el ritmo que le sirve al equipo.',
        description: 'Scrum aporta ciclos y objetivos; Kanban hace visible el flujo. Adapta las prácticas al trabajo real.',
        tags: ['Scrum', 'Kanban', 'Agilidad'],
    },
    {
        category: 'BUENAS PRÁCTICAS',
        title: 'La calidad se construye paso a paso.',
        description: 'Divide el trabajo, revisa los cambios y prueba temprano. El código claro facilita colaborar y evolucionar.',
        tags: ['Revisión', 'Pruebas', 'Claridad'],
    },
    {
        category: 'APRENDIZAJE CONTINUO',
        title: 'Comparte lo aprendido. Mejora en equipo.',
        description: 'Documenta decisiones, escucha otras perspectivas y convierte cada entrega en una oportunidad de aprender.',
        tags: ['Colaboración', 'Retro', 'Mejora'],
    },
];
let activeIndex = 0;
let autoplay;

if (slide && dots.length === slides.length && slideImages.length === slides.length && slideIndex && slideTitle && slideDescription && slideTags && slideImage && counter && progress && carousel) {
    const showSlide = (index) => {
        activeIndex = (index + slides.length) % slides.length;
        const content = slides[activeIndex];
        slideIndex.textContent = `${String(activeIndex + 1).padStart(2, '0')} · ${content.category}`;
        slideTitle.textContent = content.title;
        slideDescription.textContent = content.description;
        slideImage.src = slideImages[activeIndex];
        slideTags.replaceChildren(...content.tags.map((tag) => {
            const element = document.createElement('span');
            element.textContent = tag;
            return element;
        }));

        dots.forEach((dot, dotIndex) => {
            const isActive = dotIndex === activeIndex;
            dot.classList.toggle('is-active', isActive);
            dot.setAttribute('aria-pressed', String(isActive));
        });

        counter.textContent = `${String(activeIndex + 1).padStart(2, '0')} / ${String(slides.length).padStart(2, '0')}`;
        progress.style.setProperty('--slide-progress', `${((activeIndex + 1) / slides.length) * 100}%`);
    };

    const stopAutoplay = () => window.clearInterval(autoplay);
    const startAutoplay = () => {
        stopAutoplay();
        if (!reducedMotion.matches) {
            autoplay = window.setInterval(() => showSlide(activeIndex + 1), 7000);
        }
    };

    dots.forEach((dot, index) => dot.addEventListener('click', () => {
        showSlide(index);
        startAutoplay();
    }));

    document.querySelector('[data-slide-prev]')?.addEventListener('click', () => {
        showSlide(activeIndex - 1);
        startAutoplay();
    });

    document.querySelector('[data-slide-next]')?.addEventListener('click', () => {
        showSlide(activeIndex + 1);
        startAutoplay();
    });

    carousel.addEventListener('mouseenter', stopAutoplay);
    carousel.addEventListener('mouseleave', startAutoplay);
    carousel.addEventListener('focusin', stopAutoplay);
    carousel.addEventListener('focusout', (event) => {
        if (!carousel.contains(event.relatedTarget)) {
            startAutoplay();
        }
    });
    reducedMotion.addEventListener('change', startAutoplay);

    showSlide(0);
    startAutoplay();
}
