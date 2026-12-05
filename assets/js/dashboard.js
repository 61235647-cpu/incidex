document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.bar-fill').forEach((bar) => {
        const targetWidth = bar.style.width;
        bar.style.width = '0%';
        requestAnimationFrame(() => {
            bar.style.transition = 'width 0.45s ease';
            bar.style.width = targetWidth;
        });
    });
});