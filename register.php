<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
$conn = new mysqli("localhost", "root", "", "eye_monitoring");
if ($conn->connect_error) {
 die("Koneksi database gagal: " . $conn->connect_error);
}
$error = "";
if($_SERVER['REQUEST_METHOD'] === "POST") {
 $username = trim($_POST['username']);
 $email = trim($_POST['email']);
 $password = $_POST['password'];
 if(empty($username) || empty($password)) {
 $error = "Username dan password harus diisi!";
 } elseif(strlen($password) < 3) {
 $error = "Password harus minimal 3 karakter!";
 } else {
 try {
 $check_sql = "SELECT id FROM users WHERE username = ?";
 $check_stmt = $conn->prepare($check_sql);
 $check_stmt->bind_param("s", $username);
 $check_stmt->execute();
 $check_result = $check_stmt->get_result();
 if($check_result->num_rows > 0){
 $error = "Username sudah terdaftar!";
 } else {
 $hashed_password = password_hash($password, PASSWORD_DEFAULT);
 $insert_sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
 $insert_stmt = $conn->prepare($insert_sql);
 if($insert_stmt) {
 $insert_stmt->bind_param("sss", $username, $email, $hashed_password);
 if($insert_stmt->execute()){
 $user_id = $insert_stmt->insert_id;
 $_SESSION['username'] = $username;
 $_SESSION['user_id'] = $user_id;
 $insert_stmt->close();
 $conn->close();
 header("Location: dashboard.php");
 exit;
 } else {
 $error = "Gagal menyimpan user: " . $insert_stmt->error;
 }
 } else {
 $error = "Error prepare statement: " . $conn->error;
 }
 }
 $check_stmt->close();
 } catch (Exception $e) {
 $error = "Terjadi error: " . $e->getMessage();
 }
 }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Register - Eye Monitoring</title>
 <link rel="stylesheet" href="login.css">
</head>
<body>
 <div class="login-container">
 <h2>Daftar Akun Baru</h2>
 <?php if(!empty($error)): ?>
 <div style="color: red; text-align: center; padding: 10px; background: #ffe6e6; border-radius: 5px; margin-bottom: 15px;">
 <strong>Error:</strong> <?php echo $error; ?>
 </div>
 <?php endif; ?>
 <form method="POST">
 <div class="input-group">
 <label for="username">Username *</label>
 <input type="text" id="username" name="username" placeholder="Masukkan username" required 
 value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
 </div>
 <div class="input-group">
 <label for="email">Email</label>
 <input type="email" id="email" name="email" placeholder="Masukkan email (opsional)"
 value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
 </div>
 <div class="input-group">
 <label for="password">Password *</label>
 <input type="password" id="password" name="password" placeholder="Minimal 3 karakter" required>
 </div>
 <button type="submit">Daftar Sekarang</button>
 </form>
 <div style="text-align: center; margin-top: 15px;">
 Sudah punya akun? <a href="login.php">Login di sini</a>
 </div>
 </div>
</body>
</html>