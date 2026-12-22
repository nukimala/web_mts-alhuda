<?php require_once __DIR__ . '/../../helpers.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= htmlspecialchars($data['title'] ?? 'Lupa Kata Sandi | MTs Al-Huda Gondang') ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/admin.css') ?>">
</head>
<body class="auth">
<div class="login-shell">
    <div class="login-card">
        <div class="card" style="min-height: 510px;">
            <div class="card-pad">
                <img class="login-logo" src="<?= base_url('assets/images/LOGO_MTS 1.png') ?>" alt="Logo MTS Al-Huda Gondang">

                <h1>Lupa Kata Sandi</h1>
                <p class="sub">Portal Resmi MTS Al-Huda Gondang</p>

                <div class="notice" style="margin-bottom:20px">
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                    <div>
                        Untuk alasan keamanan, pengaturan ulang kata sandi hanya dapat dilakukan oleh <strong>Operator Madrasah</strong>. Silakan hubungi Operator Madrasah melalui menu <strong>Pengguna &amp; Role</strong> untuk mendapatkan kata sandi baru.
                    </div>
                </div>

                <a href="<?= base_url('admin/login') ?>" class="btn btn-primary btn-block" style="text-align:center;text-decoration:none">
                    Kembali ke Halaman Masuk
                </a>
            </div>
        </div>

        <p class="tiny muted" style="text-align:center;margin-top:16px">
            <a href="<?= base_url() ?>">&larr; Kembali ke website</a>
        </p>
    </div>
</div>

<div class="foot-strip">MTS Al-Huda Gondang &middot; Panel Admin</div>
</body>
</html>
