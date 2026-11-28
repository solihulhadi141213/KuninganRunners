<?php
    $id_barang = '';
    $varian = [];
    $JumlahVarian = 0;
    $memberCanOrder = !empty($_SESSION['id_member_login'])
        && !empty($_SESSION['login_expired'])
        && $_SESSION['login_expired'] >= date('Y-m-d H:i:s');
    $escapeMerchHtml = static function ($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    };
    $merchImageSource = static function ($value) {
        $source = trim(is_scalar($value) ? (string) $value : '');
        if ($source === '' || strpos($source, 'data:image/') === 0 || filter_var($source, FILTER_VALIDATE_URL)) {
            return $source;
        }
        return 'data:image/jpeg;base64,' . preg_replace('/\s+/', '', $source);
    };
?>
<section id="merch-detail" class="home-section section login-page" aria-labelledby="merch-detail-title">
    <div class="container">
        <header class="home-section-heading">
            <h2 id="merch-detail-title"><i class="bi bi-box" aria-hidden="true"></i> Detail Merchandise</h2>
            <p>Informasi produk, varian, dan cara pemesanan.</p>
        </header>
        <div class="home-section-action mb-4 d-flex justify-content-center flex-wrap gap-2">
            <a href="index.php" class="btn btn-outline-primary btn-sm"><i class="bi bi-house" aria-hidden="true"></i> Beranda</a>
            <a href="index.php?Page=Merch" class="btn btn-outline-primary btn-sm"><i class="bi bi-grid" aria-hidden="true"></i> Daftar Merchandise</a>
        </div>
        <?php
            if (empty($_GET['id'])) {
                echo '<p class="home-empty-state text-danger" role="alert">ID merchandise tidak boleh kosong.</p>';
            } else {
                $id_barang = validateAndSanitizeInput($_GET['id']);
                $detailResponseRaw = DetailBarang($url_server, $xtoken, $id_barang);
                $detailResponse = is_string($detailResponseRaw) ? json_decode($detailResponseRaw, true) : null;
                $detailStatus = is_array($detailResponse['response'] ?? null) ? $detailResponse['response'] : [];

                if (!is_array($detailResponse) || (int) ($detailStatus['code'] ?? 0) !== 200) {
                    $detailError = $escapeMerchHtml($detailStatus['message'] ?? 'Detail merchandise tidak dapat dimuat.');
                    echo '<p class="home-empty-state text-danger" role="alert">'.$detailError.'</p>';
                } else {
                    $metadata = is_array($detailResponse['metadata'] ?? null) ? $detailResponse['metadata'] : [];
                    $nama_barang = $escapeMerchHtml($metadata['nama_barang'] ?? 'Merchandise');
                    $kategori = $escapeMerchHtml($metadata['kategori'] ?? 'Kategori belum tersedia');
                    $deskripsi = $escapeMerchHtml($metadata['deskripsi'] ?? 'Belum ada deskripsi produk.');
                    $satuan = $escapeMerchHtml($metadata['satuan'] ?? 'unit');
                    $harga = is_numeric($metadata['harga'] ?? null) ? (float) $metadata['harga'] : 0;
                    $stok = is_numeric($metadata['stok'] ?? null) ? (int) $metadata['stok'] : 0;
                    $dimensi = is_array($metadata['dimensi'] ?? null) ? $metadata['dimensi'] : [];
                    $varian = is_array($metadata['varian'] ?? null) ? $metadata['varian'] : [];
                    $JumlahVarian = count($varian);
                    $marketplace = is_array($metadata['marketplace'] ?? null) ? $metadata['marketplace'] : [];
                    $image = $escapeMerchHtml($merchImageSource($metadata['image'] ?? ''));
                    $datetimeRaw = $metadata['datetime'] ?? '';
                    $datetimeTimestamp = is_scalar($datetimeRaw) && $datetimeRaw !== '' ? strtotime((string) $datetimeRaw) : false;
                    $datetimeLabel = $datetimeTimestamp !== false ? date('d M Y', $datetimeTimestamp) : 'Tanggal tidak tersedia';
                    $hargaFormat = 'Rp ' . number_format($harga, 0, ',', '.');

                    $jumlah_item_keranjang = 0;
                    if ($memberCanOrder) {
                        $cartResponseRaw = CekBarangDiKeranjang(
                            $url_server,
                            $xtoken,
                            $_SESSION['email'] ?? '',
                            $_SESSION['id_member_login'],
                            $id_barang
                        );
                        $cartResponse = is_string($cartResponseRaw) ? json_decode($cartResponseRaw, true) : null;
                        $cartStatus = is_array($cartResponse['response'] ?? null) ? $cartResponse['response'] : [];
                        $cartMetadata = is_array($cartResponse['metadata'] ?? null) ? $cartResponse['metadata'] : [];
                        if ((int) ($cartStatus['code'] ?? 0) === 200) {
                            $jumlah_item_keranjang = max(0, (int) ($cartMetadata['keranjang'] ?? 0));
                        }
                    } else {
                        $_SESSION['url_back'] = 'index.php?Page=DetailMerch&id=' . rawurlencode((string) $id_barang);
                    }
        ?>
            <div class="row g-4 align-items-stretch">
                <div class="col-12 col-lg-5 d-flex">
                    <article class="home-about-card h-auto w-100">
                        <?php if ($image !== '') { ?>
                            <img src="<?php echo $image; ?>" alt="<?php echo $nama_barang; ?>" class="img-fluid rounded-3 mb-4">
                        <?php } else { ?>
                            <div class="home-empty-state mb-4"><i class="bi bi-image fs-1" aria-hidden="true"></i><p class="mb-0">Gambar produk tidak tersedia.</p></div>
                        <?php } ?>

                        <?php if ($memberCanOrder) { ?>
                            <button type="button" class="button_pendaftaran mb-3" data-bs-toggle="modal" data-bs-target="#ModalTambahKeranjang">
                                <i class="bi bi-cart-plus" aria-hidden="true"></i> Tambah ke Keranjang
                            </button>
                            <?php if ($jumlah_item_keranjang > 0) { ?>
                                <a href="index.php?Page=Keranjang" class="button_keranjang">
                                    <i class="bi bi-bag-check" aria-hidden="true"></i> Lihat Keranjang (<?php echo number_format($jumlah_item_keranjang, 0, ',', '.'); ?>)
                                </a>
                            <?php } ?>
                        <?php } else { ?>
                            <div class="alert alert-info mb-3" role="status">
                                <i class="bi bi-info-circle" aria-hidden="true"></i> Login terlebih dahulu untuk memesan produk ini.
                            </div>
                            <a href="index.php?Page=Login" class="btn btn-primary btn-sm align-self-start">
                                <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Login / Daftar
                            </a>
                        <?php } ?>
                    </article>
                </div>

                <div class="col-12 col-lg-7 d-flex">
                    <article class="home-about-card h-auto w-100">
                        <h3><?php echo $nama_barang; ?></h3>
                        <p class="text-dark mb-4"><?php echo nl2br($deskripsi); ?></p>

                        <div class="d-flex justify-content-between gap-3 py-2 border-bottom">
                            <span class="text-secondary">Kategori</span>
                            <span class="text-dark text-end"><?php echo $kategori; ?></span>
                        </div>
                        <div class="d-flex justify-content-between gap-3 py-2 border-bottom">
                            <span class="text-secondary">Harga</span>
                            <strong class="text-primary text-end"><?php echo $escapeMerchHtml($hargaFormat); ?></strong>
                        </div>
                        <div class="d-flex justify-content-between gap-3 py-2 border-bottom">
                            <span class="text-secondary">Stok</span>
                            <span class="text-dark text-end"><?php echo number_format($stok, 0, ',', '.') . ' ' . $satuan; ?></span>
                        </div>
                        <div class="d-flex justify-content-between gap-3 py-2 mb-3">
                            <span class="text-secondary">Ditambahkan</span>
                            <span class="text-dark text-end"><?php echo $escapeMerchHtml($datetimeLabel); ?></span>
                        </div>

                        <h4 class="h5 mt-2">Dimensi</h4>
                        <div class="row g-2 mb-3">
                            <?php
                                $dimensionItems = [
                                    'Berat' => (string) ($dimensi['berat'] ?? '-') . ' kg',
                                    'Lebar' => (string) ($dimensi['lebar'] ?? '-') . ' cm',
                                    'Panjang' => (string) ($dimensi['panjang'] ?? '-') . ' cm',
                                    'Tinggi' => (string) ($dimensi['tinggi'] ?? '-') . ' cm',
                                ];
                                foreach ($dimensionItems as $dimensionLabel => $dimensionValue) {
                            ?>
                                <div class="col-6">
                                    <div class="p-2 border rounded-3 h-100">
                                        <small class="d-block text-secondary"><?php echo $escapeMerchHtml($dimensionLabel); ?></small>
                                        <strong class="text-dark"><?php echo $escapeMerchHtml($dimensionValue); ?></strong>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>

                        <h4 class="h5 mt-2">Varian Produk</h4>
                        <?php if (!empty($varian)) { ?>
                            <?php foreach ($varian as $variant) {
                                if (!is_array($variant)) {
                                    continue;
                                }
                                $variantPhoto = $escapeMerchHtml($merchImageSource($variant['foto_varian'] ?? ''));
                                $variantName = $escapeMerchHtml($variant['nama_varian'] ?? 'Varian');
                                $variantStock = max(0, (int) ($variant['stok_varian'] ?? 0));
                                $variantPriceRaw = is_numeric($variant['harga_varian'] ?? null) ? (float) $variant['harga_varian'] : 0;
                                $variantPrice = 'Rp ' . number_format($variantPriceRaw, 0, ',', '.');
                                $variantDescription = $escapeMerchHtml($variant['keterangan_varian'] ?? '');
                            ?>
                                <div class="row g-3 align-items-center py-3 border-bottom">
                                    <?php if ($variantPhoto !== '') { ?>
                                        <div class="col-3 col-sm-2"><img src="<?php echo $variantPhoto; ?>" class="img-fluid rounded-2" alt="<?php echo $variantName; ?>" loading="lazy"></div>
                                    <?php } ?>
                                    <div class="col">
                                        <strong class="d-block text-dark"><?php echo $variantName; ?></strong>
                                        <span class="text-secondary">Stok <?php echo number_format($variantStock, 0, ',', '.'); ?> <?php echo $satuan; ?></span>
                                        <span class="d-block text-dark"><?php echo $escapeMerchHtml($variantPrice); ?></span>
                                        <?php if ($variantDescription !== '') { ?><small class="d-block text-secondary"><?php echo $variantDescription; ?></small><?php } ?>
                                    </div>
                                </div>
                            <?php } ?>
                        <?php } else { ?>
                            <p class="text-secondary mb-3">Produk ini tidak memiliki varian.</p>
                        <?php } ?>

                        <?php if (!empty($marketplace)) { ?>
                            <h4 class="h5 mt-4">Tersedia di Marketplace</h4>
                            <ul class="list-unstyled mb-0">
                                <?php foreach ($marketplace as $marketplaceItem) {
                                    if (!is_array($marketplaceItem)) {
                                        continue;
                                    }
                                    $marketplaceName = $escapeMerchHtml($marketplaceItem['nama_marketplace'] ?? 'Marketplace');
                                    $marketplaceUrlRaw = trim((string) ($marketplaceItem['url_marketplace'] ?? ''));
                                    $marketplaceUrl = $escapeMerchHtml($marketplaceUrlRaw);
                                ?>
                                    <li class="py-2 border-bottom">
                                        <?php if (filter_var($marketplaceUrlRaw, FILTER_VALIDATE_URL)) { ?>
                                            <a href="<?php echo $marketplaceUrl; ?>" class="link-primary" target="_blank" rel="noopener noreferrer">
                                                <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i> <?php echo $marketplaceName; ?>
                                            </a>
                                        <?php } else { ?>
                                            <span class="text-dark"><?php echo $marketplaceName; ?></span>
                                        <?php } ?>
                                    </li>
                                <?php } ?>
                            </ul>
                        <?php } ?>
                    </article>
                </div>
            </div>
        <?php
                }
            }
        ?>
    </div>
</section>
