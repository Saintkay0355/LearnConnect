<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js" integrity="sha512-A7AYk1fGKX6S2SsHywmPkrnzTZHrgiVT7GcQkLGDe2ev0aWb8zejytzS8wjo7PGEXKqJOrjQ4oORtnimIRZBtw==" crossorigin="anonymous"></script>
<script>
    // Initialize AOS
    AOS.init({
        duration: 1000,
        easing: 'ease-out-quart',
        once: true,
        offset: 120
    });

    // Animate stats numbers
    function animateValue(element, start, end, duration) {
        let startTimestamp = null;
        const step = (timestamp) => {
            if (!startTimestamp) startTimestamp = timestamp;
            const progress = Math.min((timestamp - startTimestamp) / duration, 1);
            element.textContent = Math.floor(progress * (end - start) + start);
            if (progress < 1) {
                window.requestAnimationFrame(step);
            }
        };
        window.requestAnimationFrame(step);
    }

    // Animate stats numbers if they exist
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.stats-number').forEach(element => {
            const value = parseInt(element.textContent);
            if (!isNaN(value)) {
                element.textContent = '0';
                animateValue(element, 0, value, 2000);
            }
        });
    });

    // Card and button interactions
    document.querySelectorAll('.stats-card, .list-group-item, .btn').forEach(item => {
        item.addEventListener('click', () => {
            item.style.transform = 'scale(0.97)';
            setTimeout(() => {
                item.style.transform = 'scale(1)';
            }, 150);
        });
    });

    // Hover effect for navbar links (but not tab buttons)
    document.querySelectorAll('.navbar .nav-link').forEach(link => {
        link.addEventListener('mouseenter', () => {
            link.style.transition = 'all 0.3s ease';
        });
        link.addEventListener('click', (e) => {
            const href = link.getAttribute('href');
            if (href !== '#' && !link.hasAttribute('data-bs-toggle')) {
                e.preventDefault();
                window.location.href = href;
            }
        });
    });

    // Tooltip initialization
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
</script>
