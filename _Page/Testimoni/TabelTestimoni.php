<?php
    session_start();
    include "../../_Config/Connection.php";
    include "../../_Config/GlobalFunction.php";

    $escapeHtml = static function ($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    };

    if (empty($_SESSION['xtoken'])) {
        echo '<p class="home-empty-state text-danger" role="alert">Sesi akses tidak tersedia. Muat ulang halaman dan coba kembali.</p>';
    } else {
        $pageRaw = $_POST['page'] ?? 1;
        $pageInput = filter_var(is_scalar($pageRaw) ? $pageRaw : 1, FILTER_VALIDATE_INT);
        $page = max(1, $pageInput === false ? 1 : $pageInput);
        $limit = 8;
        $testimoniResponse = WebTestimoni($url_server, $_SESSION['xtoken'], $page, $limit);
        $testimoniData = is_string($testimoniResponse) ? json_decode($testimoniResponse, true) : null;
        $responseStatus = is_array($testimoniData['response'] ?? null) ? $testimoniData['response'] : [];

        if (!is_array($testimoniData) || (int) ($responseStatus['code'] ?? 0) !== 200) {
            $errorMessage = $escapeHtml($responseStatus['message'] ?? 'Daftar testimoni tidak dapat dimuat.');
            echo '<p class="home-empty-state text-danger" role="alert">'.$errorMessage.'</p>';
        } else {
            $metadata = is_array($testimoniData['metadata'] ?? null) ? $testimoniData['metadata'] : [];
            $jumlahTestimoni = max(0, (int) ($metadata['jumlah_testimoni'] ?? 0));
            $jumlahHalaman = max(1, (int) ($metadata['jumlah_halaman'] ?? 1));
            $page = min($page, $jumlahHalaman);
            $testimoniList = is_array($metadata['testimoni_list'] ?? null) ? $metadata['testimoni_list'] : [];

            if ($jumlahTestimoni === 0 || empty($testimoniList)) {
                echo '<p class="home-empty-state">Belum ada testimoni untuk ditampilkan.</p>';
            } else {
?>
                <div class="row g-4 mb-4">
                    <?php foreach ($testimoniList as $testimoni) {
                        if (!is_array($testimoni)) {
                            continue;
                        }
                        $testimoniId = $escapeHtml($testimoni['id_web_testimoni'] ?? '');
                        $memberName = $escapeHtml($testimoni['nama'] ?? 'Member');
                        $photoRaw = $testimoni['foto_profil'] ?? '';
                        $photo = trim(is_scalar($photoRaw) ? (string) $photoRaw : '');
                        if ($photo === '') {
                            $photo = 'assets/img/No-Image.png';
                        }
                        $photo = $escapeHtml($photo);
                        $rating = min(5, max(0, (int) ($testimoni['penilaian'] ?? 0)));
                        $dateRaw = $testimoni['datetime'] ?? '';
                        $timestamp = is_scalar($dateRaw) && $dateRaw !== '' ? strtotime((string) $dateRaw) : false;
                        $dateLabel = $timestamp !== false ? date('d M Y, H:i', $timestamp) : 'Tanggal tidak tersedia';
                    ?>
                        <div class="col-12 col-sm-6 col-lg-3 d-flex">
                            <article class="home-about-card h-auto justify-content-center text-center">
                                <img src="<?php echo $photo; ?>" class="rounded-circle mb-3 mx-auto" width="96" height="96" alt="Foto <?php echo $memberName; ?>" loading="lazy">
                                <h3><?php echo $memberName; ?></h3>
                                <p class="text-secondary mb-2"><i class="bi bi-calendar3" aria-hidden="true"></i> <?php echo $escapeHtml($dateLabel); ?></p>
                                <div class="home-rating mb-2" aria-label="Penilaian <?php echo $rating; ?> dari 5">
                                    <?php for ($star = 0; $star < $rating; $star++) { ?><i class="bi bi-star-fill" aria-hidden="true"></i><?php } ?>
                                </div>
                                <button type="button" class="home-testimonial-button" data-bs-toggle="modal" data-bs-target="#ModalDetailTestimoni" data-id="<?php echo $testimoniId; ?>">
                                    Baca komentar
                                </button>
                            </article>
                        </div>
                    <?php } ?>
                </div>

                <?php if ($jumlahHalaman > 1) {
                    $visiblePageCount = 5;
                    $firstVisiblePage = max(1, $page - 2);
                    $lastVisiblePage = min($jumlahHalaman, $firstVisiblePage + $visiblePageCount - 1);
                    $firstVisiblePage = max(1, $lastVisiblePage - $visiblePageCount + 1);
                ?>
                    <nav class="mt-4" aria-label="Navigasi halaman testimoni">
                        <ul class="pagination pagination-sm justify-content-center flex-wrap mb-0">
                            <li class="page-item<?php echo $page <= 1 ? ' disabled' : ''; ?>">
                                <button type="button" class="page-link page" data-page="<?php echo max(1, $page - 1); ?>" aria-label="Halaman sebelumnya" <?php echo $page <= 1 ? 'disabled' : ''; ?>>
                                    <i class="bi bi-chevron-left" aria-hidden="true"></i>
                                </button>
                            </li>
                            <?php if ($firstVisiblePage > 1) { ?>
                                <li class="page-item"><button type="button" class="page-link page" data-page="1">1</button></li>
                                <?php if ($firstVisiblePage > 2) { ?><li class="page-item disabled"><span class="page-link">&hellip;</span></li><?php } ?>
                            <?php } ?>
                            <?php for ($visiblePage = $firstVisiblePage; $visiblePage <= $lastVisiblePage; $visiblePage++) { ?>
                                <li class="page-item<?php echo $visiblePage === $page ? ' active' : ''; ?>">
                                    <?php if ($visiblePage === $page) { ?>
                                        <span class="page-link" aria-current="page"><?php echo $visiblePage; ?></span>
                                    <?php } else { ?>
                                        <button type="button" class="page-link page" data-page="<?php echo $visiblePage; ?>"><?php echo $visiblePage; ?></button>
                                    <?php } ?>
                                </li>
                            <?php } ?>
                            <?php if ($lastVisiblePage < $jumlahHalaman) { ?>
                                <?php if ($lastVisiblePage < $jumlahHalaman - 1) { ?><li class="page-item disabled"><span class="page-link">&hellip;</span></li><?php } ?>
                                <li class="page-item"><button type="button" class="page-link page" data-page="<?php echo $jumlahHalaman; ?>"><?php echo $jumlahHalaman; ?></button></li>
                            <?php } ?>
                            <li class="page-item<?php echo $page >= $jumlahHalaman ? ' disabled' : ''; ?>">
                                <button type="button" class="page-link page" data-page="<?php echo min($jumlahHalaman, $page + 1); ?>" aria-label="Halaman berikutnya" <?php echo $page >= $jumlahHalaman ? 'disabled' : ''; ?>>
                                    <i class="bi bi-chevron-right" aria-hidden="true"></i>
                                </button>
                            </li>
                        </ul>
                    </nav>
                <?php } ?>
<?php
            }
        }
    }
?>
