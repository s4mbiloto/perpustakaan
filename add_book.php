<?php
require 'auth_check.php';
ensure_logged_in();
if (!is_admin()) { 
    header('Location: user_dashboard.php'); 
    exit; 
}
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $publisher = trim($_POST['publisher'] ?? '');
    $year = (int)($_POST['year'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 1);
    $sinopsis = trim($_POST['sinopsis'] ?? ''); // 🆕 Tambahan sinopsis

    // Handle cover upload safely (basic)
    $coverName = null;
    if (!empty($_FILES['cover']['name']) && $_FILES['cover']['error'] === 0) {
        $ext = pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg','jpeg','png'];
        if (in_array(strtolower($ext), $allowed) && $_FILES['cover']['size'] <= 2 * 1024 * 1024) {
            $coverName = uniqid('cover_') . '.' . $ext;
            move_uploaded_file($_FILES['cover']['tmp_name'], __DIR__ . '/uploads/' . $coverName);
        }
    }

    // 🆕 Query disesuaikan untuk menambah sinopsis
    $stmt = mysqli_prepare(
        $conn,
        'INSERT INTO books (title, author, publisher, year, cover, stock, sinopsis) VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    mysqli_stmt_bind_param($stmt, 'sssisis', $title, $author, $publisher, $year, $coverName, $stock, $sinopsis);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header('Location: books.php');
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Tambah Buku</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <div class="dashboard">
    <header class="dash-header">
      <h1>Tambah Buku</h1>
      <div class="dash-actions">
        <a class="btn small" href="books.php">Kembali</a>
      </div>
    </header>

    <section class="card">
      <form method="post" enctype="multipart/form-data">
        <label>Judul</label>
        <input name="title" required>

        <label>Penulis</label>
        <input name="author">

        <label>Penerbit</label>
        <input name="publisher">

        <label>Tahun</label>
        <input name="year" type="number" min="1000" max="9999">

        <label>Cover (jpg/png, max 2MB)</label>
        <input type="file" name="cover">

        <label>Stok</label>
        <input name="stock" type="number" value="1" min="0">

        <!-- 🆕 Tambahan form sinopsis -->
        <label>Sinopsis</label>
        <input name="sinopsis" rows="5" placeholder>

        <button type="submit" class="btn">Simpan</button>
      </form>
    </section>
  </div>
</body>
</html>
