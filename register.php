<?php
require 'config.php';
if (session_status() == PHP_SESSION_NONE) session_start();

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $msg = 'Isi username dan password.';
    } else {
        // cek username
        $sql = 'SELECT id FROM users WHERE username = ? LIMIT 1';
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, 's', $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        $exists = mysqli_stmt_num_rows($stmt) > 0;
        mysqli_stmt_close($stmt);

        if ($exists) {
            $msg = 'Username sudah dipakai.';
        } else {
            // simpan password plain (TIDAK DI-HASH)
            $sql = 'INSERT INTO users (username, password, role) VALUES (?, ?, "user")';
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, 'ss', $username, $password);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $msg = 'Registrasi berhasil. Silakan login.';
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Register - Perpustakaan</title>
  <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
  <div class="form-container">
    <h2>Daftar</h2>
    <?php if ($msg): ?><div class="msg"><?php echo htmlspecialchars($msg); ?></div><?php endif; ?>
    <form method="post" action="">
      <label>Username</label>
      <input type="text" name="username" required>

      <label>Password</label>
      <input type="password" name="password" required>

      <button type="submit">Daftar</button>
    </form>
    <p>Sudah punya akun? <a href="login.php">Masuk</a></p>
  </div>
</body>
</html>
