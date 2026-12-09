<?php
// Menjalankan instruksi PHP yang mendukung proses PPDB.
ob_start();
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
$settings = $data['settings'] ?? $data['pengaturan'] ?? [];
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
$documents = $data['documents'] ?? [];
?>

<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
<div class="breadcrumb">
<!-- Menampilkan tautan menuju halaman atau tindakan PPDB. -->
    <a href="<?= base_url('admin') ?>">Panel Admin</a> / <b>Info &amp; Dokumen PPDB</b>
<!-- Menutup wadah elemen tampilan. -->
</div>

<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
<div class="page-head">
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
    <div>
<!-- Menampilkan judul utama halaman. -->
        <h1>PPDB: Informasi &amp; Dokumen</h1>
<!-- Menampilkan teks penjelasan atau deskripsi. -->
        <p>Halaman publik <b>/ppdb</b> &middot; <?= count($documents) ?> dokumen terdaftar &middot; <?= (int) $data['total_downloads'] ?> total unduhan</p>
<!-- Menutup wadah elemen tampilan. -->
    </div>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
    <div class="actions">
<!-- Menampilkan tautan menuju halaman atau tindakan PPDB. -->
        <a class="btn btn-outline btn-sm" href="<?= base_url('ppdb') ?>" target="_blank">Pratinjau Halaman Publik ↗</a>
<!-- Menampilkan tombol aksi pada antarmuka PPDB. -->
        <button class="btn btn-primary btn-sm" onclick="document.getElementById('modalTambahDoc').style.display='grid'">+ Tambah Dokumen</button>
<!-- Menutup wadah elemen tampilan. -->
    </div>
<!-- Menutup wadah elemen tampilan. -->
</div>

<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
<div class="notice warn" style="margin-bottom:18px">
<!-- Menampilkan ikon SVG pada antarmuka. -->
    <svg viewBox="0 0 24 24"><path d="M10.3 3.9 2 18a2 2 0 0 0 1.7 3h16.6A2 2 0 0 0 22 18L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/></svg>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
    <div>
<!-- Menampilkan teks dengan penekanan tebal. -->
        <b>PPDB tanpa formulir online.</b> Halaman publik hanya menampilkan informasi dan berkas unduhan resmi. Pendaftaran calon santri dilakukan secara langsung di madrasah.
<!-- Menutup wadah elemen tampilan. -->
    </div>
<!-- Menutup wadah elemen tampilan. -->
</div>

<?php if (!empty($data['error'])): ?>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
    <div class="notice warn" style="margin-bottom:16px">
<!-- Menampilkan ikon SVG pada antarmuka. -->
        <svg viewBox="0 0 24 24"><path d="M10.3 3.9 2 18a2 2 0 0 0 1.7 3h16.6A2 2 0 0 0 22 18L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/></svg>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
        <div><?= htmlspecialchars($data['error'], ENT_QUOTES, 'UTF-8') ?></div>
<!-- Menutup wadah elemen tampilan. -->
    </div>
<?php endif; ?>

<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
<div class="split">
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
    <div>
<!-- Membuka formulir yang mengirimkan data ke server. -->
        <form method="post" action="<?= base_url('admin/ppdb/update-info') ?>" class="card">
            <?= Csrf::field() ?>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
            <div class="card-head">
<!-- Menampilkan judul bagian atau kartu. -->
                <h3>Informasi PPDB (Tampil di Website)</h3>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                <div class="actions">
<!-- Menampilkan tombol aksi pada antarmuka PPDB. -->
                    <button type="submit" class="btn btn-primary btn-sm">Simpan Informasi</button>
<!-- Menutup wadah elemen tampilan. -->
                </div>
<!-- Menutup wadah elemen tampilan. -->
            </div>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
            <div class="card-pad">
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                <div class="field">
<!-- Menampilkan label untuk kontrol formulir. -->
                    <label for="ppdb_title">Judul Halaman PPDB</label>
<!-- Menampilkan kontrol masukan data administrator. -->
                    <input type="text" id="ppdb_title" name="ppdb_title" value="<?= htmlspecialchars($settings['ppdb_title'] ?? 'PPDB MTs Al-Huda Gondang 2027/2028', ENT_QUOTES, 'UTF-8') ?>">
<!-- Menutup wadah elemen tampilan. -->
                </div>

<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                <div class="field">
<!-- Menampilkan label untuk kontrol formulir. -->
                    <label for="ppdb_schedule">Jadwal &amp; Gelombang Pendaftaran</label>
<!-- Menampilkan bidang teks untuk informasi PPDB yang panjang. -->
                    <textarea id="ppdb_schedule" name="ppdb_schedule" style="min-height:86px"><?= htmlspecialchars($settings['ppdb_schedule'] ?? "Gelombang 1: 1 – 30 November 2026\nGelombang 2: 1 – 31 Desember 2026\nDaftar ulang: 2 – 10 Januari 2027", ENT_QUOTES, 'UTF-8') ?></textarea>
<!-- Menutup wadah elemen tampilan. -->
                </div>

<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                <div class="field">
<!-- Menampilkan label untuk kontrol formulir. -->
                    <label for="ppdb_requirements">Syarat &amp; Berkas Pendaftaran</label>
<!-- Menampilkan bidang teks untuk informasi PPDB yang panjang. -->
                    <textarea id="ppdb_requirements" name="ppdb_requirements" style="min-height:110px"><?= htmlspecialchars($settings['ppdb_requirements'] ?? "1. Fotokopi ijazah SD/MI (2 lembar)\n2. Fotokopi Kartu Keluarga (2 lembar)\n3. Fotokopi Akta Kelahiran (2 lembar)\n4. Pas foto 3x4 (4 lembar)\n5. Mengisi formulir pendaftaran manual di madrasah", ENT_QUOTES, 'UTF-8') ?></textarea>
<!-- Menutup wadah elemen tampilan. -->
                </div>

<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                <div class="field-row">
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                    <div class="field">
<!-- Menampilkan label untuk kontrol formulir. -->
                        <label for="ppdb_contact_wa">Kontak Panitia (WhatsApp)</label>
<!-- Menampilkan kontrol masukan data administrator. -->
                        <input type="text" id="ppdb_contact_wa" name="ppdb_contact_wa" value="<?= htmlspecialchars($settings['ppdb_contact_wa'] ?? '0812-3456-7890', ENT_QUOTES, 'UTF-8') ?>">
<!-- Menutup wadah elemen tampilan. -->
                    </div>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                    <div class="field">
<!-- Menampilkan label untuk kontrol formulir. -->
                        <label for="ppdb_contact_email">Email Panitia PPDB</label>
<!-- Menampilkan kontrol masukan data administrator. -->
                        <input type="email" id="ppdb_contact_email" name="ppdb_contact_email" value="<?= htmlspecialchars($settings['ppdb_contact_email'] ?? 'ppdb@mtsalhuda.sch.id', ENT_QUOTES, 'UTF-8') ?>">
<!-- Menutup wadah elemen tampilan. -->
                    </div>
<!-- Menutup wadah elemen tampilan. -->
                </div>

<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                <div class="field" style="margin-bottom:0">
<!-- Menampilkan label untuk kontrol formulir. -->
                    <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
<!-- Menampilkan kontrol masukan data administrator. -->
                        <input type="checkbox" name="ppdb_is_open" value="1" <?= ($settings['ppdb_is_open'] ?? '1') === '1' ? 'checked' : '' ?>>
<!-- Menampilkan teks dengan penekanan tebal. -->
                        <b>Status PPDB Sedang Dibuka</b>
<!-- Menutup label kontrol formulir. -->
                    </label>
<!-- Menutup wadah elemen tampilan. -->
                </div>
<!-- Menutup wadah elemen tampilan. -->
            </div>
<!-- Menutup formulir pengiriman data. -->
        </form>
<!-- Menutup wadah elemen tampilan. -->
    </div>

<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
    <div>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
        <div class="card">
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
            <div class="card-head">
<!-- Menampilkan judul bagian atau kartu. -->
                <h3>Dokumen Unduhan</h3>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                <div class="actions">
<!-- Menampilkan tombol aksi pada antarmuka PPDB. -->
                    <button class="btn btn-primary btn-sm" onclick="document.getElementById('modalTambahDoc').style.display='grid'">+ Tambah</button>
<!-- Menutup wadah elemen tampilan. -->
                </div>
<!-- Menutup wadah elemen tampilan. -->
            </div>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
            <div class="table-wrap">
<!-- Membuka tabel daftar dokumen PPDB. -->
                <table class="data">
<!-- Membuka bagian judul kolom tabel. -->
                    <thead>
<!-- Membuka satu baris data atau informasi. -->
                        <tr>
<!-- Menampilkan judul kolom tabel. -->
                            <th>Nama Dokumen</th>
<!-- Menampilkan judul kolom tabel. -->
                            <th>Tipe</th>
<!-- Menampilkan judul kolom tabel. -->
                            <th>Status</th>
<!-- Menampilkan judul kolom tabel. -->
                            <th>Unduhan</th>
<!-- Menampilkan judul kolom tabel. -->
                            <th style="width:80px">Aksi</th>
<!-- Menutup satu baris data atau informasi. -->
                        </tr>
<!-- Menutup bagian judul kolom tabel. -->
                    </thead>
<!-- Membuka isi data tabel PPDB. -->
                    <tbody>
                    <?php if (empty($documents)): ?>
<!-- Membuka satu baris data atau informasi. -->
                        <tr>
<!-- Menampilkan data dalam satu kolom tabel. -->
                            <td colspan="5" style="padding:32px 16px;text-align:center;color:#6B7280">
<!-- Menampilkan teks dengan penekanan tebal. -->
                                <b>Belum ada dokumen unduhan PPDB.</b>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                                <div style="margin-top:6px">
<!-- Menampilkan tombol aksi pada antarmuka PPDB. -->
                                    <button class="btn btn-outline btn-sm" onclick="document.getElementById('modalTambahDoc').style.display='grid'">+ Unggah Dokumen</button>
<!-- Menutup wadah elemen tampilan. -->
                                </div>
<!-- Menutup data dalam satu kolom tabel. -->
                            </td>
<!-- Menutup satu baris data atau informasi. -->
                        </tr>
                    <?php else: ?>
                        <?php foreach ($documents as $doc): ?>
<!-- Membuka satu baris data atau informasi. -->
                            <tr>
<!-- Menampilkan data dalam satu kolom tabel. -->
                                <td>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                                    <div class="t-title"><?= htmlspecialchars($doc['title'], ENT_QUOTES, 'UTF-8') ?></div>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                                    <div class="t-sub"><?= htmlspecialchars($doc['file_path'], ENT_QUOTES, 'UTF-8') ?></div>
<!-- Menutup data dalam satu kolom tabel. -->
                                </td>
<!-- Menampilkan data dalam satu kolom tabel. -->
                                <td>
                                    <?php $dInfo = doc_type_badge($doc['mime_type'] ?? '', $doc['file_path'] ?? ''); ?>
<!-- Menampilkan teks, status, atau label singkat. -->
                                    <span class="pill" style="background:<?= $dInfo['bg'] ?>;color:<?= $dInfo['color'] ?>;border:1px solid <?= $dInfo['border'] ?>;font-weight:700">
                                        <?= $dInfo['type'] ?>
<!-- Menutup teks, status, atau label singkat. -->
                                    </span>
<!-- Menutup data dalam satu kolom tabel. -->
                                </td>
<!-- Menampilkan data dalam satu kolom tabel. -->
                                <td>
<!-- Membuka formulir yang mengirimkan data ke server. -->
                                    <form method="post" action="<?= base_url('admin/ppdb/toggle-doc/' . $doc['id']) ?>" style="display:inline">
                                        <?= Csrf::field() ?>
<!-- Menampilkan tombol aksi pada antarmuka PPDB. -->
                                        <button type="submit" style="background:none;border:none;padding:0;cursor:pointer">
<!-- Menampilkan teks, status, atau label singkat. -->
                                            <span class="switch <?= (int) $doc['is_active'] === 1 ? 'on' : '' ?>"><span class="track"></span></span>
<!-- Menutup tombol aksi pada antarmuka PPDB. -->
                                        </button>
<!-- Menutup formulir pengiriman data. -->
                                    </form>
<!-- Menutup data dalam satu kolom tabel. -->
                                </td>
<!-- Menampilkan data dalam satu kolom tabel. -->
                                <td><b><?= number_format((int) $doc['download_count'], 0, ',', '.') ?></b></td>
<!-- Menampilkan data dalam satu kolom tabel. -->
                                <td>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                                    <div class="row-actions">
<!-- Menampilkan tautan menuju halaman atau tindakan PPDB. -->
                                        <a class="icon-btn" href="<?= base_url('ppdb/download/' . $doc['id']) ?>" target="_blank" title="Unduh / Lihat">
<!-- Menampilkan ikon SVG pada antarmuka. -->
                                            <svg viewBox="0 0 24 24"><path d="M12 15V3m0 12l-4-4m4 4l4-4M2 17l.6 2.4A2 2 0 0 0 4.5 21h15a2 2 0 0 0 1.9-1.6L22 17"/></svg>
<!-- Menutup tautan halaman atau tindakan PPDB. -->
                                        </a>
<!-- Membuka formulir yang mengirimkan data ke server. -->
                                        <form method="post" action="<?= base_url('admin/ppdb/delete-doc/' . $doc['id']) ?>" onsubmit="return confirm('Hapus dokumen ini?');" style="display:inline">
                                            <?= Csrf::field() ?>
<!-- Menampilkan tombol aksi pada antarmuka PPDB. -->
                                            <button type="submit" class="icon-btn" title="Hapus" style="color:#DC2626">
<!-- Menampilkan ikon SVG pada antarmuka. -->
                                                <svg viewBox="0 0 24 24"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg>
<!-- Menutup tombol aksi pada antarmuka PPDB. -->
                                            </button>
<!-- Menutup formulir pengiriman data. -->
                                        </form>
<!-- Menutup wadah elemen tampilan. -->
                                    </div>
<!-- Menutup data dalam satu kolom tabel. -->
                                </td>
<!-- Menutup satu baris data atau informasi. -->
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
<!-- Menutup isi data tabel PPDB. -->
                    </tbody>
<!-- Menutup tabel daftar dokumen PPDB. -->
                </table>
<!-- Menutup wadah elemen tampilan. -->
            </div>
<!-- Menutup wadah elemen tampilan. -->
        </div>
<!-- Menutup wadah elemen tampilan. -->
    </div>
<!-- Menutup wadah elemen tampilan. -->
</div>

<!-- Modal Tambah Dokumen PPDB -->
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
<div id="modalTambahDoc" class="modal-overlay" style="display:none">
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
    <div class="modal-mock">
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
        <div class="modal-head">
<!-- Menampilkan judul bagian atau kartu. -->
            <h3>Unggah Dokumen PPDB</h3>
<!-- Menampilkan tombol aksi pada antarmuka PPDB. -->
            <button type="button" class="icon-btn" onclick="document.getElementById('modalTambahDoc').style.display='none'">&times;</button>
<!-- Menutup wadah elemen tampilan. -->
        </div>
<!-- Membuka formulir yang mengirimkan data ke server. -->
        <form method="post" action="<?= base_url('admin/ppdb/store-doc') ?>" enctype="multipart/form-data">
            <?= Csrf::field() ?>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
            <div class="modal-body">
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                <div class="field">
<!-- Menampilkan label untuk kontrol formulir. -->
                    <label for="doc_title">Nama Dokumen <span class="req">*</span></label>
<!-- Menampilkan kontrol masukan data administrator. -->
                    <input type="text" id="doc_title" name="title" required placeholder="Contoh: Brosur Resmi PPDB 2027/2028">
<!-- Menutup wadah elemen tampilan. -->
                </div>

<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                <div class="field">
<!-- Menampilkan label untuk kontrol formulir. -->
                    <label>Pilih Berkas Dokumen (PDF, DOC, DOCX, XLS, XLSX) <span class="req">*</span></label>
<!-- Menampilkan kontrol masukan data administrator. -->
                    <input type="file" name="doc_file" style="margin-bottom:8px">
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                    <div class="hint">Atau path relatif berkas jika sudah ada:</div>
<!-- Menampilkan kontrol masukan data administrator. -->
                    <input type="text" name="file_path" placeholder="uploads/ppdb/brosur.pdf">
<!-- Menutup wadah elemen tampilan. -->
                </div>

<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
                <div class="field">
<!-- Menampilkan label untuk kontrol formulir. -->
                    <label for="doc_sort">Nomor Urutan</label>
<!-- Menampilkan kontrol masukan data administrator. -->
                    <input type="number" id="doc_sort" name="sort_order" value="1">
<!-- Menutup wadah elemen tampilan. -->
                </div>
<!-- Menutup wadah elemen tampilan. -->
            </div>
<!-- Membuka wadah untuk mengelompokkan elemen tampilan. -->
            <div class="modal-foot">
<!-- Menampilkan tombol aksi pada antarmuka PPDB. -->
                <button type="button" class="btn btn-outline btn-sm" onclick="document.getElementById('modalTambahDoc').style.display='none'">Batal</button>
<!-- Menampilkan tombol aksi pada antarmuka PPDB. -->
                <button type="submit" class="btn btn-primary btn-sm">Simpan Dokumen</button>
<!-- Menutup wadah elemen tampilan. -->
            </div>
<!-- Menutup formulir pengiriman data. -->
        </form>
<!-- Menutup wadah elemen tampilan. -->
    </div>
<!-- Menutup wadah elemen tampilan. -->
</div>

<?php
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
$data['content'] = ob_get_clean();
// Memuat berkas pendukung yang diperlukan untuk menjalankan kontroler.
require_once __DIR__ . '/../../layouts/admin.php';
