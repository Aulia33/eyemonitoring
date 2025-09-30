<?php
session_start();
$conn = new mysqli("localhost", "root", "", "eye_monitoring");
if ($conn->connect_error) {
 die("Koneksi database gagal: " . $conn->connect_error);
}
$error = "";
if($_SERVER['REQUEST_METHOD'] === "POST") {
 $username = trim($_POST['username']);
 $password = $_POST['password'];
 $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
 $stmt->bind_param("s", $username);
 $stmt->execute();
 $res = $stmt->get_result();
 if($res->num_rows === 1){
 $row = $res->fetch_assoc();
 if(password_verify($password, $row['password'])){
 $_SESSION['username'] = $username;
 $_SESSION['user_id'] = $row['id']; 
 header("Location: dashboard.php");
 exit;
 } else {
 $error = "Password salah!";
 }
 } else {
 $error = "Username tidak ditemukan!";
 }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
 <meta charset="UTF-8">
 <title>Login - Eye Monitoring</title>
 <link rel="stylesheet" href="login.css">
</head>
<body>
 <div class="login-container">
 <h2>Login</h2>
 <?php if(!empty($error)): ?>
 <p style="color: red; text-align: center;"><?php echo $error; ?></p>
 <?php endif; ?>
 <form method="POST">
 <div class="input-group">
 <label for="username">Username</label>
 <input type="text" name="username" placeholder="Username" required>
 </div>
 <div class="input-group">
 <label for="password">Password</label>
 <input type="password" name="password" placeholder="Password" required>
 </div>
 <button type="submit">Login</button>
 </form>
 <div style="text-align: center; margin-top: 15px;">
 Belum punya akun? <a href="register.php">Sign Up</a>
 </div>
 </div>
</body>
</html>