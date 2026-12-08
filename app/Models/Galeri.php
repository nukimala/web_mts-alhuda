
<?php

require_once __DIR__ . '/../Support/Database.php';

class Galeri
{
    // Menyimpan koneksi database agar bisa digunakan oleh seluruh method.
    private PDO $pdo;

    // Membuat koneksi database saat objek Galeri dibuat.
    public function __construct()
    {
        $this->pdo = Database::connection();
    }

    // Mengambil seluruh foto galeri yang aktif dan belum dihapus.
    public function getActiveItems(): array
    {
        $stmt = $this->pdo->query('
            SELECT *
            FROM galeri
            WHERE is_active = 1
              AND deleted_at IS NULL
            ORDER BY sort_order ASC, created_at DESC
        ');

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil daftar album yang memiliki foto aktif.
    public function getActiveAlbums(): array
    {
        $stmt = $this->pdo->query("
            SELECT DISTINCT album
            FROM galeri
            WHERE is_active = 1
              AND deleted_at IS NULL
              AND album IS NOT NULL
              AND album != ''
            ORDER BY album ASC
        ");

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    // Mengambil data galeri berdasarkan album dan kata kunci pencarian.
    public function getAllItems(string $album = '', string $search = ''): array
    {
        $where = ['deleted_at IS NULL'];
        $params = [];

        // Menambahkan filter album jika album dipilih.
        if ($album !== '') {
            $where[] = 'album = ?';
            $params[] = $album;
        }

        // Menambahkan pencarian berdasarkan judul atau keterangan foto.
        if ($search !== '') {
            // Mengamankan karakter khusus agar diperlakukan sebagai teks pencarian.
            $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search) . '%';

            $where[] = '(title LIKE ? OR caption LIKE ?)';
            $params[] = $like;
            $params[] = $like;
        }

        // Menggabungkan seluruh kondisi pencarian menjadi satu query.
        $whereSql = implode(' AND ', $where);

        $stmt = $this->pdo->prepare("
            SELECT *
            FROM galeri
            WHERE {$whereSql}
            ORDER BY sort_order ASC, created_at DESC
        ");

        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengambil seluruh nama album yang belum dihapus.
    public function getAllAlbums(): array
    {
        $stmt = $this->pdo->query("
            SELECT DISTINCT album
            FROM galeri
            WHERE deleted_at IS NULL
              AND album IS NOT NULL
              AND album != ''
            ORDER BY album ASC
        ");

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    // Menentukan nomor urut berikutnya berdasarkan nomor urut terbesar.
    public function getNextSortOrder(): int
    {
        return (int) $this->pdo->query('
            SELECT COALESCE(MAX(sort_order), 0) + 1
            FROM galeri
            WHERE deleted_at IS NULL
        ')->fetchColumn();
    }

    // Memeriksa apakah nomor urut sudah digunakan oleh foto lain.
    // $excludeId digunakan untuk mengecualikan foto yang sedang diedit.
    public function isSortOrderTaken(int $sortOrder, ?int $excludeId = null): bool
    {
        $sql = '
            SELECT COUNT(*)
            FROM galeri
            WHERE sort_order = ?
              AND deleted_at IS NULL
        ';

        $params = [$sortOrder];

        // Mengecualikan ID foto tertentu saat proses pengeditan.
        if ($excludeId !== null) {
            $sql .= ' AND id <> ?';
            $params[] = $excludeId;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }

    // Mengambil satu data foto berdasarkan ID jika belum dihapus.
    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('
            SELECT *
            FROM galeri
            WHERE id = ?
              AND deleted_at IS NULL
            LIMIT 1
        ');

        $stmt->execute([$id]);

        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        // Mengembalikan data foto atau null jika data tidak ditemukan.
        return $item ?: null;
    }

    // Menyimpan data foto baru ke dalam tabel galeri.
    public function create(array $data): int
    {
        $stmt = $this->pdo->prepare('
            INSERT INTO galeri (
                album,
                title,
                judul,
                image_path,
                gambar,
                caption,
                keterangan,
                sort_order,
                is_active,
                created_at,
                updated_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
        ');

        $stmt->execute([
            $data['album'],
            $data['title'],
            $data['title'],
            $data['image_path'],
            $data['image_path'],
            $data['caption'],
            $data['caption'],
            $data['sort_order'],
            $data['is_active'],
        ]);

        // Mengembalikan ID dari data yang baru berhasil ditambahkan.
        return (int) $this->pdo->lastInsertId();
    }

    // Memperbarui data foto berdasarkan ID.
    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare('
            UPDATE galeri
            SET album = ?,
                title = ?,
                judul = ?,
                image_path = ?,
                gambar = ?,
                caption = ?,
                keterangan = ?,
                sort_order = ?,
                is_active = ?,
                updated_at = NOW()
            WHERE id = ?
              AND deleted_at IS NULL
        ');

        return $stmt->execute([
            $data['album'],
            $data['title'],
            $data['title'],
            $data['image_path'],
            $data['image_path'],
            $data['caption'],
            $data['caption'],
            $data['sort_order'],
            $data['is_active'],
            $id,
        ]);
    }

    // Menghapus foto secara soft delete tanpa menghilangkan data dari database.
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('
            UPDATE galeri
            SET deleted_at = NOW()
            WHERE id = ?
              AND deleted_at IS NULL
        ');

        $stmt->execute([$id]);

        // Mengembalikan true jika ada data yang berhasil ditandai sebagai terhapus.
        return $stmt->rowCount() > 0;
    }
}
