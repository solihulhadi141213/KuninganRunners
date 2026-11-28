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
    if (empty($_POST['id_event'])) {
        echo '
            <div class="alert alert-danger">ID Event tidak boleh kosong!</div>
        ';
        exit;
    }

    if (empty($_POST['id_member_login'])) {
        echo '
            <div class="alert alert-danger">ID Member Login tidak boleh kosong!</div>
        ';
        exit;
    }

    if (empty($_POST['nama'])) {
        echo '
            <div class="alert alert-danger">Nama Peserta tidak boleh kosong!</div>
        ';
        exit;
    }

    if (empty($_POST['email'])) {
        echo '
            <div class="alert alert-danger">Email Peserta tidak boleh kosong!</div>
        ';
        exit;
    }

    if (empty($_POST['id_event_kategori'])) {
        echo '
            <div class="alert alert-danger">Kategori Event tidak boleh kosong!</div>
        ';
        exit;
    }

    // Bersihkan Variabel Sebelum Dikirim
    $id_event = validateAndSanitizeInput($_POST['id_event']);
    $id_member_login = validateAndSanitizeInput($_POST['id_member_login']);
    $nama = validateAndSanitizeInput($_POST['nama']);
    $email = validateAndSanitizeInput($_POST['email']);
    $id_event_kategori = validateAndSanitizeInput($_POST['id_event_kategori']);

    //Menampilkan Form Assesment
    $GetListOfAssesment=ListAssesment($url_server,$xtoken,$id_event);
    $ResponseAssesment = is_string($GetListOfAssesment) ? json_decode($GetListOfAssesment, true) : null;
    $assessmentStatus = is_array($ResponseAssesment['response'] ?? null) ? $ResponseAssesment['response'] : [];
    if (!is_array($ResponseAssesment) || (int) ($assessmentStatus['code'] ?? 0) !== 200) {
        $assessmentError = htmlspecialchars((string) ($assessmentStatus['message'] ?? 'Form assessment tidak dapat dimuat.'), ENT_QUOTES, 'UTF-8');
        echo '<div class="alert alert-danger">' . $assessmentError . '</div>';
        exit;
    }
    $metadata_assesment = is_array($ResponseAssesment['metadata'] ?? null) ? $ResponseAssesment['metadata'] : [];

    $assesment_form=[];
    if(!empty(count($metadata_assesment))){
        foreach ($metadata_assesment as $list_assesment) {
            if (!is_array($list_assesment) || !is_scalar($list_assesment['id_event_assesment_form'] ?? null)) {
                continue;
            }
            $id_event_assesment_form = (string) $list_assesment['id_event_assesment_form'];
            $assessmentInput = $_POST[$id_event_assesment_form] ?? '';
            if (!is_scalar($assessmentInput)) {
                $assessmentInput = '';
            }
            if(empty($assessmentInput)){
                $assesment_value="";
            }else{
                $assesment_value=$assessmentInput;
            }
            $assesment_form[]=[
                "id_event_assesment_form" => $id_event_assesment_form,
                "assesment_value" => $assesment_value
            ];
        }
    }
                        
    //Persiapan Mengirim Data Ke Server
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => $url_server . '/_Api/Event/PendaftaranEvent.php',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => json_encode(array(
            "email" => $email,
            "nama" => $nama,
            "id_member_login" => $id_member_login,
            "id_event" => $id_event,
            "id_event_kategori" => $id_event_kategori,
            "assesment_form" => $assesment_form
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
        echo '<div class="alert alert-danger">' . htmlspecialchars((string) $error_msg, ENT_QUOTES, 'UTF-8') . '</div>';
        exit;
    }
    if (empty($response)) {
        $message ="Tidak Ada Response Apapun";
        echo '
            <div class="alert alert-danger">'.$message.'</div>
        ';
        exit; 
    }

    $arry = json_decode($response, true);
    $backendStatus = is_array($arry['response'] ?? null) ? $arry['response'] : [];
    if (!is_array($arry) || (int) ($backendStatus['code'] ?? 0) !== 200) {
        $message = htmlspecialchars((string) ($backendStatus['message'] ?? 'Respons server tidak valid.'), ENT_QUOTES, 'UTF-8');
        echo '
            <div class="alert alert-danger">'.$message.'</div>
        ';
        exit; 
    }else{
        $message = $backendStatus['message'] ?? '';
        $code = (int) $backendStatus['code'];
        echo '
            <div class="alert alert-success" id="NotifikasiTambahPesertaBerhasil">Success</div>
        ';
        exit; 
    }
    curl_close($curl);

?>
