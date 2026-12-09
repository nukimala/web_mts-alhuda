
// Menjalankan JavaScript setelah seluruh struktur HTML selesai dimuat
document.addEventListener('DOMContentLoaded', function () {

    // Mengambil elemen HTML yang dibutuhkan pada halaman galeri
    const grid = document.getElementById('gxGrid');
    const info = document.getElementById('gxInfo');
    const pg = document.getElementById('gxPg');
    const empty = document.getElementById('gxEmpty');

    // Menghentikan program jika elemen utama galeri tidak ditemukan
    if (!grid || !info || !pg || !empty) return;

    // Mengambil jumlah foto per halaman dari atribut data-per pada HTML
    const PER = Number(grid.dataset.per) || 9;

    // Mengambil seluruh kartu foto dan tombol filter album
    const cards = [...document.querySelectorAll('.gx-card')];
    const chips = [...document.querySelectorAll('.gx-chip')];

    // Menentukan album yang sedang dipilih dan halaman yang sedang dibuka
    let album = 'semua';
    let page = 1;

    // Membuat daftar nomor halaman yang akan ditampilkan
    function pageList(cur, total) {

        // Jika jumlah halaman maksimal 7, tampilkan seluruh nomor halaman
        if (total <= 7) {
            return [...Array(total)].map((_, i) => i + 1);
        }

        // Mengambil halaman pertama, terakhir, halaman sebelumnya,
        // halaman aktif, dan halaman berikutnya
        const s = new Set(
            [1, total, cur - 1, cur, cur + 1].filter(
                n => n >= 1 && n <= total
            )
        );

        // Mengurutkan nomor halaman dari yang terkecil ke terbesar
        const arr = [...s].sort((a, b) => a - b);
        const out = [];

        // Memeriksa jarak antar nomor halaman
        arr.forEach((n, i) => {

            // Menambahkan tanda titik-titik jika terdapat nomor yang terlewat
            if (i && n - arr[i - 1] > 1) {
                out.push('…');
            }

            // Memasukkan nomor halaman ke dalam daftar
            out.push(n);
        });

        return out;
    }

    // Mengatur tampilan foto, filter album, dan pagination
    function render(scroll) {

        // Menyaring kartu foto berdasarkan album yang dipilih
        const list = cards.filter(
            c => album === 'semua' || c.dataset.album === album
        );

        // Menghitung jumlah foto hasil penyaringan
        const total = list.length;

        // Menghitung jumlah halaman berdasarkan jumlah foto per halaman
        const pages = Math.max(1, Math.ceil(total / PER));

        // Memastikan halaman aktif tidak melebihi jumlah halaman yang tersedia
        page = Math.min(page, pages);

        // Menghitung posisi awal dan akhir foto yang akan ditampilkan
        const start = (page - 1) * PER;
        const end = Math.min(start + PER, total);

        // Menyembunyikan seluruh kartu foto terlebih dahulu
        cards.forEach(c => c.classList.add('is-hidden'));

        // Menampilkan kartu foto sesuai album dan halaman yang dipilih
        list.slice(start, end).forEach(c => {
            c.classList.remove('is-hidden');
        });

        // Memberikan class active pada tombol album yang sedang dipilih
        chips.forEach(ch => {
            ch.classList.toggle(
                'active',
                ch.dataset.filter === album
            );
        });

        // Menampilkan pesan jika album tidak memiliki foto
        empty.style.display = total ? 'none' : 'block';

        // Menampilkan informasi jumlah foto yang sedang ditampilkan
        info.textContent = total
            ? 'Menampilkan ' + (start + 1) + '–' + end +
              ' dari ' + total + ' dokumentasi'
            : '';

        // Mengosongkan pagination sebelum membuat nomor halaman baru
        pg.innerHTML = '';

        // Menampilkan pagination jika terdapat foto
        pg.style.display = total ? 'flex' : 'none';

        // Membuat fungsi untuk menghasilkan tombol pagination
        const mk = (txt, p, opts = {}) => {

            // Membuat elemen tombol HTML
            const b = document.createElement('button');

            // Mengatur jenis tombol dan teks yang ditampilkan
            b.type = 'button';
            b.textContent = txt;

            // Menonaktifkan tombol jika kondisi disabled bernilai benar
            if (opts.disabled) {
                b.disabled = true;
            }

            // Memberikan class active pada nomor halaman yang sedang dipilih
            if (opts.active) {
                b.classList.add('active');
                b.setAttribute('aria-current', 'page');
            }

            // Mengatur perpindahan halaman ketika tombol diklik
            b.addEventListener('click', () => {
                page = p;
                render(true);
            });

            // Memasukkan tombol ke dalam elemen pagination
            pg.appendChild(b);
        };

        // Membuat tombol untuk menuju halaman sebelumnya
        mk('‹ Sebelumnya', page - 1, {
            disabled: page === 1
        });

        // Menampilkan daftar nomor halaman
        pageList(page, pages).forEach(n => {

            // Membuat tanda titik-titik jika terdapat halaman yang dilewati
            if (n === '…') {
                const s = document.createElement('span');

                s.className = 'gx-dots';
                s.textContent = '…';

                pg.appendChild(s);
            } else {

                // Membuat tombol nomor halaman dan menandai halaman aktif
                mk(n, n, {
                    active: n === page
                });
            }
        });

        // Membuat tombol untuk menuju halaman berikutnya
        mk('Selanjutnya ›', page + 1, {
            disabled: page === pages
        });

        // Mengarahkan tampilan kembali ke bagian galeri setelah pindah halaman
        if (scroll) {
            grid.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    }

    // Menambahkan event klik pada setiap tombol filter album
    chips.forEach(ch => {
        ch.addEventListener('click', () => {

            // Mengambil nama album dari atribut data-filter
            album = ch.dataset.filter;

            // Mengembalikan halaman ke halaman pertama
            page = 1;

            // Memperbarui tampilan galeri tanpa melakukan scroll
            render(false);
        });
    });

    // Menjalankan render pertama kali saat halaman dibuka
    render(false);

    // Mengambil elemen dialog lightbox dan tombol tutup
    const dlg = document.getElementById('gxDialog');
    const close = document.getElementById('gxClose');

    // Menghentikan bagian lightbox jika elemen tidak ditemukan
    if (!dlg || !close) return;

    // Menambahkan event klik pada setiap kartu foto
    cards.forEach(c => {
        c.addEventListener('click', () => {

            // Mengambil elemen gambar pada dialog
            const img = document.getElementById('gxImg');

            // Mengatur sumber gambar dan teks alternatif sesuai kartu yang diklik
            img.src = c.dataset.src;
            img.alt = c.dataset.judul;

            // Menampilkan nama album pada dialog
            document.getElementById('gxTag').textContent =
                c.dataset.album;

            // Menampilkan judul foto pada dialog
            document.getElementById('gxTitle').textContent =
                c.dataset.judul;

            // Menampilkan keterangan foto pada dialog
            document.getElementById('gxCap').textContent =
                c.dataset.caption;

            // Membuka dialog lightbox
            dlg.showModal();
        });
    });

    // Menutup dialog ketika tombol Tutup diklik
    close.addEventListener('click', () => {
        dlg.close();
    });

    // Menutup dialog ketika pengguna mengklik area luar konten dialog
    dlg.addEventListener('click', e => {
        if (e.target === dlg) {
            dlg.close();
        }
    });
});
