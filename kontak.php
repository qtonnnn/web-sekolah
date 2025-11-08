<?php
session_start();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = htmlspecialchars($_POST['name'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $phone = htmlspecialchars($_POST['phone'] ?? '');
    $subject = htmlspecialchars($_POST['subject'] ?? '');
    $message = htmlspecialchars($_POST['message'] ?? '');
    
    // Basic validation
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error_message = "Semua field wajib diisi!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = "Format email tidak valid!";
    } else {
        // In a real application, you would save this to database or send email
        $success_message = "Pesan Anda telah berhasil dikirim! Kami akan merespons segera.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - SMKN 2 Bangkalan</title>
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
                    <a href="berita.php" class="nav-link">Berita</a>
                </li>
                <li class="nav-item">
                    <a href="kontak.php" class="nav-link active">Kontak</a>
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
            <h1>Hubungi Kami</h1>
            <p>Kami siap membantu Anda dengan pertanyaan atau informasi yang dibutuhkan</p>
        </div>
    </section>

    <!-- Contact Info -->
    <section class="contact-info-section">
        <div class="container">
            <div class="contact-grid">
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h3>Alamat</h3>
                    <p>Jl. Raya Socah No. 123<br>Bangkalan, Jawa Timur 69161<br>Indonesia</p>
                </div>
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-phone"></i>
                    </div>
                    <h3>Telepon</h3>
                    <p>(031) 3091234<br>(031) 3091235<br>WhatsApp: +62 812-3456-7890</p>
                </div>
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h3>Email</h3>
                    <p>info@smkn2bangkalan.sch.id<br>humas@smkn2bangkalan.sch.id<br>ppdb@smkn2bangkalan.sch.id</p>
                </div>
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3>Jam Kerja</h3>
                    <p>Senin - Jumat: 07:00 - 16:00<br>Sabtu: 07:00 - 12:00<br>Minggu: Tutup</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form & Map -->
    <section class="contact-form-section">
        <div class="container">
            <div class="contact-content">
                <div class="contact-form-container">
                    <h2>Kirim Pesan</h2>
                    <p>Silakan isi form di bawah ini untuk menghubungi kami</p>
                    
                    <?php if (isset($error_message)): ?>
                        <div class="form-message error">
                            <i class="fas fa-exclamation-circle"></i>
                            <?php echo $error_message; ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (isset($success_message)): ?>
                        <div class="form-message success">
                            <i class="fas fa-check-circle"></i>
                            <?php echo $success_message; ?>
                        </div>
                    <?php endif; ?>
                    
                    <form action="kontak.php" method="POST" class="contact-form">
                        <div class="form-group">
                            <label for="name">Nama Lengkap *</label>
                            <input type="text" id="name" name="name" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email *</label>
                            <input type="email" id="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Nomor Telepon</label>
                            <input type="tel" id="phone" name="phone" value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="subject">Subjek *</label>
                            <select id="subject" name="subject" required>
                                <option value="">Pilih Subjek</option>
                                <option value="ppdb" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'ppdb') ? 'selected' : ''; ?>>Informasi PPDB</option>
                                <option value="program" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'program') ? 'selected' : ''; ?>>Program Kejuruan</option>
                                <option value="beasiswa" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'beasiswa') ? 'selected' : ''; ?>>Informasi Beasiswa</option>
                                <option value="kerjasama" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'kerjasama') ? 'selected' : ''; ?>>Kerjasama Industri</option>
                                <option value="lainnya" <?php echo (isset($_POST['subject']) && $_POST['subject'] == 'lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Pesan *</label>
                            <textarea id="message" name="message" rows="5" required placeholder="Tuliskan pesan Anda di sini..."><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Kirim Pesan
                        </button>
                    </form>
                </div>
                
                <div class="contact-map">
                    <h2>Lokasi Sekolah</h2>
                    <div class="map-container">
                        <!-- In a real application, you would embed Google Maps or similar -->
                        <div class="map-placeholder">
                            <i class="fas fa-map-marked-alt"></i>
                            <p>Peta Lokasi SMKN 2 Bangkalan</p>
                            <small>Jl. Raya Socah No. 123, Bangkalan, Jawa Timur</small>
                        </div>
                    </div>
                    
                    <div class="quick-links">
                        <h3>Link Cepat</h3>
                        <ul>
                            <li><a href="#"><i class="fas fa-download"></i> Formulir Pendaftaran</a></li>
                            <li><a href="#"><i class="fas fa-file-pdf"></i> Brosur Sekolah</a></li>
                            <li><a href="#"><i class="fas fa-calendar"></i> Kalender Akademik</a></li>
                            <li><a href="#"><i class="fas fa-graduation-cap"></i> Informasi PPDB</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Social Media -->
    <section class="social-media">
        <div class="container">
            <div class="section-header">
                <h2>Ikuti Kami di Media Sosial</h2>
                <p>Dapatkan update terbaru dan berinteraksi dengan kami</p>
            </div>
            <div class="social-grid">
                <a href="#" class="social-card facebook">
                    <div class="social-icon">
                        <i class="fab fa-facebook-f"></i>
                    </div>
                    <div class="social-content">
                        <h3>Facebook</h3>
                        <p>@smkn2bangkalan</p>
                        <span>Ikuti kami</span>
                    </div>
                </a>
                <a href="#" class="social-card instagram">
                    <div class="social-icon">
                        <i class="fab fa-instagram"></i>
                    </div>
                    <div class="social-content">
                        <h3>Instagram</h3>
                        <p>@smkn2bangkalan</p>
                        <span>Ikuti kami</span>
                    </div>
                </a>
                <a href="#" class="social-card youtube">
                    <div class="social-icon">
                        <i class="fab fa-youtube"></i>
                    </div>
                    <div class="social-content">
                        <h3>YouTube</h3>
                        <p>SMKN 2 Bangkalan Official</p>
                        <span>Subscribe</span>
                    </div>
                </a>
                <a href="#" class="social-card twitter">
                    <div class="social-icon">
                        <i class="fab fa-twitter"></i>
                    </div>
                    <div class="social-content">
                        <h3>Twitter</h3>
                        <p>@smkn2bangkalan</p>
                        <span>Follow kami</span>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <div class="section-header">
                <h2>Pertanyaan yang Sering Diajukan</h2>
                <p>Berikut adalah jawaban untuk pertanyaan yang sering ditanyakan</p>
            </div>
            <div class="faq-grid">
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Kapan pendaftaran PPDB dibuka?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Pendaftaran PPDB biasanya dibuka pada bulan Januari hingga Maret setiap tahunnya. Untuk informasi lebih detail, silakan pantau website atau hubungi kami.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Berapa biaya pendaftaran dan SPP?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Biaya pendaftaran adalah Rp 150.000 dan SPP bulanan adalah Rp 50.000. Ada juga program beasiswa untuk siswa berprestasi dan kurang mampu.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Apakah ada asrama untuk siswa?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Ya, kami menyediakan asrama untuk siswa yang berasal dari luar kota dengan kapasitas terbatas. Pendaftaran asrama dilakukan bersamaan dengan PPDB.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Bagaimana prospek kerja setelah lulus?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Lulusan SMKN 2 Bangkalan memiliki prospek kerja yang sangat baik. Kami bekerja sama dengan berbagai industri dan banyak alumni yang langsung bekerja atau melanjutkan ke perguruan tinggi.</p>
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
