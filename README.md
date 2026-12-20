# Diana Birthday — fondasi Laravel

Website cerita romantis untuk Harsa/Ra. Tahap 1 membangun jalur data dan navigasi yang dapat diuji. View saat ini adalah kerangka HTML fungsional; animasi pembukaan, video stack, desain burgundy/ivory, dan transisi visual dikerjakan pada tahap 3 setelah pembahasan tahap 2.

## Stack

Laravel 13, PHP 8.3+, MySQL, Blade, Vite dan Tailwind yang sudah tersedia. Tidak ada tambahan framework frontend atau dependensi tahap 1.

## Menjalankan dari checkout baru

1. Jalankan MySQL lokal dan buat database `birthdayd` dengan charset `utf8mb4` dan collation `utf8mb4_unicode_ci`.
2. Jalankan `composer install`, salin `.env.example` menjadi `.env`, sesuaikan kredensial MySQL, lalu jalankan `php artisan key:generate` hanya pada instalasi baru yang belum memiliki APP_KEY.
3. Jalankan:

```sh
php artisan migrate --no-interaction
php artisan db:seed --class=StoryContentSeeder --no-interaction
php artisan optimize:clear --no-interaction
php artisan serve --host=127.0.0.1 --port=8000
```

Untuk aset frontend pada tahap berikutnya: `npm ci --ignore-scripts` lalu `npm run build` atau `npm run dev`.

## Struktur yang terhubung

- `config/story.php`: identitas, pesan, teks tombol, daftar media terpilih, dan daftar kredit grafis.
- `StoryPage`: identitas lima halaman dan urutan yang sah.
- `StoryJourney`: daftar halaman yang terbuka disimpan di session. Membuka halaman lama tidak mereset progres; POST hanya membuka penerus langsung. Pengulangan POST tidak menggandakan progres.
- `StoryController`: mengambil konten terpublikasi dari database lalu mengirimkannya ke view Blade.
- `MediaAsset`: foto, video, foto cincin; memiliki status publikasi, urutan, path privat, MIME, sumber, dan lisensi.
- `TimelineEvent`: judul, deskripsi, tanggal terkonfirmasi, status publikasi dan foto opsional. Urutan berdasarkan tanggal lalu ID. Tanggal kosong dan draft tidak ditampilkan.
- `MediaController`: hanya menyajikan file terpublikasi setelah halaman terkait terbuka. Mendukung HTTP Range untuk video, menolak path di luar storage, dan mengembalikan 404 untuk file yang tidak tersedia.
- `resources/views/story`: lima view, layout, navigasi, footer, form ber-CSRF, serta tempat placeholder untuk konten yang belum lengkap.

## Route

| Metode | URL | Fungsi |
| --- | --- | --- |
| GET | `/` | Pembukaan |
| GET | `/story/{page}` | Halaman yang sudah terbuka |
| POST | `/story/{page}/advance` | Membuka halaman berikutnya; redirect untuk form, JSON untuk permintaan Accept application/json |
| GET | `/media/{slug}` | File media terpilih |
| GET | `/up` | Health check Laravel |

Nilai page: `opening`, `appreciation`, `memories`, `gift`, `thank-you`. Halaman terkunci menghasilkan 403, halaman tidak dikenal 404, dan upaya lanjut dari penutup 422. Progres menggunakan masa berlaku session Laravel. Penguncian ini menjaga urutan cerita, bukan autentikasi penerima; siapa pun yang memiliki akses aplikasi dapat mengikuti alurnya.

## Data awal dan aset pribadi

Seeder aman dijalankan ulang: memakai firstOrCreate dan tidak menimpa teks yang sudah diedit. Seeder menyiapkan lima entri media terpilih, satu draft foto cincin dan satu draft timeline tanpa tanggal fiktif. Tidak membuat akun pengguna contoh.

`Asset_First` tidak masuk Git. Isi manifest dalam `config/story.php` menentukan file yang dipakai. Untuk menyalin hanya media terpilih:

```sh
php artisan story:import-media --no-interaction
```

Salinan disimpan di `storage/app/private/story` yang juga tidak masuk Git. Sumber asli tidak diubah. Pemanggilan ulang mempertahankan file dan status publikasi yang sudah ada. Setelah sengaja mengganti sumber, gunakan `--replace` untuk menyalin ulang dan mempublikasikan kembali entri tersebut. Ganti judul/alt/urutan pada database jika entri sudah dibuat; perubahan manifest tidak menimpa metadata database yang sudah diedit.

Tanpa koleksi lokal, checkout tetap dapat menjalankan halaman dengan placeholder. Perintah import akan menjelaskan sumber yang tidak tersedia. Jangan menggunakan foto lain sebagai foto cincin tanpa konfirmasi. Media HEIC belum termasuk format import; gunakan JPG, PNG, WebP, atau MP4.

## Pengujian

Tes memakai SQLite in-memory, session/cache array, serta storage palsu. Database MySQL pribadi tidak digunakan oleh tes. PHP lokal memiliki DLL SQLite tetapi belum mengaktifkannya secara global; jalankan:

```sh
php -d extension=pdo_sqlite vendor/bin/phpunit
```

Pada PHP yang sudah mengaktifkan pdo_sqlite, cukup `php vendor/bin/phpunit`. Sesudah mengubah PHP, jalankan `php vendor/bin/pint --dirty --format agent`.

## Batas tahap 1 dan tahap berikutnya

- Kerangka view belum menjalankan tiga tap pembukaan, transisi bunga/kabut, satu video aktif, atau reveal sunflower. Perilaku visual tersebut akan dibangun pada tahap 3.
- Tidak ada panel admin atau API unggahan publik; pengelolaan awal menggunakan konfigurasi, seeder dan perintah import lokal.
- Konten pribadi asli belum lengkap. Teks menggunakan versi prompt terstruktur; creator masih placeholder.
- Belum ada grafis pihak ketiga yang dipasang. Sumber resmi, file lisensi, dan atribusi harus dicatat ketika aset grafis mulai digunakan; `story.graphic_credits` disediakan untuk ini.
- Tahap 2 membahas hasil fondasi, pilihan antarmuka, dan aset grafis sebelum implementasi tampilan.
