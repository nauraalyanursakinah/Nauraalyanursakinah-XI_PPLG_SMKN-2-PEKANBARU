<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}
require_once '../config/database.php';

// Proses Hapus
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: kategori.php");
    exit();
}

// Proses Tambah/Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    if (isset($_POST['id'])) { // Edit
        $id = $_POST['id'];
        $stmt = $conn->prepare("UPDATE categories SET name = ? WHERE id = ?");
        $stmt->bind_param("si", $name, $id);
    } else { // Tambah
        $stmt = $conn->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->bind_param("s", $name);
    }
    $stmt->execute();
    header("Location: kategori.php");
    exit();
}

 $categories = $conn->query("SELECT * FROM categories ORDER BY name ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Kelola Kategori - Nauracofe</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        /* Tambahkan style untuk tabel dan form di sini */
        .container { padding: 20px; }
        .table { width: 100%; border-collapse: collapse; background: white; }
        .table th, .table td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        .table th { background-color: var(--primary-color); color: white; }
        .btn { padding: 8px 12px; text-decoration: none; color: white; border-radius: 4px; }
        .btn-edit { background-color: #ffc107; }
        .btn-hapus { background-color: #dc3545; }
        .form-tambah { background: white; padding: 20px; margin-bottom: 20px; border-radius: 8px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; }
        .form-group input { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Kelola Kategori</h1>
        <a href="dashboard.php" style="margin-bottom: 20px; display: inline-block;">&laquo; Kembali ke Dashboard</a>

        <div class="form-tambah">
            <h3>Tambah Kategori Baru</h3>
            <form method="POST">
                <div class="form-group">
                    <label>Nama Kategori</label>
                    <input type="text" name="name" required>
                </div>
                <button type="submit" class="btn" style="background-color: #28a745;">Tambah</button>
            </form>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $categories->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                    <td>
                        <a href="kategori.php?hapus=<?php echo $row['id']; ?>" class="btn btn-hapus" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>