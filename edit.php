<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$sql = "SELECT * FROM destinasi WHERE id = $id";
$result = mysqli_query($conn, $sql);
$destinasi = mysqli_fetch_assoc($result);

if (!$destinasi) {
    header("Location: dashboard.php");
    exit;
}

$error = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $harga_tiket = mysqli_real_escape_string($conn, $_POST['harga_tiket']);
    
    $gambar = $destinasi['gambar'];
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = "uploads/images/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        if ($gambar && file_exists($target_dir . $gambar)) {
            unlink($target_dir . $gambar);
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
        $update_sql = "UPDATE destinasi SET 
                      nama = '$nama', 
                      lokasi = '$lokasi', 
                      deskripsi = '$deskripsi', 
                      harga_tiket = '$harga_tiket', 
                      gambar = '$gambar' 
                      WHERE id = $id";
        
        if (mysqli_query($conn, $update_sql)) {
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
    <title>Edit Destinasi - Pariwisata</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <header class="header">
        <nav class="nav-container">
            <a href="index.php" class="logo">
                <i class="fas fa-edit"></i> Edit Destinasi
            </a>
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
            </ul>
        </nav>
    </header>

    <div class="form-container">
        <h2 style="text-align: center; margin-bottom: 2rem; color: var(--primary);">
            <i class="fas fa-edit"></i> Edit Destinasi Wisata
        </h2>
        
        <?php if ($error): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="form-group">
                <label for="nama">Nama Destinasi:</label>
                <input type="text" class="form-control" id="nama" name="nama" value="<?php echo $destinasi['nama']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="lokasi">Lokasi:</label>
                <input type="text" class="form-control" id="lokasi" name="lokasi" value="<?php echo $destinasi['lokasi']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="deskripsi">Deskripsi:</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="5" required><?php echo $destinasi['deskripsi']; ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="harga_tiket">Harga Tiket (Rp):</label>
                <input type="number" class="form-control" id="harga_tiket" name="harga_tiket" value="<?php echo $destinasi['harga_tiket']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="gambar">Gambar:</label>
                <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                <?php if ($destinasi['gambar']): ?>
                    <div style="margin-top: 15px; padding: 15px; background: var(--light); border-radius: 10px;">
                        <p style="margin-bottom: 10px; font-weight: 600; color: var(--primary);">
                            <i class="fas fa-image"></i> Gambar saat ini:
                        </p>
                        <img src="uploads/images/<?php echo $destinasi['gambar']; ?>" 
                             alt="Current image" 
                             style="max-width: 200px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                        <p style="margin-top: 10px; color: var(--gray); font-size: 0.9rem;">
                            <?php echo $destinasi['gambar']; ?>
                        </p>
                    </div>
                <?php endif; ?>
            </div>
            
            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn">
                    <i class="fas fa-sync-alt"></i> Update Destinasi
                </button>
                <a href="dashboard.php" class="btn" style="background: var(--gray);">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>
        </form>
    </div>
</body>
</html>