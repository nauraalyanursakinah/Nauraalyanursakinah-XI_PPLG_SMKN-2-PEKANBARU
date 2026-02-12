<?php
 $page_title = "Kelola Menu";
require_once '../includes/header.php';
require_once '../config/database.php';

// Proses Hapus
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    // Sebelum menghapus, ambil nama gambar untuk dihapus dari folder
    $stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();
    if ($product) {
        unlink("../assets/images/" . $product['image']); // Hapus file gambar
    }

    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: menu.php");
    exit();
}

// Proses Tambah/Edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category_id = $_POST['category_id'];
    $image = $_FILES['image']['name'];
    $target = "../assets/images/" . basename($image);

    // Handle image upload
    if (!empty($image) && move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        // Jika gambar baru diupload
        $image_sql = ", image = ?";
    } else {
        // Jika tidak ada gambar baru diupload
        $image_sql = "";
        $image = null; // Set ke null agar tidak mengupdate gambar
    }

    if (isset($_POST['id'])) { // Edit
        $id = $_POST['id'];
        if ($image) {
            $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, category_id = ?, image = ? WHERE id = ?");
            $stmt->bind_param("sdisi", $name, $price, $category_id, $image, $id);
        } else {
            $stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, category_id = ? WHERE id = ?");
            $stmt->bind_param("sdii", $name, $price, $category_id, $id);
        }
    } else { // Tambah
        if (empty($image)) {
            die("Error: Gambar harus diunggah untuk produk baru.");
        }
        $stmt = $conn->prepare("INSERT INTO products (name, price, category_id, image) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sdis", $name, $price, $category_id, $image);
    }
    $stmt->execute();
    header("Location: menu.php");
    exit();
}

// Ambil data produk dan kategori
 $products = $conn->query("SELECT p.*, c.name as category_name FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.name ASC");
 $categories = $conn->query("SELECT * FROM categories ORDER BY name ASC");
?>

<div class="breadcrumb">
    <a href="dashboard.php">Dashboard</a> / Kelola Menu
</div>

<h1>Kelola Menu</h1>

<!-- Form Tambah/Edit -->
<div class="form-tambah">
    <h3>Tambah Produk Baru</h3>
    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Nama Produk</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>Harga</label>
            <input type="number" name="price" required>
        </div>
        <div class="form-group">
            <label>Kategori</label>
            <select name="category_id" required>
                <option value="">-- Pilih Kategori --</option>
                <?php while($cat = $categories->fetch_assoc()): ?>
                <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Gambar Produk</label>
            <input type="file" name="image" accept="image/*" required>
        </div>
        <button type="submit" class="btn" style="background-color: #28a745;">Tambah</button>
    </form>
</div>

<!-- Tabel Data -->
<table class="table">
    <thead>
        <tr>
            <th>Gambar</th>
            <th>Nama Produk</th>
            <th>Harga</th>
            <th>Kategori</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $products->fetch_assoc()): ?>
        <tr>
            <td><img src="../assets/images/<?php echo htmlspecialchars($row['image']); ?>" width="50" alt="gambar"></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td>Rp <?php echo number_format($row['price'], 0, ',', '.'); ?></td>
            <td><?php echo htmlspecialchars($row['category_name']); ?></td>
            <td>
                <!-- Untuk tombol edit, Anda bisa membuat modal atau halaman terpisah -->
                <a href="#" class="btn btn-edit">Edit</a>
                <a href="menu.php?hapus=<?php echo $row['id']; ?>" class="btn btn-hapus" onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>