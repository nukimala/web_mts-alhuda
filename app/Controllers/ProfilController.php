// Membuka blok kode PHP untuk pemrosesan data dan logika server.
<?php
// Baris kosong sebagai pemisah kelompok kode.

// Memuat berkas pendukung yang diperlukan oleh halaman ini.
require_once __DIR__ . '/../Support/Database.php';
// Baris kosong sebagai pemisah kelompok kode.

// Mendefinisikan kelas untuk mengelola proses pada halaman terkait.
class ProfilController
// Menjalankan instruksi PHP untuk mendukung logika halaman.
{
// Mendefinisikan fungsi yang menjalankan bagian logika tertentu.
    public function index(): void
// Menjalankan instruksi PHP untuk mendukung logika halaman.
    {
// Membuat atau menggunakan koneksi ke database.
        $pdo = Database::connection();
// Baris kosong sebagai pemisah kelompok kode.

        // Data guru & tenaga kependidikan
// Menyiapkan atau mengambil data yang digunakan oleh tampilan halaman.
        $guruStmt = $pdo->query("SELECT g.*, u.name, u.email, u.avatar_path 
// Menjalankan instruksi PHP untuk mendukung logika halaman.
                                FROM guru g 
// Menjalankan instruksi PHP untuk mendukung logika halaman.
                                JOIN pengguna u ON u.id = g.user_id 
// Menjalankan instruksi PHP untuk mendukung logika halaman.
                                WHERE u.is_active = 1 AND u.deleted_at IS NULL 
// Menjalankan instruksi PHP untuk mendukung logika halaman.
                                ORDER BY u.name ASC");
// Menyimpan hasil pemrosesan atau pengambilan data.
        $guruList = $guruStmt->fetchAll();
// Baris kosong sebagai pemisah kelompok kode.

        // Pengaturan identitas
// Menyiapkan atau mengambil data yang digunakan oleh tampilan halaman.
        $settings = $pdo->query("SELECT setting_key, setting_value FROM pengaturan WHERE is_public = 1")->fetchAll(PDO::FETCH_KEY_PAIR);
// Baris kosong sebagai pemisah kelompok kode.

// Menyimpan hasil pemrosesan atau pengambilan data.
        $data = [
// Menyusun nilai data yang akan digunakan oleh halaman.
            'title' => 'Profil Madrasah, Visi Misi & Guru | MTs Al-Huda Gondang',
// Menyusun nilai data yang akan digunakan oleh halaman.
            'guru' => $guruList,
// Menyusun nilai data yang akan digunakan oleh halaman.
            'settings' => $settings,
// Menjalankan instruksi PHP untuk mendukung logika halaman.
        ];
// Baris kosong sebagai pemisah kelompok kode.

// Memuat berkas pendukung yang diperlukan oleh halaman ini.
        require_once __DIR__ . '/../Views/profil/index.php';
// Menutup blok fungsi, kondisi, atau pengulangan.
    }
// Menutup blok fungsi, kondisi, atau pengulangan.
}
