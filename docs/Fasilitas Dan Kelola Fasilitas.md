# Panduan Sidang: Modul Fasilitas (Publik & Admin)

Dokumen ini merangkum materi yang perlu dipahami untuk menjelaskan fitur **halaman fasilitas publik** dan **manajemen fasilitas di admin** pada proyek **Website MTs Al-Huda Gondang**.

---

## 1. Gambaran Singkat Proyek

- **Nama sistem:** Website MTs Al-Huda + Panel Admin
- **Stack:** PHP native (tanpa framework), MySQL/MariaDB (PDO), HTML/CSS/JS
- **Pola arsitektur:** sederhana ala MVC
  - **Controller:** logika request/response (`app/Controllers`)
  - **Model:** representasi akses data (tersedia, meski modul fasilitas saat ini query langsung di controller)
  - **View:** tampilan (`app/Views`)
  - **Support:** utilitas seperti DB, Auth, CSRF (`app/Support`)
- **Routing:** manual di `public/index.php` (berbasis URL/segment)

**Inti fitur fasilitas:**
- **Publik:** menampilkan daftar fasilitas aktif untuk pengunjung website.
- **Admin:** CRUD fasilitas (tambah, lihat, edit, hapus/soft delete), upload foto, atur kondisi, urutan tampil, dan status aktif.

---

## 2. File-File Penting yang Harus Dikuasai

### Routing
- `public/index.php`
  - Route publik: `fasilitas` -> `FasilitasController@index`
  - Route admin: `admin/fasilitas/*` -> `AdminFasilitasController` (`index/create/store/edit/update/delete`)

### Controller
- `app/Controllers/FasilitasController.php` (halaman publik)
- `app/Controllers/AdminFasilitasController.php` (CRUD admin)

### View
- `app/Views/fasilitas/index.php` (halaman publik)
- `app/Views/admin/fasilitas/index.php` (daftar fasilitas admin)
- `app/Views/admin/fasilitas/create.php` (form tambah)
- `app/Views/admin/fasilitas/edit.php` (form edit)

### Model & Database
- `app/Models/Fasilitas.php` (model sederhana; saat ini belum dipakai penuh oleh controller fasilitas)
- `database/mts_alhuda.sql` (struktur tabel `fasilitas`)

### Pendukung (penting untuk keamanan/umum)
- `app/Support/Database.php` (koneksi PDO singleton)
- `app/Support/Auth.php` (session login admin, log aktivitas)
- `app/Support/Csrf.php` (token CSRF form)
- `app/helpers.php` (helper `base_url()`, `e()`, helper kondisi fasilitas)

---

## 3. Alur Routing Fasilitas

### A. Halaman Publik
URL: `/fasilitas`

Di `public/index.php`:
- Jika segmen pertama `fasilitas`, router memanggil:
  - `FasilitasController->index()`

### B. Halaman Admin
Prefix: `/admin/fasilitas`

Di `public/index.php` (bagian panel admin):
- `admin/fasilitas` -> `index()` (daftar)
- `admin/fasilitas/create` -> `create()` (form tambah)
- `admin/fasilitas/store` -> `store()` (proses simpan, POST)
- `admin/fasilitas/edit/{id}` -> `edit($id)` (form edit)
- `admin/fasilitas/update/{id}` -> `update($id)` (proses update, POST)
- `admin/fasilitas/delete/{id}` -> `delete($id)` (proses hapus, POST)

**Catatan sidang:** routing masih manual (belum pakai framework router), tapi jelas dan mudah ditelusuri alurnya.

---

## 4. Halaman Fasilitas Publik (Frontend User)

**File utama:** `app/Controllers/FasilitasController.php` dan `app/Views/fasilitas/index.php`

### 4.1. Apa yang dilakukan controller publik?
`FasilitasController::index()` melakukan:
1. Ambil koneksi DB (`Database::connection()`).
2. Query fasilitas yang:
   - `is_active = 1` (hanya yang aktif)
   - `deleted_at IS NULL` (yang sudah dihapus soft-delete tidak ikut tampil)
   - diurutkan berdasarkan `sort_order ASC, name ASC`
3. Hitung statistik ringkas:
   - total fasilitas
   - jumlah fasilitas layak (`sangat_baik` atau `baik`)
   - persentase layak pakai
4. Kirim data ke view `app/Views/fasilitas/index.php`.

### 4.2. Apa yang ditampilkan di view publik?
- Hero/judul halaman fasilitas.
- Box ringkasan komitmen sarpras + badge:
  - persentase layak pakai
  - badge akreditasi (statis di tampilan)
- Grid kartu fasilitas berisi:
  - foto (atau fallback gradient/icon jika tidak ada foto)
  - kategori (`category`/fallback)
  - nama fasilitas
  - deskripsi
  - kondisi fasilitas (label + warna dari helper)
  - prioritas/urutan (`sort_order`)

### 4.3. Poin penting untuk dijelaskan saat sidang
- Data fasilitas **dinamis dari database** (bukan hardcode).
- Hanya data aktif dan tidak terhapus yang tampil ke publik.
- Ada fallback tampilan jika foto belum diunggah.
- Kondisi fasilitas ditampilkan dengan label yang ramah pengguna (bukan nilai enum mentah).

---

## 5. Halaman Admin Fasilitas (CRUD)

**File utama:** `app/Controllers/AdminFasilitasController.php`

Controller ini menangani seluruh manajemen fasilitas oleh admin.

### 5.1. Proteksi akses (Guard)
Method `guard()` dipanggil di awal setiap aksi:
- `Auth::start()` memulai session.
- Jika belum login -> redirect ke `admin/login`.
- Jika user punya flag `must_change_password = 1` -> redirect ke `admin/ganti-sandi`.
- Mengembalikan data user login (dipakai di view).

**Manfaat:** halaman admin tidak bisa diakses sembarang orang.

### 5.2. Fitur daftar fasilitas (`index`)
Yang dilakukan:
- Ambil user login via `guard()`.
- Ambil parameter pencarian `q` (GET).
- Query data fasilitas dengan filter `deleted_at IS NULL`.
- Jika ada pencarian, filter `name` atau `description` dengan `LIKE` (prepared statement).
- Hitung jumlah fasilitas yang perlu perbaikan (`rusak_ringan` / `rusak_berat`).
- Kirim data ke view: list fasilitas, jumlah perlu perbaikan, query pencarian, flash success/error.

Di view admin index (`app/Views/admin/fasilitas/index.php`):
- Menampilkan breadcrumb + tombol tambah.
- Menampilkan notifikasi sukses/error (flash message).
- Menampilkan kartu statistik:
  - total fasilitas
  - fasilitas aktif
  - nonaktif
  - perlu perbaikan
- Ada form pencarian (`q`) + tombol reset.
- Ada toggle tampilan **Grid Visual** dan **Tabel** (JavaScript sederhana).
- Tiap item punya aksi **Edit** dan **Hapus** (form POST + konfirmasi).

### 5.3. Fitur tambah fasilitas (`create` + `store`)
#### `create()`
- Menampilkan form tambah (`create.php`).
- Mengambil `old` input dan `error` dari session (jika validasi/upload gagal sebelumnya).

#### `store()` (proses simpan)
Langkah-langkah:
1. Cek login (`guard()`).
2. Validasi CSRF (`Csrf::verify`).
3. Ambil & bersihkan input (`trim`, casting int).
4. Validasi field wajib: `name` tidak boleh kosong.
5. Validasi nilai `condition` harus ada di daftar enum yang sah (`fasilitas_conditions()`).
6. Proses upload gambar via `handleImageUpload()`.
7. Generate `slug` unik via `slugFor()`.
8. `INSERT` ke tabel `fasilitas` (prepared statement).
9. Catat log aktivitas (`Auth::log`).
10. Set flash success lalu redirect ke daftar fasilitas.

### 5.4. Fitur edit fasilitas (`edit` + `update`)
#### `edit($id)`
- Ambil data fasilitas berdasarkan `id` dan `deleted_at IS NULL`.
- Jika tidak ada -> 404.
- Tampilkan form edit dengan data lama.

#### `update($id)`
Mirip `store()`, bedanya:
- Pastikan data fasilitas ada dulu (kalau tidak ada -> 404).
- Validasi CSRF + input.
- Upload foto baru jika ada (jika tidak, pakai path lama).
- Generate slug unik tapi mengabaikan ID sendiri (`slugFor($name, $id)`).
- `UPDATE` data fasilitas.
- Catat log aktivitas update.
- Flash success + redirect.

### 5.5. Fitur hapus fasilitas (`delete`)
- Cek login + CSRF.
- **Tidak hard delete**, tapi **soft delete**:
  - `UPDATE fasilitas SET deleted_at = NOW() WHERE id = ? AND deleted_at IS NULL`
- Catat log aktivitas.
- Flash success + redirect.

**Alasan soft delete (bagus untuk jawaban sidang):**
- Data tidak langsung hilang permanen dari database.
- Lebih aman jika butuh jejak/audit atau pemulihan data.
- Data publik otomatis tidak tampil karena query publik memfilter `deleted_at IS NULL`.

---

## 6. Validasi & Keamanan yang Dipakai (Poin Nilai Sidang)

### 6.1. Autentikasi & otorisasi halaman admin
- Semua method admin memanggil `guard()`.
- User belum login diarahkan ke halaman login.
- User yang wajib ganti password dipaksa ke halaman ganti sandi.

### 6.2. CSRF Protection
- Form admin menyertakan token: `<?= Csrf::field() ?>`
- Proses POST (`store/update/delete`) memverifikasi token dengan `Csrf::verify(...)`.
- Jika token tidak valid, aksi dibatalkan dan user diarahkan kembali dengan pesan error.

**Manfaat:** mencegah request palsu dari situs lain yang memanfaatkan session login admin.

### 6.3. Prepared Statement (SQL Injection Prevention)
- Query memakai `prepare()` + `execute()` dengan parameter (`?`).
- Contoh: pencarian `LIKE`, insert, update, soft delete, cek slug.

**Manfaat:** input user tidak digabung langsung ke SQL mentah.

### 6.4. Validasi Upload Gambar
Method `handleImageUpload()` melakukan validasi berlapis:
- Cek ada/tidaknya file upload (`UPLOAD_ERR_NO_FILE`).
- Tangani error kode upload PHP (size limit, partial upload, dll).
- Batas ukuran file: **maks 5 MB**.
- Pastikan file benar-benar hasil upload (`is_uploaded_file`).
- Cek MIME/isi file gambar (`getimagesize` / `finfo`) bukan hanya ekstensi nama file.
- Hanya izinkan: **JPG, JPEG, PNG, WebP**.
- Pastikan ekstensi sesuai isi file.
- Nama file disimpan acak (`time()` + `random_bytes`) untuk menghindari bentrok/tebakan nama.
- Folder upload dibuat otomatis jika belum ada.
- File disimpan ke `public/uploads/fasilitas/`.

**Manfaat:** mengurangi risiko upload file berbahaya dan menjaga kualitas data.

### 6.5. XSS Prevention (Output Escaping)
- Di view, data ditampilkan dengan `htmlspecialchars(...)` (dan ada helper `e()` di project).
- Contoh: nama, deskripsi, kategori, path/teks ditampilkan aman di HTML.

**Manfaat:** mencegah script berbahaya dari data tersimpan ikut dieksekusi di browser.

### 6.6. Logging Aktivitas Admin
- Aksi penting dicatat via `Auth::log(...)`:
  - `fasilitas.create`
  - `fasilitas.update`
  - `fasilitas.delete`

**Manfaat:** ada jejak audit (siapa melakukan apa dan kapan).

---

## 7. Struktur Database Tabel `fasilitas`

**Sumber:** `database/mts_alhuda.sql`

Kolom penting:
- `id` (PK, auto increment)
- `name` / `nama_fasilitas` (nama fasilitas; ada kolom ganda)
- `slug` (unik)
- `category` (kategori/ikon)
- `description` / `deskripsi` (deskripsi; ada kolom ganda)
- `image_path` / `gambar` (path gambar; ada kolom ganda)
- `condition` / `kondisi` (ENUM: `sangat_baik`, `baik`, `rusak_ringan`, `rusak_berat`)
- `quantity` / `jumlah`
- `sort_order` (urutan tampil)
- `is_active` (tampil/sembunyi di publik)
- `created_at`, `updated_at`, `deleted_at` (soft delete)

### Kenapa di controller ada kolom ganda (name/nama_fasilitas, dll)?
Karena skema/riwayat produksi memiliki kolom ganda (kompatibilitas). Controller mengisi **kedua kolom** agar data tetap konsisten di berbagai versi skema.

### Catatan teknis yang bisa jadi nilai plus saat sidang
- Kolom `condition` dibacktick saat query (`\`condition\``) karena `condition` termasuk kata kunci SQL/MySQL dalam konteks tertentu.
- `slug` dibuat unik otomatis (jika bentrok ditambah sufiks `-2`, `-3`, dst).

---

## 8. Helper yang Berhubungan dengan Fasilitas

Di `app/helpers.php` ada helper kondisi fasilitas:
- `fasilitas_conditions()` : daftar nilai enum + label Indonesia.
- `fasilitas_condition_label()` : ubah nilai enum jadi label tampil.
- `fasilitas_condition_style()` : warna badge (hijau/biru/kuning/merah) sesuai kondisi.

**Manfaat:** tampilan konsisten antara admin dan publik, dan kode view lebih bersih.

---

## 9. Alur Data End-to-End (Bisa Dipakai untuk Penjelasan Lisan)

### A. Admin menambah fasilitas
1. Admin buka `admin/fasilitas/create`.
2. Isi form (nama, kategori, deskripsi, foto, kondisi, urutan, aktif).
3. Submit form (POST + CSRF token) ke `admin/fasilitas/store`.
4. Controller validasi input + upload foto.
5. Data disimpan ke tabel `fasilitas`.
6. Admin diarahkan kembali ke daftar dengan pesan sukses.
7. Jika `is_active = 1` dan tidak dihapus, fasilitas muncul di halaman publik `/fasilitas`.

### B. Pengunjung melihat fasilitas
1. Pengunjung buka `/fasilitas`.
2. Controller publik ambil data aktif & tidak terhapus dari DB.
3. View menampilkan kartu fasilitas + kondisi + persentase layak.

### C. Admin menghapus fasilitas
1. Admin klik hapus (konfirmasi JS).
2. Form POST ke `admin/fasilitas/delete/{id}` dengan CSRF token.
3. Controller set `deleted_at = NOW()` (soft delete).
4. Data hilang dari publik/admin list, tapi riwayat di DB masih bisa dipertahankan.

---

## 10. Poin-Poin yang Sebaiknya Bisa Dijawab Saat Sidang (Q&A)

### Q1. Kenapa pakai PHP native, bukan framework?
**Jawaban contoh:** Untuk memahami dasar alur web (routing, controller, view, session, query SQL, keamanan form) secara fundamental. Struktur tetap dirapikan ala MVC agar kode mudah dipelihara.

### Q2. Apa bedanya halaman publik dan halaman admin fasilitas?
**Jawaban:** Publik hanya membaca dan menampilkan data fasilitas aktif untuk pengunjung. Admin memiliki hak kelola (CRUD), dilindungi login + CSRF, dan bisa mengatur status tampil, urutan, kondisi, serta foto.

### Q3. Bagaimana mencegah SQL Injection?
**Jawaban:** Semua query fasilitas menggunakan PDO prepared statement (`prepare` + `execute`), bukan string query mentah dari input user.

### Q4. Bagaimana mencegah CSRF?
**Jawaban:** Setiap form POST menyertakan token CSRF dan controller memverifikasi token sebelum memproses aksi.

### Q5. Kenapa hapus pakai soft delete?
**Jawaban:** Lebih aman karena data tidak langsung hilang permanen; bisa mencegah kehilangan data akibat salah klik dan memudahkan audit/pemulihan.

### Q6. Bagaimana validasi upload gambar?
**Jawaban:** Cek error upload, batas ukuran 5MB, cek MIME/isi file asli, batasi ekstensi (JPG/PNG/WebP), dan simpan dengan nama acak.

### Q7. Kenapa ada kolom `name` dan `nama_fasilitas`?
**Jawaban:** Untuk kompatibilitas skema lama/produksi yang memiliki kolom ganda. Aplikasi mengisi keduanya agar tidak error dan data konsisten.

### Q8. Dari mana persentase "Layak Pakai" di halaman publik?
**Jawaban:** Dihitung di `FasilitasController` dari jumlah fasilitas berkondisi `sangat_baik` atau `baik` dibagi total fasilitas aktif.

### Q9. Bagaimana urutan fasilitas diatur?
**Jawaban:** Admin mengisi `sort_order`, lalu query publik/admin mengurutkan `ORDER BY sort_order ASC, name ASC`.

### Q10. Apa yang terjadi jika token CSRF tidak valid?
**Jawaban:** Proses dibatalkan, sistem menyimpan pesan error flash, lalu redirect kembali ke halaman form/daftar.

---

## 11. Checklist Demo Sidang (Langkah Praktis)

1. **Tampilkan halaman publik** `/fasilitas`
   - Jelaskan data diambil dari DB.
   - Tunjukkan kartu fasilitas, kondisi, dan persentase layak.
2. **Login admin** lalu buka `/admin/fasilitas`
   - Jelaskan statistik (total/aktif/nonaktif/perlu perbaikan).
   - Tunjukkan fitur cari dan toggle grid/tabel.
3. **Tambah fasilitas baru**
   - Isi form + upload foto.
   - Tunjukkan pesan sukses.
4. **Cek kembali halaman publik**
   - Pastikan fasilitas baru tampil (jika aktif).
5. **Edit fasilitas**
   - Ubah kondisi/urutan/status.
   - Tunjukkan perubahan tersimpan.
6. **Hapus fasilitas**
   - Jelaskan bahwa ini soft delete (`deleted_at` diisi), bukan hilang permanen.

---

## 12. Poin Peningkatan (Jika Dosen Menanya "Kekurangan / Pengembangan Lanjut")

Siapkan jawaban jujur dan solutif:
- **Model belum dipakai penuh di modul fasilitas:** controller masih query langsung; bisa dirapikan ke `Fasilitas` model agar lebih konsisten MVC.
- **Belum ada pagination:** jika data fasilitas banyak, daftar admin/publik akan panjang.
- **Validasi bisa diperkuat:** mis. whitelist kategori, validasi panjang karakter, sanitasi lebih ketat.
- **Upload file lama belum dihapus saat ganti/hapus data:** bisa ditambah cleanup file orphan.
- **Otorisasi berbasis peran lebih detail:** saat ini guard utama cek login; bisa ditambah policy per aksi.
- **Fitur restore soft delete:** saat ini belum ada UI pemulihan data terhapus.
- **Konfirmasi hapus bisa pakai modal UI custom:** sekarang masih `confirm()` bawaan browser.

---

## 13. Ringkasan 30 Detik (Untuk Pembukaan Sidang)

> "Pada modul fasilitas, saya membuat dua sisi: halaman publik untuk menampilkan fasilitas aktif madrasah, dan halaman admin untuk mengelola data fasilitas. Alurnya menggunakan routing manual di `public/index.php` ke controller, lalu controller mengambil/menyimpan data ke tabel `fasilitas` lewat PDO prepared statement, dan hasilnya ditampilkan di view. Di sisi admin sudah ada CRUD, validasi input, upload foto dengan pengecekan tipe dan ukuran, proteksi CSRF, proteksi login, soft delete, serta pencatatan log aktivitas. Di sisi publik hanya menampilkan fasilitas yang aktif dan belum dihapus, lengkap dengan kondisi dan persentase kelayakan."

---

## 14. Istilah Teknis yang Perlu Dikuasai

- **MVC:** pemisahan Controller, Model, View.
- **Routing:** pemetaan URL ke controller/method.
- **CRUD:** Create, Read, Update, Delete.
- **Prepared Statement:** query aman dengan parameter.
- **CSRF Token:** token anti request palsu pada form.
- **Soft Delete:** data ditandai terhapus (`deleted_at`) tanpa dihapus fisik.
- **Flash Message:** pesan sementara setelah redirect (sukses/gagal).
- **Validation & Sanitization:** memastikan input benar dan aman.
- **Upload Handling:** proses simpan file dengan validasi keamanan.

---

## 15. Catatan Akurasi Berdasarkan Kode Saat Ini

- Halaman publik fasilitas: **sudah dinamis dari DB** (`FasilitasController`).
- Admin fasilitas: **CRUD aktif** (tambah/edit/hapus/daftar/cari).
- Keamanan dasar sudah ada: **Auth guard, CSRF, prepared statement, escaping, validasi upload**.
- Penghapusan fasilitas memakai **soft delete**.
- Ada **ketidakkonsistenan kecil skema/legacy** (kolom ganda) yang sudah diantisipasi di controller dengan menulis ke dua kolom.

Dokumen ini bisa dipakai sebagai script belajar sebelum sidang dan sebagai pegangan saat demo.
