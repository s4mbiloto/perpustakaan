<?php
session_start();
require 'config.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Ambil ID buku
if (!isset($_GET['id'])) {
    header("Location: user_dashboard.php");
    exit();
}

$book_id = intval($_GET['id']);
$book_query = mysqli_query($conn, "SELECT * FROM books WHERE id = $book_id LIMIT 1");

if (mysqli_num_rows($book_query) === 0) {
    die("Buku tidak ditemukan.");
}

$book = mysqli_fetch_assoc($book_query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Peminjaman Buku</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Konfirmasi Peminjaman Buku</h2>
    <p class="subtitle">Silakan cek kembali detail buku sebelum meminjam.</p>

    <div class="book-box">
        <img src="<?= $book['cover'] ? 'uploads/'.$book['cover'] : 'assets/img/no-cover.png'; ?>" class="book-cover">

        <div class="book-info">
            <h3><?= htmlspecialchars($book['title']); ?></h3>
            <p><strong>Penulis:</strong> <?= htmlspecialchars($book['author']); ?></p>
            <p><strong>Penerbit:</strong> <?= htmlspecialchars($book['publisher']); ?></p>
            <p><strong>Tahun:</strong> <?= htmlspecialchars($book['year']); ?></p>
            <p><strong>Stok tersedia:</strong> <?= $book['stock']; ?></p>
        </div>
    </div>

    <?php if ($book['stock'] > 0): ?>
        <form action="borrow_book.php" method="POST">
            <input type="hidden" name="book_id" value="<?= $book['id']; ?>">
            <button class="btn primary" type="submit">Konfirmasi Peminjaman</button>
        </form>
    <?php else: ?>
        <p class="warning">Stok buku sedang habis.</p>
    <?php endif; ?>

    <a href="user_dashboard.php" class="btn danger back-btn">Kembali</a>
</div>

</body>
</html>
