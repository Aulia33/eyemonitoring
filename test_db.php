<?php
$conn = new mysqli("localhost", "root", "", "eye_monitoring");
if ($conn->connect_error) {
 die("Koneksi gagal: " . $conn->connect_error);
} else {
 echo "Koneksi database berhasil!";
 $result = $conn->query("SELECT * FROM users");
 echo "<br>Jumlah user: " . $result->num_rows;
}
?>