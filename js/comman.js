// Scroll to top when back to top button is clicked
backToTop.addEventListener('click', () => {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});

document.addEventListener('DOMContentLoaded', () => {
    // AOS initialization (if using AOS library)
    AOS.init({
        duration: 800,
        easing: 'ease-in-out',
        once: true
    });

    // DOM elements
    const loadingOverlay = document.querySelector('.loading-overlay');

    // Check if the loading overlay element exists
    if (loadingOverlay) {
        // Remove loading overlay when page is loaded
        window.addEventListener('load', () => {
            setTimeout(() => {
                // Fade out the loading overlay
                loadingOverlay.style.transition = 'opacity 0.5s ease';
                loadingOverlay.style.opacity = '0';
                
                // After the fade out, hide the overlay element
                setTimeout(() => {
                    loadingOverlay.style.display = 'none';
                }, 500); // This delay should match the fade-out duration
            }, 1000); // This delay allows for any final page rendering
        });
    }
});
    // Show/hide back to top button on scroll
    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            backToTop.classList.add('visible');
            document.querySelector('header').classList.add('scrolled');
        } else {
            backToTop.classList.remove('visible');
            document.querySelector('header').classList.remove('scrolled');
        }
    });


// dark mode
// darkModeToggle.js

// const darkModeToggle = document.getElementById('darkModeToggle'); // Assuming this is your toggle button

// darkModeToggle.addEventListener('click', () => {
//     document.body.classList.toggle('dark');
//     const icon = darkModeToggle.querySelector('i');

//     // Change icon when dark mode is enabled or disabled
//     if (document.body.classList.contains('dark')) {
//         icon.classList.remove('fa-moon');
//         icon.classList.add('fa-sun');
//     } else {
//         icon.classList.remove('fa-sun');
//         icon.classList.add('fa-moon');
//     }
// });

