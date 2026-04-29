document.addEventListener('DOMContentLoaded', () => {
    const swiper = new Swiper('.brands-swiper', {
        slidesPerView: 3,
        spaceBetween: 16,
        grabCursor: true,
        a11y: {
            prevSlideMessage: 'Previous brand',
            nextSlideMessage: 'Next brand',
            paginationBulletMessage: 'Go to brand {{index}}',
        },
        navigation: {
            nextEl: '.brands-next',
            prevEl: '.brands-prev',
        },
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        breakpoints: {
            480: {
                slidesPerView: 'auto',
                spaceBetween: 16,
            },
            768: {
                slidesPerView: 3.5,
                spaceBetween: 20,
            },
            1024: {
                slidesPerView: 4.5,
                spaceBetween: 24,
            },
            1280: {
                slidesPerView: 5.5,
                spaceBetween: 24,
            }
        }
    });

    const reducedMotion = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
    if (!reducedMotion && window.gsap) {
        const cards = document.querySelectorAll('.products-grid .product-card');
        if (cards.length) {
            const runAnimation = () => {
                const gsapInstance = window.gsap;
                const ScrollTriggerPlugin = window.ScrollTrigger;

                if (ScrollTriggerPlugin) {
                    gsapInstance.registerPlugin(ScrollTriggerPlugin);

                    cards.forEach((card) => {
                        gsapInstance.fromTo(
                            card,
                            { opacity: 0, y: 16 },
                            {
                                opacity: 1,
                                y: 0,
                                duration: 0.65,
                                ease: 'power3.out',
                                scrollTrigger: {
                                    trigger: card,
                                    start: 'top 85%',
                                    toggleActions: 'play none none none',
                                },
                            }
                        );
                    });
                } else {
                    gsapInstance.fromTo(
                        cards,
                        { opacity: 0, y: 16 },
                        {
                            opacity: 1,
                            y: 0,
                            duration: 0.65,
                            ease: 'power3.out',
                            stagger: 0.08,
                        }
                    );
                }
            };

            runAnimation();
        }
    }
});