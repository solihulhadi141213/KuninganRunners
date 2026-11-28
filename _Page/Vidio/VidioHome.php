<?php
// Memuat video terbaru untuk section beranda.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
include '../../_Config/Connection.php';
include '../../_Config/GlobalFunction.php';

$tokenRaw = $_SESSION['xtoken'] ?? '';
$token = is_scalar($tokenRaw) ? (string) $tokenRaw : '';
if ($token === '') {
    echo '<div class="card mb-3"><div class="card-body text-center text-danger"><small>Tidak Ada Sesi Token</small></div></div>';
    return;
}

// Batasi pagination ke angka positif sebelum memanggil API.
$limitInput = $_POST['limit'] ?? 4;
$pageInput = $_POST['page'] ?? 1;
$limit = is_scalar($limitInput) && filter_var($limitInput, FILTER_VALIDATE_INT) !== false
    ? max(1, min(24, (int) $limitInput)) : 4;
$page = is_scalar($pageInput) && filter_var($pageInput, FILTER_VALIDATE_INT) !== false
    ? max(1, (int) $pageInput) : 1;
$rawResponse = WebListVidio($url_server, $token, $limit, $page, 'datetime', 'DESC');
$videoResponse = is_string($rawResponse) ? json_decode($rawResponse, true) : null;
$videoStatus = is_array($videoResponse['response'] ?? null) ? $videoResponse['response'] : [];
$metadata = is_array($videoResponse['metadata'] ?? null) ? $videoResponse['metadata'] : [];
$videos = is_array($metadata['list_vidio'] ?? null) ? $metadata['list_vidio'] : [];

if (!is_array($videoResponse) || (int) ($videoStatus['code'] ?? 0) !== 200) {
    $error = htmlspecialchars((string) ($videoStatus['message'] ?? 'Daftar video tidak dapat dimuat.'), ENT_QUOTES, 'UTF-8');
    echo '<div class="card mb-3"><div class="card-body text-center text-danger"><small>' . $error . '</small></div></div>';
} elseif ($videos === []) {
    echo '<div class="card mb-3"><div class="card-body text-center text-danger"><small>Belum Ada Data Yang Ditampilkan</small></div></div>';
} else {
    foreach ($videos as $video) {
        if (!is_array($video)) {
            continue;
        }
        $id = is_scalar($video['id_web_vidio'] ?? null) ? (string) $video['id_web_vidio'] : '';
        $title = htmlspecialchars((string) ($video['title_vidio'] ?? ''), ENT_QUOTES, 'UTF-8');
        $thumbnail = htmlspecialchars((string) ($video['thumbnail'] ?? ''), ENT_QUOTES, 'UTF-8');
        $dateValue = is_scalar($video['datetime'] ?? null) ? (string) $video['datetime'] : '';
        $timestamp = $dateValue !== '' ? strtotime($dateValue) : false;
        $dateLabel = $timestamp !== false ? date('d/m/Y', $timestamp) : '';
        ?>
        <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-12 col-sm-12 col-6 d-flex align-items-stretch mb-4" data-aos="fade-up" data-aos-delay="100">
            <a href="javascript:void(0);" class="team-member" data-bs-toggle="modal" data-bs-target="#ModalDetailVidio" data-id="<?php echo htmlspecialchars($id, ENT_QUOTES, 'UTF-8'); ?>">
                <div class="member-img"><img src="<?php echo $thumbnail; ?>" class="img-fluid" alt=""></div>
                <div class="member-info"><?php echo $title; ?><span><?php echo htmlspecialchars($dateLabel, ENT_QUOTES, 'UTF-8'); ?></span></div>
            </a>
        </div>
        <?php
    }
}
?>
