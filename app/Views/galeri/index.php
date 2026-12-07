<?php

require_once __DIR__ . '/../layouts/header.php';
require_once __DIR__ . '/../layouts/navbar.php';

$perHalaman = 9;

$data['items'] = $data['items'] ?? [];
$data['albums'] = $data['albums'] ?? [];

// Data sudah difilter (is_active) dan diurutkan oleh Model Galeri
$items = $data['items'];

// Foto tanpa album ditampilkan sebagai "Umum" (sama seperti di admin)
foreach ($items as &$it) {
    if (empty($it['album'])) {
        $it['album'] = 'Umum';
    }
}
unset($it);

// Daftar tombol filter: album dari controller, hanya yang punya foto
$jumlah = array_count_values(array_column($items, 'album'));
$daftarAlbum = !empty($data['albums']) ? $data['albums'] : array_keys($jumlah);
if (isset($jumlah['Umum']) && !in_array('Umum', $daftarAlbum, true)) {
    $daftarAlbum[] = 'Umum';
}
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
                Momen &amp; <span>Kegiatan</span> Madrasah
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

            <div class="gx-grid" id="gxGrid">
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

<script>
(function () {
    const PER = <?= (int) $perHalaman ?>;
    const cards = [...document.querySelectorAll('.gx-card')];
    const chips = [...document.querySelectorAll('.gx-chip')];
    const info  = document.getElementById('gxInfo');
    const pg    = document.getElementById('gxPg');
    const empty = document.getElementById('gxEmpty');
    const grid  = document.getElementById('gxGrid');
    let album = 'semua', page = 1;

    function pageList(cur, total) {
        if (total <= 7) return [...Array(total)].map((_, i) => i + 1);
        const s = new Set([1, total, cur - 1, cur, cur + 1].filter(n => n >= 1 && n <= total));
        const arr = [...s].sort((a, b) => a - b), out = [];
        arr.forEach((n, i) => { if (i && n - arr[i - 1] > 1) out.push('…'); out.push(n); });
        return out;
    }

    function render(scroll) {
        const list  = cards.filter(c => album === 'semua' || c.dataset.album === album);
        const total = list.length;
        const pages = Math.max(1, Math.ceil(total / PER));
        page = Math.min(page, pages);
        const start = (page - 1) * PER, end = Math.min(start + PER, total);

        cards.forEach(c => c.classList.add('is-hidden'));
        list.slice(start, end).forEach(c => c.classList.remove('is-hidden'));

        // jumlah sudah dari server, JS cukup mengatur chip aktif
        chips.forEach(ch => ch.classList.toggle('active', ch.dataset.filter === album));

        empty.style.display = total ? 'none' : 'block';
        info.textContent = total ? 'Menampilkan ' + (start + 1) + '–' + end + ' dari ' + total + ' dokumentasi' : '';

        pg.innerHTML = '';
        pg.style.display = total ? 'flex' : 'none';
        const mk = (txt, p, opts = {}) => {
            const b = document.createElement('button');
            b.type = 'button'; b.textContent = txt;
            if (opts.disabled) b.disabled = true;
            if (opts.active) { b.classList.add('active'); b.setAttribute('aria-current', 'page'); }
            b.addEventListener('click', () => { page = p; render(true); });
            pg.appendChild(b);
        };
        mk('‹ Sebelumnya', page - 1, { disabled: page === 1 });
        pageList(page, pages).forEach(n => {
            if (n === '…') { const s = document.createElement('span'); s.className = 'gx-dots'; s.textContent = '…'; pg.appendChild(s); }
            else mk(n, n, { active: n === page });
        });
        mk('Selanjutnya ›', page + 1, { disabled: page === pages });

        if (scroll) grid.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    chips.forEach(ch => ch.addEventListener('click', () => { album = ch.dataset.filter; page = 1; render(false); }));
    render(false);

    // Lightbox
    const dlg = document.getElementById('gxDialog');
    cards.forEach(c => c.addEventListener('click', () => {
        const img = document.getElementById('gxImg');
        img.src = c.dataset.src; img.alt = c.dataset.judul;
        document.getElementById('gxTag').textContent   = c.dataset.album; 
        document.getElementById('gxTitle').textContent = c.dataset.judul;
        document.getElementById('gxCap').textContent   = c.dataset.caption;
        dlg.showModal();
    }));
    document.getElementById('gxClose').addEventListener('click', () => dlg.close());
    dlg.addEventListener('click', e => { if (e.target === dlg) dlg.close(); });
})();
</script>

<?php require_once __DIR__ . '/../layouts/footer.php';
