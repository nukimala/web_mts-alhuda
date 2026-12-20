<?php

require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';

$perHalaman = 9;

$data['items'] = $data['items'] ?? [];
$data['albums'] = $data['albums'] ?? [];

// Data sudah difilter (is_active) dan diurutkan oleh Model Galeri
$items = $data['items'];

// Daftar tombol filter: album dari controller, hanya yang punya foto
$jumlah = array_count_values(array_column($items, 'album'));
$daftarAlbum = !empty($data['albums']) ? $data['albums'] : array_keys($jumlah);
$daftarAlbum = array_values(array_filter($daftarAlbum, fn($a) => !empty($jumlah[$a])));

// cegah error "Cannot redeclare" jika view ter-load dua kali
if (!function_exists('gx_h')) {
    function gx_h($s)
    {
        return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
    }
}

$cssGaleri = __DIR__ . '/../../../public/css/galeri.css';
$cssVer = file_exists($cssGaleri) ? filemtime($cssGaleri) : '1.0';
?>

<link rel="stylesheet" href="<?= base_url('css/galeri.css?v=' . $cssVer) ?>">

<main>
    <section class="page-hero gx-hero">
        <div class="container">
            <div class="section-label gx-hero-label">
                Galeri Foto &amp; Dokumentasi
            </div>
            <h1 class="gx-hero-title">
                Galeri &amp; <span>Kegiatan</span> Madrasah
            </h1>
            <p class="gx-hero-description">
                Dokumentasi berbagai kegiatan belajar, ibadah, dan pengembangan diri siswa MTs Al-Huda Gondang.
            </p>
        </div>
    </section>

    <section class="page-section gx-section">
        <div class="container">

            <div class="gx-filter" role="group" aria-label="Filter album galeri">
                <!-- jumlah foto diisi dari server untuk SEMUA chip -->
                <button type="button" class="gx-chip active" data-filter="semua">Semua <span class="gx-n"><?= count(
                    $items,
                ) ?></span></button>
                <?php foreach ($daftarAlbum as $alb): ?>
                    <button type="button" class="gx-chip" data-filter="<?= gx_h($alb) ?>"><?= gx_h(
                        $alb,
                    ) ?> <span class="gx-n"><?= (int) $jumlah[$alb] ?></span></button>
                <?php endforeach; ?>
            </div>

            <div class="gx-grid" id="gxGrid" data-per="<?= (int) $perHalaman ?>">
                <?php foreach ($items as $it):
                    $src = base_url($it['image_path']);
                    ?>
                    <button type="button" class="gx-card" data-album="<?= gx_h($it['album']) ?>"
                            data-src="<?= gx_h($src) ?>"
                            data-judul="<?= gx_h($it['title']) ?>"
                            data-caption="<?= gx_h($it['caption'] ?? '') ?>"
                            aria-label="Perbesar foto: <?= gx_h($it['title']) ?>">
                        <img src="<?= gx_h($src) ?>" alt="<?= gx_h($it['title']) ?>" loading="lazy">
                        <span class="gx-badge"><?= gx_h($it['album']) ?></span>
                        <span class="gx-info">
                            <span class="gx-title"><?= gx_h($it['title']) ?></span>
                            <?php if (!empty($it['caption'])): ?>
                                <span class="gx-cap"><?= gx_h($it['caption']) ?></span>
                            <?php endif; ?>
                        </span>
                    </button>
                <?php endforeach; ?>
            </div>

            <p class="gx-empty" id="gxEmpty">Belum ada foto pada album ini.</p>

            <div class="gx-foot">
                <span id="gxInfo"></span>
                <nav class="gx-pg" id="gxPg" aria-label="Halaman galeri"></nav>
            </div>
        </div>
    </section>
</main>

<dialog class="gx-dialog" id="gxDialog">
    <img id="gxImg" alt="">
    <div class="gx-meta">
        <div>
            <span class="gx-tag" id="gxTag"></span>
            <h3 id="gxTitle"></h3>
            <p id="gxCap"></p>
        </div>
        <button type="button" class="gx-close" id="gxClose">Tutup</button>
    </div>
</dialog>

<script src="<?= base_url('js/galeri_public.js') ?>"></script>

<?php require_once __DIR__ . '/../layouts/footer.php';
