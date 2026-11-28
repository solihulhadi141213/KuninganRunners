# Kuningan Runners

Website resmi komunitas Kuningan Runners di Kabupaten Kuningan, Jawa Barat. Aplikasi ini menyajikan informasi komunitas, event, galeri, video, testimoni, dan merchandise, serta menyediakan alur akun member dan transaksi. Data dan proses bisnis utama diakses melalui REST API backend terpisah.

## Gambaran Aplikasi

Proyek ini adalah aplikasi PHP server-rendered, bukan backend API dan bukan aplikasi dengan database transaksional lokal. `index.php` menjadi entry point: menginisialisasi zona waktu dan session, memuat konfigurasi, meminta token akses backend, mengambil metadata situs, lalu merender partial dan halaman sesuai parameter `Page`.

Alur request utama:

1. Memuat kredensial backend dari `.env` melalui `_Config/Connection.php`.
2. Meminta `x-token` melalui endpoint `/_Api/GenerateToken/GenerateToken.php`; token dan waktu kedaluwarsanya disimpan di session.
3. Mengirim log kunjungan melalui `_Config/SendLogViewer.php` dan mengambil pengaturan situs dari backend.
4. Memeriksa atau memperbarui session member yang sedang login.
5. Merender `<head>`, navigasi, halaman dan modal yang sesuai, lalu memuat pustaka umum dan JavaScript halaman.

Halaman memerlukan backend yang dapat dijangkau dan kredensial API yang valid. Bila permintaan token gagal, `index.php` menampilkan pesan kesalahan dan tidak merender halaman utama.

## Fitur Aktif

Daftar berikut mengikuti halaman yang saat ini dirutekan oleh `_Partial/RoutingPage.php`.

Beranda memakai tampilan biru muda sesuai `Design/layout.png`, dengan navigasi khusus, ringkasan angka, kartu event dan merchandise, informasi komunitas, album, serta testimoni. Navigasi aktif dan hover memakai pil putih dengan teks navy agar label tetap terbaca. Parameter warna, tipografi, jarak, dan susunan komponen acuan dicatat di `Design/layout-parameters.md`. Angka ringkasan dihitung dari jumlah item pada daftar yang dikirim API summary; karena itu angka tersebut mengikuti batas daftar yang disediakan backend, bukan klaim total keseluruhan. Angka Partnership saat ini memakai jumlah tautan media sosial yang tersedia karena summary belum menyediakan daftar partnership tersendiri. Daftar album memakai pagination API dan menampilkan status kosong atau kesalahan dengan tampilan galeri yang konsisten.

Daftar event, merchandise, album, dan testimoni beranda memakai pagination Swiper yang berada langsung setelah kartu dan memiliki target terpisah untuk tiap slider. Swiper diinisialisasi setelah markup tersedia; jarak pagination beranda ditetapkan satu kali di CSS. Tiga kartu terlihat sekaligus pada desktop dan jumlahnya menyesuaikan layar lebih kecil. Lebar tiap slide hanya dihitung oleh Swiper; rasio gambar menentukan tinggi kartu agar kelas kolom Bootstrap tidak memperkecil slide berulang kali dan gambar intrinsik tidak memanjangkan kartu. Poster event diambil dari endpoint detail backend hanya ketika slide tersebut terlihat dan dikirim ke browser sebagai data gambar; kartu merch memakai gambar dan harga dari summary. Bagian About Us memakai grid tiga kolom eksplisit pada desktop; panel Sejarah menampilkan ringkasan Tentang Kami langsung. Navigasi cepat dirender oleh `index.php` untuk seluruh rute, menempel di bawah viewport, dan pintasan event/merchandise/home membuka section beranda. Layout memakai body setinggi minimum viewport, konten utama mengisi ruang tersisa, dan footer berada setelah konten. Preloader tampil sejak awal markup dan dihapus saat event `load`, tanpa timer tambahan.

| Area | Halaman atau alur |
| --- | --- |
| Beranda dan informasi komunitas | Beranda, informasi, kontak, kebijakan privasi, ketentuan layanan, dan FAQ |
| Akun member | Login, pendaftaran, verifikasi, hasil pendaftaran, verifikasi selesai, dan reset atau ubah password |
| Profil member | Profil dan perubahan data akun |
| Event | Detail event, riwayat event, detail pendaftaran, pendaftaran peserta, dan pembayaran terkait event |
| Galeri dan media | Album, galeri, video, dan testimoni |
| Merchandise dan transaksi | Daftar/detail merchandise, keranjang, riwayat transaksi, dan detail transaksi |

Operasi seperti pengambilan data, autentikasi, pendaftaran, dan transaksi dijalankan melalui backend API. Frontend tidak menyimpan transaksi ke database lokal.
Unggah berkas assessment event dan foto profil memeriksa status unggah serta isi file sebelum data dikirim ke backend.
Komentar testimoni pada beranda dimuat saat modal dibuka dan ditampilkan sebagai teks yang sudah di-escape.
Penghapusan peserta event menampilkan pesan yang jelas untuk kegagalan koneksi, respons kosong, dan penolakan backend.
Perhitungan subtotal keranjang memeriksa format item sebelum menjumlahkan kuantitas dan tetap menampilkan nilai dalam format Rupiah.
Pilihan alamat profil dimuat bertingkat dari provinsi ke kabupaten, kecamatan, dan desa; label maupun ID pilihan diproses sebelum dirender.
Detail profil menampilkan informasi akun dan ringkasan aktivitas dengan nilai yang di-escape sebelum dirender.
Form pendaftaran dan edit keranjang memvalidasi nilai sebelum digunakan; pilihan alamat pendaftaran hanya merender ID dan nama lokasi yang valid.
Pendaftaran peserta event memeriksa skema assessment sebelum mengirim jawaban, dan checkout memeriksa daftar item keranjang sebelum membuat transaksi.
Riwayat transaksi menggunakan pesan dari respons riwayat, pesan AJAX pembatalan ditampilkan sebagai teks, dan data konfigurasi/token pembayaran di-encode sesuai konteks output.
Pencarian alamat dan pilihan ongkir memeriksa struktur data backend serta meng-escape label dan nilai sebelum ditampilkan.
Gambar CAPTCHA menggunakan kode acak yang aman dan header tanpa cache agar gambar yang dimuat sesuai dengan kode validasi sesi. Tombol muat ulang meminta gambar terbaru dan skrip reset password menggunakan versi file agar perubahan handler tidak tertahan cache browser.
Halaman reset password memakai heading, jarak header, dan kartu form yang mengikuti tampilan halaman login dan beranda.
Proses permintaan reset password memeriksa struktur respons backend sebelum membaca kode status dan pesan.
Daftar video memvalidasi respons backend dan meng-escape nilai tampilan, sementara detail mempertahankan iframe embed yang diberikan backend.

### Rute halaman

Halaman dibuka melalui parameter query `Page` pada `index.php`. Tanpa parameter tersebut, aplikasi menampilkan beranda.

| Nilai `Page` | Isi |
| --- | --- |
| `Login`, `LoginBerhasil` | Login dan status login |
| `Pendaftaran`, `Pendaftaran-Berhasil`, `VerifikasiPendaftaran`, `Selesai` | Pendaftaran dan verifikasi member |
| `ResetPassword`, `UbahPassword`, `PermintaanResetPasswordBerhasil`, `UbahPasswordBerhasil` | Pemulihan dan perubahan password |
| `Profil` | Profil member |
| `DetailEvent`, `RiwayatEvent`, `DetailPendaftaranEvent` | Informasi event dan pendaftaran |
| `Album`, `Galeri`, `Vidio`, `Testimoni` | Konten media komunitas |
| `Merch`, `DetailMerch` | Merchandise |
| `Keranjang` | Keranjang belanja |
| `RiwayatTransaksi`, `DetailTransaksi` | Riwayat dan detail transaksi |

Contoh URL: `index.php?Page=Galeri`.

## Requirements

- PHP **8.5** untuk web server dan CLI.
- Ekstensi PHP **cURL** untuk komunikasi dengan backend API, serta session PHP yang aktif.
- Composer 2.x untuk memasang `vlucas/phpdotenv`.
- Node.js dan npm 9 atau lebih baru; `package-lock.json` memakai lockfile versi 3 dan installer menjalankan `npm ci`.
- Akses jaringan ke registry Composer/NPM saat memasang dependensi, ke Google Fonts untuk font beranda, serta ke backend API untuk memvalidasi konfigurasi dan menjalankan aplikasi.
- Hak tulis ke direktori proyek untuk membuat atau memperbarui `.env`.
- Browser modern untuk menggunakan situs.

## Instalasi dan Menjalankan Aplikasi

1. Pastikan PHP, ekstensi cURL, Composer, Node.js, dan npm tersedia di `PATH`.
2. Buka terminal di direktori root proyek, lalu jalankan installer:

   ```sh
   php install.php
   ```

3. Installer menjalankan `composer install` dan memasang dependensi NPM berdasarkan `package-lock.json`. Setelah itu installer membuat `.env` bila belum ada, meminta nilai konfigurasi yang belum terisi, dan memvalidasi koneksi API sebelum menyimpan kredensial.
4. Isi nilai berikut saat diminta:

   | Parameter | Isi |
   | --- | --- |
   | `API_SERVER_URL` | URL dasar backend API, misalnya `https://api.example.com` |
   | `API_USER_KEY` | Kunci user untuk autentikasi ke backend |
   | `API_PASSWORD` | Password user untuk autentikasi ke backend |

   Jika nilai sudah tersedia di `.env`, installer akan mengujinya. Jika validasi gagal, installer menawarkan untuk memasukkan ulang ketiga nilai. Nilai baru hanya disimpan setelah backend mengembalikan token yang valid. Jangan masukkan kredensial produksi ke repositori.

5. Jalankan server PHP lokal dari direktori root:

   ```sh
   php -S 127.0.0.1:8000
   ```

6. Buka `http://127.0.0.1:8000` di browser.

Untuk deployment, arahkan web server ke entry point proyek dan pastikan file `.env` tidak dapat diakses melalui HTTP. Simpan `.env` secara privat dan jangan pernah commit file tersebut. Installer hanya untuk CLI; ia tidak menjalankan web server.

## Tech Stack dan Dependensi

| Lapisan | Teknologi yang digunakan |
| --- | --- |
| Server | PHP 8+; halaman dirender oleh PHP dan dirutekan melalui `index.php` serta `_Partial/RoutingPage.php` |
| Konfigurasi rahasia | Composer dan `vlucas/phpdotenv`; nilai API disimpan di `.env` |
| Data dan proses bisnis | REST API backend eksternal melalui cURL; aplikasi ini tidak memiliki penyimpanan transaksi lokal |
| UI | HTML, CSS, Bootstrap dari NPM, Bootstrap Icons, dan stylesheet proyek `assets/css/main.css` |
| JavaScript | JavaScript browser, jQuery untuk interaksi dan AJAX; berkas vendor dimuat langsung dari `node_modules` tanpa bundler/build step |
| Aset UI | Swiper, AOS, GLightbox, Isotope dan ImagesLoaded, ApexCharts, SweetAlert2, serta MDB UI Kit |

Versi Bootstrap di repositori ini diverifikasi dari NPM: deklarasi `package.json` adalah `5.3.9` dan `npm ls bootstrap --depth=0` melaporkan `5.3.9`. Karena itu, manifest yang ada saat ini **Bootstrap 5**. `_Partial/Head.php` dan `_Partial/Footer.php` memuat CSS dan JavaScript Bootstrap langsung dari `node_modules`; Bootstrap JavaScript dimuat sebagai ES module. Template awal menyebut Bootstrap 5.3.3 pada komentar, tetapi komentar tersebut bukan sumber versi dependensi.

### PHP / Composer

| Paket | Deklarasi manifest | Versi terkunci | Kegunaan |
| --- | --- | --- |
| `vlucas/phpdotenv` | `^5.8` | `5.8.1` | Membaca konfigurasi rahasia dari `.env` |

### JavaScript / NPM

Paket berikut adalah dependensi langsung. Kolom versi terkunci mengacu pada versi yang dipasang oleh `package-lock.json` dan terverifikasi melalui `npm ls --depth=0`.

| Paket | Deklarasi `package.json` | Versi terkunci/terpasang | Penggunaan di aplikasi |
| --- | --- | --- |
| `aos` | `^2.3.4` | `2.3.4` | Animasi saat elemen masuk ke viewport |
| `apexcharts` | `^8.9.1` | `8.9.1` | Grafik rute event |
| `bootstrap` | `5.3.9` | `5.3.9` | CSS dan komponen interaktif Bootstrap |
| `bootstrap-icons` | `^1.13.2` | `1.13.2` | Ikon |
| `glightbox` | `^3.3.1` | `3.3.1` | Lightbox media |
| `imagesloaded` | `^5.0.0` | `5.0.0` | Memastikan gambar selesai dimuat sebelum layout Isotope |
| `isotope-layout` | `^3.0.6` | `3.0.6` | Tata letak dan filter item galeri |
| `jquery` | `^4.1.0` | `4.1.0` | Interaksi DOM dan request AJAX halaman |
| `mdb-ui-kit` | `^9.3.0` | `9.3.0` | Komponen dan utilitas UI MDB |
| `sweetalert2` | `^11.26.26` | `11.26.26` | Dialog notifikasi |
| `swiper` | `^14.4.0` | `14.4.0` | Slider dan carousel |

`_Partial/Head.php` memuat CSS vendor, ApexCharts, serta font Archivo dan Arizonia dari Google Fonts; `_Partial/Footer.php` memuat JavaScript vendor; `_Partial/RouitngJs.php` memilih JavaScript halaman. Tidak ada pipeline bundling: aset vendor dirujuk langsung dari `node_modules`. Google Fonts memerlukan koneksi internet.

## Struktur Proyek

```text
.
├── _Config/                 # Konfigurasi API, helper, dan pencatatan kunjungan
├── _Page/                   # Implementasi halaman per fitur
├── _Partial/                # Komponen layout, routing halaman, modal, dan aset bersama
├── assets/
│   ├── css/                 # Stylesheet
│   ├── fonts/               # Font lokal
│   ├── img/                 # Gambar
│   └── js/                  # JavaScript umum
├── postman/                 # Koleksi Postman integrasi API
├── .env_example             # Contoh nama parameter konfigurasi
├── composer.json            # Dependensi PHP
├── composer.lock            # Versi dependensi Composer yang terkunci
├── package.json             # Dependensi JavaScript
├── package-lock.json        # Versi dependensi NPM yang terkunci
├── install.php              # Installer dependensi dan konfigurasi CLI
└── index.php                # Entry point web
```

## Konfigurasi dan Catatan Operasional

- `_Config/Connection.php` membaca `API_SERVER_URL`, `API_USER_KEY`, dan `API_PASSWORD` dari `.env`; konfigurasi yang belum lengkap akan menghasilkan pesan agar installer dijalankan.
- `_Config/GlobalFunction.php` berisi helper request ke backend, termasuk `GenerateXtoken`.
- `_Config/SendLogViewer.php` mengirim catatan kunjungan halaman ke backend.
- `_Partial/RoutingPage.php` memilih konten PHP berdasarkan nilai `Page`; `_Partial/RouitngJs.php` memuat skrip halaman yang sesuai.
- `assets/js/main.js` dan `_Partial/Global.js` berisi perilaku JavaScript bersama. Preloader tampil sejak markup halaman dirender dan dihapus saat seluruh resource selesai dimuat; bila script berjalan setelah event load, status `document.readyState` menghapusnya langsung. Navigasi ke anchor juga diposisikan langsung tanpa timer tambahan.
- File `.env`, `vendor/`, dan `node_modules/` tidak untuk di-commit. Manifest serta lockfile adalah sumber konfigurasi dependensi.
- Koleksi Postman di `postman/` berisi dokumentasi integrasi API yang digunakan proyek.
