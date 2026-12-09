// Membuka blok kode PHP untuk pemrosesan data dan logika server.
<?php
// Memuat berkas pendukung yang diperlukan oleh halaman ini.
require_once __DIR__ . '/../layouts/header.php';
// Memuat berkas pendukung yang diperlukan oleh halaman ini.
require_once __DIR__ . '/../layouts/navbar.php';
// Baris kosong sebagai pemisah kelompok kode.

// Menjalankan instruksi PHP untuk mendukung logika halaman.
$guru = $data['guru'] ?? [];
// Menyiapkan atau mengambil data yang digunakan oleh tampilan halaman.
$settings = $data['settings'] ?? [];
// Baris kosong sebagai pemisah kelompok kode.

// Mendefinisikan fungsi yang menjalankan bagian logika tertentu.
function get_initials(string $name): string {
// Menjalankan instruksi PHP untuk mendukung logika halaman.
    $words = preg_split('/\s+/', trim($name));
// Menjalankan instruksi PHP untuk mendukung logika halaman.
    $initials = '';
// Mengulang data satu per satu untuk ditampilkan atau diproses.
    foreach (array_slice($words, 0, 2) as $w) {
// Menjalankan instruksi PHP untuk mendukung logika halaman.
        $initials .= mb_substr($w, 0, 1);
// Menutup blok fungsi, kondisi, atau pengulangan.
    }
// Mengembalikan hasil pemrosesan dari fungsi.
    return strtoupper($initials ?: 'M');
// Menutup blok fungsi, kondisi, atau pengulangan.
}
// Menutup blok kode PHP dan melanjutkan tampilan HTML.
?>
<!-- Memisahkan elemen tampilan agar susunan kode lebih mudah dibaca. -->

<!-- Memulai area utama isi halaman. -->
<main>
    <!-- HERO PROFIL RESMI -->
<!-- Membuka bagian konten utama pada halaman. -->
    <section class="page-hero-clean">
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
        <div class="container">
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
            <div class="hero-label">Identitas &amp; Dokumen Resmi Madrasah</div>
<!-- Menampilkan judul utama halaman. -->
            <h1>Profil Lengkap <span>MTS Al-Huda Gondang</span></h1>
<!-- Menampilkan teks penjelasan atau deskripsi. -->
            <p>
<!-- Menampilkan teks atau konten informatif kepada pengguna. -->
                Membina generasi yang berilmu amaliah, cerdas dalam ilmu pengetahuan, dan teguh dalam akhlakul karimah di bawah naungan Yayasan Pendidikan Islam Al-Huda Pandean, Gondang, Nganjuk.
<!-- Menutup teks penjelasan atau deskripsi. -->
            </p>
<!-- Menutup wadah elemen tampilan. -->
        </div>
<!-- Menutup bagian konten halaman. -->
    </section>
<!-- Memisahkan elemen tampilan agar susunan kode lebih mudah dibaca. -->

    <!-- SECTION 1: DATA POKOK PENDIDIKAN MADRASAH -->
<!-- Membuka bagian konten utama pada halaman. -->
    <section style="padding: 56px 0 32px; background: #FFFFFF;">
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
        <div class="container">
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
            <div class="doc-card">
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                <div class="doc-card-header">
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                    <div>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                        <div class="section-pretitle">Satuan Pendidikan</div>
<!-- Menampilkan judul bagian atau kartu. -->
                        <h2 class="doc-card-title">Data Pokok Kelembagaan Madrasah</h2>
<!-- Menutup wadah elemen tampilan. -->
                    </div>
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                    <span class="doc-status-badge">
<!-- Menampilkan teks atau konten informatif kepada pengguna. -->
                        Status: Terakreditasi "A" (Unggul) BAN-PDM
<!-- Menutup teks pendek atau label. -->
                    </span>
<!-- Menutup wadah elemen tampilan. -->
                </div>
<!-- Memisahkan elemen tampilan agar susunan kode lebih mudah dibaca. -->

<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                <div class="doc-grid">
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                    <div class="doc-item">
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                        <span class="doc-label">Nama Lembaga</span>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                        <div class="doc-value">MTs Al-Huda Gondang</div>
<!-- Menutup wadah elemen tampilan. -->
                    </div>
<!-- Memisahkan elemen tampilan agar susunan kode lebih mudah dibaca. -->

<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                    <div class="doc-item">
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                        <span class="doc-label">NPSN / NSM</span>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                        <div class="doc-value">20582910 / 121235180039</div>
<!-- Menutup wadah elemen tampilan. -->
                    </div>
<!-- Memisahkan elemen tampilan agar susunan kode lebih mudah dibaca. -->

<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                    <div class="doc-item">
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                        <span class="doc-label">Kepala Madrasah</span>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                        <div class="doc-value">M. Abdul Haris Jauhari, S.Pd.I</div>
<!-- Menutup wadah elemen tampilan. -->
                    </div>
<!-- Memisahkan elemen tampilan agar susunan kode lebih mudah dibaca. -->

<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                    <div class="doc-item">
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                        <span class="doc-label">Naungan Yayasan</span>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                        <div class="doc-value">Yayasan Pendidikan Islam Al-Huda</div>
<!-- Menutup wadah elemen tampilan. -->
                    </div>
<!-- Memisahkan elemen tampilan agar susunan kode lebih mudah dibaca. -->

<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                    <div class="doc-item">
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                        <span class="doc-label">Alamat Lengkap</span>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                        <div class="doc-value" style="font-size: 13.5px; font-weight: 700;">
<!-- Menampilkan teks atau konten informatif kepada pengguna. -->
                            Jl. Letjend Suprapto No. 16, Desa Pandean, Kec. Gondang, Kab. Nganjuk
<!-- Menutup wadah elemen tampilan. -->
                        </div>
<!-- Menutup wadah elemen tampilan. -->
                    </div>
<!-- Memisahkan elemen tampilan agar susunan kode lebih mudah dibaca. -->

<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                    <div class="doc-item">
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                        <span class="doc-label">Izin Operasional &amp; Afiliasi</span>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                        <div class="doc-value" style="font-size: 13.5px; font-weight: 700;">
<!-- Menampilkan teks atau konten informatif kepada pengguna. -->
                            Kementerian Agama Republik Indonesia
<!-- Menutup wadah elemen tampilan. -->
                        </div>
<!-- Menutup wadah elemen tampilan. -->
                    </div>
<!-- Menutup wadah elemen tampilan. -->
                </div>
<!-- Menutup wadah elemen tampilan. -->
            </div>
<!-- Memisahkan elemen tampilan agar susunan kode lebih mudah dibaca. -->

            <!-- VISI, MISI, & TUJUAN STRATEGIS -->
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
            <div class="visi-misi-v2-grid">
                <!-- VISI -->
<!-- Membuka kartu atau artikel informasi. -->
                <article class="visi-v2-card">
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                    <span class="vm-tag green">Visi Madrasah</span>
<!-- Menampilkan judul kecil informasi. -->
                    <h3 class="visi-v2-quote">
<!-- Menampilkan teks atau konten informatif kepada pengguna. -->
                        "Terbentuknya Generasi Cerdas, Berilmu Amaliah, Beramal Ilmiah, dan Berakhlakul Karimah."
<!-- Menutup judul kecil informasi. -->
                    </h3>
<!-- Menampilkan teks penjelasan atau deskripsi. -->
                    <p class="visi-v2-desc">
<!-- Menampilkan teks atau konten informatif kepada pengguna. -->
                        Visi ini mencerminkan tekad madrasah untuk melahirkan lulusan yang seimbang antara kematangan intelektual, kecakapan hidup, dan keluhuran pekerti di tengah kehidupan masyarakat.
<!-- Menutup teks penjelasan atau deskripsi. -->
                    </p>
<!-- Menutup kartu atau artikel informasi. -->
                </article>
<!-- Memisahkan elemen tampilan agar susunan kode lebih mudah dibaca. -->

                <!-- MISI -->
<!-- Membuka kartu atau artikel informasi. -->
                <article class="misi-v2-card">
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                    <span class="vm-tag blue">Misi Madrasah</span>
<!-- Membuka daftar berurutan. -->
                    <ol class="misi-v2-list">
<!-- Menampilkan satu item dalam daftar. -->
                        <li class="misi-v2-item">
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                            <span class="misi-v2-num">1</span>
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                            <span>Menyelenggarakan pendidikan formal dan kepesantrenan yang berkualitas dan terjangkau bagi masyarakat.</span>
<!-- Menutup satu item daftar. -->
                        </li>
<!-- Menampilkan satu item dalam daftar. -->
                        <li class="misi-v2-item">
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                            <span class="misi-v2-num">2</span>
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                            <span>Membina kemampuan baca tulis, tahsin tartil, dan tahfidz Al-Qur'an secara berkesinambungan.</span>
<!-- Menutup satu item daftar. -->
                        </li>
<!-- Menampilkan satu item dalam daftar. -->
                        <li class="misi-v2-item">
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                            <span class="misi-v2-num">3</span>
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                            <span>Membiasakan nilai akhlakul karimah dan ibadah harian seperti sholat dhuha dan sholat dhuhur berjamaah.</span>
<!-- Menutup satu item daftar. -->
                        </li>
<!-- Menampilkan satu item dalam daftar. -->
                        <li class="misi-v2-item">
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                            <span class="misi-v2-num">4</span>
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                            <span>Mengembangkan potensi akademik dan non-akademik siswa melalui bimbingan intensif dan kegiatan kepanduan.</span>
<!-- Menutup satu item daftar. -->
                        </li>
<!-- Menampilkan satu item dalam daftar. -->
                        <li class="misi-v2-item">
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                            <span class="misi-v2-num">5</span>
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                            <span>Mewujudkan tata kelola madrasah yang akuntabel, transparan, dan berbasis teknologi informasi.</span>
<!-- Menutup satu item daftar. -->
                        </li>
<!-- Menutup daftar berurutan. -->
                    </ol>
<!-- Menutup kartu atau artikel informasi. -->
                </article>
<!-- Menutup wadah elemen tampilan. -->
            </div>
<!-- Menutup wadah elemen tampilan. -->
        </div>
<!-- Menutup bagian konten halaman. -->
    </section>
<!-- Memisahkan elemen tampilan agar susunan kode lebih mudah dibaca. -->

    <!-- SECTION 2: DATA PENDIDIK & TENAGA KEPENDIDIKAN (GTK) -->
<!-- Membuka bagian konten utama pada halaman. -->
    <section style="padding: 56px 0 72px; background: #F8FAFC; border-top: 1px solid var(--border);">
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
        <div class="container">
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
            <div class="section-head centered">
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                <div class="section-pretitle">Tenaga Pendidik</div>
<!-- Menampilkan judul bagian atau kartu. -->
                <h2 class="section-title">Guru &amp; Tenaga Kependidikan</h2>
<!-- Menampilkan teks penjelasan atau deskripsi. -->
                <p class="section-subtitle">
<!-- Menampilkan teks atau konten informatif kepada pengguna. -->
                    Dewan asatidz dan tenaga kependidikan berdedikasi membimbing dan mendampingi santri MTs Al-Huda Gondang.
<!-- Menutup teks penjelasan atau deskripsi. -->
                </p>
<!-- Menutup wadah elemen tampilan. -->
            </div>
<!-- Memisahkan elemen tampilan agar susunan kode lebih mudah dibaca. -->

<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
            <div class="teachers-v2-grid">
// Menjalankan satu instruksi PHP lalu kembali ke tampilan HTML.
                <?php if (empty($guru)): ?>
<!-- Menampilkan teks penjelasan atau deskripsi. -->
                    <p style="color: #64748B; text-align: center; grid-column: 1 / -1; padding: 32px; background: #FFFFFF; border-radius: 12px; border: 1px solid var(--border);">
<!-- Menampilkan teks atau konten informatif kepada pengguna. -->
                        Data tenaga pendidik sedang diperbarui oleh bagian tata usaha madrasah.
<!-- Menutup teks penjelasan atau deskripsi. -->
                    </p>
// Menjalankan satu instruksi PHP lalu kembali ke tampilan HTML.
                <?php else: ?>
// Menjalankan satu instruksi PHP lalu kembali ke tampilan HTML.
                    <?php foreach ($guru as $g): ?>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                        <div class="teacher-v2-card">
// Menjalankan satu instruksi PHP lalu kembali ke tampilan HTML.
                            <?php if (!empty($g['avatar_path'])): ?>
// Menjalankan atau mencetak bagian PHP yang berkaitan dengan tampilan.
                                <img src="<?= base_url($g['avatar_path']) ?>"
// Menjalankan instruksi PHP untuk mendukung logika halaman.
                                     alt="<?= htmlspecialchars($g['name']) ?>"
<!-- Menampilkan teks atau konten informatif kepada pengguna. -->
                                     class="teacher-v2-avatar"
<!-- Menampilkan teks atau konten informatif kepada pengguna. -->
                                     style="object-fit: cover;">
// Menjalankan satu instruksi PHP lalu kembali ke tampilan HTML.
                            <?php else: ?>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                                <div class="teacher-v2-avatar">
// Menjalankan atau mencetak bagian PHP yang berkaitan dengan tampilan.
                                    <?= htmlspecialchars(get_initials($g['name'])) ?>
<!-- Menutup wadah elemen tampilan. -->
                                </div>
// Menjalankan satu instruksi PHP lalu kembali ke tampilan HTML.
                            <?php endif; ?>
<!-- Memisahkan elemen tampilan agar susunan kode lebih mudah dibaca. -->

<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                            <div style="min-width: 0; flex: 1;">
<!-- Menampilkan judul kecil informasi. -->
                                <h3 class="teacher-v2-name">
// Menjalankan atau mencetak bagian PHP yang berkaitan dengan tampilan.
                                    <?= htmlspecialchars($g['name']) ?>
<!-- Menutup judul kecil informasi. -->
                                </h3>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                                <div class="teacher-v2-role">
// Menjalankan atau mencetak bagian PHP yang berkaitan dengan tampilan.
                                    <?= htmlspecialchars($g['subject_specialty'] ?? 'Guru / Pendidik') ?>
<!-- Menutup wadah elemen tampilan. -->
                                </div>
// Menjalankan satu instruksi PHP lalu kembali ke tampilan HTML.
                                <?php if (!empty($g['nip'])): ?>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                                    <div class="teacher-v2-nip">
// Menjalankan instruksi PHP untuk mendukung logika halaman.
                                        NIP: <?= htmlspecialchars($g['nip']) ?>
<!-- Menutup wadah elemen tampilan. -->
                                    </div>
// Menjalankan satu instruksi PHP lalu kembali ke tampilan HTML.
                                <?php elseif (!empty($g['employment_status'])): ?>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                                    <div class="teacher-v2-nip" style="text-transform: uppercase;">
// Menjalankan instruksi PHP untuk mendukung logika halaman.
                                        Status: <?= htmlspecialchars($g['employment_status']) ?>
<!-- Menutup wadah elemen tampilan. -->
                                    </div>
// Menjalankan satu instruksi PHP lalu kembali ke tampilan HTML.
                                <?php endif; ?>
<!-- Menutup wadah elemen tampilan. -->
                            </div>
<!-- Menutup wadah elemen tampilan. -->
                        </div>
// Menjalankan satu instruksi PHP lalu kembali ke tampilan HTML.
                    <?php endforeach; ?>
// Menjalankan satu instruksi PHP lalu kembali ke tampilan HTML.
                <?php endif; ?>
<!-- Menutup wadah elemen tampilan. -->
            </div>
<!-- Menutup wadah elemen tampilan. -->
        </div>
<!-- Menutup bagian konten halaman. -->
    </section>
<!-- Menutup area utama isi halaman. -->
</main>
<!-- Memisahkan elemen tampilan agar susunan kode lebih mudah dibaca. -->

// Menjalankan satu instruksi PHP lalu kembali ke tampilan HTML.
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
