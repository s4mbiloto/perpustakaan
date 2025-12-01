<?php
session_start();
require 'config.php';

// Cek login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = intval($_SESSION['user_id']);

// Ambil peminjaman user
$sql = "
    SELECT b.title, b.author, br.borrow_date, br.return_date 
    FROM borrowings br
    JOIN books b ON br.book_id = b.id
    WHERE br.user_id = $user_id
    ORDER BY br.borrow_date DESC
";

$result = mysqli_query($conn, $sql);
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Peminjaman</title>
    <link rel="stylesheet" href="assets/css/styles.css">

    <style>
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .table th, .table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        .table th {
            background: #f3f3f3;
        }

        .status-pinjam {
            color: green;
            font-weight: bold;
        }

        .status-kembali {
            color: gray;
            font-weight: bold;
        }

        .btn-back {
            margin-top: 20px;
            display: inline-block;
        }
    </style>
</head>
<body>

<div class="dashboard">
    <header class="dash-header">
        <h1>Riwayat Peminjaman</h1>
        <div class="dash-actions">
            <span>Halo, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
            <a class="btn small" href="user_dashboard.php">Dashboard</a>
            <a class="btn small" href="logout.php">Logout</a>
        </div>
    </header>

    <section class="card">
        <h3>Daftar Buku yang Kamu Pinjam</h3>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <table class="table">
                <tr>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Tanggal Pinjam</th>
                    <th>Status</th>
                </tr>

                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td><?php echo htmlspecialchars($row['author']); ?></td>
                        <td><?php echo $row['borrow_date']; ?></td>
                        <td>
                            <?php if ($row['return_date'] === NULL): ?>
                                <span class="status-pinjam">Sedang Dipinjam</span>
                            <?php else: ?>
                                <span class="status-kembali">Dikembalikan</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </table>

        <?php else: ?>
            <p>Kamu belum pernah meminjam buku.</p>
        <?php endif; ?>

        <a href="user_dashboard.php" class="btn btn-back">⬅ Kembali ke Dashboard</a>
    </section>
</div>

</body>
</html>
