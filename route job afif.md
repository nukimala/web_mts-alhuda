# Pertanyaan Sidang Web — Profil & Info PPDB

## Peta Route, File, dan Skenario Pengujian

Gunakan catatan ini untuk menelusuri route, menemukan file yang menangani prosesnya, dan menjalankan pengujian dasar. Route aplikasi didaftarkan dan diarahkan melalui [`public/index.php`](public/index.php).

| Skenario | Route | File utama yang terkait | Hasil yang diharapkan |
|---|---|---|---|
| Membuka halaman Profil publik | `GET /profil` | [`public/index.php`](public/index.php) → [`app/Controllers/ProfilController.php`](app/Controllers/ProfilController.php) → [`app/Views/profil/index.php`](app/Views/profil/index.php) | Informasi madrasah dan daftar guru tampil. |
| Membuka halaman informasi PPDB publik | `GET /ppdb` | [`public/index.php`](public/index.php) → [`app/Controllers/PpdbController.php`](app/Controllers/PpdbController.php) → [`app/Views/ppdb/index.php`](app/Views/ppdb/index.php) | Informasi PPDB dan dokumen aktif tampil. |
| Mengunduh dokumen PPDB yang tersedia | `GET /ppdb/download/{id}` atau `GET /ppdb/unduh/{id}` | [`public/index.php`](public/index.php) → [`app/Controllers/PpdbController.php`](app/Controllers/PpdbController.php) | Berkas terunduh dan penghitung unduhan diperbarui. |
| Mengunduh dokumen dengan ID yang tidak tersedia | `GET /ppdb/download/{id}` | [`public/index.php`](public/index.php) → [`app/Controllers/PpdbController.php`](app/Controllers/PpdbController.php) | Aplikasi menampilkan respons halaman tidak ditemukan. |
| Membuka kelola Info PPDB sebagai admin | `GET /admin/ppdb` | [`public/index.php`](public/index.php) → [`app/Controllers/AdminPpdbController.php`](app/Controllers/AdminPpdbController.php) → [`app/Views/admin/ppdb/index.php`](app/Views/admin/ppdb/index.php) | Admin yang sudah masuk melihat informasi dan daftar dokumen; pengguna tanpa sesi diarahkan ke login. |
| Memperbarui informasi PPDB | `POST /admin/ppdb/update-info` | [`app/Views/admin/ppdb/index.php`](app/Views/admin/ppdb/index.php) → [`app/Controllers/AdminPpdbController.php`](app/Controllers/AdminPpdbController.php) | Informasi tersimpan dan pesan keberhasilan ditampilkan setelah halaman dimuat ulang. |
| Menambah dokumen PPDB | `POST /admin/ppdb/store-doc` | [`app/Views/admin/ppdb/index.php`](app/Views/admin/ppdb/index.php) → [`app/Controllers/AdminPpdbController.php`](app/Controllers/AdminPpdbController.php) | Dokumen tersimpan dan muncul di daftar admin; periksa juga tampilannya di halaman publik jika statusnya aktif. |
| Mengubah status dokumen PPDB | `POST /admin/ppdb/toggle-doc/{id}` | [`app/Views/admin/ppdb/index.php`](app/Views/admin/ppdb/index.php) → [`app/Controllers/AdminPpdbController.php`](app/Controllers/AdminPpdbController.php) | Status aktif/nonaktif berubah; dokumen nonaktif tidak tampil di halaman publik. |
| Menghapus dokumen PPDB | `POST /admin/ppdb/delete-doc/{id}` | [`app/Views/admin/ppdb/index.php`](app/Views/admin/ppdb/index.php) → [`app/Controllers/AdminPpdbController.php`](app/Controllers/AdminPpdbController.php) | Dokumen terhapus dari daftar admin. |
| Menguji token CSRF yang tidak valid pada aksi admin | `POST` ke salah satu route perubahan PPDB | [`app/Controllers/AdminPpdbController.php`](app/Controllers/AdminPpdbController.php) | Perubahan ditolak dan pesan kesalahan ditampilkan. |

**Catatan penelusuran data:** query pengaturan dan dokumen PPDB saat ini dijalankan langsung oleh controller. [`app/Models/Ppdb.php`](app/Models/Ppdb.php) belum berisi implementasi query model.

Saat menguji route admin, masuk sebagai admin terlebih dahulu dan gunakan data uji yang aman. Setiap kali route atau alur berubah, perbarui tabel ini agar tetap sesuai dengan implementasi.

---

Dokumen ini berisi contoh pertanyaan dosen penguji yang dibatasi pada jobdesk **Design UI/UX halaman Profil** dan **kelola Info PPDB**. Contoh jawaban ditulis dari sudut pandang anggota tim yang menangani halaman tersebut; sesuaikan kata “saya” dengan kontribusi yang benar-benar kamu kerjakan.

Nomor baris di bawah merujuk ke kondisi kode saat dokumen ini dibuat. Klik tautan lokasi kode untuk membukanya.

---

## 1. Apa tujuan dan susunan utama halaman Profil?

**Contoh jawaban:**

Tujuan halaman Profil adalah menyajikan identitas madrasah dan informasi penting secara terstruktur agar pengunjung mudah menemukan data yang dicari. Kontennya dibagi menjadi bagian pembuka, data pokok, visi-misi, lalu informasi guru dan tenaga kependidikan. Saya menggunakan judul dan label bagian yang jelas supaya hierarki informasinya mudah dipindai.

**Lokasi kode:** [View Profil, baris 39–46](app/Views/profil/index.php#L39-L46), [data pokok, baris 67–94](app/Views/profil/index.php#L67-L94), [visi-misi, mulai baris 161](app/Views/profil/index.php#L161), dan [CSS halaman Profil, baris 1266–1364](public/css/style.css#L1266-L1364).

**Kode:**

```php
<section class="page-hero-clean">
    <div class="container">
        <div class="hero-label">Identitas &amp; Dokumen Resmi Madrasah</div>
        <h1>Profil Lengkap <span>MTS Al-Huda Gondang</span></h1>
        <p>
            Membina generasi yang berilmu amaliah, cerdas dalam ilmu pengetahuan, dan teguh dalam akhlakul karimah di bawah naungan Yayasan Pendidikan Islam Al-Huda Pandean, Gondang, Nganjuk.
        </p>
    </div>
</section>

<div class="doc-grid">
    <div class="doc-item">
        <span class="doc-label">Nama Lembaga</span>
        <div class="doc-value">MTs Al-Huda Gondang</div>
    </div>
</div>
```

**Fungsi kode:** `page-hero-clean` menjadi area pembuka halaman. `doc-grid`, `doc-item`, `doc-label`, dan `doc-value` membentuk tampilan data identitas yang konsisten dan mudah dibaca.

---

## 2. Bagaimana tampilan Profil tetap nyaman di berbagai ukuran layar?

**Contoh jawaban:**

Saya menggunakan CSS Grid agar susunan kartu dapat menyesuaikan lebar ruang yang tersedia. Untuk data pokok, `auto-fit` dan `minmax` mengatur jumlah kolom berdasarkan ukuran layar. Pada breakpoint 900 piksel, bagian visi-misi diubah menjadi satu kolom agar tetap terbaca di layar yang lebih sempit.

**Lokasi kode:** [CSS grid data dan visi-misi, baris 1331–1364](public/css/style.css#L1331-L1364), [grid guru, baris 1446–1450](public/css/style.css#L1446-L1450), dan [aturan responsive, baris 1494–1510](public/css/style.css#L1494-L1510).

**Kode:**

```css
.doc-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 16px;
}

.teachers-v2-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
}

@media (max-width: 900px) {
    .visi-misi-v2-grid {
        grid-template-columns: 1fr;
    }
}
```

**Fungsi kode:** `grid` mengatur susunan elemen, `minmax` menjaga lebar minimum kartu, dan media query mengubah layout saat layar mengecil. Tujuannya mengurangi kebutuhan menggulir secara horizontal dan menjaga keterbacaan.

---

## 3. Bagaimana daftar guru dan tenaga kependidikan ditampilkan pada halaman Profil?

**Contoh jawaban:**

Controller mengambil data guru yang masih aktif, mengurutkannya berdasarkan nama, lalu mengirimkannya ke view sebagai `$guru`. Di view, data tersebut ditampilkan berulang sebagai kartu. Dengan cara ini, kartu mengikuti data yang tersedia, bukan ditulis satu per satu di HTML.

**Lokasi kode:** [ProfilController::index, baris 14–34](app/Controllers/ProfilController.php#L14-L34), dan [loop kartu guru, baris 264–306](app/Views/profil/index.php#L264-L306).

**Kode:**

```php
$guruStmt = $pdo->query("SELECT g.*, u.name, u.email, u.avatar_path
                         FROM guru g
                         JOIN pengguna u ON u.id = g.user_id
                         WHERE u.is_active = 1 AND u.deleted_at IS NULL
                         ORDER BY u.name ASC");
$guruList = $guruStmt->fetchAll();
```

```php
<?php foreach ($guru as $g): ?>
    <div class="teacher-v2-card">
        <h3 class="teacher-v2-name">
            <?= htmlspecialchars($g['name']) ?>
        </h3>
        <div class="teacher-v2-role">
            <?= htmlspecialchars($g['subject_specialty'] ?? 'Guru / Pendidik') ?>
        </div>
    </div>
<?php endforeach; ?>
```

**Fungsi kode:** query di controller menyiapkan daftar guru aktif; `foreach` membentuk satu kartu per data. `htmlspecialchars` mengamankan teks nama dan bidang keahlian saat ditampilkan.

---

## 4. Apa yang terjadi jika data guru kosong atau tidak memiliki foto?

**Contoh jawaban:**

Desainnya menyediakan kondisi alternatif. Jika belum ada data guru, halaman menampilkan pemberitahuan, bukan area kosong. Jika data guru ada tetapi foto belum tersedia, view menampilkan inisial nama sebagai pengganti avatar. Jadi susunan kartu tetap informatif.

**Lokasi kode:** [kondisi data guru dan avatar, baris 270–296](app/Views/profil/index.php#L270-L296), dan [fungsi get_initials, baris 16–26](app/Views/profil/index.php#L16-L26).

**Kode:**

```php
<?php if (empty($guru)): ?>
    <p>Data tenaga pendidik sedang diperbarui oleh bagian tata usaha madrasah.</p>
<?php else: ?>
    <?php foreach ($guru as $g): ?>
        <?php if (!empty($g['avatar_path'])): ?>
            <img src="<?= base_url($g['avatar_path']) ?>"
                 alt="<?= htmlspecialchars($g['name']) ?>"
                 class="teacher-v2-avatar">
        <?php else: ?>
            <div class="teacher-v2-avatar">
                <?= htmlspecialchars(get_initials($g['name'])) ?>
            </div>
        <?php endif; ?>
    <?php endforeach; ?>
<?php endif; ?>
```

**Fungsi kode:** `empty($guru)` memeriksa ketersediaan data. Pengecekan `avatar_path` memilih foto atau avatar inisial, sedangkan `get_initials()` mengambil maksimal dua inisial dari nama.

```php
function get_initials(string $name): string {
    $words = preg_split('/\s+/', trim($name));
    $initials = '';
    foreach (array_slice($words, 0, 2) as $w) {
        $initials .= mb_substr($w, 0, 1);
    }
    return strtoupper($initials ?: 'M');
}
```

Potongan ini berada di [baris 16–26](app/Views/profil/index.php#L16-L26).

---

## 5. Informasi PPDB apa saja yang dapat dikelola admin melalui halaman ini?

**Contoh jawaban:**

Admin dapat mengubah judul PPDB, jadwal dan gelombang, persyaratan, kontak WhatsApp, email, serta status buka/tutup yang disediakan di formulir. Form menggunakan label yang menjelaskan setiap input dan nilai yang tersimpan ditampilkan kembali dengan escaping HTML.

**Lokasi kode:** [form Informasi PPDB, baris 67–137](app/Views/admin/ppdb/index.php#L67-L137).

**Kode:**

```php
<form method="post" action="<?= base_url('admin/ppdb/update-info') ?>" class="card">
    <?= Csrf::field() ?>

    <label for="ppdb_title">Judul Halaman PPDB</label>
    <input type="text" id="ppdb_title" name="ppdb_title"
           value="<?= htmlspecialchars($settings['ppdb_title'] ?? 'PPDB MTs Al-Huda Gondang 2027/2028', ENT_QUOTES, 'UTF-8') ?>">

    <label for="ppdb_schedule">Jadwal &amp; Gelombang Pendaftaran</label>
    <textarea id="ppdb_schedule" name="ppdb_schedule" style="min-height:86px"><?= htmlspecialchars($settings['ppdb_schedule'] ?? "Gelombang 1: 1 – 30 November 2026\nGelombang 2: 1 – 31 Desember 2026\nDaftar ulang: 2 – 10 Januari 2027", ENT_QUOTES, 'UTF-8') ?></textarea>

    <label for="ppdb_requirements">Syarat &amp; Berkas Pendaftaran</label>
    <textarea id="ppdb_requirements" name="ppdb_requirements" style="min-height:110px"><?= htmlspecialchars($settings['ppdb_requirements'] ?? "1. Fotokopi ijazah SD/MI (2 lembar)\n2. Fotokopi Kartu Keluarga (2 lembar)\n3. Fotokopi Akta Kelahiran (2 lembar)\n4. Pas foto 3x4 (4 lembar)\n5. Mengisi formulir pendaftaran manual di madrasah", ENT_QUOTES, 'UTF-8') ?></textarea>
</form>
```

**Fungsi kode:** formulir mengumpulkan data yang diisi admin dan mengirimkannya ke route `admin/ppdb/update-info`. `Csrf::field()` menyertakan token perlindungan formulir.

---

## 6. Bagaimana informasi PPDB yang diedit admin disimpan?

**Contoh jawaban:**

Saat formulir dikirim, `updateInfo()` memeriksa sesi admin dan token CSRF, kemudian mengambil nilai dari `POST`. Nilai disimpan ke tabel `pengaturan` menggunakan prepared statement. Pola `ON DUPLICATE KEY UPDATE` membuat data diperbarui jika kuncinya sudah ada, atau ditambahkan jika belum ada.

**Lokasi kode:** [AdminPpdbController::updateInfo, baris 85–139](app/Controllers/AdminPpdbController.php#L85-L139).

**Kode:**

```php
if (!Csrf::verify($_POST['_csrf'] ?? null)) {
    $_SESSION['_flash_error'] = 'Token CSRF tidak valid.';
    header('Location: ' . base_url('admin/ppdb'));
    return;
}

$keys = [
    'ppdb_title' => trim((string) ($_POST['ppdb_title'] ?? '')),
    'ppdb_schedule' => trim((string) ($_POST['ppdb_schedule'] ?? '')),
    'ppdb_requirements' => trim((string) ($_POST['ppdb_requirements'] ?? '')),
    'ppdb_contact_wa' => trim((string) ($_POST['ppdb_contact_wa'] ?? '')),
    'ppdb_contact_email' => trim((string) ($_POST['ppdb_contact_email'] ?? '')),
    'ppdb_is_open' => isset($_POST['ppdb_is_open']) ? '1' : '0',
];

$stmt = $pdo->prepare("INSERT INTO pengaturan
    (setting_key, setting_value, group_name, is_public, created_at, updated_at)
    VALUES (?, ?, 'ppdb', 1, NOW(), NOW())
    ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_at = NOW()");

foreach ($keys as $k => $v) {
    $stmt->execute([$k, $v]);
}
```

**Fungsi kode:** token CSRF divalidasi sebelum perubahan data; `trim()` membersihkan spasi di awal/akhir; prepared statement mengirim nilai sebagai parameter; perulangan menyimpan setiap pasangan kunci-nilai.

---

## 7. Bagaimana admin menambah dan mengelola dokumen PPDB?

**Contoh jawaban:**

Dari sisi UI, admin membuka modal tambah dokumen, mengisi nama dan memilih berkas. Dokumen yang sudah terdaftar disajikan dalam tabel dengan informasi tipe, status aktif, jumlah unduhan, serta aksi unduh dan hapus. Aksi aktif/nonaktif menggunakan tombol switch agar status dapat dikenali dengan cepat.

**Lokasi kode:** [tabel dan aksi dokumen, baris 208–263](app/Views/admin/ppdb/index.php#L208-L263), [modal unggah, baris 290–343](app/Views/admin/ppdb/index.php#L290-L343), dan [proses unggah dokumen, baris 143–252](app/Controllers/AdminPpdbController.php#L143-L252).

**Kode:**

```php
<form method="post"
      action="<?= base_url('admin/ppdb/store-doc') ?>"
      enctype="multipart/form-data">
    <?= Csrf::field() ?>
    <input type="text" id="doc_title" name="title" required>
    <input type="file" name="doc_file">
    <input type="number" id="doc_sort" name="sort_order" value="1">
    <button type="submit">Simpan Dokumen</button>
</form>
```

```php
$ext = strtolower(pathinfo($_FILES['doc_file']['name'], PATHINFO_EXTENSION));
if (in_array($ext, ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'png'], true)) {
    $targetDir = __DIR__ . '/../../public/uploads/ppdb';
    $filename = 'ppdb_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
    if (move_uploaded_file($_FILES['doc_file']['tmp_name'], $targetDir . '/' . $filename)) {
        $filePath = 'uploads/ppdb/' . $filename;
    }
}
```

**Fungsi kode:** form `multipart/form-data` mengirim file bersama data lainnya. Controller memeriksa ekstensi yang diizinkan, membuat nama file unik, lalu menyimpan berkas dan informasi dokumennya. Status aktif/nonaktif dan hapus ditangani melalui aksi pada baris tabel.

---

## 8. Bagaimana dokumen yang dikelola admin ditampilkan kepada pengunjung?

**Contoh jawaban:**

Controller halaman publik mengambil dokumen yang berstatus aktif dan mengurutkannya menurut urutan yang diatur admin, lalu waktu dibuat. View membuat kartu dari setiap dokumen dan menyediakan tautan unduhan. Dengan demikian, dokumen yang dinonaktifkan tidak ikut tampil pada halaman publik.

**Lokasi kode:** [PpdbController::index, baris 10–32](app/Controllers/PpdbController.php#L10-L32), [loop kartu dokumen publik, baris 243–255](app/Views/ppdb/index.php#L243-L255), dan [tautan unduhan, baris 375](app/Views/ppdb/index.php#L375).

**Kode:**

```php
$documents = $pdo->query(
    "SELECT * FROM dokumen_ppdb
     WHERE is_active = 1
     ORDER BY sort_order ASC, created_at DESC"
)->fetchAll();
```

```php
<?php foreach ($documents as $doc): ?>
    <div class="ppdb-doc-item">
        <div class="ppdb-doc-top">
            <?php $docInfo = doc_type_badge($doc['mime_type'] ?? '', $doc['file_path'] ?? ''); ?>
        </div>
    </div>
<?php endforeach; ?>
```

Tautan unduh yang digunakan pada kartu tersebut:

```php
<a href="<?= base_url('ppdb/download/' . $doc['id']) ?>" target="_blank" download class="btn-doc-download">
```

**Fungsi kode:** query membatasi data publik ke dokumen aktif dan menerapkan urutan tampilan. `foreach` mengubah setiap record menjadi kartu dokumen di halaman PPDB.

---

## 9. Bagaimana admin dapat mengecek tampilan halaman PPDB publik?

**Contoh jawaban:**

Di bagian atas halaman admin tersedia tombol pratinjau yang membuka `/ppdb` di tab baru. Ini memudahkan admin membandingkan hasil pengelolaan dokumen dengan tampilan yang akan dilihat pengunjung tanpa harus mengetik alamat halaman secara manual.

**Lokasi kode:** [tautan pratinjau di halaman admin, baris 30](app/Views/admin/ppdb/index.php#L30).

**Kode:**

```php
<a class="btn btn-outline btn-sm" href="<?= base_url('ppdb') ?>" target="_blank">
    Pratinjau Halaman Publik ↗
</a>
```

**Fungsi kode:** tautan membuka rute publik PPDB pada tab baru, sehingga halaman admin tetap terbuka.

---

## 10. Bagaimana tampilan jika belum ada dokumen PPDB?

**Contoh jawaban:**

Kondisi kosong ditangani pada dua sisi. Admin mendapat pesan bahwa belum ada dokumen beserta tombol untuk mengunggahnya. Pengunjung mendapat penjelasan bahwa formulir cetak dan brosur dapat diperoleh di sekretariat. Pesan kontekstual seperti ini memberi arahan, bukan sekadar menampilkan area kosong.

**Lokasi kode:** [empty state admin, mulai baris 190](app/Views/admin/ppdb/index.php#L190), dan [empty state halaman publik, mulai baris 231](app/Views/ppdb/index.php#L231).

**Kode:**

```php
<?php if (empty($documents)): ?>
    <b>Belum ada dokumen unduhan PPDB.</b>
    <button class="btn btn-outline btn-sm"
        onclick="document.getElementById('modalTambahDoc').style.display='grid'">
        + Unggah Dokumen
    </button>
<?php else: ?>
    <?php foreach ($documents as $doc): ?>
```

**Fungsi kode:** `empty($documents)` memilih tampilan alternatif saat koleksi dokumen kosong. Tombol pada panel admin langsung membuka modal unggah.

---

## 11. Bagaimana urutan dokumen PPDB ditentukan?

**Contoh jawaban:**

Admin mengisi nomor urutan saat menambahkan dokumen. Sistem membaca `sort_order` secara menaik, lalu menggunakan waktu pembuatan sebagai pengurutan lanjutan jika nomor urutnya sama. Dengan demikian, admin dapat mengatur posisi dokumen di daftar.

**Lokasi kode:** [input nomor urutan, baris 331–333](app/Views/admin/ppdb/index.php#L331-L333), [daftar admin, baris 47](app/Controllers/AdminPpdbController.php#L47), dan [daftar publik, baris 18](app/Controllers/PpdbController.php#L18).

**Kode:**

```php
<label for="doc_sort">Nomor Urutan</label>
<input type="number" id="doc_sort" name="sort_order" value="1">
```

```php
$documents = $pdo->query("SELECT * FROM dokumen_ppdb
    WHERE is_active = 1
    ORDER BY sort_order ASC, created_at DESC")->fetchAll();
```

**Fungsi kode:** input mengirim nilai urutan dari admin. Query mengurutkan dokumen aktif sebelum view menampilkannya.

---

## 12. Bagaimana cara menyembunyikan dokumen tanpa menghapusnya?

**Contoh jawaban:**

Admin dapat menggunakan switch status pada tabel. Aksi ini membalik nilai `is_active`, bukan menghapus record. Halaman publik hanya mengambil dokumen aktif, sehingga dokumen nonaktif tidak terlihat oleh pengunjung dan masih bisa diaktifkan kembali dari panel admin.

**Lokasi kode:** [switch status pada tabel, baris 232–238](app/Views/admin/ppdb/index.php#L232-L238), [AdminPpdbController::toggleDocument, baris 256–281](app/Controllers/AdminPpdbController.php#L256-L281), dan [filter dokumen publik, baris 18](app/Controllers/PpdbController.php#L18).

**Kode:**

```php
<form method="post" action="<?= base_url('admin/ppdb/toggle-doc/' . $doc['id']) ?>" style="display:inline">
    <?= Csrf::field() ?>
    <button type="submit" style="background:none;border:none;padding:0;cursor:pointer">
        <span class="switch <?= (int) $doc['is_active'] === 1 ? 'on' : '' ?>">
            <span class="track"></span>
        </span>
    </button>
</form>
```

```php
$stmt = $pdo->prepare("UPDATE dokumen_ppdb
    SET is_active = 1 - is_active, updated_at = NOW()
    WHERE id = ?");
$stmt->execute([$id]);
```

**Fungsi kode:** tombol mengirim aksi beserta token CSRF. Controller membalik status dokumen berdasarkan ID; query halaman publik kemudian menyaring record dengan `is_active = 1`.

---

## 13. Bagaimana mencegah dokumen terhapus karena salah klik?

**Contoh jawaban:**

Sebelum aksi hapus dikirim, browser meminta konfirmasi melalui `confirm()`. Permintaan hapus juga dikirim lewat POST dan disertai token CSRF yang diverifikasi controller. Konfirmasi membantu mencegah klik tidak sengaja, sedangkan validasi CSRF melindungi endpoint perubahan data.

**Lokasi kode:** [form hapus pada tabel, baris 257](app/Views/admin/ppdb/index.php#L257), dan [AdminPpdbController::deleteDocument, baris 285–313](app/Controllers/AdminPpdbController.php#L285-L313).

**Kode:**

```php
<form method="post"
      action="<?= base_url('admin/ppdb/delete-doc/' . $doc['id']) ?>"
      onsubmit="return confirm('Hapus dokumen ini?');">
    <?= Csrf::field() ?>
    <button type="submit" class="icon-btn" title="Hapus" style="color:#DC2626">
        <svg viewBox="0 0 24 24"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/></svg>
    </button>
</form>
```

```php
if (!Csrf::verify($_POST['_csrf'] ?? null)) {
    $_SESSION['_flash_error'] = 'Token CSRF tidak valid.';
    header('Location: ' . base_url('admin/ppdb'));
    return;
}

$stmt = $pdo->prepare("DELETE FROM dokumen_ppdb WHERE id = ?");
$stmt->execute([$id]);
```

**Fungsi kode:** `confirm()` meminta persetujuan sebelum submit. Controller membatalkan aksi jika token tidak valid, lalu menjalankan prepared statement untuk menghapus record berdasarkan ID.

---

## 14. Bagaimana admin dapat membedakan tipe dokumen dalam daftar?

**Contoh jawaban:**

Tipe file dikenali melalui helper `doc_type_badge()` berdasarkan MIME type atau ekstensi file. Hasilnya dipakai untuk menampilkan label dan warna badge, sehingga tipe dokumen lebih mudah dikenali saat admin memindai tabel.

**Lokasi kode:** [helper doc_type_badge, mulai baris 100](app/helpers.php#L100), dan [badge tipe di tabel admin, baris 221–224](app/Views/admin/ppdb/index.php#L221-L224).

**Kode:**

```php
$dInfo = doc_type_badge($doc['mime_type'] ?? '', $doc['file_path'] ?? '');
?>
<span class="pill" style="background:<?= $dInfo['bg'] ?>;color:<?= $dInfo['color'] ?>;border:1px solid <?= $dInfo['border'] ?>;font-weight:700">
    <?= $dInfo['type'] ?>
</span>
```

**Fungsi kode:** helper mengembalikan informasi tipe, warna teks, warna latar, dan border. View menggunakannya sebagai badge visual pada setiap baris dokumen.

---

## 15. Bagaimana form membantu admin mengisi data dengan benar?

**Contoh jawaban:**

Label yang terhubung ke input menjelaskan informasi yang harus diisi. Field email memakai `type="email"` agar browser dapat membantu memeriksa format alamat email, sementara nama dokumen memakai `required` supaya tidak dikirim dalam keadaan kosong. Placeholder dan nilai awal juga memberi contoh pengisian.

**Lokasi kode:** [field email, baris 123–125](app/Views/admin/ppdb/index.php#L123-L125), dan [field nama dokumen, baris 309–311](app/Views/admin/ppdb/index.php#L309-L311).

**Kode:**

```php
<label for="ppdb_contact_email">Email Panitia PPDB</label>
<input type="email" id="ppdb_contact_email" name="ppdb_contact_email"
       value="<?= htmlspecialchars($settings['ppdb_contact_email'] ?? 'ppdb@mtsalhuda.sch.id', ENT_QUOTES, 'UTF-8') ?>">

<label for="doc_title">Nama Dokumen <span class="req">*</span></label>
<input type="text" id="doc_title" name="title" required
       placeholder="Contoh: Brosur Resmi PPDB 2027/2028">
```

**Fungsi kode:** `label` membantu mengidentifikasi field, `type="email"` memberi validasi format bawaan browser, `required` menandai input wajib, dan `placeholder` memberi contoh nilai.

---

## Catatan penting saat menjawab

Pada kode saat ini, controller admin menyimpan kunci seperti `ppdb_schedule`, `ppdb_requirements`, `ppdb_contact_wa`, `ppdb_contact_email`, dan `ppdb_is_open` ([AdminPpdbController, baris 104–125](app/Controllers/AdminPpdbController.php#L104-L125)). Namun template publik PPDB mendefinisikan beberapa nama kunci berbeda, seperti `ppdb_status`, `ppdb_quota`, dan `ppdb_contact` ([View PPDB, baris 14–18](app/Views/ppdb/index.php#L14-L18)); teks status yang terlihat juga masih tertulis langsung di template ([View PPDB, baris 60–66](app/Views/ppdb/index.php#L60-L66)). Jadi, jangan mengklaim bahwa semua nilai formulir admin sudah otomatis mengubah konten publik sebelum kecocokan key dan tampilan publik tersebut diverifikasi.
