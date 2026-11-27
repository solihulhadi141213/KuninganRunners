<?php
    function formatRupiah($angka) {
        return "Rp " . number_format((float) ($angka ?? 0), 0, ',', '.');
    }
    function validateAndSanitizeInput($input) {
        // Menghapus karakter yang tidak diinginkan
        $input = trim((string) ($input ?? ''));
        $input = stripslashes($input);
        $input = htmlspecialchars($input);
        $input = addslashes($input);
        return $input;
    }
    function ShowTrueContent($input) {
        $input = stripslashes((string) ($input ?? ''));
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
        return $input;
    }
    function WebSetting($url_server,$xtoken){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Web/Setting.php',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        return $response;
    }
    function GenerateXtoken($url_server,$user_key_server,$password_server){
        $request_body = json_encode(array(
            'user_key_server' => $user_key_server,
            'password_server' => $password_server
        ), JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);

        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/GenerateToken/GenerateToken.php',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => $request_body,
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json'
        ),
        ));
        $response = curl_exec($curl);
        $curl_error = curl_error($curl);
        if ($curl_error) {
            $response=$curl_error;
        }
        return $response;
    }
    function WebSummary($url_server,$xtoken){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Web/Summary.php',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        return $response;
    }
    function ListEventFilter($url_server,$xtoken,$limit=9,$page=1,$short_by='DESC'){
        $query = http_build_query(array(
            'limit' => max(1, (int) $limit),
            'page' => max(1, (int) $page),
            'short_by' => $short_by,
            'order_by' => '',
            'keyword_by' => '',
            'keyword' => ''
        ));
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Event/ListEventFilter.php?'.$query,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        return $response;
    }
    function WebMediaSosial($url_server,$xtoken){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Web/Medsos.php',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        return $response;
    }
    function WebAlbum($url_server,$xtoken,$page,$limit){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Web/Album.php?limit='.$limit.'&page='.$page.'',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        return $response;
    }
    function WebGaleri($url_server,$xtoken,$album){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Web/Galeri.php?album='.$album.'',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        return $response;
    }
    function WebTestimoni($url_server,$xtoken,$page,$limit){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Web/Testimoni.php?limit='.$limit.'&page='.$page.'',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        return $response;
    }
    function WebDetailTestimoni($url_server,$xtoken,$id_web_testimoni){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Web/TestimoniDetail.php?id='.$id_web_testimoni.'',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        return $response;
    }
    function WebFaq($url_server,$xtoken){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Web/FAQ.php',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        return $response;
    }
    function WebPrivacyPolicy($url_server,$xtoken){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Web/PrivacyPolicy.php',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        return $response;
    }
    function WebTermOfService($url_server,$xtoken){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Web/TermOfService.php',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        return $response;
    }
    function ListProvinsi($url_server,$xtoken){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Wilayah/Provinsi.php',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        return $response;
    }
    function ListKabupaten($url_server,$xtoken,$id_propinsi){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Wilayah/Kabupaten.php?id_propinsi='.$id_propinsi.'',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        return $response;
    }
    function ListKecamatan($url_server,$xtoken,$id_kabupaten){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Wilayah/Kecamatan.php?id_kabupaten='.$id_kabupaten.'',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        return $response;
    }
    function ListDesa($url_server,$xtoken,$id_kecamatan){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Wilayah/Desa.php?id_kecamatan='.$id_kecamatan.'',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        return $response;
    }
    //Update Session Membver Login
    function UpdateSessionMemberLogin($url_server,$xtoken,$email,$id_member_login){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Member/UpdateSession.php',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>'{
            "email" : "'.$email.'",
            "id_member_login" : "'.$id_member_login.'"
        }',
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json',
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        $curl_error = curl_error($curl);
        if ($curl_error) {
            $response=$curl_error;
        }
        return $response;
    }
    //Detail Profile Member
    function DetailProfilMember($url_server,$xtoken,$email,$id_member_login){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Member/DetailMember.php',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>'{
            "email" : "'.$email.'",
            "id_member_login" : "'.$id_member_login.'"
        }',
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json',
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        $curl_error = curl_error($curl);
        if ($curl_error) {
            $response=$curl_error;
        }
        return $response;
    }
    function WebListEvent($url_server,$xtoken){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Event/ListEvent.php',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        return $response;
    }
    function WebListAllEvent($url_server,$xtoken){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Event/AllEvent.php',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        return $response;
    }
    function DetailEvent($url_server,$xtoken,$id_event){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Event/DetailEvent.php?id='.$id_event.'',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        return $response;
    }
    //Riwayat Event Member
    function RiwayatEventMember($url_server,$xtoken,$email,$id_member_login){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Event/RiwayatPendaftaran.php',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>'{
            "email" : "'.$email.'",
            "id_member_login" : "'.$id_member_login.'"
        }',
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json',
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        $curl_error = curl_error($curl);
        if ($curl_error) {
            $response=$curl_error;
        }
        return $response;
    }
    //Detail Event Peserta
    function DetailEventPeserta($url_server,$xtoken,$id_event_peserta){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Event/DetailPendaftaranEvent.php?id='.$id_event_peserta.'',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        return $response;
    }
    function ListAssesment($url_server,$xtoken,$id_event){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Assesment/FormAssesment.php?id='.$id_event.'',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        return $response;
    }
    //Detail Assesment
    function DetailAssesment($url_server,$xtoken,$id_event_assesment_form,$id_event_peserta){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Assesment/DetailAssesment.php',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>'{
            "id_event_assesment_form" : "'.$id_event_assesment_form.'",
            "id_event_peserta" : "'.$id_event_peserta.'"
        }',
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json',
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        $curl_error = curl_error($curl);
        if ($curl_error) {
            $response=$curl_error;
        }
        return $response;
    }
    //Detail Transaksi By ID Peserta
    function DetailTransaksiPeserta($url_server,$xtoken,$email,$id_member_login,$id_event_peserta){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Payment/TransaksiByIdPeserta.php',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>'{
            "email" : "'.$email.'",
            "id_member_login" : "'.$id_member_login.'",
            "id_event_peserta" : "'.$id_event_peserta.'"
        }',
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json',
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        $curl_error = curl_error($curl);
        if ($curl_error) {
            $response=$curl_error;
        }
        return $response;
    }
    //Buat Snap Token
    function GenerateSnapToken($url_server,$xtoken,$email,$id_member_login,$kode_transaksi){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Payment/GenerateSnapToken.php',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>'{
            "email" : "'.$email.'",
            "id_member_login" : "'.$id_member_login.'",
            "kode_transaksi" : "'.$kode_transaksi.'"
        }',
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json',
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        $curl_error = curl_error($curl);
        if ($curl_error) {
            $response=$curl_error;
        }
        return $response;
    }
    function GenerateSnapTokenTransaksi($url_server,$xtoken,$email,$id_member_login,$kode_transaksi){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Payment/GenerateSnapTokenTransaksi.php',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>'{
            "email" : "'.$email.'",
            "id_member_login" : "'.$id_member_login.'",
            "kode_transaksi" : "'.$kode_transaksi.'"
        }',
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json',
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        $curl_error = curl_error($curl);
        if ($curl_error) {
            $response=$curl_error;
        }
        return $response;
    }
    function WebListBarang($url_server,$xtoken,$limit,$page,$OrderBy,$ShortBy){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Merchandise/ListMerchandise.php?limit='.$limit.'&page='.$page.'&OrderBy='.$OrderBy.'&ShortBy='.$ShortBy.'',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        return $response;
    }
    function DetailBarang($url_server,$xtoken,$id_barang){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Merchandise/DetailMerchandise.php?id='.$id_barang.'',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        return $response;
    }
    function WebListMember($url_server,$xtoken,$limit,$page,$OrderBy,$ShortBy){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Member/ListMember.php?limit='.$limit.'&page='.$page.'&OrderBy='.$OrderBy.'&ShortBy='.$ShortBy.'',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        return $response;
    }
    function WebListVidio($url_server,$xtoken,$limit,$page,$OrderBy,$ShortBy){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Vidio/ListVidio.php?limit='.$limit.'&page='.$page.'&OrderBy='.$OrderBy.'&ShortBy='.$ShortBy.'',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        return $response;
    }
    function WebDetailVidio($url_server,$xtoken,$id){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Vidio/DetailVidio.php?id='.$id.'',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        return $response;
    }
    function resizeImage($file, $new_width, $new_height) {
        // API dapat mengirim URL, data URI, atau base64 mentah; ambil byte gambarnya dahulu.
        $file = trim((string) $file);
        $new_width = (int) $new_width;
        $new_height = (int) $new_height;
        if ($file === '' || $new_width < 1 || $new_height < 1 || !function_exists('imagecreatefromstring')) {
            return '';
        }

        if (preg_match('/^data:image\\/[^;]+;base64,/i', $file)) {
            $image_data = base64_decode(substr($file, strpos($file, ',') + 1), true);
        } elseif (filter_var($file, FILTER_VALIDATE_URL)) {
            $image_data = @file_get_contents($file);
        } else {
            $image_data = base64_decode(preg_replace('/\\s+/', '', $file), true);
            if ($image_data === false) {
                $image_data = @file_get_contents($file);
            }
        }

        if (!is_string($image_data) || $image_data === '') {
            return '';
        }

        // imagecreatefromstring mendukung format yang aktif pada GD (termasuk WebP bila tersedia).
        $source_image = @imagecreatefromstring($image_data);
        if ($source_image === false) {
            return '';
        }

        $original_width = imagesx($source_image);
        $original_height = imagesy($source_image);
        if ($original_width < 1 || $original_height < 1) {
            return '';
        }

        $resized_image = imagecreatetruecolor($new_width, $new_height);
        if ($resized_image === false) {
            return '';
        }
        $white = imagecolorallocate($resized_image, 255, 255, 255);
        imagefill($resized_image, 0, 0, $white);
        imagecopyresampled($resized_image, $source_image, 0, 0, 0, 0, $new_width, $new_height, $original_width, $original_height);

        ob_start();
        $encoded = imagejpeg($resized_image, null, 85);
        $output = ob_get_clean();

        return $encoded && is_string($output) ? base64_encode($output) : '';
    }
    //Sensor Email
    function SensorEmail($email) {
        // Pisahkan bagian username dan domain
        $email = (string) ($email ?? '');
        $parts = explode('@', $email, 2);
        $username = $parts[0] ?? '';
        $domain = $parts[1] ?? '';

        // Ambil 2 huruf awal dari username dan gabungkan dengan **
        $masked_username = substr($username, 0, 2) . '**';

        // Gabungkan dengan domain untuk menghasilkan email yang dimodifikasi
        $masked_email = $masked_username . '@' . $domain;
        return $masked_email;
    }
    //Sensor Kontak
    function SensorKontak($kontak) {
       $kontak = (string) ($kontak ?? '');
       // Ambil panjang nomor kontak
        $length = strlen($kontak);
        // Ganti 3 digit terakhir dengan ***
        $masked_kontak = substr($kontak, 0, $length - 3) . '***';
        return $masked_kontak;
    }

    //Cek Item Barang Di Keranjang
    function CekBarangDiKeranjang($url_server,$xtoken,$email,$id_member_login,$id_barang){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Merchandise/Merchandise-Keranjang.php',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>'{
            "email" : "'.$email.'",
            "id_member_login" : "'.$id_member_login.'",
            "id_barang" : "'.$id_barang.'"
        }',
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json',
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        $curl_error = curl_error($curl);
        if ($curl_error) {
            $response=$curl_error;
        }
        return $response;
    }
    //Buka List Keranjang
    function DataKeranjang($url_server,$xtoken,$email,$id_member_login){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Merchandise/ListKeranjang.php',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>'{
            "email" : "'.$email.'",
            "id_member_login" : "'.$id_member_login.'"
        }',
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json',
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        $curl_error = curl_error($curl);
        if ($curl_error) {
            $response=$curl_error;
        }
        return $response;
    }
    //Buka Riwayat Transaksi
    function DataRiwayatTransaksi($url_server,$xtoken,$email,$id_member_login){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Merchandise/RiwayatTransaksiPembelian.php',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>'{
            "email" : "'.$email.'",
            "id_member_login" : "'.$id_member_login.'"
        }',
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json',
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        $curl_error = curl_error($curl);
        if ($curl_error) {
            $response=$curl_error;
        }
        return $response;
    }
    //Buka Riwayat Transaksi
    function DetailTransaksi($url_server,$xtoken,$email,$id_member_login,$kode_transaksi){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Merchandise/DetailTransaksiPembelian.php',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>'{
            "email" : "'.$email.'",
            "id_member_login" : "'.$id_member_login.'",
            "kode_transaksi" : "'.$kode_transaksi.'"
        }',
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json',
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        $curl_error = curl_error($curl);
        if ($curl_error) {
            $response=$curl_error;
        }
        return $response;
    }
    function CariAlamat($url_server,$xtoken,$keyword){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/RajaOngkir/CariAlamat.php?keyword='.$keyword.'',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_HTTPHEADER => array(
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        return $response;
    }
    //Hitung Ongkir
    function HitungOngkiir($url_server,$xtoken,$id_member_login,$id_destination,$kurir,$berat){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/RajaOngkir/CariOngkir.php',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>'{
            "id_member_login" : "'.$id_member_login.'",
            "id_destination" : "'.$id_destination.'",
            "kurir" : "'.$kurir.'",
            "berat" : "'.$berat.'"
        }',
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json',
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        $curl_error = curl_error($curl);
        if ($curl_error) {
            $response=$curl_error;
        }
        return $response;
    }

    function DaftarPesertaByMember($url_server,$xtoken,$id_member_login,$id_event,$email){
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => ''.$url_server.'/_Api/Event/DaftarPesertaByMember.php',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>'{
            "id_member_login" : "'.$id_member_login.'",
            "id_event" : "'.$id_event.'",
            "email" : "'.$email.'"
        }',
        CURLOPT_HTTPHEADER => array(
            'Content-Type: application/json',
            'x-token: '.$xtoken.''
        ),
        ));
        $response = curl_exec($curl);
        $curl_error = curl_error($curl);
        if ($curl_error) {
            $response=$curl_error;
        }
        return $response;
    }
?>
