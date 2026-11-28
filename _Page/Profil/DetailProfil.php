<?php
    // Mengambil data profil dan memeriksa struktur respons sebelum membaca metadata.
    $email_member = is_scalar($_SESSION['email'] ?? null) ? (string) $_SESSION['email'] : '';
    $id_member_login = is_scalar($_SESSION['id_member_login'] ?? null) ? (string) $_SESSION['id_member_login'] : '';
    $profileResponseRaw = DetailProfilMember($url_server, $xtoken, $email_member, $id_member_login);
    $profileResponse = is_string($profileResponseRaw) ? json_decode($profileResponseRaw, true) : null;
    $profileStatus = is_array($profileResponse['response'] ?? null) ? $profileResponse['response'] : [];
    $escapeProfileHtml = static function ($value): string {
        return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES, 'UTF-8');
    };

    if (!is_array($profileResponse) || (int) ($profileStatus['code'] ?? 0) !== 200) {
        $profileError = $escapeProfileHtml($profileStatus['message'] ?? 'Data profil tidak dapat dimuat.');
        echo '<section id="service-details mt-5" class="service-details section">';
        echo '  <div class="container">';
        echo '      <div class="row gy-5">';
        echo '          <div class="col-md-4"></div>';
        echo '              <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">';
        echo '                  <div class="service-box">';
        echo '                      <div class="alert alert-danger alert-dismissible fade show" role="alert">';
        echo '                          <small>';
        echo '                              '.$profileError;
        echo '                          </small>';
        echo '                      </div>';
        echo '                  </div>';
        echo '              </div>';
        echo '          <div class="col-md-4"></div>';
        echo '      </div>';
        echo '  </div>';
        echo '</section>';
    } else {
        // Menormalkan nilai profil untuk keluaran HTML dan operasi hitung.
        $metadata = is_array($profileResponse['metadata'] ?? null) ? $profileResponse['metadata'] : [];
        $nama = $metadata['nama'] ?? '';
        $kontak = $metadata['kontak'] ?? '';
        $email = $metadata['email'] ?? '';
        $provinsi = $metadata['provinsi'] ?? '';
        $kabupaten = $metadata['kabupaten'] ?? '';
        $kecamatan = $metadata['kecamatan'] ?? '';
        $desa = $metadata['desa'] ?? '';
        $kode_pos = $metadata['kode_pos'] ?? '';
        $rt_rw = $metadata['rt_rw'] ?? '';
        $datetime = is_scalar($metadata['datetime'] ?? null) ? (string) $metadata['datetime'] : '';
        $status = $metadata['status'] ?? '';
        $jumlah_keranjang = is_numeric($metadata['jumlah_keranjang'] ?? null) ? (int) $metadata['jumlah_keranjang'] : 0;
        $jumlah_pendaftaran_event = is_numeric($metadata['jumlah_pendaftaran_event'] ?? null) ? (int) $metadata['jumlah_pendaftaran_event'] : 0;
        $jumlah_transaksi_pembelian = is_numeric($metadata['jumlah_transaksi_pembelian'] ?? null) ? (int) $metadata['jumlah_transaksi_pembelian'] : 0;
        $transaksi_pendaftaran_menunggu = is_numeric($metadata['transaksi_pendaftaran_menunggu'] ?? null) ? (int) $metadata['transaksi_pendaftaran_menunggu'] : 0;
        $transaksi_pembelian_menunggu = is_numeric($metadata['transaksi_pembelian_menunggu'] ?? null) ? (int) $metadata['transaksi_pembelian_menunggu'] : 0;
        $testimoni = $metadata['testimoni'] ?? '';
        $foto = is_scalar($metadata['foto'] ?? null) ? trim((string) $metadata['foto']) : '';
        if(empty($foto)){
            $foto="assets/img/No-Image.png";
        }
        $foto = $escapeProfileHtml($foto);
        $profileDateTimestamp = $datetime !== '' ? strtotime($datetime) : false;
        $TanggalDaftar = $profileDateTimestamp !== false ? date('d/m/Y H:i', $profileDateTimestamp) : 'Tanggal tidak tersedia';
?>
    <div class="container mb-3">
        <div class="row">
            <div class="col-md-12">
                
            </div>
        </div>
        <div class="row mt-3 mb-3">
            <div class="col-md-12">
            <?php
                if(!empty($_SESSION['notifikasi_proses'])){
                    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">';
                    echo '  '.$escapeProfileHtml($_SESSION['notifikasi_proses']);
                    echo '  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                    echo '</div><br>';
                    //Hapus Session
                    unset($_SESSION['notifikasi_proses']);
                }
                if(!empty($_SESSION['notifikasi_proses_ubah_profil'])){
                    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">';
                    echo '  '.$escapeProfileHtml($_SESSION['notifikasi_proses_ubah_profil']);
                    echo '  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                    echo '</div><br>';
                    //Hapus Session
                    unset($_SESSION['notifikasi_proses_ubah_profil']);
                }
                //Tampilkan Aleret Apabila Ada Pembayaran Pendaftaran Yang Menunggu
                if(!empty($transaksi_pendaftaran_menunggu)){
                    echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">';
                    echo '  <small>';
                    echo '      Anda memiliki <b>'.number_format($transaksi_pendaftaran_menunggu, 0, ',', '.').'</b> transaksi pendaftaran event yang menunggu pembayaran.';
                    echo '      Silahkan selesaikan pembayaran anda pada tauan ';
                    echo '      <a href="index.php?Page=RiwayatEvent">';
                    echo '          Berikut Ini';
                    echo '      </a>';
                    echo '  </small>';
                    echo '</div><br>';
                }
                //Tampilkan Aleret Apabila Ada Pembayaran Pembelian Yang Menunggu
                if(!empty($transaksi_pembelian_menunggu)){
                    echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">';
                    echo '  <small>';
                    echo '      Anda memiliki <b>'.number_format($transaksi_pembelian_menunggu, 0, ',', '.').'</b> transaksi pembelian yang menunggu pembayaran.';
                    echo '      Silahkan selesaikan pembayaran anda pada tauan ';
                    echo '      <a href="index.php?Page=RiwayatTransaksi">';
                    echo '          Berikut Ini';
                    echo '      </a>';
                    echo '  </small>';
                    echo '</div><br>';
                }
            ?>
            </div>
        </div>
        <div class="row profile-detail-grid">
            <div class="col-md-4 profile-detail-sidebar">
                <div class="box_custome">
                    <div class="box_custome_header">
                        <h4>
                            <i class="bi bi-image"></i> Foto Profil
                        </h4>
                    </div>
                    <div class="box_custome_content">
                        <div class="row mt-3">
                            <div class="col-md-12 text-center">
                                <img src="<?php echo $foto; ?>" alt="Foto profil <?php echo $escapeProfileHtml($nama); ?>" width="200">
                            </div>
                        </div>
                    </div>
                    <div class="box_custome_footer">
                        <div class="row mt-3">
                            <div class="col-md-12 text-center">
                                <button type="button" class="button_more" data-bs-toggle="modal" data-bs-target="#ModalUbahFotoProfil">
                                    <i class="bi bi-upload"></i> Ubah Foto
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="box_custome">
                    <div class="box_custome_header">
                        <h4><i class="bi bi-arrow-right-circle"></i> Opsi Lanjutan</h4>
                    </div>
                    <div class="services-list px-3 pb-3">
                        <a href="index.php?Page=Keranjang" class="d-flex align-items-center gap-3 py-3 border-bottom text-decoration-none">
                            <i class="bi bi-bag-check fs-5 text-primary" aria-hidden="true"></i>
                            <span class="flex-grow-1">
                                <strong class="d-block text-dark">Keranjang Belanja</strong>
                                <small class="text-secondary">Lihat barang yang Anda pilih.</small>
                            </span>
                            <?php if ((int) $jumlah_keranjang > 0) { ?>
                                <span class="badge rounded-pill text-bg-primary"><?php echo number_format((int) $jumlah_keranjang, 0, ',', '.'); ?></span>
                            <?php } ?>
                            <i class="bi bi-chevron-right text-secondary" aria-hidden="true"></i>
                        </a>
                        <a href="index.php?Page=RiwayatEvent" class="d-flex align-items-center gap-3 py-3 border-bottom text-decoration-none">
                            <i class="bi bi-calendar-check fs-5 text-primary" aria-hidden="true"></i>
                            <span class="flex-grow-1">
                                <strong class="d-block text-dark">Riwayat Pendaftaran Event</strong>
                                <small class="text-secondary">Lihat event yang pernah Anda ikuti.</small>
                            </span>
                            <?php if ((int) $jumlah_pendaftaran_event > 0) { ?>
                                <span class="badge rounded-pill text-bg-primary"><?php echo number_format((int) $jumlah_pendaftaran_event, 0, ',', '.'); ?></span>
                            <?php } ?>
                            <i class="bi bi-chevron-right text-secondary" aria-hidden="true"></i>
                        </a>
                        <a href="index.php?Page=RiwayatTransaksi" class="d-flex align-items-center gap-3 py-3 border-bottom text-decoration-none">
                            <i class="bi bi-receipt fs-5 text-primary" aria-hidden="true"></i>
                            <span class="flex-grow-1">
                                <strong class="d-block text-dark">Riwayat Transaksi</strong>
                                <small class="text-secondary">Lihat pembelian merchandise Anda.</small>
                            </span>
                            <?php if ((int) $jumlah_transaksi_pembelian > 0) { ?>
                                <span class="badge rounded-pill text-bg-primary"><?php echo number_format((int) $jumlah_transaksi_pembelian, 0, ',', '.'); ?></span>
                            <?php } ?>
                            <i class="bi bi-chevron-right text-secondary" aria-hidden="true"></i>
                        </a>
                        <a href="javascript:void(0);" class="d-flex align-items-center gap-3 py-3 text-decoration-none" data-bs-toggle="modal" data-bs-target="#ModalLogout">
                            <i class="bi bi-box-arrow-right fs-5 text-danger" aria-hidden="true"></i>
                            <span class="flex-grow-1">
                                <strong class="d-block text-danger">Keluar dari akun</strong>
                                <small class="text-secondary">Akhiri sesi keanggotaan Anda.</small>
                            </span>
                            <i class="bi bi-chevron-right text-secondary" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-8 profile-detail-main">
                <div class="box_custome">
                    <div class="box_custome_header">
                        <h4 class="text-dark">
                            <i class="bi bi-person-circle"></i> Profil Member
                        </h4>
                    </div>
                    <div class="box_custome_content ">
                        <?php
                            if($status=="Pending"){
                                echo '<div class="row mb-3">';
                                echo '  <div class="col col-md-12">';
                                echo '      <div class="alert alert-danger alert-dismissible fade show" role="alert">';
                                echo '          <small>';
                                echo '              Anda belum melakukan verifikasi akun, silahkan lakukan verifikasi akun pada tautan ';
                                echo '              <a href="index.php?Page=Pendaftaran-Berhasil&amp;email='.rawurlencode($email_member).'">berikut ini.</a>';
                                echo '          </small>';
                                echo '      </div>';
                                echo '  </div>';
                                echo '</div>';
                            }else{
                                if(empty($testimoni)){
                                    echo '<div class="row mb-3">';
                                    echo '  <div class="col col-md-12">';
                                    echo '      <div class="alert alert-success alert-dismissible fade show" role="alert">';
                                    echo '          <small>';
                                    echo '              Terima kasih telah melakukan verifikasi akun anda. Selanjutnya anda berkesempatan untuk mengisi survey penilaian (testimoni) pada tautan ';
                                    echo '              <a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#ModalKirimTestimoni">berikut ini.</a> ';
                                    echo '          </small>';
                                    echo '      </div>';
                                    echo '  </div>';
                                    echo '</div>';
                                }
                            }
                        ?>
                        <div class="row mb-3">
                            <div class="col col-md-4">
                                <small class="mobile-text">Nama</small>
                            </div>
                            <div class="col col-md-8">
                                <small class="mobile-text text-muted" id="GetName"><?php echo $escapeProfileHtml($nama); ?></small>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col col-md-4">
                                <small class="mobile-text">Kontak (HP)</small>
                            </div>
                            <div class="col col-md-8">
                                <small class="mobile-text text-muted" id="GetKontak"><?php echo $escapeProfileHtml($kontak); ?></small>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col col-md-4">
                                <small class="mobile-text">Email</small>
                            </div>
                            <div class="col col-md-8">
                                <small class="mobile-text text-muted" id="GetEmail"><?php echo $escapeProfileHtml($email); ?></small>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col col-md-4">
                                <small class="mobile-text">Provinsi</small>
                            </div>
                            <div class="col col-md-8">
                                <small class="mobile-text text-muted" id="GetProvinsi"><?php echo $escapeProfileHtml($provinsi); ?></small>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col col-md-4">
                                <small class="mobile-text">Kabupaten/Kota</small>
                            </div>
                            <div class="col col-md-8">
                                <small class="mobile-text text-muted" id="GetKabupaten"><?php echo $escapeProfileHtml($kabupaten); ?></small>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col col-md-4">
                                <small class="mobile-text">Kecamatan</small>
                            </div>
                            <div class="col col-md-8">
                                <small class="mobile-text text-muted" id="GetKecamatan"><?php echo $escapeProfileHtml($kecamatan); ?></small>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col col-md-4">
                                <small class="mobile-text">Desa/Kelurahan</small>
                            </div>
                            <div class="col col-md-8">
                                <small class="mobile-text text-muted" id="GetDesa"><?php echo $escapeProfileHtml($desa); ?></small>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col col-md-4">
                                <small class="mobile-text">Alamat</small>
                            </div>
                            <div class="col col-md-8">
                                <?php if (empty($rt_rw)) { ?>
                                    <small class="mobile-text text-muted text-danger" id="GetRtRw">None</small>
                                <?php } else { ?>
                                    <small class="mobile-text text-muted" id="GetRtRw"><?php echo $escapeProfileHtml($rt_rw); ?></small>
                                <?php } ?>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col col-md-4">
                                <small class="mobile-text">Kode Pos</small>
                            </div>
                            <div class="col col-md-8">
                                <?php if (empty($kode_pos)) { ?>
                                    <small class="mobile-text text-muted text-danger" id="GetKodePos">None</small>
                                <?php } else { ?>
                                    <small class="mobile-text text-muted" id="GetKodePos"><?php echo $escapeProfileHtml($kode_pos); ?></small>
                                <?php } ?>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col col-md-4">
                                <small class="mobile-text">Status</small>
                            </div>
                            <div class="col col-md-8">
                                <?php if ($status === 'Active') { ?>
                                    <small class="mobile-text text-muted text-success" id="GetStatus"><?php echo $escapeProfileHtml($status); ?></small>
                                <?php } else { ?>
                                    <small class="mobile-text text-muted text-danger" id="GetStatus"><?php echo $escapeProfileHtml($status); ?></small>
                                <?php } ?>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col col-md-4">
                                <small class="mobile-text">Tgl.Daftar</small>
                            </div>
                            <div class="col col-md-8">
                                <small class="mobile-text text-muted"><?php echo $escapeProfileHtml($TanggalDaftar); ?></small>
                            </div>
                        </div>
                    </div>
                    <div class="box_custome_footer">
                        <div class="row mt-3">
                            <div class="col-md-12 text-center">
                                <button type="button" class="button_more m-2" data-bs-toggle="modal" data-bs-target="#ModalUbahPassword">
                                    <i class="bi bi-key"></i> Ubah Password
                                </button>
                                <button type="button" class="button_more m-2" data-bs-toggle="modal" data-bs-target="#ModalUbahProfil">
                                    <i class="bi bi-pencil"></i> Ubah Profil
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
