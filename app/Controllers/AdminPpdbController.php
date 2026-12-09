<?php

// Mendefinisikan kelas kontroler yang mengatur proses PPDB.
class AdminPpdbController
{
// Mendefinisikan fungsi yang menjalankan proses terkait PPDB.
    private function guard(): array
    {
// Memeriksa hak akses, keamanan, pesan, atau sesi administrator.
        Auth::start();
// Memeriksa kondisi sebelum menentukan jalur proses yang dijalankan.
        if (!Auth::check()) {
// Mengatur respons HTTP atau tujuan pengalihan halaman.
            header('Location: ' . base_url('admin/login'));
// Menghentikan eksekusi setelah respons atau unduhan selesai.
            exit;
        }

// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
        $user = Auth::user();
// Memeriksa kondisi sebelum menentukan jalur proses yang dijalankan.
        if ($user !== null && (int) ($user['must_change_password'] ?? 0) === 1) {
// Mengatur respons HTTP atau tujuan pengalihan halaman.
            header('Location: ' . base_url('admin/ganti-sandi'));
// Menghentikan eksekusi setelah respons atau unduhan selesai.
            exit;
        }

// Mengakhiri fungsi dengan mengembalikan atau menghentikan hasil proses.
        return $user;
    }

// Mendefinisikan fungsi yang menjalankan proses terkait PPDB.
    public function index(): void
    {
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
        $user = $this->guard();
// Membuat koneksi ke database untuk mengambil atau mengubah data PPDB.
        $pdo = Database::connection();

        // Get PPDB settings
// Menjalankan query untuk membaca data dari tabel yang digunakan halaman PPDB.
        $settingsRaw = $pdo->query("SELECT setting_key, setting_value FROM pengaturan WHERE group_name = 'ppdb'")->fetchAll(PDO::FETCH_KEY_PAIR);

        // Get Documents
// Menjalankan query untuk membaca data dari tabel yang digunakan halaman PPDB.
        $documents = $pdo->query("SELECT * FROM dokumen_ppdb ORDER BY sort_order ASC, created_at DESC")->fetchAll();

// Menjalankan query untuk membaca data dari tabel yang digunakan halaman PPDB.
        $totalDownloads = (int) $pdo->query("SELECT SUM(download_count) FROM dokumen_ppdb")->fetchColumn();

// Menyiapkan kumpulan data yang akan dikirim ke tampilan.
        $data = [
// Menjalankan instruksi PHP yang mendukung proses PPDB.
            'title' => 'Info & Dokumen PPDB | Panel Admin MTs Al-Huda',
// Menjalankan instruksi PHP yang mendukung proses PPDB.
            'user' => $user,
// Menjalankan instruksi PHP yang mendukung proses PPDB.
            'role' => Auth::displayRole(),
// Menjalankan instruksi PHP yang mendukung proses PPDB.
            'active_menu' => 'ppdb',
// Menjalankan instruksi PHP yang mendukung proses PPDB.
            'pengaturan' => $settingsRaw,
// Menjalankan instruksi PHP yang mendukung proses PPDB.
            'settings' => $settingsRaw,
// Menjalankan instruksi PHP yang mendukung proses PPDB.
            'documents' => $documents,
// Menjalankan instruksi PHP yang mendukung proses PPDB.
            'total_downloads' => $totalDownloads,
// Menjalankan instruksi PHP yang mendukung proses PPDB.
            'flash' => $_SESSION['_flash_success'] ?? null,
// Menjalankan instruksi PHP yang mendukung proses PPDB.
            'error' => $_SESSION['_flash_error'] ?? null,
// Menjalankan instruksi PHP yang mendukung proses PPDB.
        ];

// Memeriksa hak akses, keamanan, pesan, atau sesi administrator.
        unset($_SESSION['_flash_success'], $_SESSION['_flash_error']);

// Memuat berkas pendukung yang diperlukan untuk menjalankan kontroler.
        require_once __DIR__ . '/../Views/admin/ppdb/index.php';
    }

// Mendefinisikan fungsi yang menjalankan proses terkait PPDB.
    public function updateInfo(): void
    {
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
        $this->guard();

// Memeriksa kondisi sebelum menentukan jalur proses yang dijalankan.
        if (!Csrf::verify($_POST['_csrf'] ?? null)) {
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
            $_SESSION['_flash_error'] = 'Token CSRF tidak valid.';
// Mengatur respons HTTP atau tujuan pengalihan halaman.
            header('Location: ' . base_url('admin/ppdb'));
// Mengakhiri fungsi dengan mengembalikan atau menghentikan hasil proses.
            return;
        }

// Membuat koneksi ke database untuk mengambil atau mengubah data PPDB.
        $pdo = Database::connection();

// Menyiapkan kumpulan data yang akan dikirim ke tampilan.
        $keys = [
// Menjalankan instruksi PHP yang mendukung proses PPDB.
            'ppdb_title' => trim((string) ($_POST['ppdb_title'] ?? '')),
// Menjalankan instruksi PHP yang mendukung proses PPDB.
            'ppdb_schedule' => trim((string) ($_POST['ppdb_schedule'] ?? '')),
// Menjalankan instruksi PHP yang mendukung proses PPDB.
            'ppdb_requirements' => trim((string) ($_POST['ppdb_requirements'] ?? '')),
// Menjalankan instruksi PHP yang mendukung proses PPDB.
            'ppdb_contact_wa' => trim((string) ($_POST['ppdb_contact_wa'] ?? '')),
// Menjalankan instruksi PHP yang mendukung proses PPDB.
            'ppdb_contact_email' => trim((string) ($_POST['ppdb_contact_email'] ?? '')),
// Menjalankan instruksi PHP yang mendukung proses PPDB.
            'ppdb_is_open' => isset($_POST['ppdb_is_open']) ? '1' : '0',
// Menjalankan instruksi PHP yang mendukung proses PPDB.
        ];

// Menyiapkan query aman yang menerima parameter dari aplikasi.
        $stmt = $pdo->prepare("INSERT INTO pengaturan (setting_key, setting_value, group_name, is_public, created_at, updated_at) 
// Melanjutkan perintah SQL yang mengakses data PPDB.
                               VALUES (?, ?, 'ppdb', 1, NOW(), NOW()) 
// Menjalankan instruksi PHP yang mendukung proses PPDB.
                               ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_at = NOW()");

// Mengulang data satu per satu untuk diproses atau ditampilkan.
        foreach ($keys as $k => $v) {
// Menyimpan objek perintah database untuk dijalankan pada langkah berikutnya.
            $stmt->execute([$k, $v]);
        }

// Memeriksa hak akses, keamanan, pesan, atau sesi administrator.
        Auth::log('pengaturan.update_ppdb', 'pengaturan', null, "Memperbarui informasi halaman PPDB");

// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
        $_SESSION['_flash_success'] = 'Informasi PPDB berhasil diperbarui.';
// Mengatur respons HTTP atau tujuan pengalihan halaman.
        header('Location: ' . base_url('admin/ppdb'));
    }

// Mendefinisikan fungsi yang menjalankan proses terkait PPDB.
    public function storeDocument(): void
    {
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
        $user = $this->guard();

// Memeriksa kondisi sebelum menentukan jalur proses yang dijalankan.
        if (!Csrf::verify($_POST['_csrf'] ?? null)) {
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
            $_SESSION['_flash_error'] = 'Token CSRF tidak valid.';
// Mengatur respons HTTP atau tujuan pengalihan halaman.
            header('Location: ' . base_url('admin/ppdb'));
// Mengakhiri fungsi dengan mengembalikan atau menghentikan hasil proses.
            return;
        }

// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
        $title = trim((string) ($_POST['title'] ?? ''));
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
        $description = trim((string) ($_POST['description'] ?? ''));
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
        $sortOrder = (int) ($_POST['sort_order'] ?? 0);
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
        $filePath = trim((string) ($_POST['file_path'] ?? ''));
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
        $mimeType = 'application/pdf';
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
        $fileSize = 0;

// Memeriksa kondisi sebelum menentukan jalur proses yang dijalankan.
        if ($title === '') {
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
            $_SESSION['_flash_error'] = 'Nama dokumen wajib diisi.';
// Mengatur respons HTTP atau tujuan pengalihan halaman.
            header('Location: ' . base_url('admin/ppdb'));
// Mengakhiri fungsi dengan mengembalikan atau menghentikan hasil proses.
            return;
        }

// Memeriksa kondisi sebelum menentukan jalur proses yang dijalankan.
        if (isset($_FILES['doc_file']) && $_FILES['doc_file']['error'] === UPLOAD_ERR_OK) {
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
            $ext = strtolower(pathinfo($_FILES['doc_file']['name'], PATHINFO_EXTENSION));
// Memeriksa kondisi sebelum menentukan jalur proses yang dijalankan.
            if (in_array($ext, ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'png'], true)) {
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
                $targetDir = __DIR__ . '/../../public/uploads/ppdb';
// Memeriksa kondisi sebelum menentukan jalur proses yang dijalankan.
                if (!is_dir($targetDir)) {
// Menjalankan instruksi PHP yang mendukung proses PPDB.
                    mkdir($targetDir, 0755, true);
                }
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
                $filename = 'ppdb_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
// Memeriksa kondisi sebelum menentukan jalur proses yang dijalankan.
                if (move_uploaded_file($_FILES['doc_file']['tmp_name'], $targetDir . '/' . $filename)) {
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
                    $filePath = 'uploads/ppdb/' . $filename;
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
                    $fileSize = (int) filesize($targetDir . '/' . $filename);
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
                    $mimeType = trim((string) ($_FILES['doc_file']['type'] ?? '')) ?: 'application/octet-stream';
                }
            }
        }

// Memeriksa kondisi sebelum menentukan jalur proses yang dijalankan.
        if ($filePath === '') {
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
            $_SESSION['_flash_error'] = 'Berkas dokumen wajib diunggah atau path berkas harus diisi.';
// Mengatur respons HTTP atau tujuan pengalihan halaman.
            header('Location: ' . base_url('admin/ppdb'));
// Mengakhiri fungsi dengan mengembalikan atau menghentikan hasil proses.
            return;
        }

// Membuat koneksi ke database untuk mengambil atau mengubah data PPDB.
        $pdo = Database::connection();
        // Skema produksi memakai `judul` + `mime_type` (tidak ada `category`/`file_type`).
// Menyiapkan query aman yang menerima parameter dari aplikasi.
        $stmt = $pdo->prepare("INSERT INTO dokumen_ppdb (title, judul, description, file_path, file_url, file_size, mime_type, sort_order, is_active, uploaded_by, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1, ?, NOW(), NOW())");
// Menyimpan objek perintah database untuk dijalankan pada langkah berikutnya.
        $stmt->execute([
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
            $title,
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
            $title,
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
            $description !== '' ? $description : null,
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
            $filePath,
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
            $filePath,
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
            $fileSize,
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
            $mimeType,
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
            $sortOrder,
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
            $user['id'] ?? null,
// Menjalankan instruksi PHP yang mendukung proses PPDB.
        ]);

// Memeriksa hak akses, keamanan, pesan, atau sesi administrator.
        Auth::log('ppdb.create_doc', 'dokumen_ppdb', (int) $pdo->lastInsertId(), "Menambah dokumen PPDB: {$title}");

// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
        $_SESSION['_flash_success'] = 'Dokumen PPDB berhasil ditambahkan.';
// Mengatur respons HTTP atau tujuan pengalihan halaman.
        header('Location: ' . base_url('admin/ppdb'));
    }

// Mendefinisikan fungsi yang menjalankan proses terkait PPDB.
    public function toggleDocument(int $id): void
    {
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
        $this->guard();

// Memeriksa kondisi sebelum menentukan jalur proses yang dijalankan.
        if (!Csrf::verify($_POST['_csrf'] ?? null)) {
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
            $_SESSION['_flash_error'] = 'Token CSRF tidak valid.';
// Mengatur respons HTTP atau tujuan pengalihan halaman.
            header('Location: ' . base_url('admin/ppdb'));
// Mengakhiri fungsi dengan mengembalikan atau menghentikan hasil proses.
            return;
        }

// Membuat koneksi ke database untuk mengambil atau mengubah data PPDB.
        $pdo = Database::connection();
// Menyiapkan query aman yang menerima parameter dari aplikasi.
        $stmt = $pdo->prepare("UPDATE dokumen_ppdb SET is_active = 1 - is_active, updated_at = NOW() WHERE id = ?");
// Menyimpan objek perintah database untuk dijalankan pada langkah berikutnya.
        $stmt->execute([$id]);

// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
        $_SESSION['_flash_success'] = 'Status dokumen berhasil diubah.';
// Mengatur respons HTTP atau tujuan pengalihan halaman.
        header('Location: ' . base_url('admin/ppdb'));
    }

// Mendefinisikan fungsi yang menjalankan proses terkait PPDB.
    public function deleteDocument(int $id): void
    {
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
        $this->guard();

// Memeriksa kondisi sebelum menentukan jalur proses yang dijalankan.
        if (!Csrf::verify($_POST['_csrf'] ?? null)) {
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
            $_SESSION['_flash_error'] = 'Token CSRF tidak valid.';
// Mengatur respons HTTP atau tujuan pengalihan halaman.
            header('Location: ' . base_url('admin/ppdb'));
// Mengakhiri fungsi dengan mengembalikan atau menghentikan hasil proses.
            return;
        }

// Membuat koneksi ke database untuk mengambil atau mengubah data PPDB.
        $pdo = Database::connection();
// Menyiapkan query aman yang menerima parameter dari aplikasi.
        $stmt = $pdo->prepare("DELETE FROM dokumen_ppdb WHERE id = ?");
// Menyimpan objek perintah database untuk dijalankan pada langkah berikutnya.
        $stmt->execute([$id]);

// Memeriksa hak akses, keamanan, pesan, atau sesi administrator.
        Auth::log('ppdb.delete_doc', 'dokumen_ppdb', $id, "Menghapus dokumen PPDB ID {$id}");

// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
        $_SESSION['_flash_success'] = 'Dokumen berhasil dihapus.';
// Mengatur respons HTTP atau tujuan pengalihan halaman.
        header('Location: ' . base_url('admin/ppdb'));
    }
}
