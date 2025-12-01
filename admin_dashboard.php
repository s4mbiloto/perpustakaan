<?php
require 'auth_check.php';
ensure_logged_in();
if (!is_admin()) {
    header('Location: user_dashboard.php');
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin - Dashboard</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <div class="dashboard">
    <header class="dash-header">
      <h1>Dashboard Admin</h1>
      <div class="dash-actions">
        <span>Halo, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
        <a class="btn small" href="logout.php">Logout</a>
      </div>
    </header>

    <section class="card">
      <h3>Ringkasan</h3>
      <p>Selamat datang di panel admin. Dari sini kamu bisa kelola buku dan peminjaman.</p>
      <div class="actions-row">
        <a class="btn" href="books.php">Kelola Buku</a>
        <a class="btn outline" href="add_book.php">Tambah Buku</a>
      </div>
    </section>
  </div>
</body>
</html>
