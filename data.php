<?php
// Wajib: Mengatur header agar response dibaca sebagai JSON
header('Content-Type: application/json');

// Konfigurasi koneksi database (sesuaikan jika ada password di XAMPP-mu)
$host = "127.0.0.1"; // Menggunakan IP seringkali lebih stabil di macOS daripada 'localhost'
$user = "root";
$pass = "";
$db   = "db_latihan";

// Membuat koneksi ke MySQL
$conn = new mysqli($host, $user, $pass, $db);

// Cek koneksi
if ($conn->connect_error) {
    // Jika gagal, kirimkan JSON berisi pesan error
    echo json_encode(["error" => "Koneksi database gagal: " . $conn->connect_error]);
    exit;
}

// Query untuk mengambil data profil pertama
$sql = "SELECT nama, pekerjaan, lokasi FROM profil LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Ambil data dalam bentuk associative array
    $data = $result->fetch_assoc();
    
    // Ubah data menjadi JSON dan tampilkan
    echo json_encode($data);
} else {
    // Jika tabel kosong
    echo json_encode(["error" => "Data tidak ditemukan"]);
}

// Tutup koneksi
$conn->close();
?>