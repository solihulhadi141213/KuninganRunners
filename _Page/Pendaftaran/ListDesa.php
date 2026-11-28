<?php
// Menyiapkan sesi, konfigurasi, dan helper daftar desa pendaftaran.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
include '../../_Config/Connection.php';
include '../../_Config/GlobalFunction.php';

// Memastikan ID kecamatan valid sebelum meminta data lokasi.
$districtInput = $_POST['id_kecamatan'] ?? '';
if (!is_scalar($districtInput) || trim((string) $districtInput) === '') {
    echo '<option value="">Pilih</option>';
    exit;
}
$districtId = validateAndSanitizeInput((string) $districtInput);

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
$villageRaw = ListDesa($url_server, $token, $districtId);
$villageResponse = is_string($villageRaw) ? json_decode($villageRaw, true) : null;
$villageStatus = is_array($villageResponse['response'] ?? null) ? $villageResponse['response'] : [];
$villageList = is_array($villageResponse) && (int) ($villageStatus['code'] ?? 0) === 200
    && is_array($villageResponse['metadata'] ?? null) ? $villageResponse['metadata'] : [];
foreach ($villageList as $village) {
    if (!is_array($village) || !is_scalar($village['id_desa'] ?? null)
        || !is_scalar($village['desa'] ?? null)) {
        continue;
    }
    $villageId = htmlspecialchars((string) $village['id_desa'], ENT_QUOTES, 'UTF-8');
    $villageName = htmlspecialchars((string) $village['desa'], ENT_QUOTES, 'UTF-8');
    echo '<option value="' . $villageId . '">' . $villageName . '</option>';
}
?>
