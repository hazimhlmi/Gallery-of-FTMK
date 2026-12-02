<style>
    /* Premium Animation Utilities */
    .reveal-on-scroll {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.8s cubic-bezier(0.22, 1, 0.36, 1);
        visibility: hidden;
    }

    .reveal-on-scroll.active {
        opacity: 1;
        transform: translateY(0);
        visibility: visible;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in-up {
        animation: fadeInUp 0.6s ease-out forwards;
    }

    /* Staggered Loading Classes */
    .stagger-item {
        opacity: 0;
    }

    .stagger-item.loaded {
        animation: fadeInUp 0.6s ease-out forwards;
    }

    /* Hover Glow Effect */
    .hover-glow {
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
    }

    .hover-glow:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 20px 40px rgba(193, 189, 164, 0.15);
    }

    .hover-glow::after {
        content: '';
        position: absolute;
        inset: -1px;
        background: linear-gradient(45deg, transparent, rgba(193, 189, 164, 0.3), transparent);
        border-radius: inherit;
        z-index: -1;
        opacity: 0;
        transition: opacity 0.4s;
    }

    .hover-glow:hover::after {
        opacity: 1;
    }
</style>