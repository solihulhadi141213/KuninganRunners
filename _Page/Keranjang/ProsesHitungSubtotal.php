<?php
// Menghitung subtotal hanya untuk request POST, sesuai format yang dipakai form keranjang.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo 'Invalid request';
    exit;
}

// Menormalkan daftar item sebelum membaca jumlah dari setiap nilai yang dipisahkan tanda pipa.
$subtotal = 0.0;
$cartItems = $_POST['item_keranjang'] ?? [];
if (is_array($cartItems)) {
    foreach ($cartItems as $cartItem) {
        if (!is_string($cartItem)) {
            continue;
        }

        $itemParts = explode('|', $cartItem);
        $quantity = $itemParts[4] ?? null;
        if (is_numeric($quantity)) {
            $subtotal += (float) $quantity;
        }
    }
}

// Mengembalikan subtotal dalam format Rupiah yang sama untuk tampilan keranjang.
echo 'Rp ' . number_format($subtotal, 0, ',', '.');
?>
