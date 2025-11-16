<?php
// Pastikan parameter id dikirim lewat URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: ID tidak ditemukan di URL.");
}

$id = (int) $_GET['id']; // pastikan id berupa angka

// Sesuaikan dengan setting MySQL kamu
$servername = "localhost";
$username = "root";
$password = ""; // kosongkan jika default XAMPP
$dbname = "latihan_8";

// Membuat koneksi
$conn = new mysqli($servername, $username, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// DELETE query
$sql = "DELETE FROM data_kecamatan WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    echo "Record deleted successfully";
} else {
    echo "Error: " . $conn->error;
}

// Tutup koneksi
$conn->close();

// Balik ke index
header("Location: index.php");
exit();
?>