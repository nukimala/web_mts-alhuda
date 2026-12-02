<?php

require_once __DIR__ . '/../Support/Database.php';

class Berita
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::connection();
    }

    /**
     * Ambil daftar berita published (dengan pencarian & paginasi).
     *
     * @return array{posts: array, total: int}
     */
    public function paginate(string $search = '', int $page = 1, int $perPage = 6): array
    {
        $page = max(1, $page);
        $perPage = max(1, $perPage);
        $offset = ($page - 1) * $perPage;

        $where = ["p.status = 'published'", "p.deleted_at IS NULL"];
        $params = [];

        if ($search !== '') {
            $where[] = "(p.title LIKE ? OR p.excerpt LIKE ? OR p.content LIKE ?)";
            $like = "%{$search}%";
            array_push($params, $like, $like, $like);
        }

        $whereSql = implode(' AND ', $where);

        $countStmt = $this->pdo->prepare("SELECT COUNT(*) FROM berita p WHERE {$whereSql}");
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $stmt = $this->pdo->prepare(
            "SELECT p.*, u.name AS author_name
             FROM berita p
             LEFT JOIN pengguna u ON u.id = p.author_id
             WHERE {$whereSql}
             ORDER BY p.is_featured DESC, p.published_at DESC
             LIMIT {$perPage} OFFSET {$offset}"
        );
        $stmt->execute($params);

        return [
            'posts' => $stmt->fetchAll(),
            'total' => $total,
        ];
    }

    //Cari satu berita published berdasarkan slug.
    public function findPublishedBySlug(string $slug): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT p.*, u.name AS author_name
             FROM berita p
             LEFT JOIN pengguna u ON u.id = p.author_id
             WHERE p.slug = ? AND p.status = 'published' AND p.deleted_at IS NULL
             LIMIT 1"
        );
        $stmt->execute([$slug]);
        $post = $stmt->fetch();

        return $post ?: null;
    }

    
     // Tambah penghitung tampilan

    public function incrementViews(int $id): void
    {
        try {
            $this->pdo
                ->prepare("UPDATE berita SET views_count = views_count + 1 WHERE id = ?")
                ->execute([$id]);
        } catch (Throwable $e) {
            // Diabaikan.
        }
    }

    
    //Berita terbaru selain berita dengan ID tertentu.

    public function latestExcept(int $excludeId, int $limit = 3): array
    {
        $limit = max(1, $limit);

        $stmt = $this->pdo->prepare(
            "SELECT * FROM berita
             WHERE id != ? AND status = 'published' AND deleted_at IS NULL
             ORDER BY published_at DESC
             LIMIT {$limit}"
        );
        $stmt->execute([$excludeId]);

        return $stmt->fetchAll();
    }
}