<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program Kejuruan - SMKN 2 Bangkalan</title>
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
                    <a href="program.php" class="nav-link active">Program Kejuruan</a>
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
            <h1>Program Kejuruan</h1>
            <p>Pilih program kejuruan yang sesuai dengan minat dan bakat Anda</p>
        </div>
    </section>

    <!-- Program Categories -->
    <section class="program-categories">
        <div class="container">
            <div class="category-filters">
                <button class="filter-btn active" data-category="all">Semua Program</button>
                <button class="filter-btn" data-category="teknologi">Teknologi</button>
                <button class="filter-btn" data-category="otomotif">Otomotif</button>
                <button class="filter-btn" data-category="mesin">Mesin</button>
                <button class="filter-btn" data-category="listrik">Listrik</button>
                <button class="filter-btn" data-category="lainnya">Lainnya</button>
            </div>
        </div>
    </section>

    <!-- Programs Grid -->
    <section class="programs-section">
        <div class="container">
            <div class="programs-grid">
                <?php
                // Sample programs data - in real implementation, this would come from database
                $programs = [
                    [
                        'id' => 1,
                        'name' => 'Teknik Komputer & Jaringan',
                        'category' => 'teknologi',
                        'description' => 'Program kejuruan yang mempelajari tentang jaringan komputer, sistem operasi, dan pemrograman dasar untuk mempersiapkan siswa menjadi teknisi jaringan yang handal.',
                        'duration' => '3 Tahun',
                        'capacity' => '36 Siswa',
                        'icon' => 'fas fa-laptop-code',
                        'subjects' => ['Jaringan Komputer', 'Sistem Operasi', 'Pemrograman Web', 'Database', 'Keamanan Jaringan'],
                        'careers' => ['Teknisi Jaringan', 'Network Administrator', 'Web Developer', 'IT Support'],
                        'image' => 'assets/images/program-tkj.jpg'
                    ],
                    [
                        'id' => 2,
                        'name' => 'Teknik Kendaraan Ringan',
                        'category' => 'otomotif',
                        'description' => 'Spesialisasi dalam perawatan dan perbaikan kendaraan bermotor, termasuk mesin, transmisi, sistem kelistrikan, dan sistem pengereman.',
                        'duration' => '3 Tahun',
                        'capacity' => '36 Siswa',
                        'icon' => 'fas fa-car',
                        'subjects' => ['Teknik Mesin Kendaraan', 'Sistem Kelistrikan', 'Sistem Pengereman', 'Transmisi', 'Diagnostik'],
                        'careers' => ['Mekanik Otomotif', 'Service Advisor', 'Teknisi Bengkel', 'Wirausaha Bengkel'],
                        'image' => 'assets/images/program-tkr.jpg'
                    ],
                    [
                        'id' => 3,
                        'name' => 'Teknik Mesin',
                        'category' => 'mesin',
                        'description' => 'Keahlian dalam operasi dan perawatan mesin industri, pemrograman CNC, dan fabrikasi logam untuk industri manufaktur.',
                        'duration' => '3 Tahun',
                        'capacity' => '36 Siswa',
                        'icon' => 'fas fa-tools',
                        'subjects' => ['Operasi Mesin', 'Pemrograman CNC', 'Fabrikasi Logam', 'Perawatan Mesin', 'Quality Control'],
                        'careers' => ['Operator Mesin CNC', 'Teknisi Mesin', 'Quality Control', 'Supervisor Produksi'],
                        'image' => 'assets/images/program-tm.jpg'
                    ],
                    [
                        'id' => 4,
                        'name' => 'Teknik Instalasi Tenaga Listrik',
                        'category' => 'listrik',
                        'description' => 'Instalasi dan perawatan sistem kelistrikan bangunan, termasuk panel listrik, motor listrik, dan sistem kontrol.',
                        'duration' => '3 Tahun',
                        'capacity' => '36 Siswa',
                        'icon' => 'fas fa-bolt',
                        'subjects' => ['Instalasi Listrik', 'Motor Listrik', 'Panel Kontrol', 'Sistem Penerangan', 'Keamanan Listrik'],
                        'careers' => ['Teknisi Listrik', 'Instalatur Listrik', 'Maintenance Listrik', 'Wirausaha Listrik'],
                        'image' => 'assets/images/program-titl.jpg'
                    ],
                    [
                        'id' => 5,
                        'name' => 'Rekayasa Perangkat Lunak',
                        'category' => 'teknologi',
                        'description' => 'Pemrograman dan pengembangan aplikasi software, mulai dari aplikasi desktop, web, hingga mobile application.',
                        'duration' => '3 Tahun',
                        'capacity' => '36 Siswa',
                        'icon' => 'fas fa-code',
                        'subjects' => ['Pemrograman Web', 'Mobile Development', 'Database Design', 'UI/UX Design', 'Software Testing'],
                        'careers' => ['Software Developer', 'Web Developer', 'Mobile Developer', 'UI/UX Designer'],
                        'image' => 'assets/images/program-rpl.jpg'
                    ],
                    [
                        'id' => 6,
                        'name' => 'Teknik Audio Video',
                        'category' => 'lainnya',
                        'description' => 'Keahlian dalam perakitan, perawatan, dan perbaikan peralatan audio video serta sistem multimedia.',
                        'duration' => '3 Tahun',
                        'capacity' => '36 Siswa',
                        'icon' => 'fas fa-video',
                        'subjects' => ['Sistem Audio', 'Video Editing', 'Multimedia', 'Perakitan AV', 'Troubleshooting'],
                        'careers' => ['Teknisi Audio Video', 'Video Editor', 'Multimedia Specialist', 'Sound Engineer'],
                        'image' => 'assets/images/program-tav.jpg'
                    ],
                    [
                        'id' => 7,
                        'name' => 'Teknik Pemesinan',
                        'category' => 'mesin',
                        'description' => 'Operasi mesin perkakas konvensional dan CNC untuk pembuatan komponen presisi dengan standar industri.',
                        'duration' => '3 Tahun',
                        'capacity' => '36 Siswa',
                        'icon' => 'fas fa-cogs',
                        'subjects' => ['Mesin Bubut', 'Mesin Frais', 'Pemrograman CNC', 'Pengukuran Teknik', 'Gambar Teknik'],
                        'careers' => ['Operator Mesin CNC', 'Machinist', 'Quality Control', 'Teknisi Pemesinan'],
                        'image' => 'assets/images/program-tpm.jpg'
                    ],
                    [
                        'id' => 8,
                        'name' => 'Teknik Elektronika Industri',
                        'category' => 'listrik',
                        'description' => 'Pengembangan dan perawatan sistem kontrol elektronik untuk aplikasi industri dan otomasi.',
                        'duration' => '3 Tahun',
                        'capacity' => '36 Siswa',
                        'icon' => 'fas fa-microchip',
                        'subjects' => ['Elektronika Dasar', 'Sistem Kontrol', 'PLC', 'Sensoring', 'Otomasi Industri'],
                        'careers' => ['Teknisi Elektronika', 'PLC Programmer', 'Control System Engineer', 'Automation Technician'],
                        'image' => 'assets/images/program-tei.jpg'
                    ],
                    [
                        'id' => 9,
                        'name' => 'Teknik Sepeda Motor',
                        'category' => 'otomotif',
                        'description' => 'Spesialisasi perawatan dan perbaikan sepeda motor dengan teknologi terbaru dan standar industri.',
                        'duration' => '3 Tahun',
                        'capacity' => '36 Siswa',
                        'icon' => 'fas fa-motorcycle',
                        'subjects' => ['Sistem Mesin Motor', 'Sistem Kelistrikan Motor', 'Sistem Suspensi', 'Diagnostik Motor', 'Tune Up'],
                        'careers' => ['Mekanik Motor', 'Service Advisor Motor', 'Teknisi Bengkel Motor', 'Wirausaha Bengkel Motor'],
                        'image' => 'assets/images/program-tsm.jpg'
                    ],
                    [
                        'id' => 10,
                        'name' => 'Teknik Pengelasan',
                        'category' => 'mesin',
                        'description' => 'Keahlian dalam berbagai teknik pengelasan untuk konstruksi dan fabrikasi logam industri.',
                        'duration' => '3 Tahun',
                        'capacity' => '36 Siswa',
                        'icon' => 'fas fa-fire',
                        'subjects' => ['Las SMAW', 'Las GTAW', 'Las GMAW', 'Teknik Pemotongan', 'K3 Pengelasan'],
                        'careers' => ['Welder', 'Fabricator', 'Construction Worker', 'Quality Inspector'],
                        'image' => 'assets/images/program-tp.jpg'
                    ],
                    [
                        'id' => 11,
                        'name' => 'Teknik Komputer & Informatika',
                        'category' => 'teknologi',
                        'description' => 'Kombinasi hardware dan software untuk mengembangkan solusi teknologi informasi yang inovatif.',
                        'duration' => '3 Tahun',
                        'capacity' => '36 Siswa',
                        'icon' => 'fas fa-desktop',
                        'subjects' => ['Hardware PC', 'Sistem Operasi', 'Network Security', 'Database Management', 'IT Support'],
                        'careers' => ['IT Support', 'System Administrator', 'Network Security', 'Computer Technician'],
                        'image' => 'assets/images/program-tki.jpg'
                    ],
                    [
                        'id' => 12,
                        'name' => 'Teknik Ototronik',
                        'category' => 'otomotif',
                        'description' => 'Kombinasi teknologi otomotif dan elektronika untuk kendaraan modern dengan sistem yang terintegrasi.',
                        'duration' => '3 Tahun',
                        'capacity' => '36 Siswa',
                        'icon' => 'fas fa-car-battery',
                        'subjects' => ['Sistem Engine', 'Electronics', 'Diagnostic Tools', 'Hybrid Technology', 'Auto Programming'],
                        'careers' => ['Automotive Technician', 'Diagnostic Specialist', 'Hybrid Vehicle Technician', 'Auto Electronics Specialist'],
                        'image' => 'assets/images/program-oto.jpg'
                    ]
                ];

                foreach ($programs as $program) {
                    echo '<div class="program-card" data-category="' . $program['category'] . '">';
                    echo '<div class="program-image">';
                    echo '<img src="' . $program['image'] . '" alt="' . $program['name'] . '">';
                    echo '<div class="program-overlay">';
                    echo '<div class="program-icon">';
                    echo '<i class="' . $program['icon'] . '"></i>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                    echo '<div class="program-content">';
                    echo '<h3>' . $program['name'] . '</h3>';
                    echo '<p>' . $program['description'] . '</p>';
                    echo '<div class="program-details">';
                    echo '<div class="detail-item">';
                    echo '<i class="fas fa-clock"></i>';
                    echo '<span>' . $program['duration'] . '</span>';
                    echo '</div>';
                    echo '<div class="detail-item">';
                    echo '<i class="fas fa-users"></i>';
                    echo '<span>' . $program['capacity'] . '</span>';
                    echo '</div>';
                    echo '</div>';
                    echo '<div class="program-subjects">';
                    echo '<h4>Mata Pelajaran Utama:</h4>';
                    echo '<ul>';
                    foreach (array_slice($program['subjects'], 0, 3) as $subject) {
                        echo '<li>' . $subject . '</li>';
                    }
                    echo '</ul>';
                    echo '</div>';
                    echo '<div class="program-careers">';
                    echo '<h4>Prospek Karir:</h4>';
                    echo '<div class="career-tags">';
                    foreach (array_slice($program['careers'], 0, 2) as $career) {
                        echo '<span class="career-tag">' . $career . '</span>';
                    }
                    echo '</div>';
                    echo '</div>';
                    echo '<div class="program-actions">';
                    echo '<a href="program-detail.php?id=' . $program['id'] . '" class="btn btn-primary">Detail Program</a>';
                    echo '<a href="kontak.php" class="btn btn-outline">Daftar Sekarang</a>';
                    echo '</div>';
                    echo '</div>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Admission Info -->
    <section class="admission-info">
        <div class="container">
            <div class="section-header">
                <h2>Informasi Pendaftaran</h2>
                <p>Persyaratan dan prosedur pendaftaran program kejuruan</p>
            </div>
            <div class="admission-grid">
                <div class="admission-card">
                    <div class="admission-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <h3>Persyaratan Umum</h3>
                    <ul>
                        <li>Lulusan SMP/MTs atau sederajat</li>
                        <li>Berusia maksimal 21 tahun</li>
                        <li>Memiliki minat di bidang kejuruan</li>
                        <li>Sehat jasmani dan rohani</li>
                    </ul>
                </div>
                <div class="admission-card">
                    <div class="admission-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <h3>Jadwal Pendaftaran</h3>
                    <ul>
                        <li>Pendaftaran Online: Januari - Maret</li>
                        <li>Verifikasi Dokumen: Februari - April</li>
                        <li>Pengumuman Hasil: Mei</li>
                        <li>Daftar Ulang: Juni</li>
                    </ul>
                </div>
                <div class="admission-card">
                    <div class="admission-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <h3>Dokumen yang Diperlukan</h3>
                    <ul>
                        <li>Fotocopy Ijazah SMP/MTs</li>
                        <li>Fotocopy SKHUN</li>
                        <li>Fotocopy KTP Orang Tua</li>
                        <li>Pas Foto 3x4 (4 lembar)</li>
                    </ul>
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
