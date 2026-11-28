<?php
// Menyiapkan sesi, konfigurasi, dan helper untuk daftar kabupaten pada formulir profil.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
include '../../_Config/Connection.php';
include '../../_Config/GlobalFunction.php';

// Memastikan ID provinsi berbentuk skalar sebelum dipakai untuk meminta data backend.
$provinceInput = $_POST['id_propinsi'] ?? '';
if (!is_scalar($provinceInput) || trim((string) $provinceInput) === '') {
    echo '<option value="">Pilih</option>';
    exit;
}
$provinceId = validateAndSanitizeInput((string) $provinceInput);
$selectedCountyRaw = $_POST['GetKabupaten'] ?? '';
$selectedCounty = is_scalar($selectedCountyRaw) ? (string) $selectedCountyRaw : '';

// Memakai token sesi yang aktif atau meminta token baru bila perlu.
$sessionToken = $_SESSION['xtoken'] ?? '';
$sessionExpiry = $_SESSION['datetime_expired'] ?? '';
$token = '';
$tokenExpiry = '';
if (is_scalar($sessionToken)
    && is_scalar($sessionExpiry)
    && (string) $sessionToken !== ''
    && (string) $sessionExpiry > date('Y-m-d H:i:s')) {
    $token = (string) $sessionToken;
    $tokenExpiry = (string) $sessionExpiry;
} else {
    $tokenResponseRaw = GenerateXtoken($url_server, $user_key_server, $password_server);
    $tokenResponse = is_string($tokenResponseRaw) ? json_decode($tokenResponseRaw, true) : null;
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

// Menyimpan token yang dipakai dan meminta data kabupaten dari backend.
$_SESSION['xtoken'] = $token;
$_SESSION['datetime_expired'] = $tokenExpiry;
$countyResponseRaw = ListKabupaten($url_server, $token, $provinceId);
$countyResponse = is_string($countyResponseRaw) ? json_decode($countyResponseRaw, true) : null;
$countyStatus = is_array($countyResponse['response'] ?? null) ? $countyResponse['response'] : [];
$countyList = (is_array($countyResponse) && (int) ($countyStatus['code'] ?? 0) === 200
    && is_array($countyResponse['metadata'] ?? null))
    ? $countyResponse['metadata']
    : [];

// Merender pilihan kabupaten dengan ID dan label yang sudah di-escape.
foreach ($countyList as $countyItem) {
    if (!is_array($countyItem)) {
        continue;
    }
    $countyIdRaw = $countyItem['id_kabupaten'] ?? '';
    $countyNameRaw = $countyItem['kabupaten'] ?? '';
    if (!is_scalar($countyIdRaw) || !is_scalar($countyNameRaw)) {
        continue;
    }
    $countyId = htmlspecialchars((string) $countyIdRaw, ENT_QUOTES, 'UTF-8');
    $countyName = htmlspecialchars((string) $countyNameRaw, ENT_QUOTES, 'UTF-8');
    $selectedAttribute = $selectedCounty === (string) $countyNameRaw ? ' selected' : '';
    echo '<option' . $selectedAttribute . ' value="' . $countyId . '">' . $countyName . '</option>';
}
?>
