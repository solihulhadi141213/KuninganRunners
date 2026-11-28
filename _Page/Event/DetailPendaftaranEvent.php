<section id="event-registration-detail" class="home-section section event-registration-page" aria-labelledby="event-registration-title">
    <div class="container">
        <header class="home-section-heading">
            <h2 id="event-registration-title"><i class="bi bi-info-circle" aria-hidden="true"></i> Detail Pendaftaran</h2>
            <p>Uraian dan informasi lengkap mengenai status pendaftaran event.</p>
        </header>
        <div class="row">
            <div class="col-md-12">
                <?php
                    //Menampilkan Notifikasi Proses
                    if(!empty($_SESSION['notifikasi_proses'])){
                        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">';
                        echo '  '.$_SESSION['notifikasi_proses'].'';
                        echo '  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
                        echo '</div><br>';
                        //Hapus Session Notifikasi Proses
                        unset($_SESSION['notifikasi_proses']);
                    }
                ?>
            </div>
        </div>
        <?php
            //Apabila ID Tidak Ada
            if(empty($_GET['id'])){
                include "_Page/Error/no_id.php";
                echo '</div></section>';
                return;
            }
            //Buat Variabel
            $id_event=validateAndSanitizeInput($_GET['id']);

            //Validasi Akses Pengguna
            if(empty($_SESSION['id_member_login']) || empty($_SESSION['login_expired']) || empty($_SESSION['email']) || $_SESSION['login_expired']<date('Y-m-d H:i:s')){
                $_SESSION['url_back']="index.php?Page=DetailPendaftaranEvent&id=" . rawurlencode((string) $id_event);
                include "_Page/Error/no_access.php";
                echo '</div></section>';
                return;
            }

            //Perpanjang Session Akses Member
            $email_member=$_SESSION['email'];
            $id_member_login=$_SESSION['id_member_login'];
            $UpdateSessionMemberLogin=UpdateSessionMemberLogin($url_server,$xtoken,$email_member,$id_member_login);

            //Bersihkan Variabel
            $id_event=validateAndSanitizeInput($id_event);

            //Buka Detail Event
            $GetDetailEvent=DetailEvent($url_server,$xtoken,$id_event);
            $response_detail_event=json_decode($GetDetailEvent,true);
            //Apabila Terjadi Kesalahan Pada Saat Memperpanjang Session
            if((int) ($response_detail_event['response']['code'] ?? 0) !== 200){
                $detailEventError = htmlspecialchars((string) ($response_detail_event['response']['message'] ?? 'Detail event tidak dapat dimuat.'), ENT_QUOTES, 'UTF-8');
                echo '  <div class="container">';
                echo '      <div class="row gy-5">';
                echo '          <div class="col-12"><p class="home-empty-state text-danger" role="alert">'.$detailEventError.'</p></div>';
                echo '      </div>';
                echo '  </div>';
                echo '</div></section>';
                return;
            }
            $metadata_detail_event = is_array($response_detail_event['metadata'] ?? null) ? $response_detail_event['metadata'] : [];
            $tanggal_mulai=$metadata_detail_event['tanggal_mulai'] ?? '';
            $tanggal_selesai=$metadata_detail_event['tanggal_selesai'] ?? '';
            $mulai_pendaftaran=$metadata_detail_event['mulai_pendaftaran'] ?? '';
            $selesai_pendaftaran=$metadata_detail_event['selesai_pendaftaran'] ?? '';
            $nama_event=$metadata_detail_event['nama_event'] ?? 'Event';
            $eventStartTimestamp = $tanggal_mulai !== '' ? strtotime($tanggal_mulai) : false;
            $eventEndTimestamp = $tanggal_selesai !== '' ? strtotime($tanggal_selesai) : false;
            $registrationStartTimestamp = $mulai_pendaftaran !== '' ? strtotime($mulai_pendaftaran) : false;
            $registrationEndTimestamp = $selesai_pendaftaran !== '' ? strtotime($selesai_pendaftaran) : false;
            $eventDateLabel = $eventStartTimestamp !== false ? date('d F Y', $eventStartTimestamp) : 'Tanggal menyusul';
            $eventTimeStartLabel = $eventStartTimestamp !== false ? date('H:i', $eventStartTimestamp) : '--:--';
            $eventTimeEndLabel = $eventEndTimestamp !== false ? date('H:i T', $eventEndTimestamp) : '--:--';
            $registrationStartLabel = $registrationStartTimestamp !== false ? date('d F Y', $registrationStartTimestamp) : 'Tanggal menyusul';
            $registrationEndLabel = $registrationEndTimestamp !== false ? date('d F Y', $registrationEndTimestamp) : 'Tanggal menyusul';
            
            //Tampilkan Informasi Event
            echo '
                <div class="container">
                <div class="row event-registration-back-row">
                    <div class="col-12">
                        <a class="home-more-link event-registration-back-link" href="index.php?Page=DetailEvent&id='.$id_event.'">
                            <i class="bi bi-chevron-left"></i> Kembali
                        </a>
                    </div>
                </div>
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="event-registration-card">
                                    <div class="row mb-2">
                                        <div class="col-12"><h3>Informasi Event</h3></div>
                                    </div>
                                    <div class="row mb-2 event-registration-info-row">
                                        <div class="col-5 col-md-4"><small>Nama Event</small></div>
                                        <div class="col-7 col-md-8"><small>'.htmlspecialchars((string) $nama_event, ENT_QUOTES, 'UTF-8').'</small></div>
                                    </div>
                                    <div class="row mb-2 event-registration-info-row">
                                        <div class="col-5 col-md-4"><small>Pelaksanaan</small></div>
                                        <div class="col-7 col-md-8"><small>'.$eventDateLabel.' ('.$eventTimeStartLabel.' s/d '.$eventTimeEndLabel.')</small></div>
                                    </div>
                                    <div class="row mb-0 event-registration-info-row">
                                        <div class="col-5 col-md-4"><small>Pendaftaran</small></div>
                                        <div class="col-7 col-md-8"><small>'.$registrationStartLabel.' s/d '.$registrationEndLabel.'</small></div>
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
            ';
                
            //Buka Daftar Peserta Berdasarkan Member
            $DaftarPesertaByMember=DaftarPesertaByMember($url_server,$xtoken,$id_member_login,$id_event,$email_member);
            $response_peserta_member=json_decode($DaftarPesertaByMember,true);
            
            //Apabila Terjadi Kesalahan Pada Saat Menampilkan Daftar Peserta
            if((int) ($response_peserta_member['response']['code'] ?? 0) !== 200){
                $participantError = htmlspecialchars((string) ($response_peserta_member['response']['message'] ?? 'Daftar peserta tidak dapat dimuat.'), ENT_QUOTES, 'UTF-8');
                echo '<div class="home-empty-state text-danger" role="alert">'.$participantError.'</div>';
                echo '</div></section>';
                return;
            }

            $participantMetadata = is_array($response_peserta_member['metadata'] ?? null) ? $response_peserta_member['metadata'] : [];
            $metadata_peserta_member = is_array($participantMetadata['list_peserta'] ?? null) ? $participantMetadata['list_peserta'] : [];
            $detail_transaksi = is_array($participantMetadata['detail_transaksi'] ?? null) ? $participantMetadata['detail_transaksi'] : [];
        ?>
        <div class="container">
            <div class="row">
                <div class="col-12 d-flex justify-content-center">
                    <?php
                        //Jika Transaksi Belum Ada Ijinkan Bersangkutan Tambah Peserta
                        if(empty($detail_transaksi['kode_transaksi'])){
                            echo '
                                <button type="button" class="home-more-link w-100 mb-3" data-bs-toggle="modal" data-bs-target="#ModalTambahPeserta" data-id1="'.$id_event.'" data-id2="'.$id_member_login.'">
                                    <i class="bi bi-plus"></i> Tambah Peserta
                                </button>
                            ';
                        }
                    ?>
                </div>
            </div>
            <div class="row mb-4">
                <div class="col-12">
                    <div class="event-registration-card">
                            <?php
                                if(empty($metadata_peserta_member)){
                                    echo '
                                        <div class="alert alert-danger mobile-text">Belum ada daftar peserta</div>
                                    ';
                                }else{
                                    $no=1;
                                    $jumlah_tagihan=0;
                                    foreach ($metadata_peserta_member as $metadata_peserta_member_list) {
                                        $id_event_peserta=$metadata_peserta_member_list['id_event_peserta'] ?? '';
                                        $status=$metadata_peserta_member_list['status'] ?? '';
                                        $biaya_pendaftaran=(float) ($metadata_peserta_member_list['biaya_pendaftaran'] ?? 0);
                                        $kategori=$metadata_peserta_member_list['kategori'] ?? '';
                                        $email=$metadata_peserta_member_list['email'] ?? '';
                                        $list_assesment=is_array($metadata_peserta_member_list['list_assesment'] ?? null) ? $metadata_peserta_member_list['list_assesment'] : [];
                                        $biaya_pendaftaran_format='Rp ' . number_format($biaya_pendaftaran, 0, ',', '.');
                                        //Routing Status
                                        if($status=="Lunas"){
                                            $label_status='<span class="badge bg-success">Lunas</span>';
                                        }else{
                                            $label_status='<span class="badge bg-danger">Pending</span>';
                                        }
                                        $jumlah_tagihan=$jumlah_tagihan+$biaya_pendaftaran;
                                        echo '<div class="row mb-4 pb-3 border-bottom event-registration-person">';
                                        $nama_peserta = htmlspecialchars((string) ($metadata_peserta_member_list['nama'] ?? 'Peserta'), ENT_QUOTES, 'UTF-8');
                                        echo '  <div class="col-10 mb-2 mobile-text"><b>'.$no.'. '.$nama_peserta.'</b></div>';
                                        if(empty($detail_transaksi['kode_transaksi'])){
                                            echo '  
                                                <div class="col-2 mb-2 text-end">
                                                    <a href="javascript:void(0);" class="" data-bs-toggle="modal" data-bs-target="#ModalHapusPeserta" data-id1="'.$id_event_peserta.'" data-id2="'.$id_member_login.'">
                                                        <i class="bi bi-x-circle"></i>
                                                    </a>
                                                </div>
                                            ';
                                        }
                                        echo '  <div class="col-12 mb-2 mobile-text">';
                                        echo '  
                                            <div class="row mb-2 event-registration-info-row">
                                                <div class="col-5 col-md-4"><small>Email</small></div>
                                                <div class="col-7 col-md-8"><small>'.htmlspecialchars((string) $email, ENT_QUOTES, 'UTF-8').'</small></div>
                                            </div>
                                        ';

                                        foreach ($list_assesment as $list_assesment_list) {
                                            if (!is_array($list_assesment_list)) {
                                                continue;
                                            }
                                            $form_name = htmlspecialchars((string) ($list_assesment_list['form_name'] ?? ''), ENT_QUOTES, 'UTF-8');
                                            $assessment_value = htmlspecialchars((string) ($list_assesment_list['assesment_value'] ?? ''), ENT_QUOTES, 'UTF-8');
                                            echo '  
                                                <div class="row mb-2 event-registration-info-row">
                                                    <div class="col-5 col-md-4"><small>'.$form_name.'</small></div>
                                                    <div class="col-7 col-md-8"><small>'.$assessment_value.'</small></div>
                                                </div>
                                            ';
                                        }
                                        
                                        echo '  
                                            <div class="row mb-2 event-registration-info-row">
                                                <div class="col-5 col-md-4"><small>Kategori</small></div>
                                                <div class="col-7 col-md-8"><small>'.htmlspecialchars((string) $kategori, ENT_QUOTES, 'UTF-8').'</small></div>
                                            </div>
                                        ';

                                        echo '  
                                            <div class="row mb-2 event-registration-info-row">
                                                <div class="col-5 col-md-4"><small>Biaya Pendaftaran</small></div>
                                                <div class="col-7 col-md-8"><small>'.$biaya_pendaftaran_format.'</small></div>
                                            </div>
                                        ';

                                        echo '  </div>';
                                        echo '</div>';
                                        $no++;
                                    }
                                    $jumlah_tagihan_format='Rp ' . number_format($jumlah_tagihan, 0, ',', '.');
                                    echo '
                                        <div class="row mb-2 border-1 border-bottom">
                                            <div class="col-4 mb-3 mobile-text">Subtotal</div>
                                            <div class="col-1 mb-3 mobile-text">:</div>
                                            <div class="col-7 mb-3 mobile-text">'.$jumlah_tagihan_format.'</div>
                                        </div>
                                    ';
                                    //Jika Kode transaksi belum ada 
                                    if(empty($detail_transaksi['kode_transaksi'])){
                                        echo '
                                            <div class="row mb-2">
                                                <div class="col-12 mb-3">
                                                    <button type="button" class="button_keranjang" data-bs-toggle="modal" data-bs-target="#ModalSimpanTransaksi" data-id1="'.$id_event.'" data-id2="'.$id_member_login.'">
                                                        <i class="bi bi-arrow-right-circle"></i> Lanjutkan Pembayaran
                                                    </button>
                                                </div>
                                            </div>
                                        ';
                                    }

                                    //Jika Sudah Ada Transaksi
                                    if(!empty($detail_transaksi['kode_transaksi'])){
                                        $kode_transaksi=$detail_transaksi['kode_transaksi'];
                                        $datetime=$detail_transaksi['datetime'];
                                        $tagihan=$detail_transaksi['tagihan'];
                                        if(!empty($detail_transaksi['ppn_pph'])){
                                            $ppn_pph=$detail_transaksi['ppn_pph'];
                                        }else{
                                            $ppn_pph=0;
                                        }
                                        if(!empty($detail_transaksi['biaya_layanan'])){
                                            $biaya_layanan=$detail_transaksi['biaya_layanan'];
                                        }else{
                                            $biaya_layanan=0;
                                        }
                                        if(!empty($detail_transaksi['potongan_lainnya'])){
                                            $potongan_lainnya=$detail_transaksi['potongan_lainnya'];
                                        }else{
                                            $potongan_lainnya=0;
                                        }
                                        if(!empty($detail_transaksi['jumlah'])){
                                            $jumlah=$detail_transaksi['jumlah'];
                                        }else{
                                            $jumlah=0;
                                        }
                                        $status_pembayaran=$detail_transaksi['status'] ?? "";

                                        //Format Rupiah
                                        $tagihan_format='Rp ' . number_format($tagihan, 0, ',', '.');
                                        $ppn_pph_format='Rp ' . number_format($ppn_pph, 0, ',', '.');
                                        $biaya_layanan_format='Rp ' . number_format($biaya_layanan, 0, ',', '.');
                                        $jumlah_format='Rp ' . number_format($jumlah, 0, ',', '.');
                                        echo '
                                            <div class="row mb-2">
                                                <div class="col-4 mobile-text"><small>Kode Transaksi</small></div>
                                                <div class="col-1 mobile-text"><small>:</small></div>
                                                <div class="col-7 mobile-text"><small>'.$kode_transaksi.'</small></div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-4 mobile-text"><small>Tanggal/Jam</small></div>
                                                <div class="col-1 mobile-text"><small>:</small></div>
                                                <div class="col-7 mobile-text"><small>'.$datetime.'</small></div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-4 mobile-text"><small>Subtotal</small></div>
                                                <div class="col-1 mobile-text"><small>:</small></div>
                                                <div class="col-7 mobile-text"><small>'.$tagihan_format.'</small></div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-4 mobile-text"><small>PPN/PPH</small></div>
                                                <div class="col-1 mobile-text"><small>:</small></div>
                                                <div class="col-7 mobile-text"><small>'.$ppn_pph_format.'</small></div>
                                            </div>
                                            <div class="row mb-2">
                                                <div class="col-4 mobile-text"><small>Biaya Layanan</small></div>
                                                <div class="col-1 mobile-text"><small>:</small></div>
                                                <div class="col-7 mobile-text"><small>'.$biaya_layanan_format.'</small></div>
                                            </div>
                                            <div class="row mb-2 border-1 border-bottom">
                                                <div class="col-4 mb-3"><b>Total</b></div>
                                                <div class="col-1 mb-3"><b>:</b></div>
                                                <div class="col-7 mb-3"><b>'.$jumlah_format.'</b></div>
                                            </div>
                                        ';

                                        if($status_pembayaran!=="Lunas"){
                                            if(!empty($jumlah)){
                                                //Tampilkan Petunjuk Pembayaran
                                                echo '<div class="row mb-3 mt-3">';
                                                echo '  <div class="col-md-12">';
                                                echo '      <div class="alert alert-info alert-dismissible fade show" role="alert">';
                                                echo '          <small class="mobile-text">';
                                                echo '              Berikut ini langkah-langkah pembayaran yang perlu anda ketahui :';
                                                echo '              <ol>';
                                                echo '                  <li>Klik pada tombol <i>Bayar Sekarang</i> pada bagian akhir halaman.</li>';
                                                echo '                  <li>Sistem akan menampilkan pesan <i>Popup</i> yang berisi kode transaksi dan uraian pembayaran.</li>';
                                                echo '                  <li>Klik pada tombol <i>Lanjutkan Pembayaran</i> kemudian pilih metode pembayaran yang anda inginkan.</li>';
                                                echo '                  <li>Ikuti petunjuk pembayaran sesuai metode yang anda pilih.</li>';
                                                echo '                  <li>Setelah anda menyelesaikan pembayaran, silahkan refresh halaman ini untuk mengetahui pembaharuan status pendaftaran anda.</li>';
                                                echo '                  <li>Apabila terdapat kendala dalam proses pembayaran tersebut, silahkan hubungi kami pada kontak yang ada pada halaman beranda.</li>';
                                                echo '              </ol>';
                                                echo '          </small>';
                                                echo '      </div>';
                                                echo '  </div>';
                                                echo '</div>';
                                                //Tampilkan Tombol
                                                echo '
                                                    <div class="row mb-3">
                                                        <div class="col-md-12">
                                                            <div class="form-check">
                                                                <input class="form-check-input" checked type="checkbox" name="konfirmasi_pembayaran_pendaftaran" id="konfirmasi_pembayaran_pendaftaran"  value="Ya">
                                                                <label class="form-check-label" for="konfirmasi_pembayaran_pendaftaran">
                                                                    <small>
                                                                       Saya setuju dan telah membaca berbagai ketentuan dan peraturan yang telah ditetapkan.
                                                                    </small>
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                ';
                                                echo '
                                                    <div class="row mb-3">
                                                        <div class="col-md-6 mb-2">
                                                            <button type="button" class="button_keranjang" data-bs-toggle="modal" data-bs-target="#ModalBayarEvent" data-id="'.$kode_transaksi.'">
                                                                <i class="bi bi-coin"></i> Bayar Sekarang
                                                            </button>
                                                        </div>
                                                        <div class="col-md-6 mb-2">
                                                            <button type="button" class="button_batal" data-bs-toggle="modal" data-bs-target="#ModalPembatalanTransaks" data-id1="'.$kode_transaksi.'" data-id2="'.$id_member_login.'">
                                                                <i class="bi bi-x"></i> Batalkan Transaksi
                                                            </button>
                                                        </div>
                                                    </div>
                                                ';
                                            }else{

                                                //Jika Pendaftaran Gratis
                                                echo '<div class="row mb-3 mt-5">';
                                                echo '  <div class="col-md-12 text-center">';
                                                echo '      <h1 class="text-success"><i class="bi bi-check-circle"></i></h1>';
                                                echo '      <small class="mobile-text text-success">';
                                                echo '          Biaya pendaftaran gratis.';
                                                echo '      </small>';
                                                echo '  </div>';
                                                echo '</div>';
                                            }
                                        }else{
                                            //Jika Sudah Menyelesaikan Pendaftaran
                                            echo '<div class="row mb-3 mt-5">';
                                            echo '  <div class="col-md-12 text-center">';
                                            echo '      <h1 class="text-success"><i class="bi bi-check-circle"></i></h1>';
                                            echo '      <small class="mobile-text text-success">';
                                            echo '          Anda sudah menyelesaikan pendaftaran event ini.';
                                            echo '      </small>';
                                            echo '  </div>';
                                            echo '</div>';
                                        }
                                    }
                                }
                            ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



