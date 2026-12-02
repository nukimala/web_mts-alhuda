<?php

require_once __DIR__ . '/../Models/Berita.php';

class BeritaController
{
    private Berita $berita;

    public function __construct()
    {
        $this->berita = new Berita();
    }

    public function index(): void
    {
        $perPage = 6;
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $q = trim($_GET['q'] ?? '');

        $result = $this->berita->paginate($q, $page, $perPage);

        $data = [
            'title' => 'Berita, Prestasi & Pengumuman | MTs Al-Huda Gondang',
            'posts' => $result['posts'],
            'page' => $page,
            'total_pages' => max(1, (int) ceil($result['total'] / $perPage)),
            'total' => $result['total'],
            'q' => $q,
        ];

        require_once __DIR__ . '/../Views/berita/index.php';
    }

    public function detail(string $slug = ''): void
    {
        $post = $this->berita->findPublishedBySlug($slug);

        if (!$post) {
            http_response_code(404);
            require_once __DIR__ . '/../Views/errors/404.php';
            return;
        }

        $this->berita->incrementViews((int) $post['id']);

        $data = [
            'title' => $post['title'] . ' | MTs Al-Huda Gondang',
            'post' => $post,
            'other_posts' => $this->berita->latestExcept((int) $post['id'], 3),
        ];

        require_once __DIR__ . '/../Views/berita/detail.php';
    }
}