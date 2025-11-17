<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $harga_tiket = mysqli_real_escape_string($conn, $_POST['harga_tiket']);
    
    $gambar = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = "uploads/images/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $gambar = basename($_FILES["gambar"]["name"]);
        $target_file = $target_dir . $gambar;
        
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($imageFileType, $allowed_types)) {
            move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file);
        } else {
            $error = "Hanya file JPG, JPEG, PNG & GIF yang diizinkan.";
        }
    }
    
    if (!$error) {
        $sql = "INSERT INTO destinasi (nama, lokasi, deskripsi, harga_tiket, gambar) 
                VALUES ('$nama', '$lokasi', '$deskripsi', '$harga_tiket', '$gambar')";
        
        if (mysqli_query($conn, $sql)) {
            header("Location: dashboard.php?success=1");
            exit;
        } else {
            $error = "Terjadi kesalahan: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Destinasi - Pariwisata</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <header class="header">
        <nav class="nav-container">
            <a href="index.php" class="logo">
                <i class="fas fa-plus"></i> Tambah Destinasi
            </a>
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
            </ul>
        </nav>
    </header>

    <div class="form-container">
        <h2 style="text-align: center; margin-bottom: 2rem; color: var(--primary);">
            <i class="fas fa-plus-circle"></i> Tambah Destinasi Baru
        </h2>
        
        <?php if ($error): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="form-group">
                <label for="nama">Nama Destinasi:</label>
                <input type="text" class="form-control" id="nama" name="nama" required placeholder="Masukkan nama destinasi">
            </div>
            
            <div class="form-group">
                <label for="lokasi">Lokasi:</label>
                <input type="text" class="form-control" id="lokasi" name="lokasi" required placeholder="Masukkan lokasi destinasi">
            </div>
            
            <div class="form-group">
                <label for="deskripsi">Deskripsi:</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="5" required placeholder="Masukkan deskripsi destinasi"></textarea>
            </div>
            
            <div class="form-group">
                <label for="harga_tiket">Harga Tiket (Rp):</label>
                <input type="number" class="form-control" id="harga_tiket" name="harga_tiket" required placeholder="Masukkan harga tiket">
            </div>
            
            <div class="form-group">
                <label for="gambar">Gambar:</label>
                <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                <small style="color: var(--gray); margin-top: 5px; display: block;">
                    Format yang didukung: JPG, JPEG, PNG, GIF
                </small>
            </div>
            
            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn">
                    <i class="fas fa-save"></i> Simpan Destinasi
                </button>
                <a href="dashboard.php" class="btn" style="background: var(--gray);">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</body>
</html>