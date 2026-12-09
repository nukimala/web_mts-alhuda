<?php

// Memuat berkas pendukung yang diperlukan untuk menjalankan kontroler.
require_once __DIR__ . '/../Support/Database.php';

// Mendefinisikan kelas kontroler yang mengatur proses PPDB.
class PpdbController
{
// Mendefinisikan fungsi yang menjalankan proses terkait PPDB.
    public function index(): void
    {
// Membuat koneksi ke database untuk mengambil atau mengubah data PPDB.
        $pdo = Database::connection();

// Menjalankan query untuk membaca data dari tabel yang digunakan halaman PPDB.
        $settings = $pdo->query("SELECT setting_key, setting_value FROM pengaturan WHERE group_name = 'ppdb' OR is_public = 1")->fetchAll(PDO::FETCH_KEY_PAIR);
// Menjalankan query untuk membaca data dari tabel yang digunakan halaman PPDB.
        $documents = $pdo->query("SELECT * FROM dokumen_ppdb WHERE is_active = 1 ORDER BY sort_order ASC, created_at DESC")->fetchAll();

// Menyiapkan kumpulan data yang akan dikirim ke tampilan.
        $data = [
// Menjalankan instruksi PHP yang mendukung proses PPDB.
            'title' => 'Penerimaan Peserta Didik Baru (PPDB) | MTs Al-Huda Gondang',
// Menjalankan instruksi PHP yang mendukung proses PPDB.
            'settings' => $settings,
// Menjalankan instruksi PHP yang mendukung proses PPDB.
            'documents' => $documents,
// Menjalankan instruksi PHP yang mendukung proses PPDB.
        ];

// Memuat berkas pendukung yang diperlukan untuk menjalankan kontroler.
        require_once __DIR__ . '/../Views/ppdb/index.php';
    }

// Mendefinisikan fungsi yang menjalankan proses terkait PPDB.
    public function download(int $id): void
    {
// Membuat koneksi ke database untuk mengambil atau mengubah data PPDB.
        $pdo = Database::connection();
// Menyiapkan query aman yang menerima parameter dari aplikasi.
        $stmt = $pdo->prepare("SELECT * FROM dokumen_ppdb WHERE id = ?");
// Menyimpan objek perintah database untuk dijalankan pada langkah berikutnya.
        $stmt->execute([$id]);
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
        $doc = $stmt->fetch(PDO::FETCH_ASSOC);

// Memeriksa kondisi sebelum menentukan jalur proses yang dijalankan.
        if (!$doc) {
// Mengatur respons HTTP atau tujuan pengalihan halaman.
            http_response_code(404);
// Menjalankan instruksi PHP yang mendukung proses PPDB.
            (new ErrorController())->notFound();
// Mengakhiri fungsi dengan mengembalikan atau menghentikan hasil proses.
            return;
        }

        // Tingkatkan counter unduhan
// Menangani proses dan kemungkinan kesalahan agar aplikasi tetap aman.
        try {
// Menyiapkan query aman yang menerima parameter dari aplikasi.
            $updateStmt = $pdo->prepare("UPDATE dokumen_ppdb SET download_count = download_count + 1, jumlah_unduh = jumlah_unduh + 1 WHERE id = ?");
// Menyimpan objek perintah database untuk dijalankan pada langkah berikutnya.
            $updateStmt->execute([$id]);
// Menjalankan instruksi PHP yang mendukung proses PPDB.
        } catch (\Throwable $e) {
            // Kolom fleksibel
        }

// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
        $filePath = $doc['file_path'] ?? '';
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
        $fullPath = __DIR__ . '/../../public/' . ltrim($filePath, '/');

// Memeriksa kondisi sebelum menentukan jalur proses yang dijalankan.
        if (file_exists($fullPath) && is_file($fullPath)) {
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
            $filename = basename($fullPath);
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
            $mimeType = (!empty($doc['mime_type']) && $doc['mime_type'] !== 'FILE') 
// Menjalankan instruksi PHP yang mendukung proses PPDB.
                ? $doc['mime_type'] 
// Menjalankan instruksi PHP yang mendukung proses PPDB.
                : (mime_content_type($fullPath) ?: 'application/octet-stream');
            
// Mengatur respons HTTP atau tujuan pengalihan halaman.
            header('Content-Description: File Transfer');
// Mengatur respons HTTP atau tujuan pengalihan halaman.
            header('Content-Type: ' . $mimeType);
// Mengatur respons HTTP atau tujuan pengalihan halaman.
            header('Content-Disposition: attachment; filename="' . $filename . '"');
// Mengatur respons HTTP atau tujuan pengalihan halaman.
            header('Expires: 0');
// Mengatur respons HTTP atau tujuan pengalihan halaman.
            header('Cache-Control: must-revalidate');
// Mengatur respons HTTP atau tujuan pengalihan halaman.
            header('Pragma: public');
// Mengatur respons HTTP atau tujuan pengalihan halaman.
            header('Content-Length: ' . filesize($fullPath));
// Menjalankan instruksi PHP yang mendukung proses PPDB.
            readfile($fullPath);
// Menghentikan eksekusi setelah respons atau unduhan selesai.
            exit;
        }

// Mengatur respons HTTP atau tujuan pengalihan halaman.
        http_response_code(404);
// Menjalankan instruksi PHP yang mendukung proses PPDB.
        (new ErrorController())->notFound();
    }

// Mendefinisikan fungsi yang menjalankan proses terkait PPDB.
    public function informasi(): void
    {
// Menyimpan atau mempersiapkan nilai yang digunakan pada proses berikutnya.
        $this->index();
    }
}
