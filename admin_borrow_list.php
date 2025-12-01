<?php
require 'auth_check.php';
require 'config.php';
ensure_logged_in();

if (!is_admin()) { 
    header("Location: user_dashboard.php");
    exit;
}

$sql = "SELECT b.title, u.username, br.borrow_date 
        FROM borrowings br
        JOIN books b ON br.book_id = b.id
        JOIN users u ON br.user_id = u.id
        ORDER BY br.borrow_date DESC";

$data = mysqli_query($conn, $sql);
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Daftar Peminjaman</title>
<link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<div class="dashboard">
  <header class="dash-header">
    <h1>Daftar Peminjaman</h1>
    <a class="btn small" href="admin_dashboard.php">Kembali</a>
  </header>

  <section class="card">
    <table class="table">
      <tr>
        <th>Judul Buku</th>
        <th>Peminjam</th>
        <th>Tanggal Pinjam</th>
      </tr>

      <?php while ($row = mysqli_fetch_assoc($data)): ?>
      <tr>
        <td><?php echo htmlspecialchars($row['title']); ?></td>
        <td><?php echo htmlspecialchars($row['username']); ?></td>
        <td><?php echo htmlspecialchars($row['borrow_date']); ?></td>
      </tr>
      <?php endwhile; ?>
    </table>
  </section>
</div>
</body>
</html>
