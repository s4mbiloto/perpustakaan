<?php
// edit_book.php - robust terhadap perbedaan nama kolom (judul/title, penulis/author, dst.)
require 'auth_check.php';
ensure_logged_in();
if (!is_admin()) {
    header('Location: user_dashboard.php');
    exit;
}
require 'config.php';

// ambil id
if (!isset($_GET['id'])) {
    die("ID buku tidak ditemukan.");
}
$id = intval($_GET['id']);

// ambil struktur kolom tabel books
$cols = [];
$colQ = mysqli_query($conn, "SHOW COLUMNS FROM books");
while ($r = mysqli_fetch_assoc($colQ)) $cols[] = $r['Field'];

// helper: cek ada kolom
function col_exists($cols, $names) {
    foreach ((array)$names as $n) if (in_array($n, $cols)) return $n;
    return false;
}

// tentukan nama kolom yang ada (fallback)
$col_title     = col_exists($cols, ['title','judul']);
$col_author    = col_exists($cols, ['author','penulis']);
$col_publisher = col_exists($cols, ['publisher','penerbit']);
$col_year      = col_exists($cols, ['year','tahun']);
$col_stock     = col_exists($cols, ['stock','stok']);
$col_cover     = col_exists($cols, ['cover']); // biasanya 'cover'
$col_sinopsis  = col_exists($cols, ['sinopsis']);

// ambil data buku
$q = mysqli_query($conn, "SELECT * FROM books WHERE id = $id");
if (!$q || mysqli_num_rows($q) == 0) {
    die("Buku tidak ditemukan.");
}
$book = mysqli_fetch_assoc($q);

// proses update jika form disubmit
$errors = [];
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ambil input, gunakan nama form input yang konsisten (kita gunakan bahasa indonesia di form)
    $in_judul    = $_POST['judul']    ?? '';
    $in_penulis  = $_POST['penulis']  ?? '';
    $in_penerbit = $_POST['penerbit'] ?? '';
    $in_tahun    = $_POST['tahun']    ?? '';
    $in_stok     = $_POST['stok']     ?? '';
    $in_sinopsis = $_POST['sinopsis'] ?? '';

    // validasi sederhana
    if (trim($in_judul) === '') $errors[] = 'Judul wajib diisi.';
    if (!is_numeric($in_tahun) || intval($in_tahun) <= 0) $errors[] = 'Tahun tidak valid.';
    if (!is_numeric($in_stok) || intval($in_stok) < 0) $errors[] = 'Stok tidak valid.';

    // handle upload cover bila ada
    $newCoverName = $book[$col_cover] ?? null;
    if ($col_cover && !empty($_FILES['cover']['name']) && $_FILES['cover']['error'] === 0) {
        $ext = strtolower(pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];
        if (!in_array($ext, $allowed)) {
            $errors[] = 'Format cover tidak diperbolehkan (jpg/jpeg/png/gif).';
        } elseif ($_FILES['cover']['size'] > 2 * 1024 * 1024) {
            $errors[] = 'Ukuran cover maksimal 2MB.';
        } else {
            $newCoverName = uniqid('cover_') . '.' . $ext;
            $target = __DIR__ . '/uploads/' . $newCoverName;
            if (!move_uploaded_file($_FILES['cover']['tmp_name'], $target)) {
                $errors[] = 'Gagal mengunggah cover.';
            } else {
                // hapus file lama (jika ada)
                if (!empty($book[$col_cover])) {
                    $old = __DIR__ . '/uploads/' . $book[$col_cover];
                    if (file_exists($old)) @unlink($old);
                }
            }
        }
    }

    if (empty($errors)) {
        // bangun bagian SET untuk query UPDATE hanya untuk kolom yang ada
        $sets = [];
        if ($col_title)     $sets[] = "`$col_title` = '" . mysqli_real_escape_string($conn, $in_judul) . "'";
        if ($col_author)    $sets[] = "`$col_author` = '" . mysqli_real_escape_string($conn, $in_penulis) . "'";
        if ($col_publisher) $sets[] = "`$col_publisher` = '" . mysqli_real_escape_string($conn, $in_penerbit) . "'";
        if ($col_year)      $sets[] = "`$col_year` = " . intval($in_tahun);
        if ($col_stock)     $sets[] = "`$col_stock` = " . intval($in_stok);
        if ($col_sinopsis)  $sets[] = "`$col_sinopsis` = '" . mysqli_real_escape_string($conn, $in_sinopsis) . "'";
        if ($col_cover && $newCoverName !== null) $sets[] = "`$col_cover` = '" . mysqli_real_escape_string($conn, $newCoverName) . "'";

        if (count($sets) === 0) {
            $errors[] = 'Tidak ada kolom yang bisa diupdate di tabel buku.';
        } else {
            $sql = "UPDATE books SET " . implode(', ', $sets) . " WHERE id = $id";
            if (mysqli_query($conn, $sql)) {
                $success = 'Data buku berhasil diperbarui.';
                // reload data
                $q2 = mysqli_query($conn, "SELECT * FROM books WHERE id = $id");
                $book = mysqli_fetch_assoc($q2);
            } else {
                $errors[] = 'Gagal update: ' . mysqli_error($conn);
            }
        }
    }
}

// fungsi bantu ambil nilai field dari $book dengan fallback nama kolom
function get_book_val($book, $names) {
    foreach ((array)$names as $n) {
        if (isset($book[$n])) return $book[$n];
    }
    return '';
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Edit Buku</title>
<link rel="stylesheet" href="assets/css/styles.css">
<link rel="stylesheet" href="assets/css/edit_book.css">
</head>
<body>
  <div class="dashboard">
    <header class="dash-header">
      <h1>Edit Buku</h1>
      <div class="dash-actions">
        <a class="btn small" href="books.php">Kembali</a>
      </div>
    </header>

    <section class="card form-card">
      <?php if (!empty($errors)): ?>
        <div class="msg error"><?php echo implode('<br>', array_map('htmlspecialchars', $errors)); ?></div>
      <?php endif; ?>
      <?php if ($success): ?>
        <div class="msg"><?php echo htmlspecialchars($success); ?></div>
      <?php endif; ?>

      <form method="post" enctype="multipart/form-data">
        <div class="form-group">
          <label>Judul</label>
          <input type="text" name="judul" class="form-control"
                 value="<?php echo htmlspecialchars(get_book_val($book, [$col_title,'title','judul'])); ?>" required>
        </div>

        <div class="form-group">
          <label>Penulis</label>
          <input type="text" name="penulis" class="form-control"
                 value="<?php echo htmlspecialchars(get_book_val($book, [$col_author,'author','penulis'])); ?>">
        </div>

        <div class="form-group">
          <label>Penerbit</label>
          <input type="text" name="penerbit" class="form-control"
                 value="<?php echo htmlspecialchars(get_book_val($book, [$col_publisher,'publisher','penerbit'])); ?>">
        </div>

        <div class="form-group">
          <label>Tahun</label>
          <input type="number" name="tahun" class="form-control"
                 value="<?php echo htmlspecialchars(get_book_val($book, [$col_year,'year','tahun'])); ?>">
        </div>

        <?php if ($col_cover): ?>
        <div class="form-group">
          <label>Cover (jpg/png, max 2MB)</label>
          <input type="file" name="cover" class="form-control" accept="image/*">
          <?php if (!empty($book[$col_cover]) && file_exists(__DIR__.'/uploads/'.$book[$col_cover])): ?>
            <p class="small">Cover saat ini:</p>
            <img src="uploads/<?php echo htmlspecialchars($book[$col_cover]); ?>" alt="cover" style="width:120px;border-radius:6px;">
          <?php endif; ?>
        </div>
        <?php endif; ?>

        <div class="form-group">
          <label>Stok</label>
          <input type="number" name="stok" class="form-control"
                 value="<?php echo htmlspecialchars(get_book_val($book, [$col_stock,'stock','stok']) ); ?>">
        </div>

        <?php if ($col_sinopsis): ?>
        <div class="form-group">
          <label>Sinopsis</label>
          <textarea name="sinopsis" id="sinopsis" class="form-control" rows="6"><?php
            echo htmlspecialchars(get_book_val($book, [$col_sinopsis,'sinopsis']));
          ?></textarea>
        </div>
        <?php endif; ?>

        <button type="submit" class="btn full" name="update">Update Buku</button>
      </form>
    </section>
  </div>
</body>
</html>
