document.addEventListener('DOMContentLoaded', function() {
    // Initialize all portofolio features
    initMobileMenu();
    initSmoothScroll();
    initThemeToggle();
    initProjectFilter();
    initContactForm();
    updateFooterYear();
    initScrollAnimations();
    initSkillBars();
    loadVisitorCount();

    console.log("Portofolio initialized.");
});

// 1. Mobile Menu
function initMobileMenu() {
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');

    if (!hamburger || !navMenu) return;

    hamburger.addEventListener('click', () => {
        navMenu.classList.toggle('active');
        hamburger.classList.toggle('active');
        document.body.style.overflow =
            navMenu.classList.contains('active') ? 'hidden' : '';
    });

    // Close menu when clicking outside 
    document.addEventListener('click', (e) => {
        if (!navMenu.contains(e.target) && !hamburger.contains(e.target)) {
            navMenu.classList.remove('active');
            hamburger.classList.remove('active');
            document.body.style.overflow = '';
        }
    });
}

// 2. smooth scrolling 
function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;

            const target =document.querySelector(targetId);
            if (target) {
                const headerheight = document.querySelector('header').offsetHeight;
                window.scrollTo({
                    top: target.offsetTop - headerheight,
                    behavior: 'smooth'
                });
            }
        });
    });
}
// 3. Theme Toggle 
function initThemeToggle() { 
    const toggle = document.querySelector('.theme-toggle'); 
    if (!toggle) return; 
     
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)'); 
    const currentTheme = localStorage.getItem('theme') ||  
                        (prefersDark.matches ? 'dark' : 'light'); 
    setTheme(currentTheme); 
     
    toggle.addEventListener('click', () => { 
        const newTheme = document.body.classList.contains('dark-mode')  
            ? 'light'  
            : 'dark'; 
        setTheme(newTheme); 
    }); 
     
    function setTheme(theme) { 
        document.body.classList.toggle('dark-mode', theme === 'dark'); 
        localStorage.setItem('theme', theme); 
         
        // Update toggle icon 
        const icon = toggle.querySelector('i'); 
        if (icon) { 
            icon.className = theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon'; 
        } 
    } 
} 