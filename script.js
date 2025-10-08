// Mobile navigation toggle and site functionality
document.addEventListener('DOMContentLoaded', function() {
    // Mobile Navigation
    const navToggle = document.querySelector('.nav-toggle');
    const mainNav = document.querySelector('.main-nav');
    const headerInner = document.querySelector('.header-inner');
    
    // Initialize mobile navigation
    if (navToggle && mainNav) {
        navToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            mainNav.classList.toggle('active');
            navToggle.textContent = mainNav.classList.contains('active') ? '✕' : '☰';
        });
    }
    
    // Close mobile menu when clicking outside
    document.addEventListener('click', function(event) {
        if (mainNav && mainNav.classList.contains('active') && 
            !event.target.closest('.header-inner')) {
            mainNav.classList.remove('active');
            if (navToggle) {
                navToggle.textContent = '☰';
            }
        }
    });
    
    // Close mobile menu when clicking on a link
    if (mainNav) {
        mainNav.addEventListener('click', function(e) {
            if (e.target.tagName === 'A') {
                mainNav.classList.remove('active');
                if (navToggle) {
                    navToggle.textContent = '☰';
                }
            }
        });
    }
    
    // Smooth scrolling for anchor links with offset for fixed header
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            
            // Only prevent default for actual anchor links (not # alone)
            if (href !== '#') {
                e.preventDefault();
                
                const target = document.querySelector(href);
                if (target) {
                    const headerHeight = document.querySelector('.site-header')?.offsetHeight || 0;
                    const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - headerHeight;
                    
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                    
                    // Update URL without jumping
                    history.pushState(null, null, href);
                }
            }
        });
    });
    
    // Header scroll effect
    const header = document.querySelector('.site-header');
    if (header) {
        window.addEventListener('scroll', function() {
            const scrolled = window.scrollY > 100;
            
            if (scrolled) {
                header.style.background = 'linear-gradient(90deg, #7b2ff7, #f24a7a)';
                header.style.boxShadow = '0 2px 20px rgba(0,0,0,0.1)';
                header.style.backdropFilter = 'blur(10px)';
            } else {
                header.style.background = 'linear-gradient(90deg, #7b2ff7, #f24a7a)';
                header.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
                header.style.backdropFilter = 'none';
            }
        });
        
        // Initialize header style
        header.style.transition = 'all 0.3s ease';
    }
    
    // Counter animation for stats section
    function animateCounter() {
        const counters = document.querySelectorAll('.stat-number');
        if (!counters.length) return;
        
        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-count')) || 0;
            const duration = 2000; // 2 seconds
            const step = target / (duration / 16); // 60fps
            let current = 0;
            
            const updateCounter = () => {
                current += step;
                if (current < target) {
                    counter.textContent = Math.floor(current);
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.textContent = target;
                }
            };
            
            updateCounter();
        });
    }
    
    // Intersection Observer for animations
    const observerOptions = {
        threshold: 0.3,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Animate stats counter
                if (entry.target.classList.contains('stats-section')) {
                    animateCounter();
                }
                
                // Add animation class to elements
                entry.target.classList.add('animate-in');
                
                // Stop observing after animation
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    // Observe sections for animations
    const sectionsToAnimate = document.querySelectorAll(
        '.stats-section, .why-choose, .portfolio-showcase, .services, .testimonials'
    );
    
    sectionsToAnimate.forEach(section => {
        observer.observe(section);
    });
    
    // Portfolio item hover effects
    const portfolioItems = document.querySelectorAll('.portfolio-item');
    portfolioItems.forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px) scale(1.02)';
        });
        
        item.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });
    
    // Service card interactions
    const serviceCards = document.querySelectorAll('.card');
    serviceCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
    
    // Testimonial auto-rotation (optional)
    let testimonialIndex = 0;
    const testimonialCards = document.querySelectorAll('.testimonial-card');
    
    function rotateTestimonials() {
        if (testimonialCards.length > 1) {
            testimonialCards.forEach(card => card.classList.remove('active'));
            testimonialCards[testimonialIndex].classList.add('active');
            testimonialIndex = (testimonialIndex + 1) % testimonialCards.length;
        }
    }
    
    // Start testimonial rotation if there are multiple testimonials
    if (testimonialCards.length > 1) {
        // Add active class to first testimonial
        testimonialCards[0].classList.add('active');
        
        // Rotate every 5 seconds
        setInterval(rotateTestimonials, 5000);
    }
    
    // Form validation for contact forms
    const contactForms = document.querySelectorAll('.contact-form');
    contactForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const inputs = this.querySelectorAll('input[required], textarea[required]');
            let isValid = true;
            
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    isValid = false;
                    input.style.borderColor = '#f24a7a';
                } else {
                    input.style.borderColor = '#ddd';
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields.');
            }
        });
    });
    
    // Lazy loading for images
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }
    
    // Add loading animation
    window.addEventListener('load', function() {
        document.body.classList.add('loaded');
        
        // Remove loading spinner if exists
        const loader = document.querySelector('.page-loader');
        if (loader) {
            loader.style.display = 'none';
        }
    });
    
    // Error handling for images
    document.querySelectorAll('img').forEach(img => {
        img.addEventListener('error', function() {
            this.style.display = 'none';
            console.warn('Image failed to load:', this.src);
        });
    });
});

// Add CSS for animations (dynamically inject if needed)
const animationStyles = `
    .animate-in {
        animation: fadeInUp 0.8s ease forwards;
    }
    
    .testimonial-card {
        transition: all 0.5s ease;
        opacity: 0.7;
        transform: scale(0.95);
    }
    
    .testimonial-card.active {
        opacity: 1;
        transform: scale(1);
    }
    
    .lazy {
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .lazy.loaded {
        opacity: 1;
    }
    
    .page-loader {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: white;
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        transition: opacity 0.5s ease;
    }
    
    body.loaded .page-loader {
        opacity: 0;
        pointer-events: none;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
`;

// Inject animation styles
if (!document.querySelector('#animation-styles')) {
    const styleSheet = document.createElement('style');
    styleSheet.id = 'animation-styles';
    styleSheet.textContent = animationStyles;
    document.head.appendChild(styleSheet);
}