// config/database.php
<?php
// --- KONFIGURASI UNTUK KOMPUTER LOCAL (XAMPP) ---
 $host = 'localhost';
 $dbname = 'nauracoffe.sql'; // <-- Ganti dengan nama yang Anda buat di phpMyAdmin
 $user = 'root';
 $pass = ''; // <-- Kosongkan untuk XAMPP
// --- AKHIR DARI KONFIGURASI ---

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
?>