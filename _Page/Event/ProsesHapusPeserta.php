<?php
    session_start();
    // Koneksi Dan Pengaturan lainnya
    include "../../_Config/Connection.php";
    include "../../_Config/GlobalFunction.php";
    date_default_timezone_set("Asia/Jakarta");
    $id_event_peserta ="";
    //Apabila Session Datetime expired tidak ada
    if(empty($_SESSION['datetime_expired'])){
        // Apabila Session X token tidak ada
        $response=GenerateXtoken($url_server,$user_key_server,$password_server);
        $arry_res = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            $xtoken ="";
            $datetime_expired ="";
        }else{
            if($arry_res['response']['code']!==200) {
                $xtoken ="";
                $datetime_expired ="";
            }else{
                $metadata = $arry_res['metadata'];
                $datetime_expired = $metadata['datetime_expired'];
                $xtoken = $metadata['x-token'];
            }
        }
    }else{
        //Cek Apakah xtoken expired
        if(date('Y-m-d H:i:s')<$_SESSION['datetime_expired']){
            //Apabila Masih Aktif Maka Buka Dari Session
            $xtoken=$_SESSION['xtoken'];
            $datetime_expired=$_SESSION['datetime_expired'];
        }else{
            //Apabila sudah Expired
            $response=GenerateXtoken($url_server,$user_key_server,$password_server);
            $arry_res = json_decode($response, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                $xtoken ="";
                $datetime_expired ="";
            }else{
                if($arry_res['response']['code']!==200) {
                    $xtoken ="";
                    $datetime_expired ="";
                }else{
                    $metadata = $arry_res['metadata'];
                    $datetime_expired = $metadata['datetime_expired'];
                    $xtoken = $metadata['x-token'];
                }
            }
        }
    }
   
    //Periksa Apakah Token Ada atau Berhasil Dibuat
    if(empty($xtoken)){
        echo '
            <div class="alert alert-danger">Terjadi Kesalahan Pada Saat Membuat Token Akses Ke Server</div>
        ';
        exit;
    }

    //Buat Session
    $_SESSION['datetime_expired'] = $datetime_expired;
    $_SESSION['xtoken'] = $xtoken;
        
    // Validasi data input tidak boleh kosong
    if (empty($_POST['id_event_peserta'])) {
         echo '
            <div class="alert alert-danger">ID Peserta Tidak Boleh Kosong!</div>
        ';
        exit;
    }
    // Validasi data input tidak boleh kosong
    if (empty($_POST['id_member_login'])) {
        echo '
            <div class="alert alert-danger">Akses Member Tidak Boleh Kosong!</div>
        ';
        exit;
    }
    // Bersihkan Variabel Sebelum Dikirim
    $id_event_peserta = validateAndSanitizeInput($_POST['id_event_peserta']);
    $id_member_login = validateAndSanitizeInput($_POST['id_member_login']);
                        
    //Persiapan Mengirim Data Ke Server
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => $url_server . '/_Api/Event/HapusPeserta.php',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode(array(
            "id_event_peserta" => $id_event_peserta,
            "id_member_login" => $id_member_login
        )),
        CURLOPT_HTTPHEADER => array(
            'x-token: ' . $xtoken,
            'Content-Type: application/json'
        ),
    ));

    // Mengirim permintaan penghapusan ke backend dengan konfigurasi transport proyek.
    curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
    $response = curl_exec($curl);

    // Menampilkan pesan error koneksi tanpa memakai variabel yang belum diinisialisasi.
    if (curl_errno($curl)) {
        $errorMessage = htmlspecialchars(curl_error($curl), ENT_QUOTES, 'UTF-8');
        curl_close($curl);
        echo '
            <div class="alert alert-danger">'.$errorMessage.'</div>
        ';
        exit;
    }

    // Menangani respons kosong dan memvalidasi struktur JSON dari backend.
    if (empty($response)) {
        curl_close($curl);
        echo '
            <div class="alert alert-danger">Tidak Ada Response Apapun</div>
        ';
        exit;
    }else{
        $arry = json_decode($response, true);
        $apiStatus = is_array($arry['response'] ?? null) ? $arry['response'] : [];
        if (!is_array($arry) || (int) ($apiStatus['code'] ?? 0) !== 200) {
            $message = htmlspecialchars((string) ($apiStatus['message'] ?? 'Penghapusan peserta tidak berhasil.'), ENT_QUOTES, 'UTF-8');
            curl_close($curl);
            echo '
                <div class="alert alert-danger">'.$message.'</div>
            ';
            exit;
        }else{
            curl_close($curl);
            echo '
                <div class="alert alert-success" id="NotifikasiHapusPesertaBerhasil">Success</div>
            ';
            exit;
        }
    }
?>
