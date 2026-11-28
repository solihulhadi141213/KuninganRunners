<?php
// Menyiapkan sesi dan zona waktu untuk permintaan detail testimoni dari modal.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
date_default_timezone_set('Asia/Jakarta');

// Menyiapkan fungsi escape agar teks API aman untuk konteks HTML.
$escapeHtml = static function ($value): string {
    return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES, 'UTF-8');
};

// Memvalidasi ID sebelum meminta detail testimoni ke backend.
$testimonialIdInput = $_POST['id_web_testimoni'] ?? '';
if (!is_scalar($testimonialIdInput) || trim((string) $testimonialIdInput) === '') {
    echo '<div class="row"><div class="col-md-12 text-center"><small class="text-danger"><i>Tidak Ada ID Testimoni Yang Dipilih!</i></small></div></div>';
    exit;
}

include '../../_Config/Connection.php';
include '../../_Config/GlobalFunction.php';

// Menggunakan token sesi yang aktif atau memperbaruinya bila masa berlaku habis.
$xtoken = '';
$datetimeExpired = '';
$sessionExpiry = $_SESSION['datetime_expired'] ?? '';
$sessionToken = $_SESSION['xtoken'] ?? '';
if (is_scalar($sessionExpiry)
    && is_scalar($sessionToken)
    && (string) $sessionToken !== ''
    && (string) $sessionExpiry > date('Y-m-d H:i:s')) {
    $xtoken = (string) $sessionToken;
    $datetimeExpired = (string) $sessionExpiry;
} else {
    $tokenResponseRaw = GenerateXtoken($url_server, $user_key_server, $password_server);
    $tokenResponse = is_string($tokenResponseRaw) ? json_decode($tokenResponseRaw, true) : null;
    $tokenStatus = is_array($tokenResponse['response'] ?? null) ? $tokenResponse['response'] : [];
    $tokenMetadata = is_array($tokenResponse['metadata'] ?? null) ? $tokenResponse['metadata'] : [];

    if (is_array($tokenResponse) && (int) ($tokenStatus['code'] ?? 0) === 200) {
        $xtoken = is_scalar($tokenMetadata['x-token'] ?? null) ? (string) $tokenMetadata['x-token'] : '';
        $datetimeExpired = is_scalar($tokenMetadata['datetime_expired'] ?? null)
            ? (string) $tokenMetadata['datetime_expired']
            : '';
    }
}

if ($xtoken === '') {
    echo '<div class="row"><div class="col-md-12 text-center"><small class="text-danger"><i>Terjadi Kesalahan Pada Saat Membuat Token!</i></small></div></div>';
    exit;
}

// Menyimpan token yang dipakai untuk permintaan ini dan mengambil detail testimoni.
$_SESSION['datetime_expired'] = $datetimeExpired;
$_SESSION['xtoken'] = $xtoken;
$testimonialResponseRaw = WebDetailTestimoni($url_server, $xtoken, (string) $testimonialIdInput);
$testimonialResponse = is_string($testimonialResponseRaw) ? json_decode($testimonialResponseRaw, true) : null;
$testimonialStatus = is_array($testimonialResponse['response'] ?? null) ? $testimonialResponse['response'] : [];

if (!is_array($testimonialResponse) || (int) ($testimonialStatus['code'] ?? 0) !== 200) {
    $errorMessage = $escapeHtml($testimonialStatus['message'] ?? 'Detail testimoni tidak dapat dimuat.');
    echo '<div class="row"><div class="col-md-12 text-center"><small class="text-danger"><i>' . $errorMessage . '</i></small></div></div>';
    exit;
}

// Menormalkan metadata dan menyiapkan nilai tampilan sebelum membangun markup modal.
$metadata = is_array($testimonialResponse['metadata'] ?? null) ? $testimonialResponse['metadata'] : [];
$memberName = $escapeHtml($metadata['nama'] ?? 'Member');
$rating = min(5, max(0, (int) ($metadata['penilaian'] ?? 0)));
$testimonialText = $escapeHtml($metadata['testimoni'] ?? '');
$datetimeRaw = $metadata['datetime'] ?? '';
$timestamp = is_scalar($datetimeRaw) && $datetimeRaw !== '' ? strtotime((string) $datetimeRaw) : false;
$datetimeLabel = $timestamp !== false ? date('d M Y H:i', $timestamp) : 'Tanggal tidak tersedia';
$photoRaw = $metadata['foto_profil'] ?? '';
$photoSource = is_scalar($photoRaw) ? trim((string) $photoRaw) : '';
if ($photoSource === '') {
    $photoSource = 'assets/img/No-Image.png';
}
$photoSource = $escapeHtml($photoSource);
?>
<div class="row mt-4 mb-4">
    <div class="col-md-12 text-center">
        <img src="<?php echo $photoSource; ?>" class="img-thumbnail mb-3" alt="Foto <?php echo $memberName; ?>" width="200">
        <h3><?php echo $memberName; ?></h3>
        <h5><?php echo $escapeHtml($datetimeLabel); ?></h5>
        <div class="stars" aria-label="Penilaian <?php echo $rating; ?> dari 5">
            <?php for ($star = 1; $star <= $rating; $star++) { ?>
                <i class="bi bi-star-fill text-warning" aria-hidden="true"></i>
            <?php } ?>
        </div>
        <p>
            <i class="bi bi-quote quote-icon-left" aria-hidden="true"></i>
            <small><?php echo $testimonialText; ?></small>
            <i class="bi bi-quote quote-icon-right" aria-hidden="true"></i>
        </p>
    </div>
</div>
