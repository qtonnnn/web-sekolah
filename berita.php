<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita & Pengumuman - SMKN 2 Bangkalan</title>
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
                    <a href="index.php" class="nav-link">Beranda</a>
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
                    <a href="berita.php" class="nav-link active">Berita</a>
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

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Berita & Pengumuman</h1>
            <p>Informasi terkini dan pengumuman penting dari SMKN 2 Bangkalan</p>
        </div>
    </section>

    <!-- News Categories -->
    <section class="news-categories">
        <div class="container">
            <div class="category-filters">
                <button class="filter-btn active" data-category="all">Semua Berita</button>
                <button class="filter-btn" data-category="pengumuman">Pengumuman</button>
                <button class="filter-btn" data-category="prestasi">Prestasi</button>
                <button class="filter-btn" data-category="kegiatan">Kegiatan</button>
                <button class="filter-btn" data-category="akademik">Akademik</button>
            </div>
        </div>
    </section>

    <!-- Featured News -->
    <section class="featured-news">
        <div class="container">
            <div class="featured-content">
                <div class="featured-image">
                    <img src="assets/images/featured-news.jpg" alt="Pembukaan PPDB 2024">
                    <div class="featured-badge">Berita Utama</div>
                </div>
                <div class="featured-text">
                    <div class="news-category">Pengumuman</div>
                    <h2>Pembukaan PPDB Tahun Ajaran 2024/2025 Telah Dimulai</h2>
                    <p class="news-excerpt">Pendaftaran Peserta Didik Baru (PPDB) untuk tahun ajaran 2024/2025 telah resmi dibuka. Calon siswa dapat mendaftar melalui sistem online yang telah disediakan dengan berbagai program kejuruan yang menarik.</p>
                    <div class="news-meta">
                        <span class="news-date"><i class="fas fa-calendar"></i> 15 Januari 2024</span>
                        <span class="news-author"><i class="fas fa-user"></i> Admin</span>
                        <span class="news-views"><i class="fas fa-eye"></i> 1,250</span>
                    </div>
                    <a href="berita-detail.php?id=1" class="btn btn-primary">Baca Selengkapnya</a>
                </div>
            </div>
        </div>
    </section>

    <!-- News Grid -->
    <section class="news-section">
        <div class="container">
            <div class="news-grid">
                <?php
                // Sample news data - in real implementation, this would come from database
                $news = [
                    [
                        'id' => 1,
                        'title' => 'Pembukaan PPDB Tahun Ajaran 2024/2025',
                        'category' => 'pengumuman',
                        'excerpt' => 'Pendaftaran Peserta Didik Baru (PPDB) untuk tahun ajaran 2024/2025 telah dibuka. Daftarkan diri Anda sekarang!',
                        'image' => 'assets/images/news1.jpg',
                        'date' => '2024-01-15',
                        'author' => 'Admin',
                        'views' => 1250
                    ],
                    [
                        'id' => 2,
                        'title' => 'Prestasi Siswa di Lomba Kompetensi Siswa Nasional',
                        'category' => 'prestasi',
                        'excerpt' => 'Siswa SMKN 2 Bangkalan berhasil meraih juara 2 dalam Lomba Kompetensi Siswa Nasional bidang Teknologi.',
                        'image' => 'assets/images/news2.jpg',
                        'date' => '2024-01-10',
                        'author' => 'Tim Humas',
                        'views' => 890
                    ],
                    [
                        'id' => 3,
                        'title' => 'Workshop Kewirausahaan untuk Siswa Kelas XII',
                        'category' => 'kegiatan',
                        'excerpt' => 'Program workshop kewirausahaan dilaksanakan untuk mempersiapkan siswa menghadapi dunia kerja dan bisnis.',
                        'image' => 'assets/images/news3.jpg',
                        'date' => '2024-01-05',
                        'author' => 'Guru BK',
                        'views' => 650
                    ],
                    [
                        'id' => 4,
                        'title' => 'Jadwal Ujian Semester Ganjil 2023/2024',
                        'category' => 'akademik',
                        'excerpt' => 'Pengumuman jadwal ujian semester ganjil untuk semua program kejuruan telah dipublikasikan.',
                        'image' => 'assets/images/news4.jpg',
                        'date' => '2023-12-28',
                        'author' => 'Wakasek Kurikulum',
                        'views' => 1200
                    ],
                    [
                        'id' => 5,
                        'title' => 'Kunjungan Industri ke PT. Gudang Garam',
                        'category' => 'kegiatan',
                        'excerpt' => 'Siswa program Teknik Mesin melakukan kunjungan industri untuk melihat proses produksi secara langsung.',
                        'image' => 'assets/images/news5.jpg',
                        'date' => '2023-12-20',
                        'author' => 'Guru TKJ',
                        'views' => 750
                    ],
                    [
                        'id' => 6,
                        'title' => 'Penghargaan Sekolah Adiwiyata 2023',
                        'category' => 'prestasi',
                        'excerpt' => 'SMKN 2 Bangkalan menerima penghargaan Sekolah Adiwiyata dari Kementerian Lingkungan Hidup.',
                        'image' => 'assets/images/news6.jpg',
                        'date' => '2023-12-15',
                        'author' => 'Tim Adiwiyata',
                        'views' => 980
                    ],
                    [
                        'id' => 7,
                        'title' => 'Pelatihan Guru dalam Penggunaan Teknologi Digital',
                        'category' => 'kegiatan',
                        'excerpt' => 'Program pelatihan untuk meningkatkan kompetensi guru dalam penggunaan teknologi pembelajaran digital.',
                        'image' => 'assets/images/news7.jpg',
                        'date' => '2023-12-10',
                        'author' => 'Wakasek Sarpras',
                        'views' => 550
                    ],
                    [
                        'id' => 8,
                        'title' => 'Hasil Seleksi Beasiswa Prestasi 2024',
                        'category' => 'pengumuman',
                        'excerpt' => 'Pengumuman hasil seleksi beasiswa prestasi untuk siswa berprestasi tahun 2024.',
                        'image' => 'assets/images/news8.jpg',
                        'date' => '2023-12-05',
                        'author' => 'Panitia Beasiswa',
                        'views' => 1100
                    ],
                    [
                        'id' => 9,
                        'title' => 'Seminar Kewirausahaan "Menjadi Entrepreneur Muda"',
                        'category' => 'kegiatan',
                        'excerpt' => 'Seminar inspiratif tentang kewirausahaan dengan narasumber entrepreneur sukses dari berbagai bidang.',
                        'image' => 'assets/images/news9.jpg',
                        'date' => '2023-11-30',
                        'author' => 'Tim Kewirausahaan',
                        'views' => 720
                    ]
                ];

                foreach ($news as $item) {
                    echo '<article class="news-card" data-category="' . $item['category'] . '">';
                    echo '<div class="news-image">';
                    echo '<img src="' . $item['image'] . '" alt="' . $item['title'] . '">';
                    echo '<div class="news-category-badge">' . ucfirst($item['category']) . '</div>';
                    echo '</div>';
                    echo '<div class="news-content">';
                    echo '<div class="news-date">' . date('d M Y', strtotime($item['date'])) . '</div>';
                    echo '<h3>' . $item['title'] . '</h3>';
                    echo '<p>' . $item['excerpt'] . '</p>';
                    echo '<div class="news-meta">';
                    echo '<span class="news-author"><i class="fas fa-user"></i> ' . $item['author'] . '</span>';
                    echo '<span class="news-views"><i class="fas fa-eye"></i> ' . $item['views'] . '</span>';
                    echo '</div>';
                    echo '<a href="berita-detail.php?id=' . $item['id'] . '" class="read-more">Baca Selengkapnya <i class="fas fa-arrow-right"></i></a>';
                    echo '</div>';
                    echo '</article>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Pagination -->
    <section class="pagination-section">
        <div class="container">
            <div class="pagination">
                <button class="pagination-btn disabled"><i class="fas fa-chevron-left"></i> Sebelumnya</button>
                <div class="pagination-numbers">
                    <span class="pagination-number active">1</span>
                    <span class="pagination-number">2</span>
                    <span class="pagination-number">3</span>
                    <span class="pagination-number">4</span>
                    <span class="pagination-number">5</span>
                </div>
                <button class="pagination-btn">Selanjutnya <i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
    </section>

    <!-- Newsletter Subscription -->
    <section class="newsletter">
        <div class="container">
            <div class="newsletter-content">
                <div class="newsletter-text">
                    <h3>Dapatkan Update Berita Terbaru</h3>
                    <p>Berlangganan newsletter untuk mendapatkan informasi terkini tentang SMKN 2 Bangkalan</p>
                </div>
                <div class="newsletter-form">
                    <form action="#" method="POST">
                        <input type="email" name="email" placeholder="Masukkan email Anda" required>
                        <button type="submit" class="btn btn-primary">Berlangganan</button>
                    </form>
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
