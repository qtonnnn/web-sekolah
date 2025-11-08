<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - SMKN 2 Bangkalan</title>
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
                    <a href="tentang.php" class="nav-link active">Tentang</a>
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

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Tentang SMKN 2 Bangkalan</h1>
            <p>Mengenal lebih dekat sejarah, visi, misi, dan pencapaian sekolah kami</p>
        </div>
    </section>

    <!-- School History -->
    <section class="school-history">
        <div class="container">
            <div class="history-content">
                <div class="history-text">
                    <h2>Sejarah Singkat</h2>
                    <p>SMKN 2 Bangkalan didirikan pada tahun 1998 sebagai bagian dari program pemerintah dalam meningkatkan pendidikan kejuruan di Kabupaten Bangkalan, Jawa Timur. Sekolah ini awalnya memiliki 3 program kejuruan dan terus berkembang hingga saat ini memiliki 12 program kejuruan yang beragam.</p>
                    
                    <p>Dengan dukungan dari Pemerintah Kabupaten Bangkalan dan Kementerian Pendidikan dan Kebudayaan, SMKN 2 Bangkalan telah mengalami transformasi besar dalam hal fasilitas pembelajaran, kualitas pengajar, dan prestasi siswa. Sekolah ini telah menghasilkan ribuan lulusan yang berkontribusi di berbagai bidang industri dan wirausaha.</p>
                    
                    <div class="milestones">
                        <div class="milestone">
                            <div class="milestone-year">1998</div>
                            <div class="milestone-desc">Pendirian SMKN 2 Bangkalan dengan 3 program kejuruan</div>
                        </div>
                        <div class="milestone">
                            <div class="milestone-year">2005</div>
                            <div class="milestone-desc">Penambahan 4 program kejuruan baru</div>
                        </div>
                        <div class="milestone">
                            <div class="milestone-year">2012</div>
                            <div class="milestone-desc">Akreditasi A untuk seluruh program kejuruan</div>
                        </div>
                        <div class="milestone">
                            <div class="milestone-year">2020</div>
                            <div class="milestone-desc">Implementasi pembelajaran digital dan smart school</div>
                        </div>
                    </div>
                </div>
                <div class="history-image">
                    <img src="assets/images/school-history.jpg" alt="Sejarah SMKN 2 Bangkalan">
                </div>
            </div>
        </div>
    </section>

    <!-- Vision & Mission -->
    <section class="vision-mission">
        <div class="container">
            <div class="vm-grid">
                <div class="vm-card">
                    <div class="vm-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3>Visi</h3>
                    <p>"Menjadi SMK unggul yang menghasilkan lulusan berkarakter, kompeten, dan siap bersaing di era global dengan mengutamakan nilai-nilai kejujuran, kedisiplinan, dan inovasi."</p>
                </div>
                <div class="vm-card">
                    <div class="vm-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3>Misi</h3>
                    <ul>
                        <li>Menyelenggarakan pendidikan kejuruan yang berkualitas sesuai dengan standar nasional</li>
                        <li>Mengembangkan kompetensi siswa sesuai dengan kebutuhan dunia kerja</li>
                        <li>Menanamkan nilai-nilai karakter dan akhlak mulia</li>
                        <li>Membangun kemitraan dengan dunia industri dan dunia kerja</li>
                        <li>Mengembangkan inovasi dalam pembelajaran dan teknologi</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- School Values -->
    <section class="school-values">
        <div class="container">
            <div class="section-header">
                <h2>Nilai-Nilai Sekolah</h2>
                <p>Prinsip-prinsip yang menjadi landasan dalam setiap aktivitas pembelajaran</p>
            </div>
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h4>Kejujuran</h4>
                    <p>Menanamkan nilai kejujuran dalam setiap aspek kehidupan dan pembelajaran</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h4>Kedisiplinan</h4>
                    <p>Membangun karakter disiplin untuk membentuk pribadi yang bertanggung jawab</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h4>Inovasi</h4>
                    <p>Mendorong kreativitas dan inovasi dalam pembelajaran dan pengembangan diri</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h4>Kerjasama</h4>
                    <p>Membangun semangat kolaborasi dan kerja sama tim yang solid</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h4>Kualitas</h4>
                    <p>Mengutamakan kualitas dalam setiap proses pembelajaran dan pelayanan</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-globe"></i>
                    </div>
                    <h4>Global</h4>
                    <p>Mempersiapkan siswa untuk bersaing di tingkat nasional dan internasional</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Achievements -->
    <section class="achievements">
        <div class="container">
            <div class="section-header">
                <h2>Pencapaian & Prestasi</h2>
                <p>Berbagai penghargaan dan prestasi yang telah diraih SMKN 2 Bangkalan</p>
            </div>
            <div class="achievements-grid">
                <div class="achievement-card">
                    <div class="achievement-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <h4>Sekolah Adiwiyata</h4>
                    <p>Penghargaan dari Kementerian Lingkungan Hidup untuk sekolah ramah lingkungan</p>
                    <span class="achievement-year">2023</span>
                </div>
                <div class="achievement-card">
                    <div class="achievement-icon">
                        <i class="fas fa-medal"></i>
                    </div>
                    <h4>Akreditasi A</h4>
                    <p>Seluruh program kejuruan memperoleh akreditasi A dari BAN-SM</p>
                    <span class="achievement-year">2022</span>
                </div>
                <div class="achievement-card">
                    <div class="achievement-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h4>Sekolah Rujukan</h4>
                    <p>Ditunjuk sebagai sekolah rujukan untuk pengembangan SMK di Jawa Timur</p>
                    <span class="achievement-year">2021</span>
                </div>
                <div class="achievement-card">
                    <div class="achievement-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h4>LKS Nasional</h4>
                    <p>Siswa meraih juara 2 Lomba Kompetensi Siswa tingkat nasional</p>
                    <span class="achievement-year">2023</span>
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
