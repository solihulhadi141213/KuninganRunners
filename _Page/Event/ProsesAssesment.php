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
        if (empty($_POST['id_event'])) {
            $ValidasiKelengkapanData="ID Event tidak boleh kosong! Anda wajib mengisi form tersebut.";
        }else{
            if (empty($_POST['id_event_peserta'])) {
                $ValidasiKelengkapanData="ID Peserta tidak boleh kosong! Anda wajib mengisi form tersebut.";
            }else{
                if (empty($_POST['id_event_assesment_form'])) {
                    $ValidasiKelengkapanData="ID Form Assesment event tidak boleh kosong! Anda wajib mengisi form tersebut.";
                }else{
                    if (empty($_POST['form_type'])) {
                        $ValidasiKelengkapanData="Tipe Form tidak boleh kosong! Anda wajib mengisi form tersebut.";
                    }else{
                        $ValidasiKelengkapanData="Valid";
                    }
                }
            }
        }
        if($ValidasiKelengkapanData!=="Valid"){
            $message =$ValidasiKelengkapanData;
            $code =201; 
        }else{
            // Validasi panjang karakter
            $ValidasiJumlahKarakter="Valid";
            if($ValidasiJumlahKarakter!=="Valid"){
                $message =$ValidasiJumlahKarakter;
                $code =201; 
            }else{
                //Validasi Tipe Data
                $ValidasiTipeData='Valid';
                if($ValidasiTipeData!=="Valid"){
                    $message =$ValidasiTipeData;
                    $code =201; 
                }else{
                    //Validasi Session
                    if(empty($_SESSION['id_member_login'])){
                        $ValidasiSessionMember="Silahkan login terlebih dulu!";
                    }else{
                        if($_SESSION['login_expired']<date('Y-m-d H:i:s')){
                            $expiredDate=$_SESSION['login_expired'];
                            $ValidasiSessionMember="Sesi Akses Member Sudah Berakhir Pada $expiredDate, Silahkan Login Ulang!";
                        }else{
                            $ValidasiSessionMember="Valid";
                        }
                    }
                    if($ValidasiSessionMember!=="Valid"){
                        $message =$ValidasiSessionMember;
                        $code =201; 
                    }else{
                        // Bersihkan Variabel Sebelum Dikirim
                        $id_event = validateAndSanitizeInput($_POST['id_event']);
                        $id_event_peserta = validateAndSanitizeInput($_POST['id_event_peserta']);
                        $id_event_assesment_form = validateAndSanitizeInput($_POST['id_event_assesment_form']);
                        $form_type = validateAndSanitizeInput($_POST['form_type']);
                        if($form_type=="file_foto"||$form_type=="file_pdf"){
                            // Memeriksa status unggah dan path sementara sebelum membaca file.
                            $uploadedFormFile = $_FILES['form_value'] ?? null;
                            $tmp_file = is_array($uploadedFormFile) && is_scalar($uploadedFormFile['tmp_name'] ?? null)
                                ? (string) $uploadedFormFile['tmp_name']
                                : '';
                            if (!is_array($uploadedFormFile)
                                || (int) ($uploadedFormFile['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK
                                || $tmp_file === ''
                                || !is_uploaded_file($tmp_file)) {
                                $ValidasiFormByType="File Tidak Boleh Kosong";
                            }else{
                                // Encoding hanya dilakukan bila pembacaan menghasilkan isi file.
                                $fileContents = @file_get_contents($tmp_file);
                                if (!is_string($fileContents)) {
                                    $ValidasiFormByType="File Tidak Dapat Dibaca";
                                } else {
                                    $ValidasiFormByType="Valid";
                                    $form_value = base64_encode($fileContents);
                                }
                            }
                        }else{
                            if(empty($_POST['form_value'])){
                                $ValidasiFormByType="Form Tidak Boleh Kosong";
                            }else{
                                $ValidasiFormByType="Valid";
                                $form_value = $_POST['form_value'];
                            }
                        }
                        if($ValidasiFormByType!=="Valid"){
                            $message =$ValidasiFormByType;
                            $code =201; 
                        }else{
                            //Persiapan Mengirim Data Ke Server
                            $curl = curl_init();
                            curl_setopt_array($curl, array(
                                CURLOPT_URL => $url_server . '/_Api/Assesment/SendAssesment.php',
                                CURLOPT_RETURNTRANSFER => true,
                                CURLOPT_ENCODING => '',
                                CURLOPT_MAXREDIRS => 10,
                                CURLOPT_TIMEOUT => 0,
                                CURLOPT_FOLLOWLOCATION => true,
                                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                                CURLOPT_CUSTOMREQUEST => 'POST',
                                CURLOPT_POSTFIELDS => json_encode(array(
                                    "id_event" => $id_event,
                                    "id_event_peserta" => $id_event_peserta,
                                    "id_event_assesment_form" => $id_event_assesment_form,
                                    "form_value" => $form_value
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
                                if (empty($response)) {
                                    $message ="Tidak Ada Response Apapun";
                                    $code =201; 
                                }else{
                                    $arry = json_decode($response, true);
                                    if ($arry['response']['code'] !== 200) {
                                        $message =$arry['response']['message'];
                                        $code =201; 
                                    }else{
                                        $_SESSION['notifikasi_proses']="Pengisian Assesment Pendaftaran Event Berhasil!";
                                        $message=$arry['response']['message'];
                                        $code =$arry['response']['code'];
                                    }
                                }
                            }
                            curl_close($curl);
                        }
                    }
                }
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
