<?php
    $eventLimit = 12;
    $pageValue = $_GET['page'] ?? 1;
    $eventPage = filter_var(is_scalar($pageValue) ? $pageValue : 1, FILTER_VALIDATE_INT);
    $eventPage = $eventPage !== false && $eventPage > 0 ? $eventPage : 1;
    $eventEscape = static function ($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    };

    $eventResponseRaw = ListEventFilter($url_server, $xtoken, $eventLimit + 1, $eventPage, 'DESC');
    $eventResponse = is_string($eventResponseRaw) ? json_decode($eventResponseRaw, true) : null;
    $eventStatus = is_array($eventResponse) && is_array($eventResponse['response'] ?? null)
        ? $eventResponse['response']
        : [];
    $eventMetadata = is_array($eventResponse['metadata'] ?? null) ? $eventResponse['metadata'] : [];
    $eventList = [];
    $eventTotal = 0;

    if ((int) ($eventStatus['code'] ?? 0) === 200) {
        if (array_is_list($eventMetadata)) {
            $eventList = $eventMetadata;
        } else {
            foreach (['list_event', 'event_list', 'events', 'data'] as $eventListKey) {
                if (is_array($eventMetadata[$eventListKey] ?? null)) {
                    $eventList = $eventMetadata[$eventListKey];
                    break;
                }
            }
        }

        foreach ([$eventMetadata, $eventResponse, is_array($eventResponse['pagination'] ?? null) ? $eventResponse['pagination'] : []] as $eventCountSource) {
            foreach (['jumlah_data', 'total_data', 'total', 'jumlah_event'] as $eventCountKey) {
                if (isset($eventCountSource[$eventCountKey]) && is_numeric($eventCountSource[$eventCountKey])) {
                    $eventTotal = max(0, (int) $eventCountSource[$eventCountKey]);
                    break 2;
                }
            }
        }
    }

    $eventHasMore = count($eventList) > $eventLimit;
    $eventList = array_slice($eventList, 0, $eventLimit);
    if ($eventTotal > 0) {
        $eventPageCount = (int) ceil($eventTotal / $eventLimit);
        $eventHasMore = $eventPage < $eventPageCount;
    } else {
        $eventPageCount = null;
    }
?>
<section id="event-list" class="home-section section login-page event-list-page" aria-labelledby="event-list-title">
    <div class="container">
        <header class="home-section-heading">
            <h2 id="event-list-title"><i class="bi bi-calendar-event" aria-hidden="true"></i> Event Runner&rsquo;s</h2>
            <p>Jelajahi event Kuningan Runner&rsquo;s dan lihat informasi pendaftarannya.</p>
        </header>
        <div class="home-section-action mb-4">
            <a href="index.php" class="home-more-link"><i class="bi bi-house" aria-hidden="true"></i> Beranda</a>
        </div>

        <?php if ((int) ($eventStatus['code'] ?? 0) !== 200) { ?>
            <p class="home-empty-state text-danger" role="alert">
                <?php echo $eventEscape($eventStatus['message'] ?? 'Daftar event tidak dapat dimuat. Silakan coba kembali.'); ?>
            </p>
        <?php } elseif (empty($eventList)) { ?>
            <p class="home-empty-state" role="status">Belum ada event untuk ditampilkan.</p>
        <?php } else { ?>
            <div class="row g-4 event-list-grid">
                <?php foreach ($eventList as $event) {
                    if (!is_array($event)) {
                        continue;
                    }
                    $eventId = is_scalar($event['id_event'] ?? null) ? (string) $event['id_event'] : '';
                    $eventName = $eventEscape($event['nama_event'] ?? 'Event');
                    $eventPoster = trim(is_scalar($event['poster_event'] ?? null) ? (string) $event['poster_event'] : '');
                    if ($eventPoster !== '' && strpos($eventPoster, 'data:image/') !== 0 && !filter_var($eventPoster, FILTER_VALIDATE_URL) && strpos($eventPoster, 'assets/') !== 0) {
                        $eventPoster = 'data:image/jpeg;base64,' . preg_replace('/\s+/', '', $eventPoster);
                    }
                    $eventDateRaw = is_scalar($event['tanggal_mulai'] ?? null) ? (string) $event['tanggal_mulai'] : '';
                    $eventDateTimestamp = $eventDateRaw !== '' ? strtotime($eventDateRaw) : false;
                    $eventDate = $eventDateTimestamp !== false ? date('d F Y', $eventDateTimestamp) : 'Tanggal menyusul';
                    $eventState = $eventDateTimestamp !== false && $eventDateTimestamp >= time() ? 'Akan datang' : 'Selesai';
                ?>
                    <div class="col-12 col-sm-6 col-lg-4 d-flex">
                        <?php if ($eventId !== '') { ?>
                            <a class="home-content-card home-event-card w-100" href="index.php?Page=DetailEvent&amp;id=<?php echo rawurlencode($eventId); ?>">
                        <?php } else { ?>
                            <article class="home-content-card home-event-card w-100">
                        <?php } ?>
                                <div class="home-event-poster" aria-label="Poster <?php echo $eventName; ?>">
                                    <?php if ($eventPoster !== '') { ?>
                                        <img src="<?php echo $eventEscape($eventPoster); ?>" alt="Poster <?php echo $eventName; ?>" loading="lazy">
                                    <?php } else { ?>
                                        <span class="home-poster-fallback"><i class="bi bi-image" aria-hidden="true"></i><span>Poster tidak tersedia</span></span>
                                    <?php } ?>
                                </div>
                                <div class="home-card-details">
                                    <strong><?php echo $eventName; ?></strong>
                                    <span><i class="bi bi-calendar3" aria-hidden="true"></i> <?php echo $eventEscape($eventDate); ?></span>
                                    <span class="home-card-status"><i class="bi bi-info-circle" aria-hidden="true"></i> <?php echo $eventState; ?></span>
                                </div>
                        <?php if ($eventId !== '') { ?>
                            </a>
                        <?php } else { ?>
                            </article>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>

            <?php if ($eventPage > 1 || $eventHasMore) { ?>
                <nav class="event-list-pagination d-flex align-items-center justify-content-center gap-3 mt-4" aria-label="Navigasi halaman event">
                    <?php if ($eventPage > 1) { ?>
                        <a class="home-more-link" href="index.php?Page=Event&amp;page=<?php echo $eventPage - 1; ?>"><i class="bi bi-chevron-left" aria-hidden="true"></i> Sebelumnya</a>
                    <?php } ?>
                    <span class="text-dark" aria-current="page">
                        Halaman <?php echo number_format($eventPage, 0, ',', '.'); ?><?php if ($eventPageCount !== null) { ?> dari <?php echo number_format($eventPageCount, 0, ',', '.'); ?><?php } ?>
                    </span>
                    <?php if ($eventHasMore) { ?>
                        <a class="home-more-link" href="index.php?Page=Event&amp;page=<?php echo $eventPage + 1; ?>">Berikutnya <i class="bi bi-chevron-right" aria-hidden="true"></i></a>
                    <?php } ?>
                </nav>
            <?php } ?>
        <?php } ?>
    </div>
</section>
