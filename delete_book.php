<?php
require 'auth_check.php';
ensure_logged_in();

// Cek admin
if (!is_admin()) {
    header("Location: user_dashboard.php");
    exit;
}

require 'config.php';

// Cek apakah ada ID buku
if (!isset($_GET['id'])) {
    echo "ID buku tidak ditemukan.";
    exit;
}

$id = intval($_GET['id']);

// Ambil data buku untuk konfirmasi
$sql = "SELECT * FROM books WHERE id = $id";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) === 0) {
    echo "Buku tidak ditemukan.";
    exit;
}

$book = mysqli_fetch_assoc($result);

// Jika tombol konfirmasi hapus ditekan
if (isset($_POST['confirm_delete'])) {

    // Hapus semua peminjaman terkait buku ini (mengatasi FK)
    mysqli_query($conn, "DELETE FROM borrowings WHERE book_id = $id");

    // Hapus file cover jika ada
    if (!empty($book['cover'])) {
        $file = "uploads/" . $book['cover'];
        if (file_exists($file)) {
            unlink($file);
        }
    }

    // Hapus buku
    $delete_sql = "DELETE FROM books WHERE id = $id";
    if (mysqli_query($conn, $delete_sql)) {
        header("Location: books.php?msg=deleted");
        exit;
    } else {
        echo "Gagal menghapus buku: " . mysqli_error($conn);
        exit;
    }
}
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Konfirmasi Hapus Buku</title>
<link rel="stylesheet" href="assets/css/styles.css">
<link rel="stylesheet" href="assets/css/books.css">
<link rel="stylesheet" href="assets/css/delete_book.css">
</head>
<body>

<div class="dashboard">
    <header class="dash-header">
        <h1>Hapus Buku</h1>
        <div class="dash-actions">
            <a class="btn small" href="books.php">Kembali</a>
        </div>
    </header>

   <section class="card">
    <div class="delete-container">

        <h2 class="delete-title">Konfirmasi Penghapusan Buku</h2>
        <p class="delete-text">Apakah Anda yakin ingin menghapus buku berikut?</p>

        <div class="delete-book-box">
            <?php if (!empty($book['cover'])): ?>
                <img src="uploads/<?php echo htmlspecialchars($book['cover']); ?>" 
                     class="delete-cover" 
                     alt="Cover Buku">
            <?php else: ?>
                <div class="delete-cover placeholder">Tidak ada cover</div>
            <?php endif; ?>

            <div class="delete-info">
                <p><strong>Judul:</strong> <?php echo htmlspecialchars($book['title']); ?></p>
                <p><strong>Penulis:</strong> <?php echo htmlspecialchars($book['author']); ?></p>
                <p><strong>Penerbit:</strong> <?php echo htmlspecialchars($book['publisher']); ?></p>
                <p><strong>Tahun:</strong> <?php echo htmlspecialchars($book['year']); ?></p>
            </div>
        </div>

        <form method="POST" class="delete-actions">
            <button type="submit" name="confirm_delete" class="btn-danger-full">Hapus Buku</button>
            <a href="books.php" class="btn-secondary-full">Batal</a>
        </form>

    </div>
</section>
</div>

</body>
</html>
