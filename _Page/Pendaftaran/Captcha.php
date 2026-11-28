<?php
// Mengirim header agar gambar CAPTCHA tidak disimpan sebagai cache browser.
header('Content-Type: image/png');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');

// Mengaktifkan session tanpa memulai ulang session yang sudah berjalan.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Pastikan GD tersedia agar kegagalan ekstensi tidak menghasilkan fatal error.
if (!function_exists('imagecreatetruecolor') || !function_exists('imagepng')) {
    http_response_code(503);
    exit;
}

// Membuat string CAPTCHA enam karakter menggunakan generator acak yang aman.
$captchaAlphabet = 'ABCDEFGHJKMNPRSTUVWXYZ23456789';
$captchaCode = '';
for ($index = 0; $index < 6; $index++) {
    $captchaCode .= $captchaAlphabet[random_int(0, strlen($captchaAlphabet) - 1)];
}
$_SESSION['captcha_validation_form'] = $captchaCode;

// Membuat kanvas gambar dan warna teks/latar.
$image = imagecreatetruecolor(120, 40);
if ($image === false) {
    http_response_code(500);
    exit;
}
$backgroundColor = imagecolorallocate($image, 192, 192, 192);
$textColor = imagecolorallocate($image, 0, 0, 0);
imagefill($image, 0, 0, $backgroundColor);

// Menempatkan teks di tengah gambar.
$fontSize = 5;
$textWidth = imagefontwidth($fontSize) * strlen($captchaCode);
$textHeight = imagefontheight($fontSize);
$x = (int) ((imagesx($image) - $textWidth) / 2);
$y = (int) ((imagesy($image) - $textHeight) / 2);
imagestring($image, $fontSize, $x, $y, $captchaCode, $textColor);

// Mengirim gambar PNG dan membebaskan resource GD.
imagepng($image);
imagedestroy($image);
?>
