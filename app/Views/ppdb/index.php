// Membuka blok kode PHP untuk pemrosesan data dan logika server.
<?php
// Memuat berkas pendukung yang diperlukan oleh halaman ini.
require_once __DIR__ . '/../layouts/header.php';
// Memuat berkas pendukung yang diperlukan oleh halaman ini.
require_once __DIR__ . '/../layouts/navbar.php';
// Baris kosong sebagai pemisah kelompok kode.

// Menyiapkan atau mengambil data yang digunakan oleh tampilan halaman.
$settings = $data['settings'] ?? [];
// Menyiapkan atau mengambil data yang digunakan oleh tampilan halaman.
$documents = $data['documents'] ?? [];
// Menyiapkan atau mengambil data yang digunakan oleh tampilan halaman.
$ppdbTitle = $settings['ppdb_title'] ?? 'Penerimaan Peserta Didik Baru (PPDB)';
// Menyiapkan atau mengambil data yang digunakan oleh tampilan halaman.
$ppdbStatus = $settings['ppdb_status'] ?? 'Buka';
// Menyiapkan atau mengambil data yang digunakan oleh tampilan halaman.
$ppdbQuota = $settings['ppdb_quota'] ?? '3 Rombel (Rasio Efektif)';
// Menyiapkan atau mengambil data yang digunakan oleh tampilan halaman.
$ppdbContact = $settings['ppdb_contact'] ?? '(0358) 123456 / 0812-3456-7890';
// Menutup blok kode PHP dan melanjutkan tampilan HTML.
?>
<!-- Memisahkan elemen tampilan agar susunan kode lebih mudah dibaca. -->

<!-- Memulai area utama isi halaman. -->
<main>
<!-- Membuka bagian konten utama pada halaman. -->
    <section class="page-hero-clean">
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
        <div class="container">
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
            <div class="hero-label">Penerimaan Siswa &amp; Santri Baru</div>
// Menjalankan atau mencetak bagian PHP yang berkaitan dengan tampilan.
            <h1><?= htmlspecialchars($ppdbTitle) ?></h1>
<!-- Menampilkan teks penjelasan atau deskripsi. -->
            <p>
<!-- Menampilkan teks atau konten informatif kepada pengguna. -->
                Selamat datang calon santri MTs Al-Huda Gondang. Kami membuka kesempatan belajar bagi putra-putri lulusan SD/MI untuk menimba ilmu agama dan ilmu pengetahuan umum dalam lingkungan yang asri dan berakhlak mulia.
<!-- Menutup teks penjelasan atau deskripsi. -->
            </p>
<!-- Menutup wadah elemen tampilan. -->
        </div>
<!-- Menutup bagian konten halaman. -->
    </section>
<!-- Memisahkan elemen tampilan agar susunan kode lebih mudah dibaca. -->

<!-- Membuka bagian konten utama pada halaman. -->
    <section style="padding: 56px 0 72px; background: #FFFFFF;">
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
        <div class="container">
            <!-- STATUS PPDB BANNER -->
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
            <div style="background: #F8FAFC; border: 1px solid var(--border); border-left: 4px solid #15803D; border-radius: 12px; padding: 22px 28px; margin-bottom: 40px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                <div>
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                    <span style="font-size: 11.5px; font-weight: 700; color: #15803D; text-transform: uppercase; letter-spacing: 0.06em; display: block; margin-bottom: 4px;">
<!-- Menampilkan teks atau konten informatif kepada pengguna. -->
                        Status Pendaftaran
<!-- Menutup teks pendek atau label. -->
                    </span>
<!-- Menampilkan teks dengan penekanan tebal. -->
                    <strong style="font-size: 18px; color: #0F172A;">
// Menjalankan instruksi PHP untuk mendukung logika halaman.
                        Pendaftaran Sedang Berlangsung &middot; Kuota: <?= htmlspecialchars($ppdbQuota) ?>
<!-- Menutup teks yang diberi penekanan tebal. -->
                    </strong>
<!-- Menutup wadah elemen tampilan. -->
                </div>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                <div>
// Menjalankan atau mencetak bagian PHP yang berkaitan dengan tampilan.
                    <a href="<?= url('kontak') ?>" class="btn btn-primary" style="font-size: 13.5px;">
<!-- Menampilkan teks atau konten informatif kepada pengguna. -->
                        Hubungi Panitia PPDB
<!-- Menutup tautan halaman atau tindakan. -->
                    </a>
<!-- Menutup wadah elemen tampilan. -->
                </div>
<!-- Menutup wadah elemen tampilan. -->
            </div>
<!-- Memisahkan elemen tampilan agar susunan kode lebih mudah dibaca. -->

            <!-- DUA KOLOM: PERSYARATAN & ALUR -->
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
            <div class="visi-misi-v2-grid">
                <!-- PERSYARATAN -->
<!-- Membuka kartu atau artikel informasi. -->
                <article class="visi-v2-card">
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                    <span class="vm-tag green">Persyaratan Pendaftaran</span>
<!-- Menampilkan judul kecil informasi. -->
                    <h3 style="font-size: 18px; font-weight: 800; color: #0F172A; margin: 0 0 16px;">
<!-- Menampilkan teks atau konten informatif kepada pengguna. -->
                        Berkas Kelengkapan Calon Santri
<!-- Menutup judul kecil informasi. -->
                    </h3>
<!-- Membuka daftar tanpa urutan. -->
                    <ul style="padding-left: 20px; margin: 0; font-size: 14px; color: #334155; line-height: 1.75;">
<!-- Menampilkan satu item dalam daftar. -->
                        <li style="margin-bottom: 8px;">Mengisi formulir pendaftaran resmi madrasah.</li>
<!-- Menampilkan satu item dalam daftar. -->
                        <li style="margin-bottom: 8px;">Fotokopi Ijazah / Surat Keterangan Lulus (SKL) SD/MI yang telah dilegalisir (2 lembar).</li>
<!-- Menampilkan satu item dalam daftar. -->
                        <li style="margin-bottom: 8px;">Fotokopi Kartu Keluarga (KK) dan Akta Kelahiran calon siswa (2 lembar).</li>
<!-- Menampilkan satu item dalam daftar. -->
                        <li style="margin-bottom: 8px;">Fotokopi KTP kedua orang tua / wali santri (2 lembar).</li>
<!-- Menampilkan satu item dalam daftar. -->
                        <li style="margin-bottom: 8px;">Pas foto resmi ukuran 3x4 berpakaian rapi (3 lembar).</li>
<!-- Menampilkan satu item dalam daftar. -->
                        <li>Fotokopi Kartu Indonesia Pintar (KIP) / PKH bila memiliki.</li>
<!-- Menutup daftar tanpa urutan. -->
                    </ul>
<!-- Menutup kartu atau artikel informasi. -->
                </article>
<!-- Memisahkan elemen tampilan agar susunan kode lebih mudah dibaca. -->

                <!-- ALUR PENDAFTARAN -->
<!-- Membuka kartu atau artikel informasi. -->
                <article class="misi-v2-card">
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                    <span class="vm-tag blue">Alur Pendaftaran</span>
<!-- Menampilkan judul kecil informasi. -->
                    <h3 style="font-size: 18px; font-weight: 800; color: #0F172A; margin: 0 0 16px;">
<!-- Menampilkan teks atau konten informatif kepada pengguna. -->
                        Tahapan Registrasi Santri Baru
<!-- Menutup judul kecil informasi. -->
                    </h3>
<!-- Membuka daftar berurutan. -->
                    <ol class="misi-v2-list">
<!-- Menampilkan satu item dalam daftar. -->
                        <li class="misi-v2-item">
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                            <span class="misi-v2-num">1</span>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                            <div>
<!-- Menampilkan teks dengan penekanan tebal. -->
                                <strong style="color: #0F172A; display: block;">Pengambilan &amp; Pengisian Formulir</strong>
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                                <span>Mengambil formulir langsung di kantor tata usaha madrasah atau mengunduh dokumen formulir di bawah ini.</span>
<!-- Menutup wadah elemen tampilan. -->
                            </div>
<!-- Menutup satu item daftar. -->
                        </li>
<!-- Menampilkan satu item dalam daftar. -->
                        <li class="misi-v2-item">
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                            <span class="misi-v2-num">2</span>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                            <div>
<!-- Menampilkan teks dengan penekanan tebal. -->
                                <strong style="color: #0F172A; display: block;">Penyerahan &amp; Verifikasi Berkas</strong>
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                                <span>Menyerahkan berkas kelengkapan kepada panitia PPDB di MTs Al-Huda Gondang untuk pemeriksaan administrasi.</span>
<!-- Menutup wadah elemen tampilan. -->
                            </div>
<!-- Menutup satu item daftar. -->
                        </li>
<!-- Menampilkan satu item dalam daftar. -->
                        <li class="misi-v2-item">
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                            <span class="misi-v2-num">3</span>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                            <div>
<!-- Menampilkan teks dengan penekanan tebal. -->
                                <strong style="color: #0F172A; display: block;">Observasi Minat &amp; Bimbingan Baca Quran</strong>
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                                <span>Pemetaan awal kemampuan membaca Al-Qur'an dan wawancara minat santri bersama orang tua/wali.</span>
<!-- Menutup wadah elemen tampilan. -->
                            </div>
<!-- Menutup satu item daftar. -->
                        </li>
<!-- Menampilkan satu item dalam daftar. -->
                        <li class="misi-v2-item">
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                            <span class="misi-v2-num">4</span>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                            <div>
<!-- Menampilkan teks dengan penekanan tebal. -->
                                <strong style="color: #0F172A; display: block;">Daftar Ulang &amp; Masa Ta'aruf Siswa Madrasah (MATSAMA)</strong>
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                                <span>Pemberkasan akhir, pembagian seragam, dan pengenalan lingkungan belajar madrasah.</span>
<!-- Menutup wadah elemen tampilan. -->
                            </div>
<!-- Menutup satu item daftar. -->
                        </li>
<!-- Menutup daftar berurutan. -->
                    </ol>
<!-- Menutup kartu atau artikel informasi. -->
                </article>
<!-- Menutup wadah elemen tampilan. -->
            </div>
<!-- Memisahkan elemen tampilan agar susunan kode lebih mudah dibaca. -->

            <!-- UNDUHAN DOKUMEN PPDB RESMI -->
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
            <div class="doc-card" style="margin-top: 40px; margin-bottom: 0;">
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                <div class="doc-card-header" style="align-items: flex-start;">
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                    <div>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                        <div class="section-pretitle">Berkas Resmi</div>
<!-- Menampilkan judul bagian atau kartu. -->
                        <h2 class="doc-card-title">Unduhan Formulir &amp; Brosur PPDB</h2>
<!-- Menampilkan teks penjelasan atau deskripsi. -->
                        <p style="margin: 6px 0 0; font-size: 13.5px; color: #64748B;">
<!-- Menampilkan teks atau konten informatif kepada pengguna. -->
                            Silakan unduh dokumen panduan dan formulir pendaftaran resmi di bawah ini untuk kelengkapan administrasi calon santri.
<!-- Menutup teks penjelasan atau deskripsi. -->
                        </p>
<!-- Menutup wadah elemen tampilan. -->
                    </div>
// Menjalankan satu instruksi PHP lalu kembali ke tampilan HTML.
                    <?php if (!empty($documents)): ?>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                        <div style="font-size: 12.5px; color: #15803D; background: #DCFCE7; border: 1px solid #BBF7D0; font-weight: 700; padding: 6px 14px; border-radius: 999px; display: inline-flex; align-items: center; gap: 6px;">
<!-- Menampilkan ikon SVG pada elemen antarmuka. -->
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
// Menjalankan atau mencetak bagian PHP yang berkaitan dengan tampilan.
                            <?= count($documents) ?> Berkas Resmi
<!-- Menutup wadah elemen tampilan. -->
                        </div>
// Menjalankan satu instruksi PHP lalu kembali ke tampilan HTML.
                    <?php endif; ?>
<!-- Menutup wadah elemen tampilan. -->
                </div>
<!-- Memisahkan elemen tampilan agar susunan kode lebih mudah dibaca. -->

// Menjalankan satu instruksi PHP lalu kembali ke tampilan HTML.
                <?php if (empty($documents)): ?>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                    <div style="padding: 32px 24px; background: #F8FAFC; border: 1px dashed #CBD5E1; border-radius: 12px; text-align: center; color: #64748B; font-size: 14px;">
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                        <div style="font-weight: 700; color: #0F172A; margin-bottom: 4px;">Belum Ada Berkas Digital yang Diunggah</div>
<!-- Menampilkan teks atau konten informatif kepada pengguna. -->
                        Formulir cetak dan brosur dapat diambil langsung di sekretariat pendaftaran madrasah setiap hari kerja (07.00 - 14.00 WIB).
<!-- Menutup wadah elemen tampilan. -->
                    </div>
// Menjalankan satu instruksi PHP lalu kembali ke tampilan HTML.
                <?php else: ?>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                    <div class="ppdb-doc-grid">
// Menjalankan satu instruksi PHP lalu kembali ke tampilan HTML.
                        <?php foreach ($documents as $doc): ?>
// Membuka blok kode PHP untuk pemrosesan data dan logika server.
                            <?php 
// Menyiapkan atau mengambil data yang digunakan oleh tampilan halaman.
                                $docInfo = doc_type_badge($doc['mime_type'] ?? '', $doc['file_path'] ?? '');
// Menyiapkan atau mengambil data yang digunakan oleh tampilan halaman.
                                $fileSizeFormatted = !empty($doc['file_size']) ? format_bytes((int)$doc['file_size']) : '';
// Menutup blok kode PHP dan melanjutkan tampilan HTML.
                            ?>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                            <div class="ppdb-doc-item">
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                                <div class="ppdb-doc-top">
// Menjalankan atau mencetak bagian PHP yang berkaitan dengan tampilan.
                                    <div class="ppdb-doc-icon-box" style="background: <?= $docInfo['bg'] ?>; color: <?= $docInfo['color'] ?>; border: 1px solid <?= $docInfo['border'] ?>;">
// Menjalankan satu instruksi PHP lalu kembali ke tampilan HTML.
                                        <?php if ($docInfo['icon'] === 'pdf'): ?>
<!-- Menampilkan ikon SVG pada elemen antarmuka. -->
                                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
<!-- Menampilkan teks penjelasan atau deskripsi. -->
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
<!-- Menampilkan teks penjelasan atau deskripsi. -->
                                                <polyline points="14 2 14 8 20 8"></polyline>
<!-- Menampilkan satu item dalam daftar. -->
                                                <line x1="16" y1="13" x2="8" y2="13"></line>
<!-- Menampilkan satu item dalam daftar. -->
                                                <line x1="16" y1="17" x2="8" y2="17"></line>
<!-- Menutup gambar ikon SVG. -->
                                            </svg>
// Menjalankan satu instruksi PHP lalu kembali ke tampilan HTML.
                                        <?php elseif ($docInfo['icon'] === 'word'): ?>
<!-- Menampilkan ikon SVG pada elemen antarmuka. -->
                                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
<!-- Menampilkan teks penjelasan atau deskripsi. -->
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
<!-- Menampilkan teks penjelasan atau deskripsi. -->
                                                <polyline points="14 2 14 8 20 8"></polyline>
<!-- Menampilkan satu item dalam daftar. -->
                                                <line x1="9" y1="15" x2="15" y2="15"></line>
<!-- Menampilkan satu item dalam daftar. -->
                                                <line x1="12" y1="12" x2="12" y2="18"></line>
<!-- Menutup gambar ikon SVG. -->
                                            </svg>
// Menjalankan satu instruksi PHP lalu kembali ke tampilan HTML.
                                        <?php elseif ($docInfo['icon'] === 'excel'): ?>
<!-- Menampilkan ikon SVG pada elemen antarmuka. -->
                                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
<!-- Menampilkan teks penjelasan atau deskripsi. -->
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
<!-- Menampilkan teks penjelasan atau deskripsi. -->
                                                <polyline points="14 2 14 8 20 8"></polyline>
<!-- Menampilkan teks penjelasan atau deskripsi. -->
                                                <path d="M8 13h8M8 17h8"></path>
<!-- Menutup gambar ikon SVG. -->
                                            </svg>
// Menjalankan satu instruksi PHP lalu kembali ke tampilan HTML.
                                        <?php else: ?>
<!-- Menampilkan ikon SVG pada elemen antarmuka. -->
                                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
<!-- Menampilkan teks penjelasan atau deskripsi. -->
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
<!-- Menampilkan teks penjelasan atau deskripsi. -->
                                                <polyline points="14 2 14 8 20 8"></polyline>
<!-- Menutup gambar ikon SVG. -->
                                            </svg>
// Menjalankan satu instruksi PHP lalu kembali ke tampilan HTML.
                                        <?php endif; ?>
<!-- Menutup wadah elemen tampilan. -->
                                    </div>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                                    <div style="display: flex; align-items: center; gap: 6px;">
// Menjalankan atau mencetak bagian PHP yang berkaitan dengan tampilan.
                                        <span class="ppdb-type-badge" style="background: <?= $docInfo['bg'] ?>; color: <?= $docInfo['color'] ?>; border: 1px solid <?= $docInfo['border'] ?>;">
// Menjalankan atau mencetak bagian PHP yang berkaitan dengan tampilan.
                                            <?= $docInfo['type'] ?>
<!-- Menutup teks pendek atau label. -->
                                        </span>
// Menjalankan satu instruksi PHP lalu kembali ke tampilan HTML.
                                        <?php if ($fileSizeFormatted !== ''): ?>
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                                            <span style="font-size: 11.5px; font-weight: 600; color: #64748B;">
// Menjalankan atau mencetak bagian PHP yang berkaitan dengan tampilan.
                                                <?= $fileSizeFormatted ?>
<!-- Menutup teks pendek atau label. -->
                                            </span>
// Menjalankan satu instruksi PHP lalu kembali ke tampilan HTML.
                                        <?php endif; ?>
<!-- Menutup wadah elemen tampilan. -->
                                    </div>
<!-- Menutup wadah elemen tampilan. -->
                                </div>
<!-- Memisahkan elemen tampilan agar susunan kode lebih mudah dibaca. -->

<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                                <div class="ppdb-doc-content">
// Menjalankan atau mencetak bagian PHP yang berkaitan dengan tampilan.
                                    <h3 class="ppdb-doc-name" title="<?= htmlspecialchars($doc['title']) ?>">
// Menjalankan atau mencetak bagian PHP yang berkaitan dengan tampilan.
                                        <?= htmlspecialchars($doc['title']) ?>
<!-- Menutup judul kecil informasi. -->
                                    </h3>
// Menjalankan satu instruksi PHP lalu kembali ke tampilan HTML.
                                    <?php if (!empty($doc['description'])): ?>
<!-- Menampilkan teks penjelasan atau deskripsi. -->
                                        <p class="ppdb-doc-desc">
// Menjalankan atau mencetak bagian PHP yang berkaitan dengan tampilan.
                                            <?= htmlspecialchars($doc['description']) ?>
<!-- Menutup teks penjelasan atau deskripsi. -->
                                        </p>
// Menjalankan satu instruksi PHP lalu kembali ke tampilan HTML.
                                    <?php endif; ?>
<!-- Menutup wadah elemen tampilan. -->
                                </div>
<!-- Memisahkan elemen tampilan agar susunan kode lebih mudah dibaca. -->

<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                                <div class="ppdb-doc-bottom">
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                                    <div class="ppdb-doc-counter">
<!-- Menampilkan ikon SVG pada elemen antarmuka. -->
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
<!-- Menampilkan teks penjelasan atau deskripsi. -->
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/>
<!-- Menutup gambar ikon SVG. -->
                                        </svg>
// Menjalankan atau mencetak bagian PHP yang berkaitan dengan tampilan.
                                        <span><?= number_format((int)($doc['download_count'] ?? 0), 0, ',', '.') ?>x diunduh</span>
<!-- Menutup wadah elemen tampilan. -->
                                    </div>
// Menjalankan atau mencetak bagian PHP yang berkaitan dengan tampilan.
                                    <a href="<?= base_url('ppdb/download/' . $doc['id']) ?>" target="_blank" download class="btn-doc-download">
<!-- Menampilkan teks pendek atau label dalam satu baris. -->
                                        <span>Unduh Berkas</span>
<!-- Menampilkan ikon SVG pada elemen antarmuka. -->
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
<!-- Menampilkan teks penjelasan atau deskripsi. -->
                                            <path d="M5 12h14M12 5l7 7-7 7"/>
<!-- Menutup gambar ikon SVG. -->
                                        </svg>
<!-- Menutup tautan halaman atau tindakan. -->
                                    </a>
<!-- Menutup wadah elemen tampilan. -->
                                </div>
<!-- Menutup wadah elemen tampilan. -->
                            </div>
// Menjalankan satu instruksi PHP lalu kembali ke tampilan HTML.
                        <?php endforeach; ?>
<!-- Menutup wadah elemen tampilan. -->
                    </div>
// Menjalankan satu instruksi PHP lalu kembali ke tampilan HTML.
                <?php endif; ?>
<!-- Menutup wadah elemen tampilan. -->
            </div>
<!-- Memisahkan elemen tampilan agar susunan kode lebih mudah dibaca. -->

/* Menambahkan gaya pada tata letak atau elemen halaman. */
            <style>
/* Mendefinisikan target atau aturan gaya tampilan. */
            .ppdb-doc-grid {
/* Mengatur nilai properti tampilan elemen. */
                display: grid;
/* Mengatur nilai properti tampilan elemen. */
                grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
/* Mengatur nilai properti tampilan elemen. */
                gap: 20px;
/* Mengatur nilai properti tampilan elemen. */
                align-items: stretch;
/* Menutup kumpulan aturan CSS untuk elemen terkait. */
            }
/* Baris kosong pemisah aturan CSS. */

/* Mendefinisikan target atau aturan gaya tampilan. */
            .ppdb-doc-item {
/* Mengatur nilai properti tampilan elemen. */
                background: #FFFFFF;
/* Mengatur nilai properti tampilan elemen. */
                border: 1px solid var(--border, #E2E8F0);
/* Mengatur nilai properti tampilan elemen. */
                border-radius: 14px;
/* Mengatur nilai properti tampilan elemen. */
                padding: 22px;
/* Mengatur nilai properti tampilan elemen. */
                display: flex;
/* Mengatur nilai properti tampilan elemen. */
                flex-direction: column;
/* Mengatur nilai properti tampilan elemen. */
                justify-content: space-between;
/* Mengatur nilai properti tampilan elemen. */
                transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
/* Mengatur nilai properti tampilan elemen. */
                box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
/* Menutup kumpulan aturan CSS untuk elemen terkait. */
            }
/* Baris kosong pemisah aturan CSS. */

/* Mendefinisikan target atau aturan gaya tampilan. */
            .ppdb-doc-item:hover {
/* Mengatur nilai properti tampilan elemen. */
                border-color: #15803D;
/* Mengatur nilai properti tampilan elemen. */
                transform: translateY(-2px);
/* Mengatur nilai properti tampilan elemen. */
                box-shadow: 0 10px 24px -6px rgba(21, 128, 61, 0.12), 0 4px 8px -2px rgba(15, 23, 42, 0.04);
/* Menutup kumpulan aturan CSS untuk elemen terkait. */
            }
/* Baris kosong pemisah aturan CSS. */

/* Mendefinisikan target atau aturan gaya tampilan. */
            .ppdb-doc-top {
/* Mengatur nilai properti tampilan elemen. */
                display: flex;
/* Mengatur nilai properti tampilan elemen. */
                align-items: center;
/* Mengatur nilai properti tampilan elemen. */
                justify-content: space-between;
/* Mengatur nilai properti tampilan elemen. */
                margin-bottom: 14px;
/* Menutup kumpulan aturan CSS untuk elemen terkait. */
            }
/* Baris kosong pemisah aturan CSS. */

/* Mendefinisikan target atau aturan gaya tampilan. */
            .ppdb-doc-icon-box {
/* Mengatur nilai properti tampilan elemen. */
                width: 44px;
/* Mengatur nilai properti tampilan elemen. */
                height: 44px;
/* Mengatur nilai properti tampilan elemen. */
                border-radius: 10px;
/* Mengatur nilai properti tampilan elemen. */
                display: inline-flex;
/* Mengatur nilai properti tampilan elemen. */
                align-items: center;
/* Mengatur nilai properti tampilan elemen. */
                justify-content: center;
/* Mengatur nilai properti tampilan elemen. */
                flex-shrink: 0;
/* Menutup kumpulan aturan CSS untuk elemen terkait. */
            }
/* Baris kosong pemisah aturan CSS. */

/* Mendefinisikan target atau aturan gaya tampilan. */
            .ppdb-type-badge {
/* Mengatur nilai properti tampilan elemen. */
                font-size: 11px;
/* Mengatur nilai properti tampilan elemen. */
                font-weight: 800;
/* Mengatur nilai properti tampilan elemen. */
                letter-spacing: 0.04em;
/* Mengatur nilai properti tampilan elemen. */
                padding: 3px 8px;
/* Mengatur nilai properti tampilan elemen. */
                border-radius: 6px;
/* Mengatur nilai properti tampilan elemen. */
                text-transform: uppercase;
/* Menutup kumpulan aturan CSS untuk elemen terkait. */
            }
/* Baris kosong pemisah aturan CSS. */

/* Mendefinisikan target atau aturan gaya tampilan. */
            .ppdb-doc-content {
/* Mengatur nilai properti tampilan elemen. */
                flex-grow: 1;
/* Mengatur nilai properti tampilan elemen. */
                margin-bottom: 18px;
/* Menutup kumpulan aturan CSS untuk elemen terkait. */
            }
/* Baris kosong pemisah aturan CSS. */

/* Mendefinisikan target atau aturan gaya tampilan. */
            .ppdb-doc-name {
/* Mengatur nilai properti tampilan elemen. */
                font-size: 15px;
/* Mengatur nilai properti tampilan elemen. */
                font-weight: 700;
/* Mengatur nilai properti tampilan elemen. */
                color: #0F172A;
/* Mengatur nilai properti tampilan elemen. */
                line-height: 1.45;
/* Mengatur nilai properti tampilan elemen. */
                margin: 0 0 6px;
/* Mengatur nilai properti tampilan elemen. */
                word-break: break-word;
/* Menutup kumpulan aturan CSS untuk elemen terkait. */
            }
/* Baris kosong pemisah aturan CSS. */

/* Mendefinisikan target atau aturan gaya tampilan. */
            .ppdb-doc-desc {
/* Mengatur nilai properti tampilan elemen. */
                font-size: 13px;
/* Mengatur nilai properti tampilan elemen. */
                color: #64748B;
/* Mengatur nilai properti tampilan elemen. */
                line-height: 1.5;
/* Mengatur nilai properti tampilan elemen. */
                margin: 0;
/* Mengatur nilai properti tampilan elemen. */
                word-break: break-word;
/* Menutup kumpulan aturan CSS untuk elemen terkait. */
            }
/* Baris kosong pemisah aturan CSS. */

/* Mendefinisikan target atau aturan gaya tampilan. */
            .ppdb-doc-bottom {
/* Mengatur nilai properti tampilan elemen. */
                display: flex;
/* Mengatur nilai properti tampilan elemen. */
                align-items: center;
/* Mengatur nilai properti tampilan elemen. */
                justify-content: space-between;
/* Mengatur nilai properti tampilan elemen. */
                padding-top: 14px;
/* Mengatur nilai properti tampilan elemen. */
                border-top: 1px solid #F1F5F9;
/* Mengatur nilai properti tampilan elemen. */
                gap: 12px;
/* Mengatur nilai properti tampilan elemen. */
                margin-top: auto;
/* Menutup kumpulan aturan CSS untuk elemen terkait. */
            }
/* Baris kosong pemisah aturan CSS. */

/* Mendefinisikan target atau aturan gaya tampilan. */
            .ppdb-doc-counter {
/* Mengatur nilai properti tampilan elemen. */
                display: inline-flex;
/* Mengatur nilai properti tampilan elemen. */
                align-items: center;
/* Mengatur nilai properti tampilan elemen. */
                gap: 5px;
/* Mengatur nilai properti tampilan elemen. */
                font-size: 12px;
/* Mengatur nilai properti tampilan elemen. */
                color: #64748B;
/* Mengatur nilai properti tampilan elemen. */
                font-weight: 600;
/* Mengatur nilai properti tampilan elemen. */
                white-space: nowrap;
/* Menutup kumpulan aturan CSS untuk elemen terkait. */
            }
/* Baris kosong pemisah aturan CSS. */

/* Mendefinisikan target atau aturan gaya tampilan. */
            .btn-doc-download {
/* Mengatur nilai properti tampilan elemen. */
                background: #F0FDF4;
/* Mengatur nilai properti tampilan elemen. */
                color: #15803D;
/* Mengatur nilai properti tampilan elemen. */
                border: 1.5px solid #BBF7D0;
/* Mengatur nilai properti tampilan elemen. */
                border-radius: 8px;
/* Mengatur nilai properti tampilan elemen. */
                padding: 7px 14px;
/* Mengatur nilai properti tampilan elemen. */
                font-size: 12.5px;
/* Mengatur nilai properti tampilan elemen. */
                font-weight: 700;
/* Mengatur nilai properti tampilan elemen. */
                display: inline-flex;
/* Mengatur nilai properti tampilan elemen. */
                align-items: center;
/* Mengatur nilai properti tampilan elemen. */
                gap: 6px;
/* Mengatur nilai properti tampilan elemen. */
                text-decoration: none;
/* Mengatur nilai properti tampilan elemen. */
                white-space: nowrap;
/* Mengatur nilai properti tampilan elemen. */
                transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease, box-shadow 0.2s ease;
/* Menutup kumpulan aturan CSS untuk elemen terkait. */
            }
/* Baris kosong pemisah aturan CSS. */

/* Mendefinisikan target atau aturan gaya tampilan. */
            .btn-doc-download:hover {
/* Mengatur nilai properti tampilan elemen. */
                background: #15803D;
/* Mengatur nilai properti tampilan elemen. */
                color: #FFFFFF;
/* Mengatur nilai properti tampilan elemen. */
                border-color: #15803D;
/* Mengatur nilai properti tampilan elemen. */
                box-shadow: 0 2px 8px rgba(21, 128, 61, 0.25);
/* Menutup kumpulan aturan CSS untuk elemen terkait. */
            }
/* Baris kosong pemisah aturan CSS. */

/* Mendefinisikan target atau aturan gaya tampilan. */
            .btn-doc-download svg {
/* Mengatur nilai properti tampilan elemen. */
                transition: transform 0.2s ease;
/* Menutup kumpulan aturan CSS untuk elemen terkait. */
            }
/* Baris kosong pemisah aturan CSS. */

/* Mendefinisikan target atau aturan gaya tampilan. */
            .btn-doc-download:hover svg {
/* Mengatur nilai properti tampilan elemen. */
                transform: translateX(2px);
/* Menutup kumpulan aturan CSS untuk elemen terkait. */
            }
/* Baris kosong pemisah aturan CSS. */

/* Mendefinisikan target atau aturan gaya tampilan. */
            @media (max-width: 640px) {
/* Mendefinisikan target atau aturan gaya tampilan. */
                .ppdb-doc-grid {
/* Mengatur nilai properti tampilan elemen. */
                    grid-template-columns: 1fr;
/* Menutup kumpulan aturan CSS untuk elemen terkait. */
                }
/* Menutup kumpulan aturan CSS untuk elemen terkait. */
            }
<!-- Menutup kumpulan aturan CSS halaman. -->
            </style>
<!-- Menutup wadah elemen tampilan. -->
        </div>
<!-- Menutup bagian konten halaman. -->
    </section>
<!-- Menutup area utama isi halaman. -->
</main>
<!-- Memisahkan elemen tampilan agar susunan kode lebih mudah dibaca. -->

// Menjalankan satu instruksi PHP lalu kembali ke tampilan HTML.
<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
