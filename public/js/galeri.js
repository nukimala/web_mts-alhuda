
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('.form-grid');
    const album = document.getElementById('album');
    const newAlbum = document.getElementById('new_album');
    const albumError = document.getElementById('albumError');

    // Pastikan elemen tersedia
    if (!form || !album || !newAlbum || !albumError) return;

    function validateAlbum() {
        const selectedAlbum = album.value.trim();
        const typedAlbum = newAlbum.value.trim();

        const valid = selectedAlbum !== '' || typedAlbum !== '';

        albumError.style.display = valid ? 'none' : 'block';
        album.style.borderColor = valid ? '' : '#dc2626';
        newAlbum.style.borderColor = valid ? '' : '#dc2626';

        return valid;
    }

    // Validasi sebelum form dikirim
    form.addEventListener('submit', function (e) {
        if (!validateAlbum()) {
            e.preventDefault();
            album.focus();
        }
    });

    // Hilangkan validasi ketika album sudah diisi
    album.addEventListener('change', validateAlbum);
    newAlbum.addEventListener('input', validateAlbum);
});
