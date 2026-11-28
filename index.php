<?php
    //Zona Waktu
    date_default_timezone_set("Asia/Jakarta");
    session_start();

    //Koneksi Dengan Data Statik
    include "_Config/Connection.php";

    //Memanggil xtoken pertama kali
    $curl = curl_init();
    curl_setopt_array($curl, array(
    CURLOPT_URL => ''.$url_server.'/_Api/GenerateToken/GenerateToken.php',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_SSL_VERIFYPEER =>false,
    CURLOPT_SSL_VERIFYHOST =>false,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,

    CURLOPT_CUSTOMREQUEST => 'POST',
    CURLOPT_POSTFIELDS =>'{
        "user_key_server" : "'.$user_key_server.'",
        "password_server" : "'.$password_server.'"
    }',
    CURLOPT_HTTPHEADER => array(
        'Content-Type: application/json'
    ),
    ));
    $response = curl_exec($curl);
    $curl_error = curl_error($curl);

    //Apabila Terjadi kesalahan Pada CURL
    if ($curl_error) {
        $xtoken ="";
        $datetime_expired ="";
        echo 'Curl error: ' . $curl_error;
    }else{
        if(empty($response)){
            $xtoken ="";
            $datetime_expired ="";
            echo 'Tidak ada response';
        }else{
            //Apabila Response Bukan JSON
            $arry_res = json_decode($response, true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                $xtoken ="";
                $datetime_expired ="";
                echo 'Invalid JSON response : '.$response.'';
            }else{
                //Apabila Otentifikasi token tidak valid
                if($arry_res['response']['code']!==200) {
                    $xtoken ="";
                    $datetime_expired ="";
                    $message = $arry_res['response']['message'];
                    echo 'Terjadi kesalahan pada saat update data pengaturan ke server (Keterangan: ' . $message . ')';
                }else{
                    //Apabila Berhasil
                    $metadata = $arry_res['metadata'];
                    $datetime_expired = $metadata['datetime_expired'];
                    $xtoken = $metadata['x-token'];
                }
            }
        }
    }
    if(!empty($xtoken)){
        //Apabila X-token berhasil dibuat simpan dalam session
        $_SESSION['datetime_expired'] = $datetime_expired;
        $_SESSION['xtoken'] = $xtoken;
        //Rekam Log Halaman
        include "_Config/SendLogViewer.php";
        if($ValidasiSimpanLog!=="Valid"){
            echo $ValidasiSimpanLog;
        }else{
            include "_Config/GlobalFunction.php";
            //Membuka Web Setting Dari Server
            $WebSetting      = WebSetting($url_server,$xtoken);
            $WebSetting      = json_decode($WebSetting, true);
            $title_web       = ShowTrueContent($WebSetting['metadata']['title']);
            $description_web = ShowTrueContent($WebSetting['metadata']['description']);
            $keyword_web     = ShowTrueContent($WebSetting['metadata']['keyword']);
            $author_web      = ShowTrueContent($WebSetting['metadata']['x-author']);
            $icon_web        = ShowTrueContent($WebSetting['metadata']['icon']);
            $pavicon_web     = ShowTrueContent($WebSetting['metadata']['pavicon']);
            $tentang_judul   = ShowTrueContent($WebSetting['metadata']['tentang']['judul']);
            $tentang_preview = $WebSetting['metadata']['tentang']['preview'];

            //Kontak
            $kontak_alamat=ShowTrueContent($WebSetting['metadata']['kontak']['alamat']);
            $kontak_email=ShowTrueContent($WebSetting['metadata']['kontak']['email']);
            $kontak_telepon=ShowTrueContent($WebSetting['metadata']['kontak']['telepon']);
            //Check Session Login Jika Ada
            if(!empty($_SESSION['id_member_login'])){
                //Jika Session Sudah Expired
                if(empty($_SESSION['login_expired']) || $_SESSION['login_expired']<date('Y-m-d H:i:s')){
                    unset($_SESSION['id_member_login']); // Hapus id_member_login
                    unset($_SESSION['login_expired']);  // Hapus login_expired
                    unset($_SESSION['email']);  // Hapus email
                }else{
                    //Jika Masih Ada Session Maka Lakukan Pembaharuan Data
                    $email_member=$_SESSION['email'];
                    $id_member_login=$_SESSION['id_member_login'];
                    $UpdateSessionMemberLogin=UpdateSessionMemberLogin($url_server,$xtoken,$email_member,$id_member_login);
                }
            }
?>
    <!doctype html>
    <html lang="id">
      <?php include "_Partial/Head.php"; ?>
      <body class="<?php echo (empty($_GET['Page']) || (isset($_GET['Page']) && in_array($_GET['Page'], array('Login', 'ResetPassword', 'LoginBerhasil', 'Profil', 'Galeri', 'Event', 'RiwayatEvent', 'DetailEvent', 'DetailPendaftaranEvent', 'Merch', 'DetailMerch', 'Keranjang', 'RiwayatTransaksi', 'DetailTransaksi', 'Testimoni'), true))) ? 'home-layout' : ''; ?>">
        <!-- Preloader menutupi halaman sampai seluruh resource selesai dimuat. -->
        <div id="preloader" role="status" aria-label="Memuat halaman"></div>
        <?php include "_Partial/Header.php"; ?>

        <main class="main<?php echo (empty($_GET['Page']) || (isset($_GET['Page']) && in_array($_GET['Page'], array('Login', 'ResetPassword', 'LoginBerhasil', 'Profil', 'Galeri', 'Event', 'RiwayatEvent', 'DetailEvent', 'DetailPendaftaranEvent', 'DetailMerch', 'Merch', 'Keranjang', 'RiwayatTransaksi', 'DetailTransaksi', 'Testimoni'), true))) ? ' home-page' : ''; ?>">
          <?php
            include "_Partial/RoutingPage.php";
            include "_Partial/Modal.php";
          ?>
        </main>

        <!-- Navigasi cepat tersedia pada seluruh rute dan menempel di bawah viewport. -->
        <?php
          $quickNavPage = isset($_GET['Page']) ? (string) $_GET['Page'] : '';
          $quickNavEventPages = array('Event', 'DetailEvent', 'DetailPendaftaranEvent');
          $quickNavMerchPages = array('Merch', 'DetailMerch', 'Keranjang', 'RiwayatTransaksi', 'DetailTransaksi');
          $quickNavGalleryPages = array('Galeri', 'Album', 'Vidio');
          $quickNavAccountPages = array('Login', 'LoginBerhasil', 'Pendaftaran', 'Pendaftaran-Berhasil', 'VerifikasiPendaftaran', 'Selesai', 'ResetPassword', 'PermintaanResetPasswordBerhasil', 'Profil', 'UbahPassword', 'UbahPasswordBerhasil');
        ?>
        <nav class="home-quick-nav" aria-label="Navigasi cepat">
            <a href="index.php?Page=Event"<?php echo in_array($quickNavPage, $quickNavEventPages, true) ? ' class="active" aria-current="page"' : ''; ?> aria-label="Event" title="Daftar Event">
                <i class="bi bi-calendar3" aria-hidden="true"></i><span>Event</span>
            </a>
            <a href="index.php?Page=Merch"<?php echo in_array($quickNavPage, $quickNavMerchPages, true) ? ' class="active" aria-current="page"' : ''; ?> title="Daftar Merchandise">
                <i class="bi bi-box" aria-hidden="true"></i><span>Merch</span>
            </a>
            <a href="index.php"<?php echo $quickNavPage === '' ? ' class="active" aria-current="page"' : ''; ?> aria-label="Home" title="Home">
                <i class="bi bi-house-door" aria-hidden="true"></i><span>Home</span>
            </a>
            <a href="index.php?Page=Galeri"<?php echo in_array($quickNavPage, $quickNavGalleryPages, true) ? ' class="active" aria-current="page"' : ''; ?> title="Daftar Galeri">
                <i class="bi bi-image" aria-hidden="true"></i><span>Gallery</span>
            </a>
            <?php if (!empty($_SESSION['id_member_login'])) { ?>
                <a href="index.php?Page=Profil"<?php echo in_array($quickNavPage, array('Profil', 'UbahPassword'), true) ? ' class="active" aria-current="page"' : ''; ?> aria-label="Profil">
                    <i class="bi bi-person" aria-hidden="true"></i><span>Profil</span>
                </a>
            <?php } else { ?>
                <a href="index.php?Page=Login"<?php echo in_array($quickNavPage, $quickNavAccountPages, true) ? ' class="active" aria-current="page"' : ''; ?> aria-label="Login">
                    <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i><span>Login</span>
                </a>
            <?php } ?>
        </nav>

        <footer id="footer" class="footer dark-background">
          <?php include "_Partial/Copyright.php"; ?>
        </footer>

        <!-- Tombol kembali ke bagian atas halaman. -->
        <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center" aria-label="Kembali ke atas">
          <i class="bi bi-arrow-up-short" aria-hidden="true"></i>
        </a>

        <?php
          // Memuat pustaka bersama dan skrip sesuai rute halaman.
          include "_Partial/Footer.php";
          include "_Partial/RoutingJs.php";
        ?>
      </body>
    </html>
<?php 
    } 
} 
?>
