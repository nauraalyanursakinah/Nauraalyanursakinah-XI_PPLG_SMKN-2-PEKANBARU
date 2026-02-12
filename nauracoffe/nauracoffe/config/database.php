<?php
// config/database.php

 $host = "localhost";
 $user = "root"; // default XAMPP
 $password = ""; // default XAMPP
 $db_name = "db_nauracofe";

// Membuat koneksi
 $conn = new mysqli($host, $user, $password, $db_name);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>