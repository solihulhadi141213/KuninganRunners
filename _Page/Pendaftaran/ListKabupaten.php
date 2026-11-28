<?php
// Menyiapkan sesi, konfigurasi, dan helper daftar kabupaten pendaftaran.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
include '../../_Config/Connection.php';
include '../../_Config/GlobalFunction.php';

// Memastikan ID provinsi valid sebelum meminta data lokasi.
$provinceInput = $_POST['id_propinsi'] ?? '';
if (!is_scalar($provinceInput) || trim((string) $provinceInput) === '') {
    echo '<option value="">Pilih</option>';
    exit;
}
$provinceId = validateAndSanitizeInput((string) $provinceInput);

// Memakai token sesi aktif atau meminta token baru.
$token = '';
$tokenExpiry = '';
$sessionToken = $_SESSION['xtoken'] ?? '';
$sessionExpiry = $_SESSION['datetime_expired'] ?? '';
if (is_scalar($sessionToken) && is_scalar($sessionExpiry)
    && (string) $sessionToken !== '' && (string) $sessionExpiry > date('Y-m-d H:i:s')) {
    $token = (string) $sessionToken;
    $tokenExpiry = (string) $sessionExpiry;
} else {
    $tokenRaw = GenerateXtoken($url_server, $user_key_server, $password_server);
    $tokenResponse = is_string($tokenRaw) ? json_decode($tokenRaw, true) : null;
    $tokenStatus = is_array($tokenResponse['response'] ?? null) ? $tokenResponse['response'] : [];
    $tokenMetadata = is_array($tokenResponse['metadata'] ?? null) ? $tokenResponse['metadata'] : [];
    if (is_array($tokenResponse) && (int) ($tokenStatus['code'] ?? 0) === 200) {
        $token = is_scalar($tokenMetadata['x-token'] ?? null) ? (string) $tokenMetadata['x-token'] : '';
        $tokenExpiry = is_scalar($tokenMetadata['datetime_expired'] ?? null)
            ? (string) $tokenMetadata['datetime_expired']
            : '';
    }
}

echo '<option value="">Pilih</option>';
if ($token === '') {
    exit;
}
$_SESSION['xtoken'] = $token;
$_SESSION['datetime_expired'] = $tokenExpiry;

// Memvalidasi respons API dan merender pilihan dengan nilai yang di-escape.
$countyRaw = ListKabupaten($url_server, $token, $provinceId);
$countyResponse = is_string($countyRaw) ? json_decode($countyRaw, true) : null;
$countyStatus = is_array($countyResponse['response'] ?? null) ? $countyResponse['response'] : [];
$countyList = is_array($countyResponse) && (int) ($countyStatus['code'] ?? 0) === 200
    && is_array($countyResponse['metadata'] ?? null) ? $countyResponse['metadata'] : [];
foreach ($countyList as $county) {
    if (!is_array($county) || !is_scalar($county['id_kabupaten'] ?? null)
        || !is_scalar($county['kabupaten'] ?? null)) {
        continue;
    }
    $countyId = htmlspecialchars((string) $county['id_kabupaten'], ENT_QUOTES, 'UTF-8');
    $countyName = htmlspecialchars((string) $county['kabupaten'], ENT_QUOTES, 'UTF-8');
    echo '<option value="' . $countyId . '">' . $countyName . '</option>';
}
?>
