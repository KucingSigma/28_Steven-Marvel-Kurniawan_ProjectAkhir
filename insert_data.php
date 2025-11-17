<?php
include 'config.php';

$destinasi_data = [
    [
        'nama' => 'Pantai Kuta',
        'lokasi' => 'Bali',
        'deskripsi' => 'Pantai terkenal dengan pemandangan sunset yang indah dan ombak yang cocok untuk berselancar. Destinasi favorit turis domestik dan mancanegara.',
        'harga_tiket' => 15000,
        'gambar' => 'pantaikuta.jpg'
    ],
    [
        'nama' => 'Candi Borobudur', 
        'lokasi' => 'Magelang, Jawa Tengah',
        'deskripsi' => 'Candi Buddha terbesar di dunia yang dibangun pada abad ke-9, warisan budaya UNESCO. Arsitektur megah dengan relief yang menakjubkan.',
        'harga_tiket' => 50000,
        'gambar' => 'borobudur.jpg'
    ],
    [
        'nama' => 'Danau Toba',
        'lokasi' => 'Sumatera Utara', 
        'deskripsi' => 'Danau vulkanik terbesar di Indonesia dengan pulau Samosir di tengahnya. Pemandangan alam yang memukau dan budaya Batak yang kaya.',
        'harga_tiket' => 20000,
        'gambar' => 'danautoba.jpg'
    ]
];

// Hapus data lama
mysqli_query($conn, "DELETE FROM destinasi");

// Insert data baru
foreach ($destinasi_data as $data) {
    $sql = "INSERT INTO destinasi (nama, lokasi, deskripsi, harga_tiket, gambar) 
            VALUES ('{$data['nama']}', '{$data['lokasi']}', '{$data['deskripsi']}', '{$data['harga_tiket']}', '{$data['gambar']}')";
    mysqli_query($conn, $sql);
}

echo "<!DOCTYPE html>
<html>
<head>
    <title>Data Berhasil Diinsert</title>
    <link rel='stylesheet' href='style.css'>
    <link href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css' rel='stylesheet'>
</head>
<body>
    <div class='form-container' style='text-align: center;'>
        <h1 style='color: var(--success); margin-bottom: 1rem;'>
            <i class='fas fa-check-circle'></i> Data berhasil diinsert!
        </h1>
        <p style='color: var(--gray); margin-bottom: 2rem;'>3 destinasi sudah ditambahkan ke database dengan foto.</p>
        <div style='display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;'>
            <a href='index.php' class='btn btn-primary'>
                <i class='fas fa-home'></i> Lihat Website
            </a>
            <a href='dashboard.php' class='btn' style='background: var(--secondary);'>
                <i class='fas fa-tachometer-alt'></i> Ke Dashboard
            </a>
        </div>
    </div>
</body>
</html>";
?>