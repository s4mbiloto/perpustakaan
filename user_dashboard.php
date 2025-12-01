<?php
require 'auth_check.php';
require 'config.php';
ensure_logged_in();

// Ambil data buku
$sql = "SELECT * FROM books";
$result = mysqli_query($conn, $sql);
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Dashboard Pengguna</title>
  <link rel="stylesheet" href="assets/css/styles.css">

  <style>
    .book-card {
        position: relative;
        z-index: 1;
    }
    .book-card img {
        position: relative;
        z-index: 0;
    }
    .book-info, .book-info .btn {
        position: relative;
        z-index: 5;
    }
    .btn {
        pointer-events: auto !important;
    }
  </style>

</head>
<body>
  <div class="dashboard">
    <header class="dash-header">
      <h1>Dashboard Pengguna</h1>
      <div class="dash-actions">
        <span>Halo, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
        <a class="btn small" href="logout.php">Logout</a>
      </div>
    </header>

    <section class="card">
      <h3>Daftar Buku</h3>
      <p>Lihat semua koleksi buku yang tersedia di perpustakaan.</p>

      <div class="book-grid">
        <?php if (mysqli_num_rows($result) > 0): ?>
          <?php while ($buku = mysqli_fetch_assoc($result)): ?>
            <div class="book-card">
              <img src="<?php echo $buku['cover'] ? 'uploads/' . htmlspecialchars($buku['cover']) : 'assets/img/no-cover.png'; ?>" alt="Cover Buku">
              <div class="book-info">
                <h4><?php echo htmlspecialchars($buku['title']); ?></h4>
                <p><strong>Penulis:</strong> <?php echo htmlspecialchars($buku['author']); ?></p>
                <p><strong>Penerbit:</strong> <?php echo htmlspecialchars($buku['publisher']); ?></p>
                <p><strong>Tahun:</strong> <?php echo htmlspecialchars($buku['year']); ?></p>
                <p><strong>Stok:</strong> <?php echo htmlspecialchars($buku['stock']); ?></p>

                <?php if (!empty($buku['sinopsis'])): ?>
                <p><strong>Sinopsis:</strong> <?php echo nl2br(htmlspecialchars($buku['sinopsis'])); ?></p>
                <?php endif; ?>

                <!-- FORM POST PINJAM BUKU -->
                <?php if ($buku['stock'] > 0): ?>
                  <form action="borrow_book.php" method="POST">
                    <input type="hidden" name="book_id" value="<?php echo $buku['id']; ?>">
                    <button type="submit" class="btn" style="z-index:999;">Pinjam Buku</button>
                  </form>
                <?php else: ?>
                  <button class="btn disabled" disabled>Stok Habis</button>
                <?php endif; ?>

              </div>
            </div>
          <?php endwhile; ?>
        <?php else: ?>
          <p style="margin-top:15px;">Belum ada buku yang tersedia.</p>
        <?php endif; ?>
      </div>
    </section>
  </div>
</body>
</html>
