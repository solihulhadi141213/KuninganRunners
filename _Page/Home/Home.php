<?php
  // Memuat ringkasan konten beranda dari backend.
  $WebSummaryReq = WebSummary($url_server, $xtoken);
  $WebSummary = json_decode($WebSummaryReq, true);

  if (!isset($WebSummary['response']['code']) || $WebSummary['response']['code'] !== 200) {
    echo '<div class="container py-5"><p role="alert">Terjadi Kesalahan Koneksi Data Dengan Server</p></div>';
  } else {
    // Menyiapkan daftar agar halaman tetap dapat dirender ketika salah satu data kosong.
    $homeMetadata = $WebSummary['metadata'] ?? [];
    $homeEventCount = count(is_array($homeMetadata['event_list_all'] ?? null) ? $homeMetadata['event_list_all'] : []);
    $homeEventLimit = 9;
    $eventFilterResponse = json_decode(ListEventFilter($url_server, $xtoken, $homeEventLimit, 1, 'DESC'), true);
    $homeEvents = (isset($eventFilterResponse['response']['code']) && $eventFilterResponse['response']['code'] === 200 && is_array($eventFilterResponse['metadata'] ?? null))
      ? array_slice($eventFilterResponse['metadata'], 0, $homeEventLimit)
      : [];
    $homeMembers = is_array($homeMetadata['list_member'] ?? null) ? $homeMetadata['list_member'] : [];
    $homeProducts = is_array($homeMetadata['list_barang'] ?? null) ? $homeMetadata['list_barang'] : [];
    $homePartners = is_array($homeMetadata['medsos'] ?? null) ? $homeMetadata['medsos'] : [];
    $albumResponse = json_decode(WebAlbum($url_server, $xtoken, 1, 9), true);
    $albumMetadata = is_array($albumResponse['metadata'] ?? null) ? $albumResponse['metadata'] : [];
    $homeAlbums = is_array($albumMetadata['list_album'] ?? null) ? array_slice($albumMetadata['list_album'], 0, 9) : [];
    $homeTestimonials = is_array($homeMetadata['testimoni_list'] ?? null) ? $homeMetadata['testimoni_list'] : [];
    $homeFaqs = is_array($homeMetadata['faq_list'] ?? null) ? $homeMetadata['faq_list'] : [];
    $homeEscape = static function ($value) {
      return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    };
?>
  <!-- Hero menyambut pengunjung dan menampilkan identitas komunitas. -->
  <section id="hero" class="home-hero section">
    <div class="container home-hero-content">
      <p class="home-welcome">Wilujeng Sumping</p>
      <h1>Kuningan Runner&rsquo;s</h1>
    </div>
  </section>

  <!-- Statistik menggunakan jumlah item pada daftar ringkasan yang dikirim backend. -->
  <section class="home-statistics section" aria-label="Ringkasan komunitas">
    <div class="container home-statistics-grid">
      <div class="home-statistic"><i class="bi bi-calendar-event" aria-hidden="true"></i><div><span>Event</span><strong><?php echo number_format($homeEventCount, 0, ',', '.'); ?></strong></div></div>
      <div class="home-statistic"><i class="bi bi-people" aria-hidden="true"></i><div><span>Personel</span><strong><?php echo number_format(count($homeMembers), 0, ',', '.'); ?></strong></div></div>
      <div class="home-statistic"><i class="bi bi-star" aria-hidden="true"></i><div><span>Partnership</span><strong><?php echo number_format(count($homePartners), 0, ',', '.'); ?></strong></div></div>
      <div class="home-statistic"><i class="bi bi-bag" aria-hidden="true"></i><div><span>Merchandise</span><strong><?php echo number_format(count($homeProducts), 0, ',', '.'); ?></strong></div></div>
    </div>
  </section>

  <!-- Kartu event memakai hasil filter backend yang sudah dibatasi sembilan data. -->
  <section id="event" class="home-section section">
    <div class="container home-section-heading"><h2>Event Runner&rsquo;s</h2></div>
    <div class="container">
      <div class="swiper init-swiper home-event-swiper">
        <script type="application/json" class="swiper-config">{"loop":false,"speed":550,"spaceBetween":24,"watchSlidesProgress":true,"slidesPerView":1,"pagination":{"el":".home-event-pagination","clickable":true},"breakpoints":{"576":{"slidesPerView":2},"992":{"slidesPerView":3}}}</script>
        <div class="swiper-wrapper">
        <?php foreach ($homeEvents as $event) {
          $eventId = $homeEscape($event['id_event'] ?? '');
          $eventName = $homeEscape($event['nama_event'] ?? 'Event');
          $eventDate = !empty($event['tanggal_mulai']) ? date('d F Y', strtotime($event['tanggal_mulai'])) : 'Tanggal menyusul';
          $eventStatus = !empty($event['tanggal_mulai']) && strtotime($event['tanggal_mulai']) >= time() ? 'Akan datang' : 'Selesai';
          $eventPoster = $homeEscape($event['poster_event'] ?? '');
        ?>
          <div class="swiper-slide">
            <a class="home-content-card home-event-card" href="index.php?Page=DetailEvent&amp;id=<?php echo $eventId; ?>">
              <div class="home-event-poster" aria-label="Poster <?php echo $eventName; ?>"><?php if ($eventPoster !== '') { ?><img src="<?php echo $eventPoster; ?>" alt="Poster <?php echo $eventName; ?>" loading="lazy"><?php } else { ?><span class="home-poster-fallback"><i class="bi bi-image" aria-hidden="true"></i><span>Poster tidak tersedia</span></span><?php } ?></div>
              <div class="home-card-details"><strong><?php echo $eventName; ?></strong><span><i class="bi bi-calendar3" aria-hidden="true"></i> <?php echo $homeEscape($eventDate); ?></span><span class="home-card-status"><i class="bi bi-info-circle" aria-hidden="true"></i> <?php echo $eventStatus; ?></span></div>
            </a>
          </div>
        <?php } ?>
        <?php if (empty($homeEvents)) { ?><div class="swiper-slide home-event-empty-slide"><p class="home-empty-state">Belum ada event untuk ditampilkan.</p></div><?php } ?>
        </div>
        <div class="swiper-pagination home-event-pagination"></div>
      </div>
      <div class="home-section-action"><a href="index.php?Page=RiwayatEvent" class="home-more-link">Read More</a></div>
    </div>
  </section>

  <!-- Merchandise memakai foto dan harga yang disediakan backend. -->
  <section id="product" class="home-section section">
    <div class="container home-section-heading"><h2>Merch</h2></div>
    <div class="container">
      <div class="swiper init-swiper home-product-swiper">
        <script type="application/json" class="swiper-config">{"loop":false,"speed":550,"spaceBetween":24,"slidesPerView":1,"pagination":{"el":".home-product-pagination","clickable":true},"breakpoints":{"576":{"slidesPerView":2},"992":{"slidesPerView":3}}}</script>
        <div class="swiper-wrapper">
        <?php foreach ($homeProducts as $product) {
          $productId = $homeEscape($product['id_barang'] ?? '');
          $productName = $homeEscape($product['nama_barang'] ?? 'Merchandise');
          $productPrice = 'Rp ' . number_format((float) ($product['harga'] ?? 0), 0, ',', '.');
          $productImage = resizeImage($product['image'] ?? '', 500, 500);
        ?>
          <div class="swiper-slide">
            <a class="home-content-card home-product-card" href="index.php?Page=DetailMerch&amp;id=<?php echo $productId; ?>">
              <div class="home-product-image"><img src="data:image/jpeg;base64,<?php echo $homeEscape($productImage); ?>" alt="<?php echo $productName; ?>" loading="lazy"></div>
              <div class="home-product-details"><div><strong><?php echo $productPrice; ?></strong><span><?php echo $productName; ?></span></div><span class="home-product-action">Lihat</span></div>
            </a>
          </div>
        <?php } ?>
        <?php if (empty($homeProducts)) { ?><div class="swiper-slide home-product-empty-slide"><p class="home-empty-state">Belum ada merchandise untuk ditampilkan.</p></div><?php } ?>
        </div>
        <div class="swiper-pagination home-product-pagination"></div>
      </div>
      <div class="home-section-action"><a href="index.php?Page=Merch" class="home-more-link">Read More</a></div>
    </div>
  </section>

  <!-- Informasi komunitas, FAQ, sejarah singkat, dan kontak disusun dalam tiga panel. -->
  <section id="about" class="home-section section home-about-section">
    <div class="container home-section-heading"><h2>About Us</h2></div>
    <div class="container">
      <div class="row g-4 home-about-grid">
        <div class="col-12 col-lg-4"><article id="faq" class="home-about-card home-faq-card"><h3>Frequently Asked Questions</h3>
          <?php if (!empty($homeFaqs)) { ?><div class="home-faq-list">
            <?php foreach ($homeFaqs as $faq) { ?><details><summary><?php echo $homeEscape($faq['pertanyaan'] ?? ''); ?></summary><p><?php echo $homeEscape($faq['jawaban'] ?? ''); ?></p></details><?php } ?>
          </div><?php } else { ?><p class="home-about-copy">Informasi pertanyaan yang sering diajukan akan ditampilkan di sini.</p><?php } ?>
        </article></div>
        <div class="col-12 col-lg-4"><article class="home-about-card home-history-card"><h3>Sejarah</h3><img class="home-about-image" src="assets/img/hero.png" alt="Ilustrasi komunitas lari" loading="lazy"><h4><?php echo $homeEscape($tentang_judul ?? 'Kuningan Runners'); ?></h4><div class="home-about-copy"><?php echo $homeEscape(html_entity_decode(strip_tags((string) ($tentang_preview ?? '')), ENT_QUOTES, 'UTF-8')); ?></div></article></div>
        <div class="col-12 col-lg-4"><article id="call-to-action" class="home-about-card home-contact-card"><h3>Kontak Kami</h3><div class="home-contact-location"><i class="bi bi-geo-alt" aria-hidden="true"></i><span><?php echo $homeEscape($kontak_alamat ?? ''); ?></span></div><address><strong>Alamat</strong><br><?php echo $homeEscape($kontak_alamat ?? ''); ?><br><strong>Email</strong><br><?php echo $homeEscape($kontak_email ?? ''); ?><br><strong>Telepon</strong><br><?php echo $homeEscape($kontak_telepon ?? ''); ?></address>
          <div class="home-social-links" aria-label="Media sosial">
            <?php foreach ($homePartners as $social) { $socialName = $homeEscape($social['nama_medsos'] ?? 'Media sosial'); $socialUrl = $homeEscape($social['url_medsos'] ?? '#'); $socialLogo = $social['logo'] ?? ''; ?><a href="<?php echo $socialUrl; ?>" title="<?php echo $socialName; ?>" target="_blank" rel="noopener noreferrer"><img src="<?php echo $homeEscape($socialLogo); ?>" alt="<?php echo $socialName; ?>" loading="lazy"></a><?php } ?>
          </div>
        </article></div>
      </div>
    </div>
  </section>

  <!-- Album menampilkan foto sampul dokumentasi dari backend. -->
  <section id="blog-posts" class="home-section section">
    <div class="container home-section-heading"><h2>Gallery</h2></div>
    <div class="container">
      <div class="swiper init-swiper home-gallery-swiper">
        <script type="application/json" class="swiper-config">{"loop":false,"speed":550,"spaceBetween":24,"slidesPerView":1,"pagination":{"el":".home-gallery-pagination","clickable":true},"breakpoints":{"576":{"slidesPerView":2},"992":{"slidesPerView":3}}}</script>
        <div class="swiper-wrapper">
        <?php foreach ($homeAlbums as $album) { $albumName = $homeEscape($album['album'] ?? 'Album'); $albumImage = trim((string) ($album['image'] ?? '')); if ($albumImage !== '' && strpos($albumImage, 'data:image/') !== 0) { $albumImage = 'data:image/jpeg;base64,' . preg_replace('/\\s+/', '', $albumImage); } ?>
          <div class="swiper-slide"><a class="home-content-card home-album-card" href="index.php?Page=Galeri&amp;album=<?php echo rawurlencode((string) ($album['album'] ?? '')); ?>"><img src="<?php echo $homeEscape($albumImage); ?>" alt="Dokumentasi <?php echo $albumName; ?>" loading="lazy"><span><?php echo $albumName; ?></span></a></div>
        <?php } ?>
        <?php if (empty($homeAlbums)) { ?><div class="swiper-slide"><p class="home-empty-state">Belum ada album untuk ditampilkan.</p></div><?php } ?>
        </div>
        <div class="swiper-pagination home-gallery-pagination"></div>
      </div>
      <div class="home-section-action"><a href="index.php?Page=Galeri" class="home-more-link">Read More</a></div>
    </div>
  </section>

  <!-- Testimoni memanfaatkan modal komentar yang sudah tersedia pada halaman beranda. -->
  <section id="testimonials" class="home-section section home-testimonials">
    <div class="container home-section-heading"><h2>Testimoni</h2></div>
    <div class="container"><div class="swiper init-swiper">
      <script type="application/json" class="swiper-config">{"loop":true,"speed":600,"autoplay":{"delay":5000},"slidesPerView":1,"spaceBetween":24,"pagination":{"el":".home-testimonial-pagination","clickable":true},"breakpoints":{"768":{"slidesPerView":2},"1200":{"slidesPerView":3}}}</script>
      <div class="swiper-wrapper">
        <?php foreach ($homeTestimonials as $testimonial) { $testimonialId = $homeEscape($testimonial['id_web_testimoni'] ?? ''); $testimonialName = $homeEscape($testimonial['nama'] ?? 'Member'); $testimonialPhoto = $testimonial['foto_profil'] ?? ''; if (empty($testimonialPhoto)) { $testimonialPhoto = 'assets/img/No-Image.png'; } ?>
          <div class="swiper-slide"><article class="home-testimonial-item"><img src="<?php echo $homeEscape($testimonialPhoto); ?>" alt="Foto <?php echo $testimonialName; ?>" loading="lazy"><h3><?php echo $testimonialName; ?></h3><div class="home-rating" aria-label="Penilaian <?php echo (int) ($testimonial['penilaian'] ?? 0); ?> dari 5">
            <?php for ($rating = 1; $rating <= (int) ($testimonial['penilaian'] ?? 0); $rating++) { ?><i class="bi bi-star-fill" aria-hidden="true"></i><?php } ?>
          </div><button type="button" class="home-testimonial-button" data-bs-toggle="modal" data-bs-target="#ModalDetailTestimoni" data-id="<?php echo $testimonialId; ?>">Baca Komentar</button></article></div>
        <?php } ?>
        <?php if (empty($homeTestimonials)) { ?><div class="swiper-slide"><p class="home-empty-state">Belum ada testimoni untuk ditampilkan.</p></div><?php } ?>
      </div><div class="swiper-pagination home-testimonial-pagination"></div>
    </div>
      <div class="home-section-action"><a href="index.php?Page=Testimoni" class="home-more-link">Read More</a></div>
    </div>
  </section>

<?php } ?>
