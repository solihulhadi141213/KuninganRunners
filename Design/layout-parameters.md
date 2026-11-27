# Parameter Acuan `Design/layout.png`

Dokumen ini mencatat parameter tampilan yang dapat dibaca dari gambar acuan dan aturan proyek. Nilai warna yang disebut sebagai sampel diambil langsung dari piksel `Design/layout.png`; ukuran yang bersifat responsif dinyatakan sebagai rentang agar dapat menyesuaikan perangkat.

## Kanvas dan warna

| Elemen | Nilai acuan |
| --- | --- |
| Ukuran gambar referensi | 1440 × 5738 px |
| Latar halaman utama | `#D7E7FF` (ditetapkan `.agentrules`, juga terkonfirmasi pada gambar) |
| Header dan footer | `#102542` (sampel gambar) |
| Teks utama dan garis infografis | `#102542` |
| Aksen kartu, navigasi, tombol | `#4579E9` (sampel bidang kartu) |
| Angka statistik | Oranye, sekitar `#F29418` |
| Bidang visual kartu | Abu-abu muda, sekitar `#D9D9D9` |
| Panel About Us | Putih |
| Garis antar-section | Putih, tipis, membentang hampir sepanjang kontainer |

## Tipografi

- Font isi, navigasi, nama komunitas, dan judul section: **Archivo**.
- Sapaan “Wilujeng Sumping”: **Arizonia**, bergaya script, ukuran responsif sekitar 54–88 px.
- Teks memakai warna navy; sapaan memiliki bayangan tipis seperti di referensi.
- Judul section tebal, rata tengah, sekitar 30–46 px mengikuti lebar layar.

## Susunan halaman

1. **Header**: bar navy selebar viewport, logo di kiri, navigasi utama rata kanan. Tingginya ringkas dan tetap terbaca saat halaman digulir.
2. **Hero**: latar biru muda, sapaan script terletak di atas nama komunitas, keduanya berada di tengah dengan ruang kosong yang lega.
3. **Infografis**: empat panel berjajar pada desktop untuk Event, Personel, Partnership, dan Merchandise. Tiap panel memakai garis tepi navy sekitar 3 px, sudut membulat, ikon besar, label kecil, serta angka oranye. Pada layar sempit panel membentuk dua kolom.
4. **Event**: judul section berpusat. Desktop menampilkan tiga kartu per slide; Swiper menggeser item berikutnya secara horizontal. Kartu berwarna abu-abu dengan sudut sekitar 30 px dan bayangan. Poster memenuhi bidang gambar rasio 1:1 dengan `object-fit: cover`; rincian event duduk pada bidang biru di bawah poster. Lebar slide hanya diatur oleh Swiper, tanpa kelas kolom Bootstrap pada elemen slide.
5. **Merch**: tiga kartu per slide pada desktop dengan pola slider yang sama. Foto produk memenuhi bidang rasio 1:1; harga, nama, dan aksi berada pada panel biru di bawah.
6. **About Us**: tiga panel FAQ, Sejarah, dan Kontak dalam satu baris pada desktop, dengan tinggi sejajar, panel putih, sudut membulat, serta bayangan ringan. Pada layar lebih kecil panel ditumpuk.
7. **Gallery**: satu baris berisi tiga kartu di desktop, memakai slider horizontal untuk melihat album selanjutnya. Gambar mengisi area kartu.
8. **Testimoni**: tiga item sejajar pada desktop, dengan foto profil lingkaran, nama, rating, dan teks/aksi.
9. **Pagination dan Read More**: pagination berada langsung di bawah kartu (jarak sekitar 8 px); tombol outline biru ditempatkan terpusat setelah slider dengan jarak yang lebih longgar.
10. **Navigasi cepat dan footer**: navigasi ikon mengikuti alur dokumen setelah testimoni, tepat sebelum footer. Footer berada di bagian bawah halaman sebagai bar navy selebar viewport dengan teks dan tautan putih.

## Proporsi dan responsivitas

- Gunakan kontainer terpusat dengan ruang samping sekitar 5% pada desktop.
- Jarak antarkartu sekitar 24 px; kartu dalam satu slider mengikuti ukuran intrinsik gambar dan rincian, tanpa tinggi `100%` atau pertumbuhan flex yang memaksa kartu memanjang.
- Gambar poster dan merch menggunakan bidang mendekati rasio 1:1; gallery lebih lebar/tinggi mengikuti kartu referensi.
- Desktop (mulai sekitar 992 px): tiga kartu event, merch, dan gallery terlihat bersamaan; About Us tiga kolom.
- Tablet: slider mengurangi jumlah kartu yang terlihat; About Us tetap tiga kolom mulai lebar 768 px dan ditumpuk pada layar yang lebih kecil.
- Ponsel: konten tersusun satu kolom atau dua kolom statistik, navigasi tetap memiliki kontras yang jelas, dan slider tetap dapat digeser.

## Implementasi dan batas data

- `assets/css/main.css` menyimpan warna, font, jarak, kartu, section, serta breakpoint beranda.
- `_Page/Home/Home.php` menyusun konten dan konfigurasi Swiper; `_Page/Home/Home.js` memuat poster event saat slide terlihat.
- Angka statistik menggunakan jumlah item daftar yang diterima dari API summary, bukan total keseluruhan yang tidak disediakan API.
- Gambar About Us menggunakan aset atau informasi yang sudah tersedia di proyek/API; dokumen ini tidak mengasumsikan aset baru.
