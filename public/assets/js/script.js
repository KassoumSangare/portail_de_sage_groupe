/* ================= SLIDER HERO ================= */
let slideIndex = 0;
const slides = document.querySelectorAll(".slide");
const slideInterval = 5000;
let autoSlideTimer;

function showSlide(index) {
    slides.forEach((slide, i) => {
        slide.classList.toggle("active", i === index);
    });
}

function startAutoSlide() {
    autoSlideTimer = setInterval(() => {
        slideIndex = (slideIndex + 1) % slides.length;
        showSlide(slideIndex);
    }, slideInterval);
}

// Pause au survol, reprise au départ
if (slides.length > 0) {
    const heroSection = document.querySelector(".hero-ux");
    heroSection?.addEventListener("mouseenter", () =>
        clearInterval(autoSlideTimer),
    );
    heroSection?.addEventListener("mouseleave", startAutoSlide);
    startAutoSlide();
}

/* ================= REVEAL ANIMATION ================= */
const observer = new IntersectionObserver(
    (entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add("visible");
                // Optionnel: arrêter d'observer après l'animation
                observer.unobserve(entry.target);
            }
        });
    },
    { threshold: 0.15, rootMargin: "0px 0px -50px 0px" },
);

document.querySelectorAll(".reveal").forEach((el) => observer.observe(el));

/* ================= HEADER SHRINK ================= */
const header = document.querySelector(".ux-header");
let lastScrollY = window.scrollY;
let ticking = false;

function updateHeader() {
    const scrollY = window.scrollY;
    header.style.height = scrollY > 50 ? "70px" : "90px";
    ticking = false;
}

window.addEventListener("scroll", () => {
    lastScrollY = window.scrollY;
    if (!ticking) {
        window.requestAnimationFrame(updateHeader);
        ticking = true;
    }
});

/* ================= MENU MOBILE TOGGLE ================= */
const menuToggle = document.querySelector(".menu-toggle");
const navLinks = document.querySelector(".nav-links");

menuToggle?.addEventListener("click", (e) => {
    e.stopPropagation();
    navLinks.classList.toggle("show");
});

// Fermer le menu en cliquant sur un lien
navLinks?.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", () => {
        navLinks.classList.remove("show");
    });
});

// Fermer le menu en cliquant à l'extérieur
document.addEventListener("click", (e) => {
    if (!navLinks?.contains(e.target) && !menuToggle?.contains(e.target)) {
        navLinks?.classList.remove("show");
    }
});
