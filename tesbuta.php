<?php
session_start();
if(!isset($_SESSION['username'])){
 header("Location: login.php");
 exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Tes Buta Warna - E-Health Mata</title>
 <link rel="stylesheet" href="style.css">
 <style>
 .user-info {
 background: #e6f7ff;
 padding: 10px 15px;
 border-radius: 8px;
 margin: 10px 0;
 border-left: 4px solid #1677ff;
 }
 </style>
</head>
<body>
 <!-- NAVBAR -->
 <header class="nav" role="banner">
 <div class="wrap">
 <a href="homepage.html" class="logo" aria-label="Eye Monitoring">
 <img src="eye.png" alt="Eye Monitoring Logo" class="logo-img">
 <div>
 <div style="font-weight:700">Eye Monitoring</div>
 <div style="font-size:12px;color:var(--muted)">Panduan & Edukasi Kesehatan Mata</div>
 </div>
 </a>
 <div class="filters" role="toolbar" aria-label="Filter kategori" style="margin-left:auto">
 <div class="user-info">
 👋 <?php echo $_SESSION['username']; ?>
 </div>
 <div class="chip" onclick="location.href='index.php'">Back to Index</div>
 <a href="dashboard.php" class="chip">Dashboard</a>
 <a href="logout.php" class="chip" style="background: #ff4444; color: white;">Logout</a>
 </div>
 </div>
 </header>
 <!-- MAIN CONTENT -->
 <main class="container">
 <div class="user-info">
 <strong>Status:</strong> Anda sudah login sebagai <strong><?php echo $_SESSION['username']; ?></strong>. 
 Anda dapat mengakses tes buta warna secara penuh.
 </div>
 <h1 style="text-align:center; color:#1677ff; margin-bottom:16px;">Tes Buta Warna</h1>
 <p style="text-align:justify; color:#333;">
 Tes buta warna digunakan untuk mengetahui kemampuan mata dalam membedakan warna. Ini penting terutama untuk pekerjaan tertentu dan deteksi dini gangguan penglihatan warna.
 </p>
 <h2 style="color:#0f5ac1; margin-top:24px;">Jenis Buta Warna</h2>
 <ul style="padding-left:20px; color:#444;">
 <li>Buta Warna Merah-Hijau: kesulitan membedakan merah dan hijau.</li>
 <li>Buta Warna Biru-Kuning: kesulitan membedakan biru dan kuning.</li>
 <li>Buta Warna Total: tidak mampu membedakan warna sama sekali.</li>
 </ul>
 <h2 style="color:#0f5ac1; margin-top:24px;">Instruksi Tes</h2>
 <ul style="padding-left:20px; color:#444;">
 <li>Lihat gambar angka dalam lingkaran berwarna di bawah.</li>
 <li>Coba sebutkan angka yang terlihat.</li>
 <li>Jika tidak bisa melihat atau salah angka, kemungkinan ada gangguan penglihatan warna.</li>
 </ul>
 <section class="hero">
 <div class="banner" style="flex-direction:column; text-align:center;">
 <h1>Tes Buta Warna</h1>
 <p style="color:#6b7280; max-width:600px; margin:10px auto;">
 Tes ini menampilkan nomor yang perlu Anda identifikasi dengan benar agar lulus tes ini.
 Lepaskan semua kacamata dengan lensa berwarna. Tes ini mengharuskan Anda menggunakan mata telanjang untuk mendapatkan hasil yang akurat.
 Tingkatkan kecerahan layar Anda ke tingkat tinggi. Pencahayaan redup dapat memengaruhi kemampuan Anda melihat warna secara akurat.
 Untuk hasil yang lebih baik, lakukan tes ini di layar yang lebih besar, seperti tablet atau laptop.
 </p>
 <div class="chip" onclick="location.href='mulaites.html'">Mulai Tes</div>
 </div>
 </section>
 <div class="note" style="background:#e6f7ff; border-left:4px solid #1677ff; padding:12px 16px; border-radius:8px; color:#0050b3; margin-top:20px; text-align:center; font-size:14px;">
 <strong>Status Akses:</strong> ✅ Anda telah login dan dapat mengakses tes buta warna.
 </div>
 </main>
 <footer>
 <div class="footer-content">
 <p>© <span id="year"></span> Eye Monitoring. All rights reserved.</p>
 </div>
 </footer>
 <script>
 document.getElementById("year").textContent = new Date().getFullYear();
 </script>
</body>
</html>