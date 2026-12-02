<style>
    /* Fade In Animation Classes */
    .fade-in-section {
        opacity: 0;
        transform: translateY(20px);
        transition: opacity 0.8s ease-out, transform 0.8s ease-out;
        will-change: opacity, transform;
    }

    .fade-in-section.is-visible {
        opacity: 1;
        transform: none;
    }

    /* Staggered delay for children if needed */
    .fade-in-child {
        opacity: 0;
        transform: translateY(10px);
        transition: opacity 0.6s ease-out, transform 0.6s ease-out;
    }

    .fade-in-child.is-visible {
        opacity: 1;
        transform: none;
    }
</style>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const observerOptions = {
            root: null,
            rootMargin: '0px',
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target); // Only animate once
                }
            });
        }, observerOptions);

        // Select all elements to animate
        // Add .fade-in-section to main containers you want to animate
        const sections = document.querySelectorAll('.fade-in-section');
        sections.forEach(section => {
            observer.observe(section);
        });

        // Automatically add fade-in class to major sections if they don't have it
        // This acts as a "catch-all" to try and animate existing content without manual class addition everywhere
        document.querySelectorAll('section, .card, .product-card, .award-card').forEach(el => {
            if (!el.classList.contains('fade-in-section')) {
                el.classList.add('fade-in-section');
                observer.observe(el);
            }
        });
    });
</script>