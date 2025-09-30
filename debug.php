<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
echo "Testing database connection...<br>";
$conn = new mysqli("localhost", "root", "", "eye_monitoring");
if ($conn->connect_error) {
 die("❌ Database connection failed: " . $conn->connect_error);
} else {
 echo "✅ Database connected successfully!<br>";
}
$result = $conn->query("SHOW TABLES LIKE 'users'");
if ($result->num_rows > 0) {
 echo "✅ Table 'users' exists!<br>";
} else {
 echo "❌ Table 'users' does NOT exist!<br>";
}
$conn->close();
?>