<?php
// Menyiapkan sesi, konfigurasi, dan helper daftar kecamatan pendaftaran.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
include '../../_Config/Connection.php';
include '../../_Config/GlobalFunction.php';

// Memastikan ID kabupaten valid sebelum meminta data lokasi.
$countyInput = $_POST['id_kabupaten'] ?? '';
if (!is_scalar($countyInput) || trim((string) $countyInput) === '') {
    echo '<option value="">Pilih</option>';
    exit;
}
$countyId = validateAndSanitizeInput((string) $countyInput);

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
$districtRaw = ListKecamatan($url_server, $token, $countyId);
$districtResponse = is_string($districtRaw) ? json_decode($districtRaw, true) : null;
$districtStatus = is_array($districtResponse['response'] ?? null) ? $districtResponse['response'] : [];
$districtList = is_array($districtResponse) && (int) ($districtStatus['code'] ?? 0) === 200
    && is_array($districtResponse['metadata'] ?? null) ? $districtResponse['metadata'] : [];
foreach ($districtList as $district) {
    if (!is_array($district) || !is_scalar($district['id_kecamatan'] ?? null)
        || !is_scalar($district['kecamatan'] ?? null)) {
        continue;
    }
    $districtId = htmlspecialchars((string) $district['id_kecamatan'], ENT_QUOTES, 'UTF-8');
    $districtName = htmlspecialchars((string) $district['kecamatan'], ENT_QUOTES, 'UTF-8');
    echo '<option value="' . $districtId . '">' . $districtName . '</option>';
}
?>
