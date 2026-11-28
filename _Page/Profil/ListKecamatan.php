<?php
// Menyiapkan sesi, konfigurasi, dan helper untuk daftar kecamatan pada formulir profil.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
include '../../_Config/Connection.php';
include '../../_Config/GlobalFunction.php';

// Memastikan ID kabupaten berbentuk skalar sebelum dipakai untuk meminta data backend.
$countyInput = $_POST['id_kabupaten'] ?? '';
if (!is_scalar($countyInput) || trim((string) $countyInput) === '') {
    echo '<option value="">Pilih</option>';
    exit;
}
$countyId = validateAndSanitizeInput((string) $countyInput);
$selectedDistrictRaw = $_POST['GetKecamatan'] ?? '';
$selectedDistrict = is_scalar($selectedDistrictRaw) ? (string) $selectedDistrictRaw : '';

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

// Menyimpan token yang dipakai dan meminta data kecamatan dari backend.
$_SESSION['xtoken'] = $token;
$_SESSION['datetime_expired'] = $tokenExpiry;
$districtResponseRaw = ListKecamatan($url_server, $token, $countyId);
$districtResponse = is_string($districtResponseRaw) ? json_decode($districtResponseRaw, true) : null;
$districtStatus = is_array($districtResponse['response'] ?? null) ? $districtResponse['response'] : [];
$districtList = (is_array($districtResponse) && (int) ($districtStatus['code'] ?? 0) === 200
    && is_array($districtResponse['metadata'] ?? null))
    ? $districtResponse['metadata']
    : [];

// Merender pilihan kecamatan dengan ID dan label yang sudah di-escape.
foreach ($districtList as $districtItem) {
    if (!is_array($districtItem)) {
        continue;
    }
    $districtIdRaw = $districtItem['id_kecamatan'] ?? '';
    $districtNameRaw = $districtItem['kecamatan'] ?? '';
    if (!is_scalar($districtIdRaw) || !is_scalar($districtNameRaw)) {
        continue;
    }
    $districtId = htmlspecialchars((string) $districtIdRaw, ENT_QUOTES, 'UTF-8');
    $districtName = htmlspecialchars((string) $districtNameRaw, ENT_QUOTES, 'UTF-8');
    $selectedAttribute = $selectedDistrict === (string) $districtNameRaw ? ' selected' : '';
    echo '<option' . $selectedAttribute . ' value="' . $districtId . '">' . $districtName . '</option>';
}
?>
