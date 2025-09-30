document.addEventListener("DOMContentLoaded", () => {
 const mainContent = document.getElementById('main-content');
 const observer = new IntersectionObserver((entries) => {
 entries.forEach(e => e.isIntersecting && e.target.classList.add("fade-in"));
 }, { threshold: 0.2 });
 document.querySelectorAll(".card, .about").forEach(el => observer.observe(el));
 if (window.location.hash) {
 const targetSection = document.querySelector(window.location.hash);
 if (targetSection && mainContent) {
 mainContent.style.display = 'block';
 setTimeout(() => {
 targetSection.scrollIntoView({ behavior: "smooth" });
 }, 100);
 }
 }
 document.querySelectorAll('a[href^="#"]').forEach(a => 
 a.addEventListener('click', function(e) {
 const targetId = this.getAttribute('href');
 if (targetId !== "#main-content" && targetId !== "#hero" && targetId !== "#about") {
 return; 
 }
 e.preventDefault();
 console.log('Clicked:', targetId); 
 if (targetId === "#main-content") {
 mainContent.style.display = 'block';
 setTimeout(() => {
 mainContent.scrollIntoView({behavior: "smooth"});
 }, 100);
 } 
 else if (targetId === "#about") {
 mainContent.style.display = 'block';
 setTimeout(() => {
 const aboutSection = document.querySelector(targetId);
 if (aboutSection) {
 aboutSection.scrollIntoView({behavior: "smooth"});
 }
 }, 100);
 }
 else if (targetId === "#hero") {
 mainContent.style.display = 'none';
 window.scrollTo({ top: 0, behavior: 'smooth' });
 }
 })
 );
});