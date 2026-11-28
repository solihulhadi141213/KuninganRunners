<section id="transaction-history" class="home-section section login-page" aria-labelledby="transaction-history-title">
    <div class="container mb-3">
        <header class="home-section-heading">
            <h2 id="transaction-history-title"><i class="bi bi-cart-check" aria-hidden="true"></i> Riwayat Transaksi Pembelian</h2>
            <p>Daftar transaksi merchandise yang pernah Anda lakukan.</p>
        </header>
        <div class="home-section-action mb-4">
            <a href="index.php?Page=Profil" class="home-more-link"><i class="bi bi-chevron-left" aria-hidden="true"></i> Kembali ke Profil</a>
        </div>
        <?php
            //Sebelum Menampilkan Halaman Login, Lakukan Validasi Terhadap Session id_member_login
            //Apabila Session Tidak Ada
            if (empty($_SESSION['id_member_login']) || empty($_SESSION['login_expired'])) {
                $_SESSION['url_back']="index.php?Page=RiwayatTransaksi";
                include "_Page/Profil/no_access_member.php";
            }else{
                //Apabila Session Sudah Expired
                if($_SESSION['login_expired']<date('Y-m-d H:i:s')){
                    $_SESSION['url_back']="index.php?Page=RiwayatTransaksi";
                    include "_Page/Profil/no_access_member.php";
                }else{
                //Perpanjang Session Akses Member
                    $email_member=$_SESSION['email'];
                    $id_member_login=$_SESSION['id_member_login'];
                    $UpdateSessionMemberLogin=UpdateSessionMemberLogin($url_server,$xtoken,$email_member,$id_member_login);
                    $response=json_decode($UpdateSessionMemberLogin,true);
                    //Apabila Terjadi Kesalahan Pada Saat Memperpanjang Session
                    if($response['response']['code']!==200){
                        echo '      <div class="row">';
                        echo '          <div class="col-md-4"></div>';
                        echo '              <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">';
                        echo '                  <div class="service-box">';
                        echo '                      <div class="alert alert-danger alert-dismissible fade show" role="alert">';
                        echo '                          <small>';
                        echo '                              '.$response['response']['message'].'';
                        echo '                          </small>';
                        echo '                      </div>';
                        echo '                  </div>';
                        echo '              </div>';
                        echo '          <div class="col-md-4"></div>';
                        echo '      </div>';
                    }else{
                        $new_expired_date=$response['metadata']['datetime_expired'];
                        $_SESSION['login_expired']=$new_expired_date;
                        //Buka Data Member
                        $DetailProfilMember=DetailProfilMember($url_server,$xtoken,$email_member,$id_member_login);
                        $response=json_decode($DetailProfilMember,true);
                        if($response['response']['code']!==200){
                            echo '      <div class="row">';
                            echo '          <div class="col-md-4"></div>';
                            echo '              <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">';
                            echo '                  <div class="service-box">';
                            echo '                      <div class="alert alert-danger alert-dismissible fade show" role="alert">';
                            echo '                          <small>';
                            echo '                              '.$response['response']['message'].'';
                            echo '                          </small>';
                            echo '                      </div>';
                            echo '                  </div>';
                            echo '              </div>';
                            echo '          <div class="col-md-4"></div>';
                            echo '      </div>';
                        }else{
                            $metadata_member=$response['metadata'];
                            $email=$metadata_member['email'];
                            //Apabila Berhasil Tampilkan Riwayat Transaksi
                            $DataRiwayatTransaksi=DataRiwayatTransaksi($url_server,$xtoken,$email_member,$id_member_login);
                            $riwayat_transaksi_arry = is_string($DataRiwayatTransaksi)
                                ? json_decode($DataRiwayatTransaksi, true)
                                : null;
                            $riwayatStatus = is_array($riwayat_transaksi_arry['response'] ?? null)
                                ? $riwayat_transaksi_arry['response']
                                : [];
                            if (!is_array($riwayat_transaksi_arry) || (int) ($riwayatStatus['code'] ?? 0) !== 200) {
                                $riwayatError = htmlspecialchars((string) ($riwayatStatus['message'] ?? 'Riwayat transaksi tidak dapat dimuat.'), ENT_QUOTES, 'UTF-8');
                                echo '      <div class="row">';
                                echo '          <div class="col-md-4"></div>';
                                echo '              <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">';
                                echo '                  <div class="service-box">';
                                echo '                      <div class="alert alert-danger alert-dismissible fade show" role="alert">';
                                echo '                          <small>';
                                echo '                              '.$riwayatError;
                                echo '                          </small>';
                                echo '                      </div>';
                                echo '                  </div>';
                                echo '              </div>';
                                echo '          <div class="col-md-4"></div>';
                                echo '      </div>';
                            }else{
                                $metadata = is_array($riwayat_transaksi_arry['metadata'] ?? null)
                                    ? $riwayat_transaksi_arry['metadata']
                                    : [];
                                if(empty(count($metadata))){
                                    echo '<div class="row">';
                                    echo '  <div class="col-md-12" data-aos="fade-up" data-aos-delay="100">';
                                    echo '      <div class="service-box">';
                                    echo '          <div class="alert alert-danger alert-dismissible fade show" role="alert">';
                                    echo '              <small>';
                                    echo '                  Anda Tidak Mempunyai  Riwayat Transaksi Pembelian';
                                    echo '              </small>';
                                    echo '          </div>';
                                    echo '      </div>';
                                    echo '  </div>';
                                    echo '</div>';
                                }else{
                                    //Tampilkan Data
                                    $no=1;
                                    foreach ($metadata as $list_transaksi) {
                                        $kode_transaksi=$list_transaksi['kode_transaksi'];
                                        $raw_member=$list_transaksi['raw_member'];
                                        $pengiriman=$list_transaksi['pengiriman'];
                                        $datetime=$list_transaksi['datetime'];
                                        $rincian=$list_transaksi['rincian'];
                                        $jumlah=$list_transaksi['jumlah'];
                                        $payment=$list_transaksi['payment'];
                                        $status=$list_transaksi['status'];
                                        //Format Tanggal Transaksi
                                        $strtotime=strtotime($datetime);
                                        $tanggal_transaksi=date('d F Y H:i',$strtotime);
                                        //Format jumlah
                                        $jumlah='Rp ' . number_format($jumlah, 0, ',', '.');
                                        //Buka Nomor Resi
                                        if(!empty($pengiriman)){
                                            if(empty($pengiriman['no_resi'])){
                                                $no_resi="";
                                            }else{
                                                $no_resi=$pengiriman['no_resi'];
                                            }
                                        }else{
                                            $no_resi="";
                                        }
                                        //Inisiasi status
                                        if($status=="Lunas"){
                                            $LabelStatus='<span class="text-success"><i class="bi bi-check-circle"></i> Lunas</span>';
                                        }else{
                                            if($status=="Menunggu"){
                                                $LabelStatus='<span class="text-danger"><i class="bi bi-clock"></i> Menunggu Validasi</span>';
                                            }else{
                                                $LabelStatus='<span class="text-warning"><i class="bi bi-coin"></i> Menunggu Pembayaran</span>';
                                            }
                                        }
                                        //Sensor Kode Transaksi
                                        // Trim untuk menghilangkan spasi di awal/akhir
                                        $kode_transaksi = trim($kode_transaksi);

                                        // Ambil 4 digit terakhir
                                        $akhir = substr($kode_transaksi, -4);

                                        // Tambahkan tanda bintang di depannya
                                        $kode_transaksi_terformat = "***" . $akhir;
        ?>
                                        <article class="home-about-card h-auto w-100 mb-4">
                                            <div class="w-100">
                                                <div class="row border-1 border-bottom mb-3">
                                                    <div class="col-md-12 mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                                                        <h3 class="mb-0"><i class="bi bi-calendar-check" aria-hidden="true"></i> <?php echo "$tanggal_transaksi"; ?></h3>
                                                        <span class="text-secondary">Transaksi <?php echo "$kode_transaksi_terformat"; ?></span>
                                                    </div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-6 text-dark">
                                                        <div class="row">
                                                            <div class="col col-md-4">
                                                                <small class="mobile-text">Kode Transaksi</small>
                                                            </div>
                                                            <div class="col col-md-8">
                                                                <small class="mobile-text">
                                                                     <?php echo htmlspecialchars($kode_transaksi_terformat, ENT_QUOTES, 'UTF-8'); ?>
                                                                </small>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col col-md-4">
                                                                <small class="mobile-text">Rincian</small>
                                                            </div>
                                                            <div class="col col-md-8">
                                                                <small class="mobile-text">
                                                                     <?php echo htmlspecialchars((string) $rincian, ENT_QUOTES, 'UTF-8'); ?> Item
                                                                </small>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col col-md-4">
                                                                <small class="mobile-text">Jumlah Tagihan</small>
                                                            </div>
                                                            <div class="col col-md-8">
                                                                <small class="mobile-text">
                                                                     <?php echo htmlspecialchars($jumlah, ENT_QUOTES, 'UTF-8'); ?>
                                                                </small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 text-dark">
                                                        <div class="row">
                                                            <div class="col col-md-4">
                                                                <small class="mobile-text">Pembayaran</small>
                                                            </div>
                                                            <div class="col col-md-8">
                                                                <small class="mobile-text">
                                                                    <?php
                                                                        if(empty($payment)){
                                                                            echo '<span class="text-danger">Tidak Ada</span>';
                                                                        }else{
                                                                            echo '<span class="text-secondary">'.htmlspecialchars((string) $payment, ENT_QUOTES, 'UTF-8').' Record</span>';
                                                                        }
                                                                    ?>
                                                                </small>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col col-md-4">
                                                                <small class="mobile-text">No.Resi</small>
                                                            </div>
                                                            <div class="col col-md-8">
                                                                <small class="mobile-text">
                                                                    <?php
                                                                        if(empty($no_resi)){
                                                                            echo '<span class="text-danger">Tidak Ada</span>';
                                                                        }else{
                                                                            echo '<span class="text-secondary">'.htmlspecialchars((string) $no_resi, ENT_QUOTES, 'UTF-8').'</span>';
                                                                        }
                                                                    ?>
                                                                </small>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <div class="col col-md-4">
                                                                <small class="mobile-text">Status Transaksi</small>
                                                            </div>
                                                            <div class="col col-md-8">
                                                                <small class="mobile-text">
                                                                    <?php echo "$LabelStatus"; ?>
                                                                </small>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-12">
                                                                <a class="home-more-link" href="index.php?Page=DetailTransaksi&kode=<?php echo "$kode_transaksi"; ?>">
                                                                    Lihat Detail <i class="bi bi-chevron-right" aria-hidden="true"></i>
                                                                </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
        <?php
                                    }
                                }
                            }
                        }
                    }
                }
            }
        ?>
    </div>
</section>


