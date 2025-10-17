// ========== Mobile Menu Toggle ==========
const menuToggle = document.getElementById('mobile-menu');
const sidebar = document.querySelector('.sidebar');

if (menuToggle && sidebar) {
    menuToggle.addEventListener('click', () => {
        sidebar.classList.toggle('active');
    });
}

// ========== Smooth Scroll ==========
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            e.preventDefault();
            window.scrollTo({
                top: target.offsetTop - 60,
                behavior: 'smooth'
            });
        }
    });
});

// ========== Header Scroll Shadow ==========
const header = document.querySelector('.site-header');
window.addEventListener('scroll', () => {
    if (window.scrollY > 50) {
        header.classList.add('scrolled');
    } else {
        header.classList.remove('scrolled');
    }
});


// Fix: remove any inline display set by old slider code
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.testimonial-card').forEach(el => {
    el.style.removeProperty('display');
  });
});