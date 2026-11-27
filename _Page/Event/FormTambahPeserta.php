<?php
    //Zona Waktu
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
    
    // Validasi data input 'id_event' tidak boleh kosong
    if (empty($_POST['id_event'])) {
        echo '
            <div class="alert alert-danger">ID Event Tidak Boleh Kosong!</div>
        ';
        exit;
    }

    // Validasi data input 'id_member_login' tidak boleh kosong
    if (empty($_POST['id_member_login'])) {
        echo '
            <div class="alert alert-danger">Sesi Akses Sudah Berakhir! Silahkan Login Ulang</div>
        ';
        exit;
    }

    $id_event           = validateAndSanitizeInput($_POST['id_event']);
    $id_member_login    = validateAndSanitizeInput($_POST['id_member_login']);

    //Buka Detail event
    $GetDetailEvent=DetailEvent($url_server,$xtoken,$id_event);
    $ResponseEvent=json_decode($GetDetailEvent,true);

    if($ResponseEvent['response']['code']!==200){
        echo '
            <div class="alert alert-danger">'.$ResponseEvent['response']['message'].'</div>
        ';
        exit;
    }
    $metadata_event=$ResponseEvent['metadata'];
    $kategori=$metadata_event['kategori'];

    //Menampilkan Form Assesment
    $GetListOfAssesment=ListAssesment($url_server,$xtoken,$id_event);
    $ResponseAssesment=json_decode($GetListOfAssesment,true);
    if($ResponseAssesment['response']['code']!==200){
        echo '
            <div class="alert alert-danger">'.$ResponseAssesment['response']['message'].'</div>
        ';
        exit;
    }
    $metadata_assesment=$ResponseAssesment['metadata'];

    echo '
        <input type="hidden" name="id_event" value="'.$id_event.'">
        <input type="hidden" name="id_member_login" value="'.$id_member_login.'">
    ';

    echo '
        <div class="row mb-2">
            <div class="col-md-12">
                <label for="nama">Nama Peserta</label>
                <input type="text" class="form-control" name="nama" id="nama">
            </div>
        </div>
    ';
    echo '
        <div class="row mb-2">
            <div class="col-md-12">
                <label for="email">Alamat Email</label>
                <input type="email" class="form-control" name="email" id="email">
            </div>
        </div>
    ';
    echo '<div class="row mb-2">';
    echo '  <div class="col-md-12">';
    echo '      <label for="id_event_kategori">Kategori Event</label>';
    echo '      <select class="form-control" name="id_event_kategori" id="id_event_kategori">';
    echo '          <option>Pilih</option>';
    foreach($kategori as $list_kategori){
        $id_event_kategori=$list_kategori['id_event_kategori'];
        $nama_kategori=$list_kategori['kategori'];
        $deskripsi=$list_kategori['deskripsi'];
        $biaya_pendaftaran=$list_kategori['biaya_pendaftaran'];
        if(empty($biaya_pendaftaran)){
            $biaya_pendaftaran=0;
        }
        //Format Rupiah
        $BiayaPendaftaran="Rp" . number_format($biaya_pendaftaran, 0, ',', '.');
        echo '<option value="'.$id_event_kategori.'">'.$nama_kategori.' ('.$BiayaPendaftaran.')</option>';
    }
    echo '';
    echo '      </select>';
    echo '  </div>';
    echo '</div>';

    if(!empty(count($metadata_assesment))){
        foreach ($metadata_assesment as $list_assesment) {
            $id_event_assesment_form=$list_assesment['id_event_assesment_form'];
            $form_name=$list_assesment['form_name'];
            $form_type=$list_assesment['form_type'];
            $mandatori=$list_assesment['mandatori'];
            $alternatif=$list_assesment['alternatif'];
            $komentar=$list_assesment['komentar'];
            //routing mandatory
            if($mandatori==true){
                $required="required";
            }else{
                $required="";
            }
            //Maping Assesment form by type
            if($form_type=="text"){
                echo '
                    <div class="row mb-2">
                        <div class="col-md-12">
                            <label for="'.$id_event_assesment_form.'">'.$form_name.'</label>
                            <input type="text" class="form-control" name="'.$id_event_assesment_form.'" id="'.$id_event_assesment_form.'" '.$required.'>
                            <small>'.$komentar.'</small>
                        </div>
                    </div>
                ';
            }
            if($form_type=="textarea"){
                echo '
                    <div class="row mb-2">
                        <div class="col-md-12">
                            <label for="'.$id_event_assesment_form.'">'.$form_name.'</label>
                            <textarea class="form-control" name="'.$id_event_assesment_form.'" id="'.$id_event_assesment_form.'" '.$required.'></textarea>
                            <small>'.$komentar.'</small>
                        </div>
                    </div>
                ';
            }
            if($form_type=="select_option"){
                
                echo '
                    <div class="row mb-2">
                        <div class="col-md-12">
                            <label for="'.$id_event_assesment_form.'">'.$form_name.'</label>
                            <select class="form-control" name="'.$id_event_assesment_form.'" id="'.$id_event_assesment_form.'" '.$required.'>
                                <option value="">Pilih</option>
                ';
                foreach ($alternatif as $alternatif_list) {
                    echo '<option value="'.$alternatif_list['value'].'">'.$alternatif_list['display'].'</option>';
                }
                echo '
                            </select>
                            <small>'.$komentar.'</small>
                        </div>
                    </div>
                ';
            }
        }
    }
    
?>