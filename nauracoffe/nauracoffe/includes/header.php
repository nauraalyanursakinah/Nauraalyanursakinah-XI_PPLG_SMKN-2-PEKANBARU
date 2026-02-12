<?php
session_start();
// Cek apakah user sudah login
if (!isset($_SESSION['login'])) {
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Nauracofe</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .main-header { background: var(--white-color); padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
        .main-header h1 { color: var(--primary-color); }
        .user-info { color: var(--text-color); }
        .user-info a { color: #dc3545; text-decoration: none; margin-left: 15px; }
        .container { padding: 20px; }
        .breadcrumb { margin-bottom: 20px; color: #666; }
        .breadcrumb a { text-decoration: none; color: var(--primary-color); }
    </style>
</head>
<body>
    <header class="main-header">
        <h1>Nauracofe</h1>
        <div class="user-info">
            <span>Halo, <?php echo htmlspecialchars($_SESSION['username']); ?> (<?php echo ucfirst($_SESSION['role']); ?>)</span>
            <a href="../logout.php">Logout</a>
        </div>
    </header>
    <main class="container">