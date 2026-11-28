<?php
    if (empty($_GET['album'])) {
        $albumName = '';
    } else {
        $albumName = (string) $_GET['album'];
    }
    $albumNameHtml = htmlspecialchars($albumName, ENT_QUOTES, 'UTF-8');
?>
<section id="gallery-photos" class="home-section section gallery-page" aria-labelledby="gallery-photos-title">
    <div class="container">
        <header class="home-section-heading">
            <h2 id="gallery-photos-title"><i class="bi bi-images" aria-hidden="true"></i> Album &ldquo;<?php echo $albumNameHtml; ?>&rdquo;</h2>
            <p class="gallery-intro">Dokumentasi kegiatan dalam album ini.</p>
        </header>
        <div class="gallery-page-action">
            <a href="index.php?Page=Galeri" class="home-more-link"><i class="bi bi-chevron-left" aria-hidden="true"></i> Kembali ke Album</a>
        </div>
        <?php
            if ($albumName === '') {
                echo '<p class="gallery-empty-state" role="alert">Nama album tidak boleh kosong.</p>';
            } else {
                $NamaAlbumURL = str_replace(' ', '-', $albumName);
                $WebGaleri = json_decode(WebGaleri($url_server, $xtoken, $NamaAlbumURL), true);
                if (!isset($WebGaleri['response']['code']) || $WebGaleri['response']['code'] !== 200) {
                    $galleryError = htmlspecialchars((string) ($WebGaleri['response']['message'] ?? 'Terjadi kesalahan pada server.'), ENT_QUOTES, 'UTF-8');
                    echo '<p class="gallery-empty-state" role="alert">' . $galleryError . '</p>';
                } else {
                    $galleryItems = is_array($WebGaleri['metadata'] ?? null) ? $WebGaleri['metadata'] : [];
                    if (empty($galleryItems)) {
                        echo '<p class="gallery-empty-state">Belum ada foto dalam album ini.</p>';
                    } else {
        ?>
            <div class="row g-4 gallery-photo-grid">
                <?php foreach ($galleryItems as $galleryItem) {
                    $galleryName = htmlspecialchars((string) ($galleryItem['nama_galeri'] ?? 'Foto kegiatan'), ENT_QUOTES, 'UTF-8');
                    $galleryImage = htmlspecialchars((string) ($galleryItem['image'] ?? ''), ENT_QUOTES, 'UTF-8');
                    $galleryTimestamp = !empty($galleryItem['datetime']) ? strtotime($galleryItem['datetime']) : false;
                    $galleryDate = $galleryTimestamp !== false ? date('d/m/Y', $galleryTimestamp) : '';
                ?>
                    <div class="col-6 col-md-4 col-lg-3">
                        <article class="home-content-card gallery-photo-card">
                            <a href="<?php echo $galleryImage; ?>" title="<?php echo $galleryName; ?>" data-gallery="portfolio-gallery-branding" class="glightbox gallery-photo-link">
                                <img src="<?php echo $galleryImage; ?>" alt="<?php echo $galleryName; ?>" loading="lazy">
                            </a>
                            <div class="gallery-photo-caption">
                                <strong><?php echo $galleryName; ?></strong>
                                <?php if ($galleryDate !== '') { ?><span><i class="bi bi-calendar3" aria-hidden="true"></i> <?php echo htmlspecialchars($galleryDate, ENT_QUOTES, 'UTF-8'); ?></span><?php } ?>
                            </div>
                        </article>
                    </div>
                <?php } ?>
            </div>
        <?php
                    }
                }
            }
        ?>
    </div>
</section>
