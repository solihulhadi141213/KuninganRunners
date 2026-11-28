<?php
    $memberCanViewHistory = !empty($_SESSION['id_member_login'])
        && !empty($_SESSION['login_expired'])
        && $_SESSION['login_expired'] >= date('Y-m-d H:i:s');

    if (!$memberCanViewHistory) {
        $_SESSION['url_back'] = 'index.php?Page=RiwayatEvent';
        include "_Page/Profil/no_access_member.php";
    } else {
        $historyEmail = validateAndSanitizeInput($_SESSION['email'] ?? '');
        $historyMemberId = validateAndSanitizeInput($_SESSION['id_member_login']);
        $historyResponseRaw = RiwayatEventMember($url_server, $xtoken, $historyEmail, $historyMemberId);
        $historyResponse = is_string($historyResponseRaw) ? json_decode($historyResponseRaw, true) : null;
        $historyStatus = is_array($historyResponse['response'] ?? null) ? $historyResponse['response'] : [];
        $historyCode = (int) ($historyStatus['code'] ?? 0);
        $historyItems = ($historyCode === 200 && is_array($historyResponse['metadata'] ?? null))
            ? $historyResponse['metadata']
            : [];
?>
<section id="event-history" class="home-section login-page" aria-label="Riwayat pendaftaran event">
    <div class="container">
        <header class="login-heading">
            <h1><i class="bi bi-clock-history" aria-hidden="true"></i> Riwayat Event</h1>
            <p>Daftar event yang pernah Anda ikuti.</p>
        </header>
        <?php if ($historyCode !== 200) {
            $historyError = htmlspecialchars((string) ($historyStatus['message'] ?? 'Riwayat event tidak dapat dimuat.'), ENT_QUOTES, 'UTF-8');
        ?>
            <p class="home-empty-state text-danger" role="alert"><?php echo $historyError; ?></p>
        <?php } elseif (empty($historyItems)) { ?>
            <p class="home-empty-state">Anda belum memiliki riwayat pendaftaran event.</p>
        <?php } else { ?>
            <div class="row g-4">
                <?php foreach ($historyItems as $historyItem) {
                    if (!is_array($historyItem)) {
                        continue;
                    }
                    $historyEvent = is_array($historyItem['event'] ?? null) ? $historyItem['event'] : [];
                    $historyCategory = is_array($historyItem['kategori'] ?? null) ? $historyItem['kategori'] : [];
                    $historyEventIdRaw = (string) ($historyEvent['id_event'] ?? '');
                    $historyEventId = rawurlencode($historyEventIdRaw);
                    $historyEventName = htmlspecialchars((string) ($historyEvent['nama_event'] ?? 'Event'), ENT_QUOTES, 'UTF-8');
                    $historyCategoryName = htmlspecialchars((string) ($historyCategory['kategori'] ?? 'Kategori belum tersedia'), ENT_QUOTES, 'UTF-8');
                    $eventDateRaw = $historyEvent['tanggal_mulai'] ?? '';
                    $eventDate = is_scalar($eventDateRaw) && $eventDateRaw !== '' ? strtotime((string) $eventDateRaw) : false;
                    $registrationDateRaw = $historyItem['datetime'] ?? '';
                    $registrationDate = is_scalar($registrationDateRaw) && $registrationDateRaw !== '' ? strtotime((string) $registrationDateRaw) : false;
                    $eventDateLabel = $eventDate !== false ? date('d M Y', $eventDate) : 'Tanggal menyusul';
                    $registrationDateLabel = $registrationDate !== false ? date('d M Y, H:i', $registrationDate) : 'Tanggal tidak tersedia';
                    $registrationFeeRaw = $historyCategory['biaya_pendaftaran'] ?? 0;
                    $registrationFeeAmount = is_numeric($registrationFeeRaw) ? (float) $registrationFeeRaw : 0;
                    $registrationFeeLabel = $registrationFeeAmount > 0
                        ? 'Rp ' . number_format($registrationFeeAmount, 0, ',', '.')
                        : 'Gratis';
                ?>
                    <div class="col-12 col-md-6 col-lg-4 d-flex">
                        <article class="home-about-card h-auto w-100">
                            <h3><?php echo $historyEventName; ?></h3>
                            <div class="d-flex justify-content-between gap-3 py-2 border-bottom">
                                <span class="text-secondary"><i class="bi bi-calendar3" aria-hidden="true"></i> Pelaksanaan</span>
                                <span class="text-dark text-end"><?php echo htmlspecialchars($eventDateLabel, ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <div class="d-flex justify-content-between gap-3 py-2 border-bottom">
                                <span class="text-secondary"><i class="bi bi-calendar-check" aria-hidden="true"></i> Tanggal daftar</span>
                                <span class="text-dark text-end"><?php echo htmlspecialchars($registrationDateLabel, ENT_QUOTES, 'UTF-8'); ?></span>
                            </div>
                            <div class="d-flex justify-content-between gap-3 py-2 border-bottom">
                                <span class="text-secondary"><i class="bi bi-tag" aria-hidden="true"></i> Kategori</span>
                                <span class="text-dark text-end"><?php echo $historyCategoryName; ?></span>
                            </div>
                            <div class="d-flex justify-content-between gap-3 py-2 mb-3">
                                <span class="text-secondary"><i class="bi bi-cash-coin" aria-hidden="true"></i> Biaya</span>
                                <strong class="text-dark text-end"><?php echo htmlspecialchars($registrationFeeLabel, ENT_QUOTES, 'UTF-8'); ?></strong>
                            </div>
                            <?php if ($historyEventIdRaw !== '') { ?>
                                <a class="btn btn-primary btn-sm mt-auto align-self-start" href="index.php?Page=DetailPendaftaranEvent&amp;id=<?php echo $historyEventId; ?>">
                                    <i class="bi bi-arrow-right-circle" aria-hidden="true"></i> Lihat pendaftaran
                                </a>
                            <?php } else { ?>
                                <span class="text-secondary mt-auto">Detail event tidak tersedia.</span>
                            <?php } ?>
                        </article>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
</section>
<?php } ?>
