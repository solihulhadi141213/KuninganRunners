<?php
// Menyiapkan sesi, konfigurasi, dan helper untuk daftar desa pada formulir profil.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
include '../../_Config/Connection.php';
include '../../_Config/GlobalFunction.php';

// Memastikan ID kecamatan berbentuk skalar sebelum dipakai untuk meminta data backend.
$districtInput = $_POST['id_kecamatan'] ?? '';
if (!is_scalar($districtInput) || trim((string) $districtInput) === '') {
    echo '<option value="">Pilih</option>';
    exit;
}
$districtId = validateAndSanitizeInput((string) $districtInput);
$selectedVillageRaw = $_POST['GetDesa'] ?? '';
$selectedVillage = is_scalar($selectedVillageRaw) ? (string) $selectedVillageRaw : '';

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

// Menyimpan token yang dipakai dan meminta data desa dari backend.
$_SESSION['xtoken'] = $token;
$_SESSION['datetime_expired'] = $tokenExpiry;
$villageResponseRaw = ListDesa($url_server, $token, $districtId);
$villageResponse = is_string($villageResponseRaw) ? json_decode($villageResponseRaw, true) : null;
$villageStatus = is_array($villageResponse['response'] ?? null) ? $villageResponse['response'] : [];
$villageList = (is_array($villageResponse) && (int) ($villageStatus['code'] ?? 0) === 200
    && is_array($villageResponse['metadata'] ?? null))
    ? $villageResponse['metadata']
    : [];

// Merender pilihan desa dengan ID dan label yang sudah di-escape.
foreach ($villageList as $villageItem) {
    if (!is_array($villageItem)) {
        continue;
    }
    $villageIdRaw = $villageItem['id_desa'] ?? '';
    $villageNameRaw = $villageItem['desa'] ?? '';
    if (!is_scalar($villageIdRaw) || !is_scalar($villageNameRaw)) {
        continue;
    }
    $villageId = htmlspecialchars((string) $villageIdRaw, ENT_QUOTES, 'UTF-8');
    $villageName = htmlspecialchars((string) $villageNameRaw, ENT_QUOTES, 'UTF-8');
    $selectedAttribute = $selectedVillage === (string) $villageNameRaw ? ' selected' : '';
    echo '<option' . $selectedAttribute . ' value="' . $villageId . '">' . $villageName . '</option>';
}
?>
