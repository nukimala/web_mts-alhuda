<?php

require_once __DIR__ . '/../Models/Galeri.php';

class AdminGaleriController
{
    // Batas maksimal ukuran foto yang dapat diunggah, yaitu 2 MB.
    private const MAX_UPLOAD_BYTES = 2 * 1024 * 1024;

    // Memeriksa status login dan hak akses pengguna sebelum mengakses halaman admin.
    private function guard(): array
    {
        Auth::start();

        if (!Auth::check()) {
            header('Location: ' . base_url('admin/login'));
            exit();
        }

        $user = Auth::user();

        // Mengarahkan pengguna untuk mengganti kata sandi jika masih diwajibkan.
        if ($user !== null && (int) ($user['must_change_password'] ?? 0) === 1) {
            header('Location: ' . base_url('admin/ganti-sandi'));
            exit();
        }

        return $user;
    }

    // Memvalidasi nomor urut agar berupa bilangan bulat positif.
    private function validateSortOrder($value): ?int
    {
        $sortOrder = filter_var($value, FILTER_VALIDATE_INT);

        if ($sortOrder === false || $sortOrder < 1) {
            return null;
        }

        return $sortOrder;
    }

    // Menangani proses unggah foto dan memvalidasi ukuran serta format berkas.
    private function uploadImage(array $file): array
    {
        $err = $file['error'] ?? UPLOAD_ERR_NO_FILE;

        // Mengembalikan nilai kosong jika pengguna tidak mengunggah foto baru.
        if ($err === UPLOAD_ERR_NO_FILE) {
            return [null, null];
        }

        if ($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE) {
            return [null, 'Ukuran foto terlalu besar (maksimal 2 MB).'];
        }

        if ($err !== UPLOAD_ERR_OK) {
            return [null, 'Upload foto gagal, silakan coba lagi.'];
        }

        // Memastikan ukuran foto tidak melebihi batas yang ditentukan.
        if (($file['size'] ?? 0) > self::MAX_UPLOAD_BYTES) {
            return [null, 'Ukuran foto maksimal 2 MB.'];
        }

        // Memeriksa MIME asli untuk memastikan format foto sesuai ketentuan.
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($allowed[$mime])) {
            return [null, 'Format foto harus JPG, PNG, atau WebP.'];
        }

        // Menentukan lokasi penyimpanan foto di dalam folder publik.
        $dir = __DIR__ . '/../../public/uploads/galeri';

        // Membuat folder penyimpanan jika belum tersedia.
        if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
            return [null, 'Folder upload tidak dapat dibuat.'];
        }

        // Membuat nama berkas unik untuk menghindari nama foto yang sama.
        $name = 'galeri_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];

        // Memindahkan foto dari folder sementara ke folder penyimpanan.
        if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) {
            return [null, 'Gagal menyimpan foto.'];
        }

        return ['uploads/galeri/' . $name, null];
    }

    // Menampilkan daftar foto galeri pada halaman admin.
    public function index(): void
    {
        $user = $this->guard();
        $galeriModel = new Galeri();

        // Mengambil parameter pencarian dan filter album dari URL.
        $album = trim((string) ($_GET['album'] ?? ''));
        $q = trim((string) ($_GET['q'] ?? ''));

        // Mengambil data foto dan album melalui Model.
        $data = [
            'title' => 'Galeri Foto & Dokumentasi | Panel Admin MTs Al-Huda',
            'user' => $user,
            'role' => Auth::displayRole(),
            'active_menu' => 'galeri',
            'items' => $galeriModel->getAllItems($album, $q),
            'albums' => $galeriModel->getAllAlbums(),
            'album' => $album,
            'q' => $q,
            'flash' => $_SESSION['_flash_success'] ?? null,
            'error' => $_SESSION['_flash_error'] ?? null,
        ];

        // Menghapus pesan sementara setelah dikirim ke View.
        unset($_SESSION['_flash_success'], $_SESSION['_flash_error']);

        require_once __DIR__ . '/../Views/admin/galeri/index.php';
    }

    // Menampilkan formulir untuk menambahkan foto galeri.
    public function create(): void
    {
        $user = $this->guard();
        $galeriModel = new Galeri();

        // Menyiapkan data album, nomor urut berikutnya, dan input sebelumnya.
        $data = [
            'title' => 'Tambah Foto Galeri | Panel Admin MTs Al-Huda',
            'user' => $user,
            'role' => Auth::displayRole(),
            'active_menu' => 'galeri',
            'albums' => $galeriModel->getAllAlbums(),
            'next_sort' => $galeriModel->getNextSortOrder(),
            'error' => $_SESSION['_flash_error'] ?? null,
            'old' => $_SESSION['_flash_old'] ?? [],
        ];

        // Menghapus data sementara setelah dikirim ke View.
        unset($_SESSION['_flash_error'], $_SESSION['_flash_old']);

        require_once __DIR__ . '/../Views/admin/galeri/create.php';
    }

    // Memproses penyimpanan foto baru ke dalam galeri.
    public function store(): void
    {
        $this->guard();

        $galeriModel = new Galeri();

        // Memastikan token CSRF valid sebelum memproses data.
        if (!Csrf::verify($_POST['_csrf'] ?? null)) {
            $_SESSION['_flash_error'] = 'Token CSRF tidak valid.';
            header('Location: ' . base_url('admin/galeri/create'));
            return;
        }

        // Menyimpan input sementara agar tidak hilang ketika validasi gagal.
        $_SESSION['_flash_old'] = $_POST;
        $_SESSION['_flash_old']['is_active'] = isset($_POST['is_active']) ? '1' : '0';

        // Mengambil dan membersihkan data yang dikirim melalui formulir.
        $title = trim((string) ($_POST['title'] ?? ''));
        $album = trim((string) ($_POST['album'] ?? ''));
        $newAlbum = trim((string) ($_POST['new_album'] ?? ''));
        $caption = trim((string) ($_POST['caption'] ?? ''));
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $imagePath = trim((string) ($_POST['image_path'] ?? ''));

        // Menggunakan nama album baru jika pengguna mengisinya.
        if ($newAlbum !== '') {
            $album = $newAlbum;
        }

        // Memastikan album kegiatan telah dipilih atau diisi.
        if ($album === '') {
            $_SESSION['_flash_error'] = 'Silakan pilih atau masukkan Album Kegiatan terlebih dahulu!';
            header('Location: ' . base_url('admin/galeri/create'));
            return;
        }

        // Memastikan judul foto tidak kosong.
        if ($title === '') {
            $_SESSION['_flash_error'] = 'Judul foto wajib diisi.';
            header('Location: ' . base_url('admin/galeri/create'));
            return;
        }

        // Memvalidasi nomor urut yang dimasukkan pengguna.
        $sortOrder = $this->validateSortOrder($_POST['sort_order'] ?? '');

        if ($sortOrder === null) {
            $_SESSION['_flash_error'] = 'Nomor urut harus berupa bilangan bulat dan lebih dari 0.';
            header('Location: ' . base_url('admin/galeri/create'));
            return;
        }

        // Memastikan nomor urut belum digunakan oleh foto lain.
        if ($galeriModel->isSortOrderTaken($sortOrder)) {
            $_SESSION['_flash_error'] = 'Nomor urut sudah digunakan oleh foto lain. Silakan gunakan nomor urut berbeda.';
            header('Location: ' . base_url('admin/galeri/create'));
            return;
        }

        // Memproses unggahan foto jika pengguna memilih berkas.
        [$uploaded, $uploadErr] = $this->uploadImage($_FILES['image_file'] ?? []);

        if ($uploadErr) {
            $_SESSION['_flash_error'] = $uploadErr;
            header('Location: ' . base_url('admin/galeri/create'));
            return;
        }

        // Menggunakan lokasi foto hasil unggahan jika tersedia.
        if ($uploaded) {
            $imagePath = $uploaded;
        }

        // Memastikan lokasi atau berkas foto telah tersedia.
        if ($imagePath === '') {
            $_SESSION['_flash_error'] = 'Berkas foto wajib diunggah atau path berkas harus diisi.';
            header('Location: ' . base_url('admin/galeri/create'));
            return;
        }

        // Mengirim data foto ke Model untuk disimpan ke database.
        $id = $galeriModel->create([
            'album' => $album,
            'title' => $title,
            'image_path' => $imagePath,
            'caption' => $caption !== '' ? $caption : null,
            'sort_order' => $sortOrder,
            'is_active' => $isActive,
        ]);

        // Mencatat aktivitas penambahan foto ke dalam audit log.
        Auth::log('galeri.create', 'galeri', $id, "Menambah foto galeri: {$title}");

        // Menghapus input sementara dan menampilkan pesan keberhasilan.
        unset($_SESSION['_flash_old']);

        $_SESSION['_flash_success'] = 'Foto berhasil ditambahkan ke galeri.';

        header('Location: ' . base_url('admin/galeri'));
    }

    // Menampilkan formulir edit berdasarkan ID foto.
    public function edit(int $id): void
    {
        $user = $this->guard();

        $galeriModel = new Galeri();

        // Mengambil data foto berdasarkan ID melalui Model.
        $item = $galeriModel->findById($id);

        // Menampilkan halaman 404 jika foto tidak ditemukan.
        if (!$item) {
            http_response_code(404);
            $errorController = new ErrorController();
            $errorController->notFound();
            return;
        }

        // Menyiapkan data foto, album, dan input sebelumnya untuk View.
        $data = [
            'title' => 'Edit Foto Galeri | Panel Admin MTs Al-Huda',
            'user' => $user,
            'role' => Auth::displayRole(),
            'active_menu' => 'galeri',
            'item' => $item,
            'albums' => $galeriModel->getAllAlbums(),
            'error' => $_SESSION['_flash_error'] ?? null,
            'old' => $_SESSION['_flash_old'] ?? [],
        ];

        unset($_SESSION['_flash_error'], $_SESSION['_flash_old']);

        require_once __DIR__ . '/../Views/admin/galeri/edit.php';
    }

    // Memproses perubahan data foto yang telah diedit.
    public function update(int $id): void
    {
        $this->guard();

        $galeriModel = new Galeri();

        // Memeriksa token CSRF sebelum memperbarui data.
        if (!Csrf::verify($_POST['_csrf'] ?? null)) {
            $_SESSION['_flash_error'] = 'Token CSRF tidak valid.';
            header('Location: ' . base_url("admin/galeri/edit/{$id}"));
            return;
        }

        // Mengambil data foto lama untuk kebutuhan pembaruan.
        $item = $galeriModel->findById($id);

        if (!$item) {
            http_response_code(404);
            $errorController = new ErrorController();
            $errorController->notFound();
            return;
        }

        // Menyimpan input sementara jika validasi mengalami kegagalan.
        $_SESSION['_flash_old'] = $_POST;
        $_SESSION['_flash_old']['is_active'] = isset($_POST['is_active']) ? '1' : '0';

        // Mengambil data terbaru dari formulir edit.
        $title = trim((string) ($_POST['title'] ?? ''));
        $album = trim((string) ($_POST['album'] ?? ''));
        $newAlbum = trim((string) ($_POST['new_album'] ?? ''));
        $caption = trim((string) ($_POST['caption'] ?? ''));
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $imagePath = trim((string) ($_POST['image_path'] ?? ''));

        // Mempertahankan foto lama jika tidak ada path foto baru.
        if ($imagePath === '') {
            $imagePath = $item['image_path'] ?? '';
        }

        // Menggunakan nama album baru jika pengguna mengisinya.
        if ($newAlbum !== '') {
            $album = $newAlbum;
        }

        // Memvalidasi album kegiatan.
        if ($album === '') {
            $_SESSION['_flash_error'] = 'Silakan pilih atau masukkan Album Kegiatan terlebih dahulu!';
            header('Location: ' . base_url("admin/galeri/edit/{$id}"));
            return;
        }

        // Memvalidasi judul foto.
        if ($title === '') {
            $_SESSION['_flash_error'] = 'Judul foto wajib diisi.';
            header('Location: ' . base_url("admin/galeri/edit/{$id}"));
            return;
        }

        // Memvalidasi nomor urut foto.
        $sortOrder = $this->validateSortOrder($_POST['sort_order'] ?? '');

        if ($sortOrder === null) {
            $_SESSION['_flash_error'] = 'Nomor urut harus berupa bilangan bulat dan lebih dari 0.';
            header('Location: ' . base_url("admin/galeri/edit/{$id}"));
            return;
        }

        // Memastikan nomor urut tidak digunakan oleh foto lain.
        if ($galeriModel->isSortOrderTaken($sortOrder, $id)) {
            $_SESSION['_flash_error'] = 'Nomor urut sudah digunakan oleh foto lain. Silakan gunakan nomor urut berbeda.';
            header('Location: ' . base_url("admin/galeri/edit/{$id}"));
            return;
        }

        // Memproses unggahan foto pengganti jika tersedia.
        [$uploaded, $uploadErr] = $this->uploadImage($_FILES['image_file'] ?? []);

        if ($uploadErr) {
            $_SESSION['_flash_error'] = $uploadErr;
            header('Location: ' . base_url("admin/galeri/edit/{$id}"));
            return;
        }

        // Menggunakan lokasi foto baru jika unggahan berhasil.
        if ($uploaded) {
            $imagePath = $uploaded;
        }

        // Memastikan foto tetap memiliki lokasi berkas.
        if ($imagePath === '') {
            $_SESSION['_flash_error'] = 'Berkas foto wajib diunggah atau path berkas harus diisi.';
            header('Location: ' . base_url("admin/galeri/edit/{$id}"));
            return;
        }

        // Mengirim perubahan data foto ke Model.
        $updated = $galeriModel->update($id, [
            'album' => $album,
            'title' => $title,
            'image_path' => $imagePath,
            'caption' => $caption !== '' ? $caption : null,
            'sort_order' => $sortOrder,
            'is_active' => $isActive,
        ]);

        // Menghentikan proses jika pembaruan data gagal.
        if (!$updated) {
            $_SESSION['_flash_error'] = 'Perubahan foto galeri gagal disimpan.';
            header('Location: ' . base_url("admin/galeri/edit/{$id}"));
            return;
        }

        // Menghapus berkas foto lama jika telah berhasil diganti.
        $oldPath = (string) ($item['image_path'] ?? '');

        if ($uploaded && $oldPath !== $uploaded && str_starts_with($oldPath, 'uploads/galeri/')) {
            @unlink(__DIR__ . '/../../public/' . $oldPath);
        }

        // Mencatat aktivitas perubahan foto ke dalam audit log.
        Auth::log('galeri.update', 'galeri', $id, "Memperbarui foto galeri: {$title}");

        unset($_SESSION['_flash_old']);

        $_SESSION['_flash_success'] = 'Perubahan foto galeri berhasil disimpan.';

        header('Location: ' . base_url('admin/galeri'));
    }

    // Menghapus foto dari galeri menggunakan mekanisme soft delete.
    public function delete(int $id): void
    {
        $this->guard();

        // Memastikan permintaan penghapusan memiliki token CSRF yang valid.
        if (!Csrf::verify($_POST['_csrf'] ?? null)) {
            $_SESSION['_flash_error'] = 'Token CSRF tidak valid.';
            header('Location: ' . base_url('admin/galeri'));
            return;
        }

        $galeriModel = new Galeri();

        // Meminta Model menandai foto sebagai terhapus tanpa menghapus permanen.
        if (!$galeriModel->delete($id)) {
            $_SESSION['_flash_error'] = 'Foto tidak ditemukan atau sudah dihapus.';
            header('Location: ' . base_url('admin/galeri'));
            return;
        }

        // Mencatat aktivitas penghapusan foto ke dalam audit log.
        Auth::log('galeri.delete', 'galeri', $id, "Menghapus foto galeri ID {$id}");

        $_SESSION['_flash_success'] = 'Foto berhasil dihapus dari galeri.';

        header('Location: ' . base_url('admin/galeri'));
    }
}
