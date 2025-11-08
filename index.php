<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMKN 2 Bangkalan - Sekolah Menengah Kejuruan Negeri 2 Bangkalan</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <img src="assets/images/logo.png" alt="SMKN 2 Bangkalan" class="logo">
                <span class="logo-text">SMKN 2 Bangkalan</span>
            </div>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="index.php" class="nav-link active">Beranda</a>
                </li>
                <li class="nav-item">
                    <a href="tentang.php" class="nav-link">Tentang</a>
                </li>
                <li class="nav-item">
                    <a href="program.php" class="nav-link">Program Kejuruan</a>
                </li>
                <li class="nav-item">
                    <a href="guru.php" class="nav-link">Guru & Staf</a>
                </li>
                <li class="nav-item">
                    <a href="berita.php" class="nav-link">Berita</a>
                </li>
                <li class="nav-item">
                    <a href="kontak.php" class="nav-link">Kontak</a>
                </li>
            </ul>
            <div class="hamburger">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1 class="hero-title">Selamat Datang di SMKN 2 Bangkalan</h1>
            <p class="hero-subtitle">Mencetak Generasi Unggul dan Berkarakter untuk Masa Depan Indonesia</p>
            <div class="hero-buttons">
                <a href="program.php" class="btn btn-primary">Lihat Program</a>
                <a href="tentang.php" class="btn btn-secondary">Pelajari Lebih Lanjut</a>
            </div>
        </div>
        <div class="hero-image">
            <img src="assets/images/hero-school.jpg" alt="SMKN 2 Bangkalan">
        </div>
    </section>

    <!-- Quick Info Section -->
    <section class="quick-info">
        <div class="container">
            <div class="info-grid">
                <div class="info-card">
                    <div class="info-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="info-content">
                        <h3>1500+</h3>
                        <p>Siswa Aktif</p>
                    </div>
                </div>
                <div class="info-card">
                    <div class="info-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="info-content">
                        <h3>12</h3>
                        <p>Program Kejuruan</p>
                    </div>
                </div>
                <div class="info-card">
                    <div class="info-icon">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <div class="info-content">
                        <h3>120+</h3>
                        <p>Guru & Staf</p>
                    </div>
                </div>
                <div class="info-card">
                    <div class="info-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <div class="info-content">
                        <h3>25+</h3>
                        <p>Tahun Berpengalaman</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Latest News Section -->
    <section class="latest-news">
        <div class="container">
            <div class="section-header">
                <h2>Berita Terkini</h2>
                <p>Informasi terbaru dari SMKN 2 Bangkalan</p>
            </div>
            <div class="news-grid">
                <?php
                // Sample news data - in real implementation, this would come from database
                $news = [
                    [
                        'title' => 'Pembukaan PPDB Tahun Ajaran 2024/2025',
                        'date' => '2024-01-15',
                        'excerpt' => 'Pendaftaran Peserta Didik Baru (PPDB) untuk tahun ajaran 2024/2025 telah dibuka. Daftarkan diri Anda sekarang!',
                        'image' => 'assets/images/news1.jpg'
                    ],
                    [
                        'title' => 'Prestasi Siswa di Lomba Kompetensi Siswa Nasional',
                        'date' => '2024-01-10',
                        'excerpt' => 'Siswa SMKN 2 Bangkalan berhasil meraih juara 2 dalam Lomba Kompetensi Siswa Nasional bidang Teknologi.',
                        'image' => 'assets/images/news2.jpg'
                    ],
                    [
                        'title' => 'Workshop Kewirausahaan untuk Siswa Kelas XII',
                        'date' => '2024-01-05',
                        'excerpt' => 'Program workshop kewirausahaan dilaksanakan untuk mempersiapkan siswa menghadapi dunia kerja dan bisnis.',
                        'image' => 'assets/images/news3.jpg'
                    ]
                ];

                foreach ($news as $item) {
                    echo '<div class="news-card">';
                    echo '<div class="news-image">';
                    echo '<img src="' . $item['image'] . '" alt="' . $item['title'] . '">';
                    echo '</div>';
                    echo '<div class="news-content">';
                    echo '<div class="news-date">' . date('d M Y', strtotime($item['date'])) . '</div>';
                    echo '<h3>' . $item['title'] . '</h3>';
                    echo '<p>' . $item['excerpt'] . '</p>';
                    echo '<a href="berita.php" class="read-more">Baca Selengkapnya</a>';
                    echo '</div>';
                    echo '</div>';
                }
                ?>
            </div>
            <div class="section-footer">
                <a href="berita.php" class="btn btn-outline">Lihat Semua Berita</a>
            </div>
        </div>
    </section>

    <!-- Program Highlights -->
    <section class="program-highlights">
        <div class="container">
            <div class="section-header">
                <h2>Program Unggulan</h2>
                <p>Program kejuruan yang menjadi andalan SMKN 2 Bangkalan</p>
            </div>
            <div class="program-grid">
                <div class="program-card">
                    <div class="program-icon">
                        <i class="fas fa-laptop-code"></i>
                    </div>
                    <h3>Teknik Komputer & Jaringan</h3>
                    <p>Mempelajari jaringan komputer, sistem operasi, dan pemrograman dasar.</p>
                </div>
                <div class="program-card">
                    <div class="program-icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <h3>Teknik Kendaraan Ringan</h3>
                    <p>Spesialisasi dalam perawatan dan perbaikan kendaraan bermotor.</p>
                </div>
                <div class="program-card">
                    <div class="program-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                    <h3>Teknik Mesin</h3>
                    <p>Keahlian dalam operasi dan perawatan mesin industri.</p>
                </div>
                <div class="program-card">
                    <div class="program-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h3>Teknik Instalasi Tenaga Listrik</h3>
                    <p>Instalasi dan perawatan sistem kelistrikan bangunan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-logo">
                        <img src="assets/images/logo.png" alt="SMKN 2 Bangkalan">
                        <h3>SMKN 2 Bangkalan</h3>
                    </div>
                    <p>Mencetak generasi unggul dan berkarakter untuk masa depan Indonesia yang gemilang.</p>
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
                <div class="footer-section">
                    <h4>Menu Utama</h4>
                    <ul>
                        <li><a href="index.php">Beranda</a></li>
                        <li><a href="tentang.php">Tentang</a></li>
                        <li><a href="program.php">Program Kejuruan</a></li>
                        <li><a href="guru.php">Guru & Staf</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Informasi</h4>
                    <ul>
                        <li><a href="berita.php">Berita</a></li>
                        <li><a href="kontak.php">Kontak</a></li>
                        <li><a href="#">PPDB</a></li>
                        <li><a href="#">Kalender Akademik</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Kontak</h4>
                    <div class="contact-info">
                        <p><i class="fas fa-map-marker-alt"></i> Jl. Raya Socah No. 123, Bangkalan, Jawa Timur</p>
                        <p><i class="fas fa-phone"></i> (031) 3091234</p>
                        <p><i class="fas fa-envelope"></i> info@smkn2bangkalan.sch.id</p>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 SMKN 2 Bangkalan. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>
