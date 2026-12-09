<?php

/**
 * Controller ADMIN untuk CRUD fasilitas.
 * Menangani: daftar, tambah, simpan, edit, update, hapus (soft delete).
 * Semua route admin/fasilitas/* diarahkan ke controller ini lewat public/index.php.
 */
class AdminFasilitasController
{
    /**
     * Guard: proteksi halaman admin.
     * - Wajib login; kalau belum login diarahkan ke halaman login.
     * - Jika akun harus ganti password, diarahkan ke halaman ganti sandi.
     */
    private function guard(): array
    {
        Auth::start();
        if (!Auth::check()) {
            header('Location: ' . base_url('admin/login'));
            exit;
        }

        $user = Auth::user();
        if ($user !== null && (int) ($user['must_change_password'] ?? 0) === 1) {
            header('Location: ' . base_url('admin/ganti-sandi'));
            exit;
        }

        return $user;
    }

    /**
     * Membuat slug unik dari nama fasilitas.
     * Dipakai saat create/update karena kolom slug wajib unik (UNIQUE di database).
     * Jika slug sudah dipakai, otomatis ditambah sufiks -2, -3, dst.
     */
    private function slugFor(string $name, ?int $ignoreId = null): string
    {
        $base = strtolower(trim((string) preg_replace('/[^A-Za-z0-9-]+/', '-', $name), '-'));
        if ($base === '') {
            $base = 'fasilitas';
        }

        $pdo = Database::connection();
        $slug = $base;
        $i = 2;

        while (true) {
            $sql = 'SELECT COUNT(*) FROM fasilitas WHERE slug = ?';
            $params = [$slug];
            if ($ignoreId !== null) {
                $sql .= ' AND id != ?';
                $params[] = $ignoreId;
            }

            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            if ((int) $stmt->fetchColumn() === 0) {
                return $slug;
            }

            $slug = $base . '-' . $i;
            $i++;
        }
    }

    /**
     * Validasi dan simpan upload foto fasilitas.
     * Keamanan: cek error upload, batas 5MB, cek MIME/isi file asli (bukan cuma ekstensi),
     * hanya izinkan JPG/PNG/WebP, nama file diacak, simpan ke public/uploads/fasilitas/.
     *
     * @return array{path: string, error: string|null}
     */
    private function handleImageUpload(string $field, string $fallback): array
    {
        $fallback = trim($fallback);

        if (!isset($_FILES[$field]) || !is_array($_FILES[$field])) {
            return ['path' => $fallback, 'error' => null];
        }

        $file = $_FILES[$field];
        $errorCode = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        $name = trim((string) ($file['name'] ?? ''));

        // Tidak ada berkas yang dipilih: path manual / path lama yang dipakai.
        if ($errorCode === UPLOAD_ERR_NO_FILE && $name === '') {
            return ['path' => $fallback, 'error' => null];
        }

        if ($errorCode !== UPLOAD_ERR_OK) {
            $messages = [
                UPLOAD_ERR_INI_SIZE   => 'Ukuran foto melebihi batas unggahan server.',
                UPLOAD_ERR_FORM_SIZE  => 'Ukuran foto melebihi batas formulir.',
                UPLOAD_ERR_PARTIAL    => 'Foto hanya terunggah sebagian. Silakan coba lagi.',
                UPLOAD_ERR_NO_FILE    => 'Foto belum dipilih.',
                UPLOAD_ERR_NO_TMP_DIR => 'Folder sementara unggahan tidak tersedia.',
                UPLOAD_ERR_CANT_WRITE => 'Foto gagal ditulis ke server.',
                UPLOAD_ERR_EXTENSION  => 'Ekstensi PHP menghentikan proses unggahan.',
            ];

            return [
                'path' => $fallback,
                'error' => $messages[$errorCode] ?? 'Foto gagal diunggah. Silakan coba lagi.',
            ];
        }

        $tmpName = (string) ($file['tmp_name'] ?? '');
        $size = (int) ($file['size'] ?? 0);
        $allowed = [
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png'  => 'image/png',
            'webp' => 'image/webp',
        ];

        if ($size <= 0 || $size > 5 * 1024 * 1024) {
            return ['path' => $fallback, 'error' => 'Ukuran foto maksimal 5 MB.'];
        }

        if ($tmpName === '' || !is_uploaded_file($tmpName)) {
            return ['path' => $fallback, 'error' => 'Berkas unggahan tidak valid.'];
        }

        // Cek isi berkas, bukan hanya ekstensi dari nama file.
        $imageInfo = @getimagesize($tmpName);
        $mime = is_array($imageInfo) ? (string) ($imageInfo['mime'] ?? '') : '';
        if ($mime === '' && function_exists('finfo_open')) {
            $finfo = @finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo !== false) {
                $mime = (string) finfo_file($finfo, $tmpName);
                finfo_close($finfo);
            }
        }

        $expectedExt = array_search($mime, $allowed, true);
        if ($expectedExt === false) {
            return ['path' => $fallback, 'error' => 'Format foto tidak didukung. Gunakan JPG, PNG, atau WebP.'];
        }

        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if ($ext !== $expectedExt && !($expectedExt === 'jpeg' && $ext === 'jpg')) {
            return ['path' => $fallback, 'error' => 'Ekstensi berkas tidak sesuai dengan isi foto.'];
        }

        if ($ext === 'jpeg') {
            $ext = 'jpg';
        }

        $targetDir = __DIR__ . '/../../public/uploads/fasilitas';
        if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
            return ['path' => $fallback, 'error' => 'Folder unggahan fasilitas tidak dapat disiapkan.'];
        }

        $filename = 'fasilitas_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (!move_uploaded_file($tmpName, $targetDir . '/' . $filename)) {
            return ['path' => $fallback, 'error' => 'Foto gagal disimpan. Silakan coba lagi.'];
        }

        return ['path' => 'uploads/fasilitas/' . $filename, 'error' => null];
    }

    // READ (admin): tampilkan daftar fasilitas + pencarian + statistik ringkas.
    public function index(): void
    {
        $user = $this->guard();
        $pdo = Database::connection();

        // Ambil keyword pencarian (?q=...) lalu filter nama/deskripsi dengan LIKE (prepared statement).
        $q = trim((string) ($_GET['q'] ?? ''));
        $where = ['deleted_at IS NULL']; // data yang sudah soft-delete tidak ditampilkan
        $params = [];

        if ($q !== '') {
            $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q) . '%';
            $where[] = '(name LIKE ? OR description LIKE ?)';
            $params[] = $like;
            $params[] = $like;
        }

        $whereSql = implode(' AND ', $where);

        $stmt = $pdo->prepare("SELECT * FROM fasilitas WHERE {$whereSql} ORDER BY sort_order ASC, name ASC");
        $stmt->execute($params);
        $facilities = $stmt->fetchAll();

        // Hitung fasilitas yang perlu perbaikan untuk kartu statistik admin.
        $needRepairFac = 0;
        foreach ($facilities as $fac) {
            $condition = $fac['condition'] ?? $fac['kondisi'] ?? 'baik';
            if ($condition === 'rusak_ringan' || $condition === 'rusak_berat') {
                $needRepairFac++;
            }
        }

        // Kirim data ke view admin (termasuk flash message sukses/error).
        $data = [
            'title' => 'Kelola Fasilitas | Panel Admin MTs Al-Huda',
            'user' => $user,
            'role' => Auth::displayRole(),
            'active_menu' => 'fasilitas',
            'facilities' => $facilities,
            'fasilitas' => $facilities,
            'need_repair' => $needRepairFac,
            'q' => $q,
            'flash' => $_SESSION['_flash_success'] ?? null,
            'error' => $_SESSION['_flash_error'] ?? null,
        ];

        unset($_SESSION['_flash_success'], $_SESSION['_flash_error']);

        require_once __DIR__ . '/../Views/admin/fasilitas/index.php';
    }

    // FORM CREATE: tampilkan form tambah fasilitas (ambil old input jika validasi gagal).
    public function create(): void
    {
        $user = $this->guard();

        $data = [
            'title' => 'Tambah Fasilitas Baru | Panel Admin MTs Al-Huda',
            'user' => $user,
            'role' => Auth::displayRole(),
            'active_menu' => 'fasilitas',
            'error' => $_SESSION['_flash_error'] ?? null,
            'old' => $_SESSION['_flash_old'] ?? [],
        ];

        unset($_SESSION['_flash_error'], $_SESSION['_flash_old']);

        require_once __DIR__ . '/../Views/admin/fasilitas/create.php';
    }

    // CREATE (aksi simpan): validasi CSRF + input, upload foto, insert DB, catat log.
    public function store(): void
    {
        $this->guard();

        // Cek CSRF dulu agar form hanya diproses dari sumber yang sah.
        if (!Csrf::verify($_POST['_csrf'] ?? null)) {
            $_SESSION['_flash_error'] = 'Token CSRF tidak valid.';
            header('Location: ' . base_url('admin/fasilitas/create'));
            return;
        }

        // Ambil input form.
        $name = trim((string) ($_POST['name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $icon = trim((string) ($_POST['icon'] ?? ''));
        $sortOrder = (int) ($_POST['sort_order'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $imagePath = trim((string) ($_POST['image_path'] ?? ''));
        $condition = trim((string) ($_POST['condition'] ?? 'baik'));
        if (!array_key_exists($condition, fasilitas_conditions())) {
            $condition = 'baik';
        }

        // Validasi wajib.
        if ($name === '') {
            $_SESSION['_flash_error'] = 'Nama fasilitas wajib diisi.';
            header('Location: ' . base_url('admin/fasilitas/create'));
            return;
        }

        // Validasi + simpan file foto (jika ada).
        $upload = $this->handleImageUpload('image_file', $imagePath);
        if ($upload['error'] !== null) {
            $_SESSION['_flash_error'] = $upload['error'];
            $_SESSION['_flash_old'] = $_POST;
            header('Location: ' . base_url('admin/fasilitas/create'));
            return;
        }
        $imagePath = $upload['path'];

        $pdo = Database::connection();

        // `icon` di form dipetakan ke kolom `category` (kompatibilitas skema).
        $category = $icon !== '' ? $icon : 'Sarana Pembelajaran';
        $slug = $this->slugFor($name);

        // Simpan ke DB (prepared statement). Kolom ganda diisi agar kompatibel dengan skema produksi.
        $stmt = $pdo->prepare("INSERT INTO fasilitas (name, nama_fasilitas, slug, category, description, deskripsi, image_path, gambar, `condition`, kondisi, quantity, jumlah, sort_order, is_active, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, 1, ?, ?, NOW(), NOW())");
        $stmt->execute([
            $name,
            $name,
            $slug,
            $category,
            $description !== '' ? $description : null,
            $description !== '' ? $description : null,
            $imagePath !== '' ? $imagePath : null,
            $imagePath !== '' ? $imagePath : null,
            $condition,
            $condition,
            $sortOrder,
            $isActive,
        ]);

        // Catat aktivitas admin untuk audit.
        Auth::log('fasilitas.create', 'fasilitas', (int) $pdo->lastInsertId(), "Menambah fasilitas: {$name}");

        $_SESSION['_flash_success'] = 'Fasilitas berhasil ditambahkan.';
        header('Location: ' . base_url('admin/fasilitas'));
    }

    // FORM EDIT: ambil data fasilitas by ID, lalu tampilkan form edit (404 jika tidak ada).
    public function edit(int $id): void
    {
        $user = $this->guard();
        $pdo = Database::connection();

        $stmt = $pdo->prepare("SELECT * FROM fasilitas WHERE id = ? AND deleted_at IS NULL");
        $stmt->execute([$id]);
        $facility = $stmt->fetch();

        if (!$facility) {
            http_response_code(404);
            (new ErrorController())->notFound();
            return;
        }

        $data = [
            'title' => 'Edit Fasilitas | Panel Admin MTs Al-Huda',
            'user' => $user,
            'role' => Auth::displayRole(),
            'active_menu' => 'fasilitas',
            'facility' => $facility,
            'error' => $_SESSION['_flash_error'] ?? null,
            'old' => $_SESSION['_flash_old'] ?? [],
        ];

        unset($_SESSION['_flash_error'], $_SESSION['_flash_old']);

        require_once __DIR__ . '/../Views/admin/fasilitas/edit.php';
    }

    // UPDATE (aksi simpan perubahan): cek CSRF + data ada, validasi, upload foto (opsional), update DB, catat log.
    public function update(int $id): void
    {
        $this->guard();

        // Cek CSRF.
        if (!Csrf::verify($_POST['_csrf'] ?? null)) {
            $_SESSION['_flash_error'] = 'Token CSRF tidak valid.';
            header('Location: ' . base_url("admin/fasilitas/edit/{$id}"));
            return;
        }

        // Pastikan data yang mau diupdate memang ada.
        $pdo = Database::connection();
        $stmt = $pdo->prepare("SELECT * FROM fasilitas WHERE id = ? AND deleted_at IS NULL");
        $stmt->execute([$id]);
        $facility = $stmt->fetch();

        if (!$facility) {
            http_response_code(404);
            (new ErrorController())->notFound();
            return;
        }

        // Ambil input form (fallback ke data lama untuk image/condition).
        $name = trim((string) ($_POST['name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $icon = trim((string) ($_POST['icon'] ?? ''));
        $sortOrder = (int) ($_POST['sort_order'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $imagePath = trim((string) ($_POST['image_path'] ?? ($facility['image_path'] ?? '')));
        $condition = trim((string) ($_POST['condition'] ?? ($facility['condition'] ?? $facility['kondisi'] ?? 'baik')));
        if (!array_key_exists($condition, fasilitas_conditions())) {
            $condition = 'baik';
        }

        if ($name === '') {
            $_SESSION['_flash_error'] = 'Nama fasilitas wajib diisi.';
            header('Location: ' . base_url("admin/fasilitas/edit/{$id}"));
            return;
        }

        // Jika upload foto baru, pakai foto baru; kalau tidak pakai path lama.
        $upload = $this->handleImageUpload('image_file', $imagePath);
        if ($upload['error'] !== null) {
            $_SESSION['_flash_error'] = $upload['error'];
            $_SESSION['_flash_old'] = $_POST;
            header('Location: ' . base_url("admin/fasilitas/edit/{$id}"));
            return;
        }
        $imagePath = $upload['path'];

        $category = $icon !== '' ? $icon : 'Sarana Pembelajaran';
        $slug = $this->slugFor($name, $id); // ignore ID sendiri saat cek slug unik

        // Update DB (prepared statement), kolom ganda tetap diisi untuk kompatibilitas skema.
        $updateStmt = $pdo->prepare("UPDATE fasilitas SET name = ?, nama_fasilitas = ?, slug = ?, category = ?, description = ?, deskripsi = ?, image_path = ?, gambar = ?, `condition` = ?, kondisi = ?, sort_order = ?, is_active = ?, updated_at = NOW() WHERE id = ?");
        $updateStmt->execute([
            $name,
            $name,
            $slug,
            $category,
            $description !== '' ? $description : null,
            $description !== '' ? $description : null,
            $imagePath !== '' ? $imagePath : null,
            $imagePath !== '' ? $imagePath : null,
            $condition,
            $condition,
            $sortOrder,
            $isActive,
            $id,
        ]);

        Auth::log('fasilitas.update', 'fasilitas', $id, "Memperbarui fasilitas: {$name}");

        $_SESSION['_flash_success'] = 'Perubahan fasilitas berhasil disimpan.';
        header('Location: ' . base_url('admin/fasilitas'));
    }

    // DELETE: soft delete (set deleted_at), bukan hapus fisik row. Wajib cek CSRF.
    public function delete(int $id): void
    {
        $this->guard();

        if (!Csrf::verify($_POST['_csrf'] ?? null)) {
            $_SESSION['_flash_error'] = 'Token CSRF tidak valid.';
            header('Location: ' . base_url('admin/fasilitas'));
            return;
        }

        $pdo = Database::connection();
        $stmt = $pdo->prepare("UPDATE fasilitas SET deleted_at = NOW() WHERE id = ? AND deleted_at IS NULL");
        $stmt->execute([$id]);

        // Catat log aktivitas hapus.
        Auth::log('fasilitas.delete', 'fasilitas', $id, "Menghapus fasilitas ID {$id}");

        $_SESSION['_flash_success'] = 'Fasilitas berhasil dihapus.';
        header('Location: ' . base_url('admin/fasilitas'));
    }
}
