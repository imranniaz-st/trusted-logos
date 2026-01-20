document.addEventListener('DOMContentLoaded', function() {
    // Loop through each marquee section
    document.querySelectorAll('.trusted-section .marquee').forEach(marquee => {
        const track = marquee.querySelector('.marquee-track');
        const direction = marquee.dataset.direction;

        // Duplicate logos until track fills screen
        const content = track.innerHTML;
        while (track.offsetWidth < window.innerWidth * 2) {
            track.innerHTML += content;
        }

        // Animation speed from inline style (set via Elementor)
        let speed = track.style.animationDuration || '35s';

        // Apply scroll animation
        track.style.animation = direction === 'right'
            ? `scroll-right ${speed} linear infinite`
            : `scroll-left ${speed} linear infinite`;
    });
});
