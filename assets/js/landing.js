document.addEventListener('DOMContentLoaded', () => {
    // Navbar scroll effect
    const navbar = document.querySelector('.navbar');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

// Navigation scroll effect
    const navbar = document.querySelector('.navbar');
    window.addEventListener('scroll', () => {
        if (navbar) {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        }
    });

    // Simple reveal animation for hero
    gsap.from(".hero-content", {opacity: 0, y: 50, duration: 1, delay: 0.5});
    gsap.from(".hero-visual", {opacity: 0, x: 50, duration: 1, delay: 0.8});

    // Number Counter Animation
    const stats = document.querySelectorAll('.counter');
    let hasCounted = false;
    
    // Fallback counter logic using IntersectionObserver if not using AOS
    const countObserver = new IntersectionObserver((entries) => {
        if(entries[0].isIntersecting && !hasCounted) {
            hasCounted = true;
            stats.forEach(stat => {
                const target = +stat.getAttribute('data-target');
                const suffix = stat.getAttribute('data-suffix') || '';
                const prefix = stat.getAttribute('data-prefix') || '';
                let count = 0;
                const increment = target / 100;
                const updateCount = () => {
                    count += increment;
                    if(count < target) {
                        stat.innerText = prefix + Math.ceil(count) + suffix;
                        requestAnimationFrame(updateCount);
                    } else {
                        stat.innerText = prefix + target + suffix;
                    }
                };
                updateCount();
            });
        }
    });
    
    const statsSection = document.querySelector('.stats-section');
    if(statsSection) {
        countObserver.observe(statsSection);
    }
});
