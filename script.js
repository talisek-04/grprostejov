document.addEventListener('DOMContentLoaded', () => {
    
    // ------------------------------------
    // 1. Logika pro Hamburger Menu a Zavírání Navigace
    // ------------------------------------
    const menuToggle = document.querySelector('.menu-toggle');
    const nav = document.querySelector('.nav');

    menuToggle.addEventListener('click', () => {
        nav.classList.toggle('active');
    });

    const navLinks = document.querySelectorAll('.nav a');
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            // Zavře menu po kliknutí na odkaz na mobilu
            if (nav.classList.contains('active')) {
                nav.classList.remove('active');
            }
        });
    });

    // ------------------------------------
    // 2. Dynamické nastavení aktuálního roku v patičce
    // ------------------------------------
    const currentYear = new Date().getFullYear();
    const yearElement = document.getElementById('current-year');
    if (yearElement) {
        yearElement.textContent = currentYear;
    }
    
    // ------------------------------------
    // 3. Logika pro Měnící se Banner (Karusel)
    // ------------------------------------
    const carouselTrack = document.querySelector('.carousel-track');
    const slides = Array.from(carouselTrack.children);
    const nextButton = document.querySelector('.carousel-nav-btn.next');
    const prevButton = document.querySelector('.carousel-nav-btn.prev');

    // Zastaví kód, pokud karusel nebyl nalezen
    if (!carouselTrack) return; 

    let slideIndex = 0;
    const intervalTime = 7000; // Čas automatického posunu v ms (5 sekund)
    let autoSlideInterval;

    // Funkce pro výpočet šířky a posun slajdů
    const setSlidePosition = () => {
        // Získá aktuální šířku slidu před posunem (pro responzivitu)
        const currentSlideWidth = slides[0].getBoundingClientRect().width;
        
        carouselTrack.style.transform = 'translateX(-' + (currentSlideWidth * slideIndex) + 'px)';
    };

    // Funkce pro posun na další slide (včetně cyklického)
    const nextSlide = () => {
        if (slideIndex < slides.length - 1) { 
            slideIndex++;
        } else {
            slideIndex = 0; // Cyklický posun
        }
        setSlidePosition();
    };

    // Posun na další slide při kliknutí na tlačítko
    nextButton.addEventListener('click', () => {
        nextSlide();
        stopAutoSlide(); // Zastaví automatiku po manuálním zásahu
        startAutoSlide();
    });

    // Posun na předchozí slide
    prevButton.addEventListener('click', () => {
        if (slideIndex > 0) {
            slideIndex--;
        } else {
            slideIndex = slides.length - 1; 
        }
        setSlidePosition();
        stopAutoSlide();
        startAutoSlide();
    });

    // Spuštění a zastavení automatického posunu
    const startAutoSlide = () => {
        autoSlideInterval = setInterval(nextSlide, intervalTime);
    };

    const stopAutoSlide = () => {
        clearInterval(autoSlideInterval);
    };

    // Reakce na změnu velikosti okna: Přepočítá pozici
    window.addEventListener('resize', setSlidePosition); 

    // Inicializace: Spustí karusel po načtení a po mírné prodlevě (pro CSS)
    setTimeout(() => {
        setSlidePosition();
        startAutoSlide(); // Spustí automatický posun
    }, 100);

});


document.addEventListener('DOMContentLoaded', () => {
    // ... (Váš existující kód karuselu a menu) ...
    
    // ------------------------------------
    // NOVÁ LOGIKA PRO FILTROVÁNÍ GALERIE
    // ------------------------------------
    const filterButtons = document.querySelectorAll('.filter-btn');
    const galleryItems = document.querySelectorAll('.gallery-item-full');

    filterButtons.forEach(button => {
        button.addEventListener('click', () => {
            
            // 1. Zjistí, kterou kategorii chceme zobrazit
            const filterValue = button.getAttribute('data-filter');

            // 2. Aktualizuje aktivní stav tlačítek
            filterButtons.forEach(btn => btn.classList.remove('active'));
            button.classList.add('active');

            // 3. Prochází všechny položky galerie
            galleryItems.forEach(item => {
                const itemCategory = item.getAttribute('data-category');
                
                // 4. Logika Zobrazení/Skrytí
                if (filterValue === 'all' || itemCategory === filterValue) {
                    item.classList.remove('hidden');
                } else {
                    item.classList.add('hidden');
                }
            });
        });
    });

});