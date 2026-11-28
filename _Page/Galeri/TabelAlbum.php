<?php
// Menyiapkan sesi, konfigurasi backend, dan helper yang digunakan oleh permintaan AJAX.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

include '../../_Config/Connection.php';
include '../../_Config/GlobalFunction.php';

// Mengamankan teks dari backend sebelum dimasukkan ke dalam markup HTML.
$escapeHtml = static function ($value): string {
    return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES, 'UTF-8');
};

// Menampilkan pesan kosong/error dengan gaya halaman galeri.
$renderGalleryMessage = static function (string $message, bool $isError = false): void {
    $messageClass = $isError ? ' text-danger' : '';
    echo '<p class="gallery-empty-state' . $messageClass . '" role="' . ($isError ? 'alert' : 'status') . '">'
        . htmlspecialchars($message, ENT_QUOTES, 'UTF-8')
        . '</p>';
};

// Memastikan token tersedia sebelum meminta daftar album dari backend.
$sessionToken = $_SESSION['xtoken'] ?? '';
if (!is_scalar($sessionToken) || trim((string) $sessionToken) === '') {
    $renderGalleryMessage('Sesi akses telah berakhir. Silakan muat ulang halaman.', true);
    exit;
}

// Memvalidasi nomor halaman agar API selalu menerima bilangan bulat positif.
$pageInput = $_POST['page'] ?? 1;
$validatedPage = filter_var(is_scalar($pageInput) ? $pageInput : 1, FILTER_VALIDATE_INT);
$page = max(1, $validatedPage === false ? 1 : $validatedPage);
$limit = 8;

// Mengambil data album dan memastikan respons API memiliki struktur yang dapat digunakan.
$albumResponseRaw = WebAlbum($url_server, (string) $sessionToken, $page, $limit);
$albumResponse = is_string($albumResponseRaw) ? json_decode($albumResponseRaw, true) : null;
$responseStatus = is_array($albumResponse['response'] ?? null) ? $albumResponse['response'] : [];
$responseCode = (int) ($responseStatus['code'] ?? 0);

if (!is_array($albumResponse) || $responseCode !== 200) {
    $errorMessage = is_scalar($responseStatus['message'] ?? null)
        ? (string) $responseStatus['message']
        : 'Daftar album tidak dapat dimuat.';
    $renderGalleryMessage($errorMessage, true);
    exit;
}

// Menormalkan metadata agar nilai yang tidak lengkap dari API tidak menyebabkan warning PHP.
$albumMetadata = is_array($albumResponse['metadata'] ?? null) ? $albumResponse['metadata'] : [];
$albumList = is_array($albumMetadata['list_album'] ?? null) ? $albumMetadata['list_album'] : [];
$pageCount = max(1, (int) ($albumMetadata['jumlah_halaman'] ?? 1));
$currentPage = min($page, $pageCount);

if ($albumList === []) {
    $renderGalleryMessage('Belum ada album untuk ditampilkan.');
} else {
    // Merender sampul album dengan data yang sudah divalidasi dan di-escape.
    echo '<div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">';
    echo '  <div class="row gy-4 isotope-container mb-4" data-aos="fade-up" data-aos-delay="200">';

    foreach ($albumList as $albumItem) {
        if (!is_array($albumItem)) {
            continue;
        }

        $albumNameRaw = is_scalar($albumItem['album'] ?? null) ? (string) $albumItem['album'] : '';
        $albumName = $escapeHtml($albumNameRaw);
        $galleryCount = $escapeHtml($albumItem['galeri'] ?? 0);
        $coverImage = is_scalar($albumItem['image'] ?? null)
            ? preg_replace('/\s+/', '', (string) $albumItem['image'])
            : '';
        $albumUrl = 'index.php?Page=Galeri&amp;album=' . rawurlencode($albumNameRaw);

        echo '<div class="col-lg-3 col-md-4 col-sm-6 col-6 mb-3 portfolio-item isotope-item">';
        echo '  <article class="bg_utama">';
        echo '      <a href="' . $albumUrl . '" aria-label="Buka album ' . $albumName . '">';
        echo '          <div class="post-img">';
        echo '              <img src="data:image/jpeg;base64,' . $escapeHtml($coverImage) . '" class="img-fluid zoomed_image" alt="Sampul album ' . $albumName . '" width="100%" loading="lazy">';
        echo '          </div>';
        echo '          <p class="post-category"><b class="text-white">' . $albumName . '</b></p>';
        echo '          <small class="mobile-text text-white"><i class="bi bi-image" aria-hidden="true"></i> ' . $galleryCount . ' Galeri</small><br>';
        echo '      </a>';
        echo '  </article>';
        echo '</div>';
    }

    echo '  </div>';

    // Menampilkan navigasi halaman hanya jika API menyediakan lebih dari satu halaman.
    if ($pageCount > 1) {
        echo '  <nav class="blog-pagination section" aria-label="Halaman album">';
        echo '      <div class="d-flex justify-content-center"><ul>';
        for ($pageNumber = 1; $pageNumber <= $pageCount; $pageNumber++) {
            $activeClass = $pageNumber === $currentPage ? ' class="page active" aria-current="page"' : ' class="page"';
            echo '<li><a href="javascript:void(0);"' . $activeClass . '>' . $pageNumber . '</a></li>';
        }
        echo '      </ul></div>';
        echo '  </nav>';
    }

    echo '</div>';
}
?>
<script>
    // Memuat halaman album yang dipilih tanpa meninggalkan halaman galeri.
    $(document).on('click', '.page', function () {
        const pageValue = $(this).text();
        $('#put_page').val(pageValue);
        FilterAlbum();
    });
</script>
