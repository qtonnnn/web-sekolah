# Website SMKN 2 Bangkalan

Website resmi SMKN 2 Bangkalan yang dibangun menggunakan PHP Native dengan desain modern dan responsif.

## Fitur Utama

### 🏠 Halaman Utama (index.php)
- Hero section dengan informasi sekolah
- Statistik sekolah (jumlah siswa, program, guru, dll)
- Berita terkini
- Program kejuruan unggulan
- Footer lengkap dengan informasi kontak

### 📖 Halaman Tentang (tentang.php)
- Sejarah singkat sekolah
- Visi dan Misi
- Nilai-nilai sekolah
- Pencapaian dan prestasi
- Timeline milestone sekolah

### 🎓 Program Kejuruan (program.php)
- 12 program kejuruan lengkap dengan detail
- Sistem filter berdasarkan kategori
- Informasi mata pelajaran dan prospek karir
- Informasi pendaftaran PPDB

### 👨‍🏫 Guru & Staf (guru.php)
- Profil pimpinan sekolah
- Daftar guru mata pelajaran
- Tenaga kependidikan
- Statistik guru dan staf

### 📰 Berita & Pengumuman (berita.php)
- Berita utama (featured)
- Grid berita dengan kategori
- Sistem filter berita
- Newsletter subscription
- Pagination

### 📞 Kontak (kontak.php)
- Informasi kontak lengkap
- Form kontak dengan validasi
- Peta lokasi sekolah
- Media sosial
- FAQ section

## Teknologi yang Digunakan

- **PHP Native** - Backend dan server-side logic
- **HTML5** - Struktur halaman
- **CSS3** - Styling dengan modern design
- **JavaScript** - Interaktivitas dan UX enhancement
- **Font Awesome** - Icons
- **Google Fonts** - Typography (Poppins)

## Fitur Teknis

### 🎨 Desain
- Modern dan clean design
- Responsive untuk semua device
- Gradient backgrounds
- Card-based layout
- Hover effects dan animations
- Mobile-first approach

### ⚡ Interaktivitas
- Mobile navigation menu
- Filter sistem untuk program, berita, dan staf
- FAQ accordion
- Form validation
- Smooth scrolling
- Counter animations
- Back to top button

### 📱 Responsif
- Mobile navigation hamburger menu
- Grid layouts yang adaptif
- Typography scaling
- Touch-friendly interface
- Optimized untuk semua screen sizes

## Struktur File

```
sekolah/
├── index.php              # Halaman utama
├── tentang.php            # Halaman tentang sekolah
├── program.php            # Program kejuruan
├── guru.php               # Guru dan staf
├── berita.php             # Berita dan pengumuman
├── kontak.php             # Kontak dan form
├── assets/
│   ├── css/
│   │   └── style.css      # Stylesheet utama
│   ├── js/
│   │   └── script.js      # JavaScript functionality
│   └── images/            # Folder untuk gambar
└── README.md              # Dokumentasi
```

## Cara Penggunaan

1. **Setup Server**
   - Pastikan XAMPP/LAMPP sudah terinstall
   - Letakkan folder project di `/opt/lampp/htdocs/sekolah/`
   - Start Apache server

2. **Akses Website**
   - Buka browser dan akses `http://localhost/sekolah/`
   - Website siap digunakan

3. **Kustomisasi**
   - Edit file PHP untuk mengubah konten
   - Modifikasi CSS untuk styling
   - Update JavaScript untuk functionality

## Konten yang Dapat Disesuaikan

### Data Sekolah
- Informasi sekolah di `index.php`
- Data guru dan staf di `guru.php`
- Program kejuruan di `program.php`
- Berita dan pengumuman di `berita.php`

### Styling
- Warna utama di `assets/css/style.css`
- Font dan typography
- Layout dan spacing
- Responsive breakpoints

### Functionality
- Form processing di `kontak.php`
- Filter systems
- Navigation behavior
- Animations dan effects

## Browser Support

- Chrome (recommended)
- Firefox
- Safari
- Edge
- Mobile browsers

## Catatan Pengembangan

- Website ini menggunakan PHP Native tanpa framework
- Semua data masih dalam bentuk array PHP (dapat diintegrasikan dengan database)
- Form contact sudah memiliki validasi client-side
- Ready untuk diintegrasikan dengan database MySQL
- SEO-friendly structure

## Kontribusi

Untuk pengembangan lebih lanjut, silakan:
1. Fork repository
2. Buat feature branch
3. Commit perubahan
4. Push ke branch
5. Buat Pull Request

## Lisensi

Website ini dibuat untuk SMKN 2 Bangkalan. Semua hak cipta dilindungi.

---

**Dibuat dengan ❤️ untuk SMKN 2 Bangkalan**
