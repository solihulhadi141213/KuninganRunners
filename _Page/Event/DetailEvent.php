<?php
    $memberCanRegisterForEvent = !empty($_SESSION['id_member_login'])
        && !empty($_SESSION['login_expired'])
        && $_SESSION['login_expired'] >= date('Y-m-d H:i:s');
?>
<section id="event-detail" class="home-section section login-page" aria-labelledby="event-detail-title">
    <div class="container">
        <header class="home-section-heading">
            <h2 id="event-detail-title"><i class="bi bi-calendar-event" aria-hidden="true"></i> Detail Event</h2>
            <p>Informasi lengkap mengenai event yang Anda pilih.</p>
        </header>
        <div class="home-section-action mb-4 d-flex justify-content-center flex-wrap gap-2">
            <a href="index.php" class="btn btn-outline-primary btn-sm"><i class="bi bi-house" aria-hidden="true"></i> Beranda</a>
            <?php if ($memberCanRegisterForEvent) { ?>
                <a href="index.php?Page=Profil" class="btn btn-outline-primary btn-sm"><i class="bi bi-person-circle" aria-hidden="true"></i> Profil</a>
            <?php } ?>
        </div>
    </div>
<?php
    //Apabila ID Tidak Ada
    if(empty($_GET['id'])){
        echo '  <div class="container">';
        echo '      <p class="home-empty-state text-danger" role="alert">ID Event tidak boleh kosong.</p>';
        echo '  </div>';
    }else{
        //Buat Variabel
        $id_event=$_GET['id'];
        $id_event=validateAndSanitizeInput($id_event);
        $GetDetailEvent=DetailEvent($url_server,$xtoken,$id_event);
        $response=json_decode($GetDetailEvent,true);
        //Apabila Terjadi Kesalahan Pada Saat Memperpanjang Session
        if(!isset($response['response']['code']) || $response['response']['code']!==200){
            echo '  <div class="container">';
            echo '      <p class="home-empty-state text-danger" role="alert">'.htmlspecialchars((string) ($response['response']['message'] ?? 'Detail event tidak dapat dimuat.'), ENT_QUOTES, 'UTF-8').'</p>';
            echo '  </div>';
        }else{
            $metadata=$response['metadata'];
            $tanggal_mulai=$metadata['tanggal_mulai'];
            $tanggal_selesai=$metadata['tanggal_selesai'];
            $mulai_pendaftaran=$metadata['mulai_pendaftaran'];
            $selesai_pendaftaran=$metadata['selesai_pendaftaran'];
            $nama_event=$metadata['nama_event'];
            $keterangan=$metadata['keterangan'];
            $poster=$metadata['poster'];
            $event_poster=$metadata['event_poster'];
            $rute=$metadata['rute'];
            $kategori=$metadata['kategori'];
            $memberHasEventRegistration = false;
            if ($memberCanRegisterForEvent) {
                $memberRegistrationResponse = json_decode(DaftarPesertaByMember(
                    $url_server,
                    $xtoken,
                    $_SESSION['id_member_login'],
                    $id_event,
                    $_SESSION['email']
                ), true);
                $memberRegistrationList = $memberRegistrationResponse['metadata']['list_peserta'] ?? [];
                $memberHasEventRegistration = is_array($memberRegistrationList) && !empty($memberRegistrationList);
            } else {
                $_SESSION['url_back'] = 'index.php?Page=DetailEvent&id=' . rawurlencode((string) $id_event);
            }
            $strtotime1=strtotime($tanggal_mulai);
            $strtotime2=strtotime($tanggal_selesai);
            $strtotime3=strtotime($mulai_pendaftaran);
            $strtotime4=strtotime($selesai_pendaftaran);
            $tanggal_mulai_format=date('d F Y (H:i T)',$strtotime1);
            $tanggal_selesai_format=date('d/m/Y H:i',$strtotime2);
            $mulai_pendaftaran_format=date('d/m/Y (H:i T)',$strtotime3);
            $selesai_pendaftaran_format=date('d/m/Y( H:i T)',$strtotime4);
            //Mengubah Image Ke base 64
            $image_data = base64_encode(file_get_contents($poster));
            $base64_image = "data:image/png;base64,$image_data";
?>
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="home-about-card h-auto overflow-visible mb-4">
                                <div class="row mb-3">
                                    <div class="col-12">
                                        <h3 class="mb-0"><?php echo htmlspecialchars((string) $nama_event, ENT_QUOTES, 'UTF-8'); ?></h3>
                                    </div>
                                </div>
                                <div class="row mb-4">
                                    <div class="col-md-4 mb-3">
                                        <!-- Menampilkan Poster -->
                                        <div class="row mb-3">
                                            <div class="col-12">
                                                <?php
                                                    echo '
                                                        <a class="glightbox" href="'.$poster.'">
                                                            <img src="'.$base64_image.'" alt="Poster '.$nama_event.'" class="img-fluid rounded-3" width="100%">
                                                        </a>
                                                    ';
                                                ?>
                                            </div>
                                        </div>
                                        <div class="row mb-3 border-1 border-bottom">
                                            <?php
                                                if(!empty($event_poster)){
                                                    foreach($event_poster as $event_poster_list){
                                                        $poster_event_url = $event_poster_list['poster_event_url'];
                                                        echo '
                                                            <div class="col-3 mb-3">
                                                                <a class="glightbox" href="'.$poster_event_url.'">
                                                                    <img src="'.$poster_event_url.'" class="img-fluid rounded-2" width="100%" alt="Poster tambahan event">
                                                                </a>
                                                            </div>
                                                        ';
                                                    }
                                                }
                                            ?>
                                        </div>
                                    </div>
                                    <div class="col-md-8 mb-3">
                                        <div class="row mb-3">
                                            <div class="col-md-12">
                                                <span class="text-secondary fw-semibold">Keterangan/Deskripsi</span>
                                            </div>
                                            <div class="col-md-12">
                                                <p class="mb-0 text-dark"><?php echo "$keterangan"; ?></p>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-12">
                                                <span class="text-secondary fw-semibold">Pelaksanaan</span>
                                            </div>
                                            <div class="col-md-12">
                                                <span class="text-dark"><?php echo "$tanggal_mulai_format"; ?></span>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-12">
                                                <span class="text-secondary fw-semibold">Pendaftaran</span>
                                            </div>
                                            <div class="col-md-12">
                                                <span class="text-dark"><?php echo "$mulai_pendaftaran_format - $selesai_pendaftaran_format"; ?></span>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-md-12">
                                                <span class="text-secondary fw-semibold">Kategori Event</span>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="credit text-dark">
                                                        <ol>
                                                            <?php
                                                                foreach($kategori as $list_kategori){
                                                                    $nama_kategori=$list_kategori['kategori'];
                                                                    $deskripsi=$list_kategori['deskripsi'];
                                                                    $biaya_pendaftaran=$list_kategori['biaya_pendaftaran'];
                                                                    if(empty($biaya_pendaftaran)){
                                                                        $biaya_pendaftaran=0;
                                                                    }
                                                                    //Format Rupiah
                                                                    $BiayaPendaftaran="Rp " . number_format($biaya_pendaftaran, 0, ',', '.');
                                                                    echo '<li class="mb-3">';
                                                                    echo '  '.$nama_kategori.'<br>';
                                                                    echo '  <small>'.$deskripsi.'</small><br>';
                                                                    echo '  <small>Biaya pendaftaran: <span class="text-info">'.$BiayaPendaftaran.'</span></small><br>';
                                                                    echo '';
                                                                    echo '</li>';
                                                                }
                                                            ?>
                                                        </ol>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-4">
                                    <div class="col-md-12 d-flex flex-wrap gap-2">
                                        <?php if (!$memberCanRegisterForEvent) { ?>
                                            <div class="home-empty-state" role="status">
                                                <p class="mb-3">Login terlebih dahulu untuk mendaftar event ini.</p>
                                                <a href="index.php?Page=Login" class="btn btn-primary btn-sm">
                                                    <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Login/Daftar
                                                </a>
                                            </div>
                                        <?php } elseif ($memberHasEventRegistration) { ?>
                                            <a href="index.php?Page=DetailPendaftaranEvent&amp;id=<?php echo rawurlencode((string) $id_event); ?>" class="btn btn-primary btn-sm">
                                                <i class="bi bi-info-circle" aria-hidden="true"></i> Detail Pendaftaran
                                            </a>
                                        <?php } else { ?>
                                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#ModalPendaftaranEvent">
                                                <i class="bi bi-person-plus" aria-hidden="true"></i> Daftar Event
                                            </button>
                                        <?php } ?>
                                    </div>
                                </div>
                        </div>
                        <div class="home-about-card h-auto overflow-visible mb-4" id="ShowRuteEvent">
                                <div class="row mb-3">
                                    <div class="col-12">
                                        <h3 class="mb-0"><i class="bi bi-map" aria-hidden="true"></i> Map &amp; Elevation</h3>
                                    </div>
                                </div>
                                <?php
                                    $no_rute=1;
                                    foreach($kategori as $list_kategori){
                                        $id_event_kategori=$list_kategori['id_event_kategori'];
                                        $nama_kategori=$list_kategori['kategori'];
                                        $deskripsi=$list_kategori['deskripsi'];
                                        $rute_list=$list_kategori['rute'];
                                        $biaya_pendaftaran=$list_kategori['biaya_pendaftaran'];
                                        if(empty($biaya_pendaftaran)){
                                            $biaya_pendaftaran=0;
                                        }
                                        //Format Rupiah
                                        $BiayaPendaftaran="Rp " . number_format($biaya_pendaftaran, 0, ',', '.');
                                        if (!in_array(pathinfo($rute_list, PATHINFO_EXTENSION), ['gpx'])) {
                                            echo '<div class="row mb-3">';
                                            echo '  <div class="col-md-12">';
                                            echo '      <div class="alert alert-danger border-1 alert-dismissible fade show" role="alert">';
                                            echo '          <small class="credit">';
                                            echo '              <code class="text-dark">';
                                            echo '                  File Rute memiliki format tidak didukung.';
                                            echo '              </code>';
                                            echo '          </small>';
                                            echo '      </div>';
                                            echo '  </div>';
                                            echo '</div>';
                                        } else {
                                            // Membaca file GPX dan mengekstrak data elevasi
                                            $xml = simplexml_load_file($rute_list);
                                            $elevation_data = [];
                                            foreach ($xml->trk->trkseg->trkpt as $trkpt) {
                                                $lat = (float) $trkpt['lat'];
                                                $lon = (float) $trkpt['lon'];
                                                $ele = (float) $trkpt->ele;
                                                $elevation_data[] = ['lat' => $lat, 'lon' => $lon, 'elevation' => $ele];
                                            }
                                            // Mengubah data elevasi ke format JSON
                                            $elevation_json = json_encode($elevation_data);
                                            echo '
                                                <div class="row mb-3">
                                                    <div class="col-12">
                                                        <h2 class="text-dark">'.$no_rute.'. '.$nama_kategori.'</h2>
                                                    </div>
                                                </div>
                                            ';
                                ?>
                                <script>
                                    var elevationData = <?php echo $elevation_json; ?>;
                                </script>
                                <div class="row mb-3">
                                    <div class="col-md-12 text-center">
                                        <iframe src="<?php echo "$url_server/MapRute.php?id=$id_event_kategori"; ?>" style="width: 100%; height: 400px; border: none;"></iframe>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-12" id="ChartRute<?php echo $no_rute; ?>">
                                        
                                    </div>
                                </div>
                                <script>
                                // Inisialisasi data elevasi dan jarak kumulatif
                                    var distance = 0;
                                    var elevationDataSeries = elevationData.map(function(point, index) {
                                        if (index > 0) {
                                            var prevPoint = elevationData[index - 1];
                                            var lat1 = prevPoint.lat;
                                            var lon1 = prevPoint.lon;
                                            var lat2 = point.lat;
                                            var lon2 = point.lon;

                                            // Menghitung jarak menggunakan Haversine formula
                                            var R = 6371e3; // Radius Bumi dalam meter
                                            var φ1 = lat1 * Math.PI / 180;
                                            var φ2 = lat2 * Math.PI / 180;
                                            var Δφ = (lat2 - lat1) * Math.PI / 180;
                                            var Δλ = (lon2 - lon1) * Math.PI / 180;

                                            var a = Math.sin(Δφ / 2) * Math.sin(Δφ / 2) +
                                                    Math.cos(φ1) * Math.cos(φ2) *
                                                    Math.sin(Δλ / 2) * Math.sin(Δλ / 2);
                                            var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));

                                            var d = R * c; // Jarak antara dua titik
                                            distance += d;
                                        }
                                        return [distance, point.elevation];
                                    });
                                    // Konfigurasi ApexCharts dengan warna yang lebih jelas
                                    var options = {
                                        chart: {
                                            type: 'line',
                                            height: 400,
                                            toolbar: {
                                                show: false
                                            }
                                        },
                                        series: [{
                                            name: 'Elevasi',
                                            data: elevationDataSeries
                                        }],
                                        xaxis: {
                                            type: 'numeric',
                                            title: {
                                                text: 'Jarak (m)'
                                            }
                                        },
                                        yaxis: {
                                            title: {
                                                text: 'Elevasi (m)'
                                            }
                                        },
                                        tooltip: {
                                            x: {
                                                formatter: function(value) {
                                                    return value.toFixed(2) + ' m';
                                                }
                                            },
                                            y: {
                                                formatter: function(value) {
                                                    return value.toFixed(2) + ' m';
                                                }
                                            }
                                        },
                                        stroke: {
                                            curve: 'smooth',
                                            width: 3, // Menambah ketebalan garis agar lebih jelas
                                            colors: ['#FF5733'] // Warna garis yang lebih mencolok
                                        },
                                        markers: {
                                            size: 0 // Menyembunyikan titik pada garis
                                        },
                                        fill: {
                                            type: 'gradient',
                                            gradient: {
                                                shadeIntensity: 1,
                                                opacityFrom: 0.9, // Mengatur transparansi untuk membuat garis tetap terlihat
                                                opacityTo: 0.8,
                                                stops: [0, 90, 100]
                                            }
                                        }
                                    };

                                    // Menampilkan grafik dengan ApexCharts
                                    var chart = new ApexCharts(document.querySelector("#ChartRute<?php echo $no_rute; ?>"), options);
                                    chart.render();

                                </script>
                                <?php } $no_rute++;} ?>
                        </div>
                        <div class="home-about-card h-auto overflow-visible mb-4">
                                <div class="row mb-3 align-items-end">
                                    <div class="col-12 col-md mb-3 mb-md-0">
                                        <h3 class="mb-1"><i class="bi bi-people" aria-hidden="true"></i> Peserta Event</h3>
                                        <p class="mb-0 text-secondary">Daftar peserta yang telah mendaftar pada event ini.</p>
                                    </div>
                                    <div class="col-12 col-md-6 col-lg-5">
                                        <form action="javascript:void(0);" id="FormPencarianPeserta">
                                            <input type="hidden" id="curent_page" value="1">
                                            <input type="hidden" id="put_id_event" value="<?php echo "$id_event"; ?>">
                                            <div class="input-group">
                                                <input type="search" name="keyword" id="keyword_peserta" class="form-control" placeholder="Cari peserta" aria-label="Cari peserta" autocomplete="off">
                                                <button type="submit" class="btn btn-primary" aria-label="Cari">
                                                    <i class="bi bi-search"></i>
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <div class="table-responsive rounded-3 overflow-hidden">
                                            <table class="table table-hover table-light table-bordered align-middle mb-0">
                                                <thead>
                                                    <tr>
                                                        <th class="text-left"><b>ID</b></th>
                                                        <th class="text-left"><b>Nama Peserta</b></th>
                                                        <th class="text-left"><b>Kategori Event</b></th>
                                                    </tr>
                                                </thead>
                                                <tbody id="TabelPesertaEvent">
                                                    <tr>
                                                        <td colspan="3" class="text-center">Belum Ada Proses</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-12 text-center">
                                        <div class="btn-group btn-group-sm" role="group" aria-label="Navigasi halaman peserta">
                                            <button type="button" class="btn btn-primary" id="PrevButton" aria-label="Halaman sebelumnya">
                                                <i class="bi bi-chevron-left"></i>
                                            </button>
                                            <button type="button" disabled class="btn btn-light" id="PageButton" aria-label="Halaman saat ini">
                                                0/100
                                            </button>
                                            <button type="button" class="btn btn-primary" id="NextButton" aria-label="Halaman berikutnya">
                                                <i class="bi bi-chevron-right"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php if ($memberCanRegisterForEvent && !$memberHasEventRegistration) { ?>
            <div class="modal fade" id="ModalPendaftaranEvent" tabindex="-1" aria-labelledby="ModalPendaftaranEventTitle" aria-hidden="true">
                <div class="modal-dialog modal-md">
                    <div class="modal-content">
                        <form action="javascript:void(0);" id="ProsesPendaftaranEvent">
                            <input type="hidden" name="id_event" value="<?php echo htmlspecialchars((string) $id_event, ENT_QUOTES, 'UTF-8'); ?>">
                            <div class="modal-header border-0">
                                <h5 class="modal-title text-dark" id="ModalPendaftaranEventTitle"><i class="bi bi-pencil"></i> Pendaftaran Event</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        <label for="email">Email Member</label>
                                        <div class="input-group">
                                            <span class="input-group-text" id="inputGroupPrepend">
                                                <small>
                                                    <i class="bi bi-envelope"></i>
                                                </small>
                                            </span>
                                            <input type="email" class="form-control" readonly name="email" id="email" value="<?php echo htmlspecialchars((string) $_SESSION['email'], ENT_QUOTES, 'UTF-8'); ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-12">
                                        Pilih Kategori Event
                                        <?php
                                            foreach($kategori as $list_kategori){
                                                $id_event_kategori=$list_kategori['id_event_kategori'];
                                                $nama_kategori=$list_kategori['kategori'];
                                                $deskripsi=$list_kategori['deskripsi'];
                                                $biaya_pendaftaran=$list_kategori['biaya_pendaftaran'];
                                                if(empty($biaya_pendaftaran)){
                                                    $biaya_pendaftaran=0;
                                                }
                                                //Format Rupiah
                                                $BiayaPendaftaran="Rp " . number_format($biaya_pendaftaran, 0, ',', '.');
                                                echo '<div class="form-check mb-3 p-3 border rounded-3">';
                                                echo '  <input class="form-check-input" type="radio" name="id_event_kategori" id="id_event_kategori'.$id_event_kategori.'" value="'.$id_event_kategori.'">';
                                                echo '  <label class="form-check-label" for="id_event_kategori'.$id_event_kategori.'">';
                                                echo '      <small>'.$nama_kategori.' ('.$BiayaPendaftaran.')</small><br>';
                                                echo '      <small><code class="text text-grayish">'.$deskripsi.'</code></small>';
                                                echo '  </label>';
                                                echo '</div>';
                                            }
                                        ?>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col-md-12" id="NotifikasiPendaftaranEvent">
                                        <!-- Notifikasi Pendaftaran Akan Muncul Disini -->
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer border-0">
                                <button type="submit" class="css-button-fully-rounded--green" id="ButtonPendaftaranEvent">
                                    <i class="bi bi-save"></i> Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <?php } ?>
<?php
        }
    }
?>
</section>
