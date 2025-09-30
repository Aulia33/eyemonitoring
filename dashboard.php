<?php
session_start();
if(!isset($_SESSION['username'])){
 header("Location: login.php");
 exit;
}
$conn = new mysqli("localhost", "root", "", "eye_monitoring");
if ($conn->connect_error) {
 die("Koneksi database gagal: " . $conn->connect_error);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
 <meta charset="UTF-8">
 <title>Dashboard</title>
 <link rel="stylesheet" href="login.css">
 <style>
 .dashboard-container {
 background: #fff;
 padding: 30px;
 border-radius: 12px;
 width: 400px;
 box-shadow: 0 8px 20px rgba(0,0,0,0.15);
 text-align: center;
 }
 .welcome-message {
 color: #333;
 margin-bottom: 20px;
 }
 .logout-btn {
 display: inline-block;
 padding: 10px 20px;
 background: #ff4444;
 color: white;
 text-decoration: none;
 border-radius: 8px;
 margin-top: 20px;
 }
 .logout-btn:hover {
 background: #cc0000;
 }
 .user-info {
 background: #f8f9fa;
 padding: 15px;
 border-radius: 8px;
 margin: 15px 0;
 text-align: left;
 }
 </style>
</head>
<body>
 <div class="dashboard-container">
 <h2>Dashboard</h2>
 <div class="welcome-message">
 <h3>Selamat datang, <?php echo $_SESSION['username']; ?>! 🎉</h3>
 <p>Anda berhasil login ke sistem Eye Monitoring</p>
 </div>
 <?php
 if(isset($_SESSION['user_id'])) {
 $user_id = $_SESSION['user_id'];
 $stmt = $conn->prepare("SELECT username, email, created_at FROM users WHERE id = ?");
 $stmt->bind_param("i", $user_id);
 $stmt->execute();
 $user_query = $stmt->get_result();
 if($user_query && $user_query->num_rows > 0) {
 $user_data = $user_query->fetch_assoc();
 echo '<div class="user-info">';
 echo "<p><strong>Username:</strong> " . htmlspecialchars($user_data['username']) . "</p>";
 echo "<p><strong>Email:</strong> " . htmlspecialchars($user_data['email']) . "</p>";
 echo "<p><strong>Bergabung sejak:</strong> " . date('d M Y', strtotime($user_data['created_at'])) . "</p>";
 echo '</div>';
 } else {
 echo '<p style="color: orange;">Info user tidak ditemukan di database</p>';
 }
 } else {
 echo '<p style="color: orange;">User ID tidak tersedia di session</p>';
 }
 ?>
 <a href="logout.php" class="logout-btn">Logout</a>
 </div>
</body>
</html>