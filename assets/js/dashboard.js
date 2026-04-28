document.addEventListener('DOMContentLoaded', () => {

    // Clock
    const clockEl = document.getElementById('top-clock');
    if (clockEl) {
        setInterval(() => {
            const now = new Date();
            const dateStr = now.toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' });
            const timeStr = now.toLocaleTimeString('en-US');
            clockEl.innerText = `${dateStr} • ${timeStr}`;
        }, 1000);
    }

    // Amount Count Up
    const countUps = document.querySelectorAll('.count-up');
    countUps.forEach(el => {
        const target = parseFloat(el.getAttribute('data-value'));
        const prefix = el.getAttribute('data-prefix') || '';
        let current = 0;
        const speed = target / 50; 
        
        const update = () => {
            current += speed;
            if (current < target) {
                el.innerText = prefix + Math.ceil(current).toLocaleString('en-IN') + (target % 1 !== 0 ? '.00' : '');
                requestAnimationFrame(update);
            } else {
                el.innerText = prefix + target.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            }
        };
        update();
    });

    // Skeleton to content load (Demo)
    setTimeout(() => {
        document.querySelectorAll('.skeleton').forEach(el => el.classList.remove('skeleton'));
        document.querySelectorAll('.hide-on-load').forEach(el => {
            el.style.opacity = '1';
            el.classList.remove('hide-on-load');
        });
    }, 800);

});
