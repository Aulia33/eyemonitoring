<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
 <meta charset="utf-8" />
 <meta name="viewport" content="width=device-width,initial-scale=1" />
 <title>Eye Monitoring — Jelajahi Layanan</title>
 <link rel="stylesheet" href="styles.css" />
 <script>
 window.__IS_LOGGED_IN__ = <?php echo isset($_SESSION['username']) ? 'true' : 'false'; ?>;
 </script>
</head>
<body>
<header class="site-header">
 <div class="container header-wrap">
 <a class="brand" href="index.html" aria-label="Eye Monitoring beranda">
 <img src="eye.png" alt="Eye Monitoring Logo" style="width:24px;height:24px;margin-right:8px;border-radius:4px" />
 <span class="brand-name">Eye Monitoring</span>
 </a>
 <nav class="site-nav" aria-label="Navigasi utama">
 <button class="nav-toggle" id="navToggle" aria-expanded="false" aria-controls="navMenu" aria-label="Buka menu">
 <span class="bar"></span>
 <span class="bar"></span>
 <span class="bar"></span>
 </button>
 <ul id="navMenu" class="nav-menu">
 <li><a href="homepage.html#features">Layanan</a></li>
 <li><a href="homepage.html#about">Testimoni</a></li>
 <li><a href="homepage.html#sosmed">FAQ</a></li>
 </ul>
 </nav>
 <div class="header-actions">
 <button id="themeToggle" class="button ghost" aria-pressed="false" aria-label="Ganti tema">
 <span class="icon">🌙</span>
 <span class="label">Tema</span>
 </button>
 <?php if(isset($_SESSION['username'])): ?>
 <a href="dashboard.php" class="button">Dashboard</a>
 <a href="logout.php" class="button primary">Logout</a>
 <?php else: ?>
 <a href="login.php" class="button">Masuk</a>
 <a href="register.php" class="button primary">Daftar</a>
 <?php endif; ?>
 </div>
 </div>
</header>
<main id="main">
 <section class="section">
 <div class="container">
 <h2 class="section-title">Jelajahi Layanan</h2>
 <p class="section-subtitle">Langsung pilih kategori yang Anda butuhkan</p>
 <div class="grid cards reveal-group" id="grid">
 <!-- Cards akan diisi oleh JavaScript -->
 </div>
 <div class="muted-text" style="margin-top:10px;font-size:14px">
 <strong id="count">0</strong> kategori tersedia
 </div>
 </div>
 </section>
</main>
<footer class="site-footer">
 <div class="container footer-grid">
 <div>
 <a class="brand small" href="index.html">
 <span class="brand-name">Eye Monitoring</span>
 </a>
 <p class="muted-text">© <span id="year"></span> Eye Monitoring. Semua hak dilindungi.</p>
 </div>
 <nav aria-label="Footer">
 <ul class="footer-links">
 <li><a href="homepage.html#about">Kebijakan Privasi</a></li>
 <li><a href="homepage.html#features">Syarat Layanan</a></li>
 <li><a href="homepage.html#sosmed">Kontak</a></li>
 </ul>
 </nav>
 </div>
</footer>
<script>
const categories = [
 {
 title: "Tes Buta Warna",
 desc: "Periksa kemampuan membedakan warna dengan tes Ishihara.",
 img: "https:
 tags: ["test"],
 link: window.__IS_LOGGED_IN__ ? 'tesbuta.php' : 'login.php',
 protected: true
 },
 {
 title: "Tips Menjaga Kesehatan Mata",
 desc: "Kebiasaan sehari-hari untuk mata sehat.",
 img: "https:
 tags: ["preventive", "lifestyle"],
 link: "screentime.html",
 protected: false
 },
 {
 title: "Mengenal Katarak",
 desc: "Gejala, penyebab, dan penanganan katarak.",
 img: "https:
 tags: ["disease"],
 link: "katarak.html", 
 protected: false
 },
 {
 title: "Mata Kering",
 desc: "Cara mengatasi dan mencegah mata kering.",
 img: "https:
 tags: ["disease", "lifestyle"],
 link: "matakering.html",
 protected: false
 },
 {
 title: "Pertolongan Pertama",
 desc: "Langkah cepat saat terjadi masalah pada mata.",
 img: "https:
 tags: ["preventive"],
 link: "pertolongan.html",
 protected: false
 },
 {
 title: "Lokasi & Info Optik",
 desc: "Cari apotek terdekat dan info obat.",
 img: "https:
 tags: ["preventive"],
 link: "optik.html",
 protected: false
 },
 {
 title: "Rabun & Perawatan",
 desc: "Kenali rabun jauh/dekat dan langkah perawatannya.",
 img: "https:
 tags: ["disease"],
 link: "rabun.html",
 protected: false
 },
 {
 title: "Tes Ketajaman Penglihatan", 
 desc: "Periksa ketajaman penglihatan dari rumah.",
 img: "https:
 tags: ["test"],
 link: window.__IS_LOGGED_IN__ ? 'mulaites.html' : 'login.php',
 protected: true
 },
 {
 title: "Nutrisi untuk Mata",
 desc: "Makanan dan vitamin untuk kesehatan mata.",
 img: "https:
 tags: ["lifestyle", "preventive"],
 link: "nutrisi.html",
 protected: false
 }
];
function renderCards() {
 const grid = document.getElementById("grid");
 const countEl = document.getElementById("count");
 countEl.textContent = categories.length;
 grid.innerHTML = categories.map(cat => `
 <a href="${cat.link}" aria-label="${cat.title}">
 <article class="card reveal">
 <img src="${cat.img}" alt="${cat.title}" />
 <div class="card-content">
 <h3>${cat.title} ${cat.protected ? '<span class="chip">🔒</span>' : ''}</h3>
 <p>${cat.desc}</p>
 </div>
 </article>
 </a>
 `).join('');
}
document.addEventListener('DOMContentLoaded', function() {
 renderCards();
});
document.getElementById("year").textContent = new Date().getFullYear();
</script>
</body>
<script src="script.js"></script>
</html>