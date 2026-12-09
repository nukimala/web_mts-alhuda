<?php

require_once __DIR__ . '/../Support/Database.php';

/**
 * Controller halaman PUBLIK fasilitas.
 * Tugasnya: ambil data fasilitas dari database lalu kirim ke view publik.
 * URL: /fasilitas (di-route dari public/index.php).
 */
class FasilitasController
{
    public function index(): void
    {
        // Koneksi ke database lewat class Database (PDO).
        $pdo = Database::connection();

        // Ambil fasilitas yang boleh tampil ke publik:
        // - is_active = 1      : hanya fasilitas yang diaktifkan admin
        // - deleted_at IS NULL : fasilitas yang sudah di-soft-delete tidak ikut tampil
        // - ORDER BY sort_order, name : urutan tampil diatur admin
        $stmt = $pdo->query("SELECT * FROM fasilitas WHERE is_active = 1 AND deleted_at IS NULL ORDER BY sort_order ASC, name ASC");
        $facilities = $stmt->fetchAll();

        // Hitung statistik untuk badge "Layak Pakai" di halaman publik.
        $totalFacilities = count($facilities);
        $layakFacilities = count(array_filter($facilities, static function (array $fac): bool {
            $condition = $fac['condition'] ?? $fac['kondisi'] ?? 'baik';
            return $condition === 'sangat_baik' || $condition === 'baik';
        }));
        $persentaseLayak = $totalFacilities > 0 ? (int) round($layakFacilities / $totalFacilities * 100) : 0;

        // Data yang dikirim ke view.
        $data = [
            'title' => 'Fasilitas & Sarana Prasarana | MTs Al-Huda Gondang',
            'facilities' => $facilities,
            'persentase_layak' => $persentaseLayak,
            'total_fasilitas' => $totalFacilities,
        ];

        // Tampilkan view halaman publik fasilitas.
        require_once __DIR__ . '/../Views/fasilitas/index.php';
    }
}
