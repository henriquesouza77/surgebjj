document.addEventListener('DOMContentLoaded', () => {
    const accordion = document.getElementById('premium-accordion');
    if (!accordion) return;

    const items = accordion.querySelectorAll('.accordion-item');
    if (items.length === 0) return;

    // Função para ativar o item
    function setActiveItem(activeIndex) {
        items.forEach((item, index) => {
            if (index === activeIndex) {
                item.classList.add('active');
            } else {
                item.classList.remove('active');
            }
        });
    }

    items.forEach((item, index) => {
        // --- Desktop ---
        item.addEventListener('mouseenter', () => {
            if (window.innerWidth > 768) {
                setActiveItem(index);
            }
        });

        // --- Mobile (iPhone) ---
        let touchStartY = 0;
        let touchStartX = 0;

        item.addEventListener('touchstart', (e) => {
            // Salva onde o dedo tocou
            const touch = e.touches[0];
            touchStartX = touch.clientX;
            touchStartY = touch.clientY;
        }, { passive: true }); // passive true permite o scroll normal

        item.addEventListener('touchend', (e) => {
            const touch = e.changedTouches[0];
            const deltaY = Math.abs(touch.clientY - touchStartY);
            const deltaX = Math.abs(touch.clientX - touchStartX);

            // Se o dedo moveu menos de 10px, consideramos um clique (não scroll)
            if (deltaY < 10 && deltaX < 10) {
                // Opcional: dar um pequeno feedback tátil se o dispositivo suportar
                if (navigator.vibrate) navigator.vibrate(10);
                
                setActiveItem(index);
            }
        });

        // Fallback para navegadores que não disparam touchend (raro, mas seguro)
        item.addEventListener('click', () => {
            setActiveItem(index);
        });
    });

    // Ativa o primeiro item
    setActiveItem(0);
});