<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $delete_sql = "DELETE FROM destinasi WHERE id = $id";
    mysqli_query($conn, $delete_sql);
    header("Location: dashboard.php");
    exit;
}

$sql = "SELECT * FROM destinasi ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Pariwisata</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <header class="header">
        <nav class="nav-container">
            <a href="index.php" class="logo">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="tambah.php" class="nav-link">
                    <i class="fas fa-plus"></i> Tambah Destinasi
                </a></li>
                <li><span style="color: white;">
                    <i class="fas fa-user"></i> Halo, <?php echo $_SESSION['username']; ?>
                </span></li>
                <li><a href="logout.php">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a></li>
            </ul>
        </nav>
    </header>

    <main class="table-container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
            <h2 style="color: var(--primary);">
                <i class="fas fa-map-marked-alt"></i> Kelola Destinasi Wisata
            </h2>
            <a href="tambah.php" class="btn">
                <i class="fas fa-plus"></i> Tambah Destinasi Baru
            </a>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="success-message">
                <i class="fas fa-check-circle"></i> Data berhasil disimpan!
            </div>
        <?php endif; ?>

        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Destinasi</th>
                    <th>Lokasi</th>
                    <th>Harga Tiket</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td style="font-weight: 600; color: var(--primary);"><?php echo $row['nama']; ?></td>
                    <td><?php echo $row['lokasi']; ?></td>
                    <td style="font-weight: 600; color: var(--accent);">Rp <?php echo number_format($row['harga_tiket'], 0, ',', '.'); ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn" style="background: var(--secondary); padding: 8px 15px; font-size: 0.9rem;">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="dashboard.php?delete=<?php echo $row['id']; ?>" class="btn" style="background: var(--danger); padding: 8px 15px; font-size: 0.9rem;" onclick="return confirm('Yakin ingin menghapus?')">
                            <i class="fas fa-trash"></i> Hapus
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </main>
</body>
</html>