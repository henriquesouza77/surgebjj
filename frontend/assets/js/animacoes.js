document.addEventListener('DOMContentLoaded', () => {
    // Registra o plugin ScrollTrigger
    gsap.registerPlugin(ScrollTrigger);

    // ==========================================
    // 0. LOADING SCREEN
    // ==========================================
    const loadingScreen = document.getElementById('loading-screen');
    if (loadingScreen) {
        window.addEventListener('load', () => {
            setTimeout(() => {
                loadingScreen.classList.add('hidden');
        }   , 2200); // Tempo total da animação (1.5s logo + 0.7s)
        });
    }

    // ==========================================
    // 1. ANIMAÇÃO DO HERO (Texto e Imagem)
    // ==========================================
    
    // Texto do Hero: Revelação com máscara (clip-path)
    const heroTitle = document.querySelector('.hero-copy h1');
    if (heroTitle) {
        gsap.fromTo(heroTitle, 
            { y: 100, opacity: 0, clipPath: "polygon(0 0, 100% 0, 100% 0, 0 0)" },
            { 
                y: 0, 
                opacity: 1, 
                clipPath: "polygon(0 0, 100% 0, 100% 100%, 0 100%)",
                duration: 1.2, 
                ease: "power4.out",
                delay: 0.2
            }
        );
    }

    // Parágrafo do Hero
    const heroP = document.querySelector('.hero-copy p');
    if (heroP) {
        gsap.fromTo(heroP, 
            { y: 30, opacity: 0 },
            { y: 0, opacity: 1, duration: 1, ease: "power3.out", delay: 0.6 }
        );
    }

    // Botão do Hero
    const heroBtn = document.querySelector('.hero-copy .btn');
    if (heroBtn) {
        gsap.fromTo(heroBtn, 
            { y: 20, opacity: 0 },
            { y: 0, opacity: 1, duration: 0.8, ease: "power3.out", delay: 0.8 }
        );
    }

    // Carrossel (Parallax suave)
    const carousel = document.querySelector('.hero-carousel');
    if (carousel) {
        gsap.fromTo(carousel, 
            { scale: 0.9, opacity: 0 },
            { scale: 1, opacity: 1, duration: 1.5, ease: "power3.out", delay: 0.3 }
        );

        // Parallax ao rolar
        gsap.to(carousel, {
            y: 100,
            ease: "none",
            scrollTrigger: {
                trigger: ".hero",
                start: "top top",
                end: "bottom top",
                scrub: true
            }
        });
    }

    // ==========================================
    // 2. ANIMAÇÃO DAS CATEGORIAS
    // ==========================================
    const categories = document.querySelectorAll('.category-tile');
    if (categories.length > 0) {
        gsap.fromTo(categories, 
            { y: 50, opacity: 0 },
            { 
                y: 0, 
                opacity: 1, 
                duration: 0.8, 
                stagger: 0.15, // Efeito cascata
                ease: "power2.out",
                scrollTrigger: {
                    trigger: ".categories",
                    start: "top 80%",
                    toggleActions: "play none none reverse"
                }
            }
        );

        // Zoom na imagem ao rolar
        categories.forEach(cat => {
            const img = cat.querySelector('img');
            if (img) {
                gsap.to(img, {
                    scale: 1.1,
                    ease: "none",
                    scrollTrigger: {
                        trigger: cat,
                        start: "top bottom",
                        end: "bottom top",
                        scrub: true
                    }
                });
            }
        });
    }

    // ==========================================
    // 3. ANIMAÇÃO DOS CARDS DE PRODUTO
    // ==========================================
    const productCards = document.querySelectorAll('.product-card');
    if (productCards.length > 0) {
        gsap.fromTo(productCards, 
            { y: 80, opacity: 0, rotateX: -10 },
            { 
                y: 0, 
                opacity: 1, 
                rotateX: 0,
                duration: 0.8, 
                stagger: 0.1, // Efeito cascata
                ease: "power3.out",
                scrollTrigger: {
                    trigger: ".products-section",
                    start: "top 80%",
                    toggleActions: "play none none reverse"
                }
            }
        );
    }

    // ==========================================
    // 4. ANIMAÇÃO DAS SEÇÕES DE TÍTULO
    // ==========================================
    const sectionHeaders = document.querySelectorAll('.section-header');
    if (sectionHeaders.length > 0) {
        gsap.fromTo(sectionHeaders, 
            { y: 30, opacity: 0 },
            { 
                y: 0, 
                opacity: 1, 
                duration: 0.8, 
                ease: "power2.out",
                scrollTrigger: {
                    trigger: sectionHeaders,
                    start: "top 85%",
                    toggleActions: "play none none reverse"
                }
            }
        );
    }


    // ==========================================
    // 7. PAGE TRANSITION (FADE ENTRE PÁGINAS)
    // ==========================================
    const transitionOverlay = document.createElement('div');
    transitionOverlay.classList.add('page-transition-overlay');
    document.body.appendChild(transitionOverlay);

    // Seleciona todos os links internos (que não são âncoras ou externos)
    const internalLinks = document.querySelectorAll('a[href]');

    internalLinks.forEach(link => {
        const href = link.getAttribute('href');
        
        // Ignora links externos, âncoras, e links com target="_blank"
        if (!href || href.startsWith('#') || href.startsWith('http') || href.startsWith('mailto:') || link.getAttribute('target') === '_blank') return;

        link.addEventListener('click', (e) => {
            e.preventDefault();
            const destination = link.href;

            // Anima o overlay
            transitionOverlay.classList.add('active');
            document.body.classList.add('fade-out');

            // Redireciona após a animação
            setTimeout(() => {
                window.location.href = destination;
            }, 500);
        });
    });
});
// Animação de entrada do acordeão
const accordionItems = document.querySelectorAll('.accordion-item');
if (accordionItems.length > 0) {
    gsap.fromTo(accordionItems, 
        { y: 50, opacity: 0 },
        { 
            y: 0, 
            opacity: 1, 
            duration: 0.8, 
            stagger: 0.1, 
            ease: "power3.out",
            delay: 0.5
        }
    );
}