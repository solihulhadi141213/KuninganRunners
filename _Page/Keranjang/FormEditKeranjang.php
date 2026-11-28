<?php
// Menyediakan nilai aman untuk merender detail item pada modal edit keranjang.
$getDataRaw = $_POST['GetData'] ?? '';
if (!is_string($getDataRaw) || trim($getDataRaw) === '') {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert"><small>Tidak Ada Data yang Dikirim!</small></div>';
    return;
}

// Format data yang digunakan pemanggil: ID|nama|harga|kuantitas.
$itemParts = explode('|', $getDataRaw);
if (count($itemParts) < 4 || !is_numeric($itemParts[2]) || !is_numeric($itemParts[3])) {
    echo '<div class="alert alert-danger alert-dismissible fade show" role="alert"><small>Data item keranjang tidak valid.</small></div>';
    return;
}
$cartItemId = htmlspecialchars($itemParts[0], ENT_QUOTES, 'UTF-8');
$itemName = htmlspecialchars($itemParts[1], ENT_QUOTES, 'UTF-8');
$itemPrice = (float) $itemParts[2];
$itemQuantity = (int) $itemParts[3];
$formattedPrice = 'Rp ' . number_format($itemPrice, 0, ',', '.');
?>
<input type="hidden" name="id_transaksi_keranjang" value="<?php echo $cartItemId; ?>">
<div class="row mb-3">
    <div class="col col-md-4"><small>Nama Barang</small></div>
    <div class="col col-md-8"><small class="text-muted"><?php echo $itemName; ?></small></div>
</div>
<div class="row mb-3">
    <div class="col col-md-4"><small>Harga</small></div>
    <div class="col col-md-8"><small class="text-muted"><?php echo htmlspecialchars($formattedPrice, ENT_QUOTES, 'UTF-8'); ?></small></div>
</div>
<div class="row mb-3">
    <div class="col-md-4"><label for="QtyEdit"><small>Kuantitas (Qty)</small></label></div>
    <div class="col-md-8">
        <input type="number" min="0" id="QtyEdit" name="qty" class="form-control" value="<?php echo $itemQuantity; ?>">
        <small class="text-muted">Kosongkan kuantitas untuk menghapus item barang dari keranjang</small>
    </div>
</div>
