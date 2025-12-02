// Search functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchIcon = document.getElementById('searchIcon');
    const searchInput = document.getElementById('searchInput');
    
    // Toggle search input
    searchIcon.addEventListener('click', function() {
        searchInput.classList.toggle('active');
        if (searchInput.classList.contains('active')) {
            searchInput.focus();
        }
    });
    
    // Close search when clicking outside
    document.addEventListener('click', function(e) {
        if (!searchIcon.contains(e.target) && !searchInput.contains(e.target)) {
            searchInput.classList.remove('active');
        }
    });
    
    // Header scroll effect
    window.addEventListener('scroll', function() {
        const header = document.querySelector('header');
        if (window.scrollY > 50) {
            header.style.backgroundColor = 'rgba(255, 255, 255, 0.95)';
            header.style.backdropFilter = 'blur(10px)';
        } else {
            header.style.backgroundColor = '#fff';
            header.style.backdropFilter = 'none';
        }
    });
    
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 80,
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Animation on scroll
    function animateOnScroll() {
        const elements = document.querySelectorAll('.feature-card, .gallery-item');
        
        elements.forEach(element => {
            const elementTop = element.getBoundingClientRect().top;
            const windowHeight = window.innerHeight;
            
            if (elementTop < windowHeight - 100) {
                element.style.opacity = '1';
                element.style.transform = 'translateY(0)';
            }
        });
    }
    
    // Set initial state for animation
    document.querySelectorAll('.feature-card, .gallery-item').forEach(element => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(30px)';
        element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    });
    
    // Run animation on load and scroll
    window.addEventListener('load', animateOnScroll);
    window.addEventListener('scroll', animateOnScroll);
    
    // Pattern grid hover effect
    const patternItems = document.querySelectorAll('.pattern-item');
    patternItems.forEach(item => {
        item.addEventListener('mouseenter', function() {
            this.style.zIndex = '10';
        });
        
        item.addEventListener('mouseleave', function() {
            this.style.zIndex = '1';
        });
    });
    
    // CTA button animation
    const ctaButton = document.querySelector('.cta-button');
    ctaButton.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-5px)';
    });
    
    ctaButton.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0)';
    });
    
    // Add active class to current page in navigation
    const currentLocation = window.location.href;
    const navLinks = document.querySelectorAll('nav ul li a');
    
    navLinks.forEach(link => {
        if (link.href === currentLocation) {
            link.classList.add('active');
        }
        
        link.addEventListener('click', function() {
            navLinks.forEach(item => item.classList.remove('active'));
            this.classList.add('active');
        });
    });
    
    console.log('Alor Tourism Website loaded successfully!');
});


// Contact Form Handling
document.querySelector('.message-form')?.addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Get form data
    const formData = {
        name: this.querySelector('input[type="text"]').value,
        email: this.querySelector('input[type="email"]').value,
        subject: this.querySelectorAll('input[type="text"]')[1].value,
        message: this.querySelector('textarea').value
    };
    
    // Simulate form submission
    alert('Terima kasih! Pesan Anda telah dikirim.\nKami akan membalas dalam 1x24 jam.');
    
    // Reset form
    this.reset();
});

// --- Tambahkan kode ini di assets/js/script.js Anda ---

// Fungsionalitas Toggle Menu Pengguna (User Menu)
const userIcon = document.getElementById('userIcon');
const userMenu = document.getElementById('userMenu');

if (userIcon && userMenu) {
    userIcon.addEventListener('click', function(event) {
        // Toggle class 'active' untuk menampilkan/menyembunyikan menu
        userMenu.classList.toggle('active');
        // Tutup menu search (jika sedang aktif)
        searchInput.classList.remove('active'); 
        event.stopPropagation(); // Mencegah event klik menyebar ke window
    });

    // Menutup menu jika user klik di luar menu
    document.addEventListener('click', function(event) {
        // Cek apakah klik bukan pada user icon ATAU di dalam user menu
        if (!userIcon.contains(event.target) && !userMenu.contains(event.target) && userMenu.classList.contains('active')) {
            userMenu.classList.remove('active');
        }
    });
}

// --------------------------------------------------------