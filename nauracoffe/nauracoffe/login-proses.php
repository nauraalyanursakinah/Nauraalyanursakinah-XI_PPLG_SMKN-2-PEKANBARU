<?php
session_start();
require_once 'config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Untuk sementara, kita cek dengan password biasa. Nanti ganti dengan password_verify()
    // $sql = "SELECT * FROM users WHERE username = ? AND password = ?";
    // $stmt = $conn->prepare($sql);
    // $stmt->bind_param("ss", $username, $password);
    
    // Lebih aman: cek username dulu, lalu verifikasi password
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // Ganti ini dengan password_verify($password, $user['password']) jika password sudah di-hash
        if ($password === $user['password']) { 
            $_SESSION['login'] = true;
            $_SESSION['id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] == 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: kasir/kasir.php");
            }
            exit();
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
    header("Location: index.php?error=" . urlencode($error));
    exit();
}
?>