<?php
    session_start();
    // Koneksi Dan Pengaturan lainnya
    include "../../_Config/Connection.php";
    include "../../_Config/GlobalFunction.php";
    date_default_timezone_set("Asia/Jakarta");
    //Apabila Session Datetime expired tidak ada
    if(empty($_SESSION['datetime_expired'])){
        // Apabila Session X token tidak ada
        $response=GenerateXtoken($url_server,$user_key_server,$password_server);
        $arry_res = json_decode($response, true);
        $tokenStatus = is_array($arry_res['response'] ?? null) ? $arry_res['response'] : [];
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($arry_res)
            || (int) ($tokenStatus['code'] ?? 0) !== 200) {
            $xtoken ="";
            $datetime_expired ="";
        }else{
            $metadata = is_array($arry_res['metadata'] ?? null) ? $arry_res['metadata'] : [];
            $datetime_expired = is_scalar($metadata['datetime_expired'] ?? null) ? (string) $metadata['datetime_expired'] : '';
            $xtoken = is_scalar($metadata['x-token'] ?? null) ? (string) $metadata['x-token'] : '';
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
            $tokenStatus = is_array($arry_res['response'] ?? null) ? $arry_res['response'] : [];
            if (json_last_error() !== JSON_ERROR_NONE || !is_array($arry_res)
                || (int) ($tokenStatus['code'] ?? 0) !== 200) {
                $xtoken ="";
                $datetime_expired ="";
            }else{
                $metadata = is_array($arry_res['metadata'] ?? null) ? $arry_res['metadata'] : [];
                $datetime_expired = is_scalar($metadata['datetime_expired'] ?? null) ? (string) $metadata['datetime_expired'] : '';
                $xtoken = is_scalar($metadata['x-token'] ?? null) ? (string) $metadata['x-token'] : '';
            }
        }
    }
    // Inisialisasi pesan error
    $message ="";
    $code =201; 
    //Periksa Apakah Token Ada atau Berhasil Dibuat
    if(empty($xtoken)){
        $message ="Terjadi Kesalahan Pada Saat Membuat Token Akses Ke Server";
        $code =201; 
    }else{
        //Buat Session
        $_SESSION['datetime_expired'] = $datetime_expired;
        $_SESSION['xtoken'] = $xtoken;
        // Validasi data input tidak boleh kosong
        if (empty($_POST['email'])) {
            $ValidasiKelengkapanData="Email tidak boleh kosong! Anda wajib mengisi form tersebut.";
        }else{
            if (empty($_POST['captcha'])) {
                $ValidasiKelengkapanData="Kode Captcha tidak boleh kosong! Anda wajib mengisi form tersebut.";
            }else{
                $ValidasiKelengkapanData="Valid";
            }
        }
        if($ValidasiKelengkapanData!=="Valid"){
            $message =$ValidasiKelengkapanData;
            $code =201; 
        }else{
            // Bersihkan Variabel Sebelum Dikirim
            $email = validateAndSanitizeInput($_POST['email']);
            $captcha = validateAndSanitizeInput($_POST['captcha']);
            if($captcha!==$_SESSION['captcha_validation_form']){
                $message ="Kode Captcha Yang Anda Masukan Tidak Valid!";
                $code =201; 
            }else{
                //Persiapan Mengirim Data Ke Server
                $curl = curl_init();
                curl_setopt_array($curl, array(
                    CURLOPT_URL => $url_server . '/_Api/Member/KirimKodeLupaPassword.php',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS => json_encode(array(
                        "email" => $email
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
                    $message =$error_msg;
                    $code =201; 
                }else{
                    //Apabila Tidak Ada Response
                    if (empty($response)) {
                        $message ="Tidak Ada Response Apapun";
                        $code =201; 
                    }else{
                        $arry = json_decode($response, true);
                        $apiStatus = is_array($arry['response'] ?? null) ? $arry['response'] : [];
                        // Tampilkan detail respons agar format/error dari API bisa ditelusuri.
                        if (!is_array($arry) || !isset($apiStatus['code'])) {
                            $jsonError = json_last_error();
                            $responseDetail = trim((string) $response);
                            if ($responseDetail === '') {
                                $responseDetail = '[respons kosong]';
                            }
                            $message = 'Respons server tidak valid'
                                . ($jsonError !== JSON_ERROR_NONE ? ' (' . json_last_error_msg() . ')' : ' (field response.code tidak ditemukan)')
                                . '. Isi respons: ' . htmlspecialchars($responseDetail, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                            $code =201; 
                        // Menyimpan pesan backend jika permintaan reset ditolak.
                        } elseif ((int) $apiStatus['code'] !== 200) {
                            $message = is_scalar($apiStatus['message'] ?? null)
                                ? (string) $apiStatus['message']
                                : 'Permintaan reset password tidak berhasil.';
                            $code =201;
                        }else{
                            //Apabila Berhasil
                            $message = is_scalar($apiStatus['message'] ?? null)
                                ? (string) $apiStatus['message']
                                : 'Permintaan reset password berhasil dikirim.';
                            $code = (int) $apiStatus['code'];
                        }
                    }
                }
                // CurlHandle dibersihkan otomatis; curl_close() deprecated di PHP 8.5.
            }
        }
    }
    //Membuat Array
    $response=[
        "message" => "$message",
        "code"=> $code
    ];
    echo json_encode($response);
    exit;
?>
