<?php require_once __DIR__ . '/../../helpers.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= htmlspecialchars($data['title'] ?? 'Panel Admin | MTs Al-Huda Gondang') ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('css/admin.css') ?>">
</head>
<body class="auth">
<div class="login-shell">
    <div class="login-card">
        <div class="card">
            <div class="card-pad">
                <img class="login-logo" src="<?= base_url('assets/images/LOGO_MTS 1.png') ?>" alt="Logo MTS Al-Huda Gondang">

                <h1>Masuk Panel Admin</h1>
                <p class="sub">Portal Resmi MTS Al-Huda Gondang</p>

                <?php if (!empty($data['error'])): ?>
                    <div class="notice warn" style="margin-bottom:16px">
                        <svg viewBox="0 0 24 24"><path d="M10.3 3.9 2 18a2 2 0 0 0 1.7 3h16.6A2 2 0 0 0 22 18L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4M12 17h.01"/></svg>
                        <div><?= htmlspecialchars((string) $data['error'], ENT_QUOTES, 'UTF-8') ?></div>
                    </div>
                <?php endif; ?>

                <form method="post" action="<?= base_url('admin/login') ?>" autocomplete="off">
                    <?= Csrf::field() ?>

                    <div class="field<?= !empty($data['error']) ? ' invalid' : '' ?>">
                        <label for="identifier">Nama Pengguna atau Email <span class="req">*</span></label>
                        <input
                            id="identifier"
                            name="identifier"
                            type="text"
                            value="<?= htmlspecialchars((string) ($data['old'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                            autocomplete="username"
                            autofocus
                            required>
                    </div>

                    <div class="field">
                        <label for="password">Kata Sandi <span class="req">*</span></label>
                        <div class="pw-wrap">
                            <input id="password" name="password" type="password" autocomplete="current-password" required>
                            <button type="button" class="toggle" data-toggle="password">Lihat</button>
                        </div>
                    </div>

                    <div class="remember">
                        <label><input type="checkbox" name="remember" value="1"> Ingat saya</label>
                        <a href="<?= base_url('admin/lupa-sandi') ?>" onclick="document.getElementById('forgotModal').style.display='grid'; return false;">Lupa kata sandi?</a>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Masuk</button>
                </form>

                <p class="tiny muted" style="text-align:center;margin-top:16px">
                    Akun dibuat oleh Operator Madrasah. Tidak ada pendaftaran mandiri.
                </p>
            </div>
        </div>

        <p class="tiny muted" style="text-align:center;margin-top:16px">
            <a href="<?= base_url() ?>">&larr; Kembali ke website</a>
        </p>
    </div>
</div>

<div class="foot-strip">MTS Al-Huda Gondang &middot; Panel Admin</div>

<!-- Modal Lupa Kata Sandi -->
<div id="forgotModal" onclick="if(event.target===this)this.style.display='none'" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,.45); z-index:9999; place-items:center; padding:16px; backdrop-filter:blur(2px);">
    <div style="background:#fff; border-radius:14px; border:1px solid #E2E8F0; max-width:400px; width:100%; padding:24px; box-shadow:0 20px 40px rgba(15,23,42,.18);">
        <div style="display:flex; align-items:center; gap:12px; margin-bottom:14px;">
            <div style="width:38px; height:38px; border-radius:10px; background:#F0FDF4; color:#15803D; display:grid; place-items:center; flex-shrink:0;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
            </div>
            <div>
                <h3 style="margin:0; font-size:16px; font-weight:800; color:#0F172A;">Lupa Kata Sandi</h3>
                <p style="margin:0; font-size:12px; color:#64748B;">Portal Resmi MTs Al-Huda Gondang</p>
            </div>
        </div>
        <p style="margin:0 0 20px; font-size:13.5px; color:#475569; line-height:1.6;">
            Untuk alasan keamanan, pengaturan ulang kata sandi hanya dapat dilakukan oleh <strong>Operator Madrasah</strong>. Silakan hubungi Operator Madrasah melalui menu <strong>Pengguna &amp; Role</strong> untuk mendapatkan kata sandi baru.
        </p>
        <button type="button" onclick="document.getElementById('forgotModal').style.display='none'" class="btn btn-primary btn-block">
            Mengerti
        </button>
    </div>
</div>

<script>
    document.querySelectorAll('[data-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.dataset.toggle);
            if (!input) return;
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.textContent = show ? 'Sembunyi' : 'Lihat';
        });
    });
</script>
</body>
</html>
