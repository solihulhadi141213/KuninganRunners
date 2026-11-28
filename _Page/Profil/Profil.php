<?php
    $profileSessionValid = !empty($_SESSION['id_member_login'])
        && !empty($_SESSION['login_expired'])
        && $_SESSION['login_expired'] >= date('Y-m-d H:i:s');

    if (!$profileSessionValid) {
        include "_Page/Profil/no_access_member.php";
    } else {
?>
<section id="profile" class="home-section section login-page profile-page" aria-labelledby="profile-title">
    <div class="container">
        <header class="home-section-heading">
            <h2 id="profile-title"><i class="bi bi-person-circle" aria-hidden="true"></i> Profil Member</h2>
            <p class="profile-intro">Informasi akun dan aktivitas keanggotaan Anda.</p>
        </header>
    </div>
    <?php
        //Perpanjang Session Akses Member
        $email_member=$_SESSION['email'];
        $id_member_login=$_SESSION['id_member_login'];
        $UpdateSessionMemberLogin=UpdateSessionMemberLogin($url_server,$xtoken,$email_member,$id_member_login);
        $response=json_decode($UpdateSessionMemberLogin,true);
        //Apabila Terjadi Kesalahan Pada Saat Memperpanjang Session
        if(!isset($response['response']['code']) || $response['response']['code']!==200){
            echo '      <div class="container">';
            echo '          <div class="row justify-content-center">';
            echo '              <div class="col-12 col-md-8 col-lg-6" data-aos="fade-up" data-aos-delay="100">';
            echo '                  <div class="home-about-card profile-error-card text-center">';
            echo '                      <div class="alert alert-danger" role="alert">';
            echo '                          '.htmlspecialchars((string) ($response['response']['message'] ?? 'Sesi profil tidak dapat diperbarui.'), ENT_QUOTES, 'UTF-8');
            echo '                      </div>';
            echo '                  </div>';
            echo '              </div>';
            echo '          </div>';
            echo '      </div>';
        }else{
            $new_expired_date=$response['metadata']['datetime_expired'];
            $_SESSION['login_expired']=$new_expired_date;
            //Apabila Berhasil Tampilkan Profil
            include "_Page/Profil/DetailProfil.php";
        }
    ?>
</section>
<?php } ?>
