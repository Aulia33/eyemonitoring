(function initTheme() {
 var root = document.documentElement;
 var saved = localStorage.getItem("theme");
 if (saved === "light") root.setAttribute("data-theme", "light");
 var btn = document.getElementById("themeToggle");
 if (btn) {
 var isLight = root.getAttribute("data-theme") === "light";
 btn.setAttribute("aria-pressed", String(isLight));
 btn.querySelector('.icon').textContent = isLight ? '☀️' : '🌙';
 btn.addEventListener("click", function () {
 var light = root.getAttribute("data-theme") === "light";
 if (light) {
 root.removeAttribute("data-theme");
 localStorage.removeItem("theme");
 } else {
 root.setAttribute("data-theme", "light");
 localStorage.setItem("theme", "light");
 }
 var nowLight = root.getAttribute("data-theme") === "light";
 btn.setAttribute("aria-pressed", String(nowLight));
 btn.querySelector('.icon').textContent = nowLight ? '☀️' : '🌙';
 });
 }
})();
(function initNav() {
 var toggle = document.getElementById("navToggle");
 var menu = document.getElementById("navMenu");
 if (!toggle || !menu) return;
 toggle.addEventListener("click", function () {
 var open = menu.classList.toggle("open");
 toggle.setAttribute("aria-expanded", String(open));
 });
 menu.querySelectorAll('a[href^="#"]').forEach(function (a) {
 a.addEventListener('click', function () { menu.classList.remove('open'); toggle.setAttribute('aria-expanded', 'false'); });
 });
})();
(function smoothScroll() {
 document.querySelectorAll('a[href^="#"]').forEach(function (a) {
 a.addEventListener('click', function (e) {
 var target = document.querySelector(a.getAttribute('href'));
 if (target) {
 e.preventDefault();
 target.scrollIntoView({ behavior: 'smooth', block: 'start' });
 history.pushState(null, '', a.getAttribute('href'));
 }
 });
 });
})();
(function revealOnScroll() {
 var groups = document.querySelectorAll('.reveal-group');
 if (!('IntersectionObserver' in window) || groups.length === 0) {
 document.querySelectorAll('.reveal').forEach(function (el) { el.classList.add('visible'); });
 return;
 }
 var io = new IntersectionObserver(function (entries) {
 entries.forEach(function (entry) {
 if (entry.isIntersecting) {
 entry.target.classList.add('visible');
 io.unobserve(entry.target);
 }
 });
 }, { threshold: 0.15 });
 document.querySelectorAll('.reveal').forEach(function (el) { io.observe(el); });
})();
document.getElementById('year').textContent = new Date().getFullYear();
(function headerShadowOnScroll(){
 var header = document.querySelector('.site-header');
 if (!header) return;
 var apply = function(){
 if (window.scrollY > 10) header.classList.add('scrolled');
 else header.classList.remove('scrolled');
 };
 apply();
 window.addEventListener('scroll', apply, { passive: true });
})();