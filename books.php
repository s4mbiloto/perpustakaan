<?php
require 'auth_check.php';
ensure_logged_in();
if (!is_admin()) { 
  header('Location: user_dashboard.php'); 
  exit; 
}
require 'config.php';

$res = mysqli_query($conn, 'SELECT * FROM books ORDER BY created_at DESC');
$books = mysqli_fetch_all($res, MYSQLI_ASSOC);
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Kelola Buku</title>
<link rel="stylesheet" href="assets/css/styles.css">
<link rel="stylesheet" href="assets/css/books.css">
</head>
<body>
  <div class="dashboard">
    <header class="dash-header">
      <h1>Kelola Buku</h1>
      <div class="dash-actions">
        <a class="btn small" href="admin_dashboard.php">Kembali</a>
      </div>
    </header>

    <section class="card">
      <h3>Daftar Buku</h3>
      <table class="book-table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Penerbit</th>
            <th>Tahun</th>
            <th>Stok</th>
            <th>Sinopsis</th>
            <th>Aksi</th> <!-- TAMBAHAN -->
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($books)): ?>
            <?php foreach ($books as $b): ?>
              <tr>
                <td><?php echo htmlspecialchars($b['id']); ?></td>
                <td><?php echo htmlspecialchars($b['title']); ?></td>
                <td><?php echo htmlspecialchars($b['author']); ?></td>
                <td><?php echo htmlspecialchars($b['publisher']); ?></td>
                <td><?php echo htmlspecialchars($b['year']); ?></td>
                <td><?php echo htmlspecialchars($b['stock']); ?></td>
                <td><?php echo htmlspecialchars($b['sinopsis'] ?? '-'); ?></td>
                <td>
                  <!-- TOMBOL AKSI (TAMBAHAN) -->
                  <a class="btn small edit" href="edit_book.php?id=<?php echo $b['id']; ?>">Edit</a>
                  <a class="btn small delete" 
                     href="delete_book.php?id=<?php echo $b['id']; ?>" 
                     onclick="return confirm('Yakin ingin menghapus buku ini?');">
                     Hapus
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="8">Belum ada data buku.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </section>
  </div>
</body>
</html>
