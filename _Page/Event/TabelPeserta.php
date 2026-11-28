<?php
    session_start();
    // Koneksi Dan Pengaturan lainnya
    include "../../_Config/Connection.php";
    include "../../_Config/GlobalFunction.php";
    date_default_timezone_set("Asia/Jakarta");
    
    $id_event = "";
    $curent_page = 1;
    $total_page = 1;
    $total_data = 0;
    $keyword = "";
    $xtoken = "";
    $datetime_expired = "";
    $escapeHtml = static function ($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    };

    // Gunakan token sesi yang masih berlaku, atau buat token baru jika belum ada/kedaluwarsa.
    if (!empty($_SESSION['xtoken']) && !empty($_SESSION['datetime_expired']) && $_SESSION['datetime_expired'] > date('Y-m-d H:i:s')) {
        $xtoken = (string) $_SESSION['xtoken'];
        $datetime_expired = (string) $_SESSION['datetime_expired'];
    } else {
        $tokenResponseRaw = GenerateXtoken($url_server, $user_key_server, $password_server);
        $tokenResponse = is_string($tokenResponseRaw) ? json_decode($tokenResponseRaw, true) : null;
        $tokenStatus = is_array($tokenResponse['response'] ?? null) ? $tokenResponse['response'] : [];
        if (is_array($tokenResponse) && (int) ($tokenStatus['code'] ?? 0) === 200) {
            $tokenMetadata = is_array($tokenResponse['metadata'] ?? null) ? $tokenResponse['metadata'] : [];
            $xtoken = (string) ($tokenMetadata['x-token'] ?? '');
            $datetime_expired = (string) ($tokenMetadata['datetime_expired'] ?? '');
        }
    }

    //Periksa Apakah Token Ada atau Berhasil Dibuat
    if(empty($xtoken)){
        echo '
            <tr><td colspan="3" class="text-center">Terjadi Kesalahan Pada Saat Membuat Token Akses Ke Server</td></tr>
        ';
    }else{
        
        //Buat Session
        $_SESSION['datetime_expired'] = $datetime_expired;
        $_SESSION['xtoken'] = $xtoken;

        // Validasi data input tidak boleh kosong
        if (empty($_POST['id_event']) || !is_scalar($_POST['id_event'])) {
            $ValidasiKelengkapanData = "ID Event tidak boleh kosong! Anda wajib mengisi form tersebut.";
            echo '
                <tr><td colspan="3" class="text-center">'.$escapeHtml($ValidasiKelengkapanData).'</td></tr>
            ';
        }else{
            $id_event = validateAndSanitizeInput((string) $_POST['id_event']);
            $pageRaw = $_POST['page'] ?? 1;
            $pageInput = filter_var(is_scalar($pageRaw) ? $pageRaw : 1, FILTER_VALIDATE_INT);
            $page = max(1, $pageInput === false ? 1 : $pageInput);
            $keywordRaw = $_POST['keyword'] ?? '';
            $keyword = trim(is_scalar($keywordRaw) ? (string) $keywordRaw : '');
            //Persiapan Mengirim Data Ke Server
            $curl = curl_init();
            if ($curl === false) {
                echo '<tr><td colspan="3" class="text-center">Koneksi ke server tidak dapat disiapkan.</td></tr>';
            } else {
            curl_setopt_array($curl, array(
                CURLOPT_URL => $url_server . '/_Api/Event/PesertaEvent.php',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => json_encode(array(
                    "id_event" => $id_event,
                    "limit" => 10,
                    "page" => $page,
                    "keyword_by" => "",
                    "keyword" => $keyword,
                )),
                CURLOPT_HTTPHEADER => array(
                    'x-token: ' . $xtoken,
                    'Content-Type: application/json'
                ),
            ));

            // Tambahkan opsi ini jika Anda ingin menonaktifkan verifikasi SSL
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            $response = curl_exec($curl);
            //Konmdisi Response Error
            if (curl_errno($curl)) {
                $error_msg = curl_error($curl);
                $message = $escapeHtml($error_msg);
                echo '
                    <tr><td colspan="3" class="text-center">'.$message.'</td></tr>
                ';
            }else{
                if (empty($response)) {
                    $message = "Tidak Ada Response Apapun";
                    echo '
                        <tr><td colspan="3" class="text-center">'.$message.'</td></tr>
                    ';
                }else{
                    $arry = json_decode($response, true);
                    $apiStatus = is_array($arry['response'] ?? null) ? $arry['response'] : [];
                    if (!is_array($arry) || (int) ($apiStatus['code'] ?? 0) !== 200) {
                        $message = $escapeHtml($apiStatus['message'] ?? 'Respons data peserta tidak valid.');
                        echo '
                            <tr><td colspan="3" class="text-center">'.$message.'</td></tr>
                        '; 
                    }else{
                        $participantMetadata = is_array($arry['metadata'] ?? null) ? $arry['metadata'] : [];
                        $curent_page = max(1, (int) ($participantMetadata['curent_page'] ?? $page));
                        $total_page = max(1, (int) ($participantMetadata['total_page'] ?? 1));
                        $total_data = max(0, (int) ($participantMetadata['total_data'] ?? 0));
                        $list_peserta = is_array($participantMetadata['list_peserta'] ?? null) ? $participantMetadata['list_peserta'] : [];
                        if (empty($list_peserta)) {
                            echo '
                                <tr><td colspan="3" class="text-center">Tidak Ada Data Peserta Yang Ditampilkan</td></tr>
                            '; 
                        }else{
                            foreach($list_peserta as $data_peserta){
                                if (!is_array($data_peserta)) {
                                    continue;
                                }
                                $id_event_peserta = (string) ($data_peserta['id_event_peserta'] ?? '');
                                $nama = $escapeHtml($data_peserta['nama'] ?? 'Peserta');
                                $kategori = $escapeHtml($data_peserta['kategori'] ?? '');
                                $shortened_id = '***' . $escapeHtml(substr($id_event_peserta, 0, 5));
                                echo '
                                    <tr>
                                        <td class="text-left"><small>'.$shortened_id.'</small></td>
                                        <td class="text-left"><small>'.$nama.'</small></td>
                                        <td class="text-left"><small>'.$kategori.'</small></td>
                                    </tr>
                                ';
                            }
                        }
                    }
                }
            }
            // curl_close() tidak lagi diperlukan pada PHP 8; handle dibersihkan otomatis.
            }
        }
    }
?>
<script>
    var curent_page = <?php echo $curent_page; ?>;
    var jumlah_halaman = <?php echo $total_page; ?>;

    // Tempel data ke tombol paging
    $('#PageButton').html('' + curent_page + '/' + jumlah_halaman + '');

    // Disable prev button if on the first page
    if (curent_page == 1) {
        $('#PrevButton').prop('disabled', true);
    }else{
        $('#PrevButton').prop('disabled', false);
    }

    // Disable next button if on the last page
    if (curent_page == jumlah_halaman) {
        $('#NextButton').prop('disabled', true);
    }else{
        $('#NextButton').prop('disabled', false);
    }
</script>
