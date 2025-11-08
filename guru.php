<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guru & Staf - SMKN 2 Bangkalan</title>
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
                    <a href="guru.php" class="nav-link active">Guru & Staf</a>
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
            <h1>Guru & Staf</h1>
            <p>Kenali para pendidik dan tenaga kependidikan yang berdedikasi di SMKN 2 Bangkalan</p>
        </div>
    </section>

    <!-- Staff Categories -->
    <section class="staff-categories">
        <div class="container">
            <div class="category-filters">
                <button class="filter-btn active" data-category="all">Semua</button>
                <button class="filter-btn" data-category="kepala">Kepala Sekolah</button>
                <button class="filter-btn" data-category="wakasek">Wakasek</button>
                <button class="filter-btn" data-category="guru">Guru</button>
                <button class="filter-btn" data-category="staf">Staf</button>
            </div>
        </div>
    </section>

    <!-- School Leadership -->
    <section class="leadership-section">
        <div class="container">
            <div class="section-header">
                <h2>Pimpinan Sekolah</h2>
                <p>Para pemimpin yang mengarahkan visi dan misi sekolah</p>
            </div>
            <div class="leadership-grid">
                <div class="leadership-card">
                    <div class="staff-image">
                        <img src="assets/images/kepala-sekolah.jpg" alt="Kepala Sekolah">
                        <div class="staff-overlay">
                            <div class="staff-info">
                                <h4>Drs. H. Ahmad Mustofa, M.Pd.</h4>
                                <p>Kepala Sekolah</p>
                            </div>
                        </div>
                    </div>
                    <div class="staff-content">
                        <h3>Drs. H. Ahmad Mustofa, M.Pd.</h3>
                        <p class="staff-position">Kepala Sekolah</p>
                        <p class="staff-description">Memimpin SMKN 2 Bangkalan dengan dedikasi tinggi untuk mewujudkan visi sekolah yang unggul dan berkarakter.</p>
                        <div class="staff-credentials">
                            <span class="credential">S2 Pendidikan</span>
                            <span class="credential">20+ Tahun Pengalaman</span>
                        </div>
                    </div>
                </div>
                <div class="leadership-card">
                    <div class="staff-image">
                        <img src="assets/images/wakasek-kurikulum.jpg" alt="Wakasek Kurikulum">
                        <div class="staff-overlay">
                            <div class="staff-info">
                                <h4>Dra. Siti Aminah, M.Pd.</h4>
                                <p>Wakasek Kurikulum</p>
                            </div>
                        </div>
                    </div>
                    <div class="staff-content">
                        <h3>Dra. Siti Aminah, M.Pd.</h3>
                        <p class="staff-position">Wakasek Kurikulum</p>
                        <p class="staff-description">Mengelola kurikulum dan pembelajaran untuk memastikan kualitas pendidikan yang optimal.</p>
                        <div class="staff-credentials">
                            <span class="credential">S2 Pendidikan</span>
                            <span class="credential">15+ Tahun Pengalaman</span>
                        </div>
                    </div>
                </div>
                <div class="leadership-card">
                    <div class="staff-image">
                        <img src="assets/images/wakasek-kesiswaan.jpg" alt="Wakasek Kesiswaan">
                        <div class="staff-overlay">
                            <div class="staff-info">
                                <h4>Ir. Bambang Sutrisno, M.T.</h4>
                                <p>Wakasek Kesiswaan</p>
                            </div>
                        </div>
                    </div>
                    <div class="staff-content">
                        <h3>Ir. Bambang Sutrisno, M.T.</h3>
                        <p class="staff-position">Wakasek Kesiswaan</p>
                        <p class="staff-description">Mengembangkan karakter dan potensi siswa melalui berbagai program kesiswaan yang inovatif.</p>
                        <div class="staff-credentials">
                            <span class="credential">S2 Teknik</span>
                            <span class="credential">18+ Tahun Pengalaman</span>
                        </div>
                    </div>
                </div>
                <div class="leadership-card">
                    <div class="staff-image">
                        <img src="assets/images/wakasek-sarpras.jpg" alt="Wakasek Sarpras">
                        <div class="staff-overlay">
                            <div class="staff-info">
                                <h4>Drs. Agus Salim, M.Pd.</h4>
                                <p>Wakasek Sarpras</p>
                            </div>
                        </div>
                    </div>
                    <div class="staff-content">
                        <h3>Drs. Agus Salim, M.Pd.</h3>
                        <p class="staff-position">Wakasek Sarpras</p>
                        <p class="staff-description">Mengelola sarana dan prasarana sekolah untuk mendukung proses pembelajaran yang efektif.</p>
                        <div class="staff-credentials">
                            <span class="credential">S2 Pendidikan</span>
                            <span class="credential">12+ Tahun Pengalaman</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Teachers Grid -->
    <section class="teachers-section">
        <div class="container">
            <div class="section-header">
                <h2>Guru Mata Pelajaran</h2>
                <p>Para pendidik yang berdedikasi dalam mengajar dan membimbing siswa</p>
            </div>
            <div class="teachers-grid">
                <?php
                // Sample teachers data - in real implementation, this would come from database
                $teachers = [
                    [
                        'name' => 'Ahmad Rizki, S.T.',
                        'subject' => 'Teknik Komputer & Jaringan',
                        'image' => 'assets/images/guru-tkj1.jpg',
                        'specialization' => 'Network Security',
                        'experience' => '10 Tahun'
                    ],
                    [
                        'name' => 'Sari Dewi, S.Kom.',
                        'subject' => 'Rekayasa Perangkat Lunak',
                        'image' => 'assets/images/guru-rpl1.jpg',
                        'specialization' => 'Web Development',
                        'experience' => '8 Tahun'
                    ],
                    [
                        'name' => 'Budi Santoso, S.T.',
                        'subject' => 'Teknik Kendaraan Ringan',
                        'image' => 'assets/images/guru-tkr1.jpg',
                        'specialization' => 'Engine Diagnostic',
                        'experience' => '12 Tahun'
                    ],
                    [
                        'name' => 'Eka Putri, S.Pd.',
                        'subject' => 'Teknik Mesin',
                        'image' => 'assets/images/guru-tm1.jpg',
                        'specialization' => 'CNC Programming',
                        'experience' => '9 Tahun'
                    ],
                    [
                        'name' => 'Joko Widodo, S.T.',
                        'subject' => 'Teknik Instalasi Tenaga Listrik',
                        'image' => 'assets/images/guru-titl1.jpg',
                        'specialization' => 'Electrical Systems',
                        'experience' => '15 Tahun'
                    ],
                    [
                        'name' => 'Maya Sari, S.Kom.',
                        'subject' => 'Teknik Audio Video',
                        'image' => 'assets/images/guru-tav1.jpg',
                        'specialization' => 'Multimedia',
                        'experience' => '7 Tahun'
                    ],
                    [
                        'name' => 'Rudi Hartono, S.T.',
                        'subject' => 'Teknik Pemesinan',
                        'image' => 'assets/images/guru-tpm1.jpg',
                        'specialization' => 'Precision Machining',
                        'experience' => '11 Tahun'
                    ],
                    [
                        'name' => 'Linda Sari, S.T.',
                        'subject' => 'Teknik Elektronika Industri',
                        'image' => 'assets/images/guru-tei1.jpg',
                        'specialization' => 'Industrial Automation',
                        'experience' => '13 Tahun'
                    ],
                    [
                        'name' => 'Andi Pratama, S.T.',
                        'subject' => 'Teknik Sepeda Motor',
                        'image' => 'assets/images/guru-tsm1.jpg',
                        'specialization' => 'Motorcycle Technology',
                        'experience' => '6 Tahun'
                    ],
                    [
                        'name' => 'Dewi Kartika, S.T.',
                        'subject' => 'Teknik Pengelasan',
                        'image' => 'assets/images/guru-tp1.jpg',
                        'specialization' => 'Welding Technology',
                        'experience' => '10 Tahun'
                    ],
                    [
                        'name' => 'Fajar Nugroho, S.Kom.',
                        'subject' => 'Teknik Komputer & Informatika',
                        'image' => 'assets/images/guru-tki1.jpg',
                        'specialization' => 'System Administration',
                        'experience' => '8 Tahun'
                    ],
                    [
                        'name' => 'Rina Wulandari, S.T.',
                        'subject' => 'Teknik Ototronik',
                        'image' => 'assets/images/guru-oto1.jpg',
                        'specialization' => 'Automotive Electronics',
                        'experience' => '9 Tahun'
                    ]
                ];

                foreach ($teachers as $teacher) {
                    echo '<div class="teacher-card">';
                    echo '<div class="teacher-image">';
                    echo '<img src="' . $teacher['image'] . '" alt="' . $teacher['name'] . '">';
                    echo '<div class="teacher-overlay">';
                    echo '<div class="teacher-info">';
                    echo '<h4>' . $teacher['name'] . '</h4>';
                    echo '<p>' . $teacher['subject'] . '</p>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                    echo '<div class="teacher-content">';
                    echo '<h3>' . $teacher['name'] . '</h3>';
                    echo '<p class="teacher-subject">' . $teacher['subject'] . '</p>';
                    echo '<div class="teacher-details">';
                    echo '<div class="detail-item">';
                    echo '<i class="fas fa-graduation-cap"></i>';
                    echo '<span>' . $teacher['specialization'] . '</span>';
                    echo '</div>';
                    echo '<div class="detail-item">';
                    echo '<i class="fas fa-clock"></i>';
                    echo '<span>' . $teacher['experience'] . '</span>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Staff Section -->
    <section class="staff-section">
        <div class="container">
            <div class="section-header">
                <h2>Tenaga Kependidikan</h2>
                <p>Para staf yang mendukung kelancaran operasional sekolah</p>
            </div>
            <div class="staff-grid">
                <div class="staff-card">
                    <div class="staff-image">
                        <img src="assets/images/staf-tu1.jpg" alt="Kepala Tata Usaha">
                    </div>
                    <div class="staff-content">
                        <h3>Dra. Ratna Dewi</h3>
                        <p class="staff-position">Kepala Tata Usaha</p>
                        <p>Mengelola administrasi sekolah dan koordinasi dengan berbagai instansi terkait.</p>
                    </div>
                </div>
                <div class="staff-card">
                    <div class="staff-image">
                        <img src="assets/images/staf-perpustakaan1.jpg" alt="Kepala Perpustakaan">
                    </div>
                    <div class="staff-content">
                        <h3>Siti Nurhaliza, S.Pd.</h3>
                        <p class="staff-position">Kepala Perpustakaan</p>
                        <p>Mengelola perpustakaan sekolah dan program literasi untuk meningkatkan minat baca siswa.</p>
                    </div>
                </div>
                <div class="staff-card">
                    <div class="staff-image">
                        <img src="assets/images/staf-lab1.jpg" alt="Kepala Laboratorium">
                    </div>
                    <div class="staff-content">
                        <h3>Ir. Hendra Wijaya</h3>
                        <p class="staff-position">Kepala Laboratorium</p>
                        <p>Mengelola fasilitas laboratorium dan memastikan ketersediaan peralatan praktik.</p>
                    </div>
                </div>
                <div class="staff-card">
                    <div class="staff-image">
                        <img src="assets/images/staf-bk1.jpg" alt="Guru BK">
                    </div>
                    <div class="staff-content">
                        <h3>Dr. Ani Rahayu, M.Pd.</h3>
                        <p class="staff-position">Guru Bimbingan Konseling</p>
                        <p>Membimbing dan memberikan konseling kepada siswa untuk pengembangan diri dan karir.</p>
                    </div>
                </div>
                <div class="staff-card">
                    <div class="staff-image">
                        <img src="assets/images/staf-kesehatan1.jpg" alt="Petugas Kesehatan">
                    </div>
                    <div class="staff-content">
                        <h3>Nurse Sari, S.Kep.</h3>
                        <p class="staff-position">Petugas Kesehatan</p>
                        <p>Menyediakan layanan kesehatan dasar dan promosi kesehatan di lingkungan sekolah.</p>
                    </div>
                </div>
                <div class="staff-card">
                    <div class="staff-image">
                        <img src="assets/images/staf-security1.jpg" alt="Satpam">
                    </div>
                    <div class="staff-content">
                        <h3>Pak Joko</h3>
                        <p class="staff-position">Satpam</p>
                        <p>Menjaga keamanan dan ketertiban di lingkungan sekolah 24 jam.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics -->
    <section class="staff-statistics">
        <div class="container">
            <div class="section-header">
                <h2>Statistik Guru & Staf</h2>
                <p>Data terkini tentang komposisi tenaga pendidik dan kependidikan</p>
            </div>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <div class="stat-content">
                        <h3>85</h3>
                        <p>Guru Tetap</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <div class="stat-content">
                        <h3>35</h3>
                        <p>Tenaga Kependidikan</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="stat-content">
                        <h3>65%</h3>
                        <p>Guru S2/S3</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <div class="stat-content">
                        <h3>90%</h3>
                        <p>Guru Bersertifikat</p>
                    </div>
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
