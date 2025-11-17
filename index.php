<?php
include 'config.php';

$sql = "SELECT * FROM destinasi ORDER BY created_at DESC LIMIT 6";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Pariwisata Indonesia</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- HEADER -->
    <header class="header">
        <nav class="nav-container">
            <a href="index.php" class="logo">
                <i class="fas fa-map-marked-alt"></i> PariwisataID
            </a>
            <ul class="nav-menu">
                <li><a href="index.php" class="nav-link active"><i class="fas fa-home"></i> Home</a></li>
                <li><a href="#destinasi" class="nav-link"><i class="fas fa-mountain"></i> Destinasi</a></li>
                <li><a href="#promo" class="nav-link"><i class="fas fa-tag"></i> Promo</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li><a href="dashboard.php" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="logout.php" class="nav-link"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php" class="nav-link"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                    <li><a href="register.php" class="nav-link"><i class="fas fa-user-plus"></i> Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="container">
            <h1 class="hero-title">Jelajahi Keindahan <span style="color: #f39c12;">Indonesia</span></h1>
            <p class="hero-subtitle">Temukan destinasi wisata terbaik dari Sabang sampai Merauke dengan pengalaman tak terlupakan</p>
            <div class="hero-buttons">
                <a href="#destinasi" class="btn btn-primary">
                    <i class="fas fa-compass"></i> Jelajahi Sekarang
                </a>
                <a href="#promo" class="btn btn-secondary">
                    <i class="fas fa-gift"></i> Lihat Promo
                </a>
            </div>
        </div>
    </section>

    <!-- PROMO SECTION -->
    <section id="promo" class="features-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Promo Spesial</h2>
                <p class="section-subtitle">Jangan lewatkan penawaran terbaik untuk liburan Anda</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-gift"></i>
                    </div>
                    <h3>First Time Discount</h3>
                    <p>Dapatkan <strong>diskon 20%</strong> untuk pemesanan pertama Anda</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Group Discount</h3>
                    <p><strong>Diskon 15%</strong> untuk grup minimal 5 orang. Perfect untuk family trip!</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h3>Early Bird</h3>
                    <p><strong>Diskon 25%</strong> untuk pemesanan 30 hari sebelum tanggal kunjungan</p>
                </div>
            </div>
        </div>
    </section>

    <!-- DESTINASI POPULER -->
    <section id="destinasi" class="destinasi-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Destinasi Populer</h2>
                <p class="section-subtitle">Temukan tempat wisata terbaik yang wajib Anda kunjungi</p>
            </div>

            <!-- Hot Deal Banner -->
            <div style="background: #f39c12; color: white; padding: 1rem; border-radius: 10px; margin-bottom: 2rem; text-align: center;">
                <h3 style="margin: 0;"><i class="fas fa-fire"></i> HOT DEAL! Booking sekarang dapatkan GRATIS tour guide</h3>
            </div>

            <div class="cards-container">
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                <div class="destinasi-card">
                    <div class="card-image-container">
                        <img src="uploads/images/<?php echo $row['gambar']; ?>" 
                             alt="<?php echo $row['nama']; ?>" 
                             class="card-image"
                             onerror="this.src='https://via.placeholder.com/400x250/4a7c59/ffffff?text=<?php echo urlencode($row['nama']); ?>'">
                    </div>
                    <div class="card-content">
                        <h3 class="card-title"><?php echo $row['nama']; ?></h3>
                        <p class="card-description"><?php echo $row['deskripsi']; ?></p>
                        <div class="card-price">Rp <?php echo number_format($row['harga_tiket'], 0, ',', '.'); ?></div>
                        
                        <!-- Special Offer -->
                        <div style="background: #e8f5e8; padding: 8px; border-radius: 5px; margin: 10px 0; border-left: 3px solid #2e7d32;">
                            <small style="color: #2e7d32;">
                                <i class="fas fa-gift"></i> GRATIS Tour Guide
                            </small>
                        </div>
                        
                        <div class="card-actions">
                            <?php if(isset($_SESSION['user_id'])): ?>
                                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn" style="background: #4a7c59;">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            <?php endif; ?>
                            <a href="<?php echo isset($_SESSION['user_id']) ? 'dashboard.php' : 'register.php'; ?>" class="btn">
                                <i class="fas fa-shopping-cart"></i> Pesan Sekarang
                            </a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>

            <div style="text-align: center; margin-top: 3rem;">
                <a href="<?php echo isset($_SESSION['user_id']) ? 'dashboard.php' : 'register.php'; ?>" class="btn btn-primary" style="padding: 15px 30px;">
                    <i class="fas fa-plus"></i> Lihat Semua Destinasi
                </a>
            </div>
        </div>
    </section>

    <!-- TESTIMONI -->
    <section class="features-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Apa Kata Mereka?</h2>
                <p class="section-subtitle">Testimoni dari pelanggan yang sudah berwisata dengan kami</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div style="text-align: center;">
                        <div style="font-size: 3rem; color: #f39c12; margin-bottom: 1rem;">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p style="font-style: italic; color: #666;">
                            "Pengalaman luar biasa! Tour guide sangat ramah dan profesional. Harga terjangkau dengan kualitas premium."
                        </p>
                        <p style="font-weight: bold; color: #2d5016; margin-top: 1rem;">- Ahmad S</p>
                    </div>
                </div>
                <div class="feature-card">
                    <div style="text-align: center;">
                        <div style="font-size: 3rem; color: #f39c12; margin-bottom: 1rem;">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                        </div>
                        <p style="font-style: italic; color: #666;">
                            "Pelayanan cepat dan memuaskan. Diskon 20% benar-benar membantu menghemat budget liburan keluarga."
                        </p>
                        <p style="font-weight: bold; color: #2d5016; margin-top: 1rem;">- Sari D</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CALL TO ACTION -->
    <section style="background: #2d5016; padding: 4rem 0; text-align: center; color: white;">
        <div class="container">
            <h2 style="margin-bottom: 1rem;">Siap Memulai Petualangan?</h2>
            <p style="margin-bottom: 2rem; opacity: 0.9;">Daftar sekarang dan dapatkan penawaran spesial!</p>
            <a href="register.php" class="btn btn-primary" style="padding: 15px 30px;">
                <i class="fas fa-user-plus"></i> Daftar Sekarang
            </a>
        </div>
    </section>

    <!-- ABOUT -->
    <section id="about" class="about-section">
        <div class="container">
            <div class="about-grid">
                <div class="about-content">
                    <h2>Tentang Pariwisata Indonesia</h2>
                    <p>Kami berkomitmen untuk memperkenalkan keindahan alam dan budaya Indonesia kepada dunia. Dengan koleksi destinasi terbaik dari berbagai penjuru nusantara.</p>
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-top: 2rem;">
                        <div style="text-align: center;">
                            <h3 style="color: #2d5016; font-size: 2rem;">50+</h3>
                            <p>Destinasi Wisata</p>
                        </div>
                        <div style="text-align: center;">
                            <h3 style="color: #2d5016; font-size: 2rem;">10K+</h3>
                            <p>Pengunjung</p>
                        </div>
                        <div style="text-align: center;">
                            <h3 style="color: #2d5016; font-size: 2rem;">34</h3>
                            <p>Provinsi</p>
                        </div>
                    </div>
                </div>
                <div class="about-image">
                    <img src="https://images.unsplash.com/photo-1539367628448-4bc5c9d171c8?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="About Us">
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h3><i class="fas fa-map-marked-alt"></i> PariwisataID</h3>
                    <p>Platform terbaik untuk menemukan destinasi wisata terindah di Indonesia.</p>
                </div>
                <div class="footer-col">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="#destinasi">Destinasi</a></li>
                        <li><a href="#promo">Promo</a></li>
                        <li><a href="#about">Tentang Kami</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Contact Info</h4>
                    <div class="contact-info">
                        <p><i class="fas fa-map-marker-alt"></i> Jakarta, Indonesia</p>
                        <p><i class="fas fa-phone"></i> +62 812-3456-7890</p>
                        <p><i class="fas fa-envelope"></i> info@pariwisataid.com</p>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 PariwisataID. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>