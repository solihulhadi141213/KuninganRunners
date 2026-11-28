<?php
    if(empty($_GET['Page'])){
        include "_Page/Home/Home.php";
        include "_Page/Home/ModalHome.php";
    }else{
        $Page=$_GET['Page'];
        if($Page=="Login"){
            include "_Page/Login/Login.php";
        }else if($Page=="LoginBerhasil"){
            include "_Page/Login/LoginBerhasil.php";
        }else if($Page=="Pendaftaran"){
            include "_Page/Pendaftaran/Pendaftaran.php";
        }else if($Page=="Pendaftaran-Berhasil"){
            include "_Page/Pendaftaran/Pendaftaran-Berhasil.php";
        }else if($Page=="VerifikasiPendaftaran"){
            include "_Page/Pendaftaran/VerifikasiPendaftaran.php";
        }else if($Page=="Selesai"){
            include "_Page/Pendaftaran/Selesai.php";
        }else if($Page=="ResetPassword"){
            include "_Page/ResetPassword/ResetPassword.php";
        }else if($Page=="Album"){
            include "_Partial/Album.php";
        }else if($Page=="Profil"){
            include "_Page/Profil/Profil.php";
            include "_Page/Profil/ModalProfil.php";
        }else if($Page=="UbahPassword"){
            include "_Page/ResetPassword/UbahPassword.php";
        }else if($Page=="PermintaanResetPasswordBerhasil"){
            include "_Page/ResetPassword/PermintaanResetPasswordBerhasil.php";
        }else if($Page=="UbahPasswordBerhasil"){
            include "_Page/ResetPassword/UbahPasswordBerhasil.php";
        }else if($Page=="DetailEvent"){
            include "_Page/Event/DetailEvent.php";
            include "_Page/Event/ModalEvent.php";
        }else if($Page=="RiwayatEvent"){
            include "_Page/Event/RiwayatEvent.php";
            include "_Page/Event/ModalEvent.php";
        }else if($Page=="DetailPendaftaranEvent"){
            include "_Page/Event/DetailPendaftaranEvent.php";
            include "_Page/Event/ModalEvent.php";
        }else if($Page=="Galeri"){
            include "_Page/Galeri/Galeri.php";
        }else if($Page=="Merch"){
            include "_Page/Merch/Merch.php";
        }else if($Page=="DetailMerch"){
            include "_Page/Merch/DetailMerch.php";
            include "_Page/Merch/ModalMerch.php";
        }else if($Page=="Vidio"){
            include "_Page/Vidio/Vidio.php";
            include "_Page/Vidio/ModalVidio.php";
        }else if($Page=="Testimoni"){
            include "_Page/Testimoni/Testimoni.php";
            include "_Page/Testimoni/ModalTestimoni.php";
        }else if($Page=="Keranjang"){
            include "_Page/Keranjang/Keranjang.php";
            include "_Page/Keranjang/ModalKeranjang.php";
        }else if($Page=="RiwayatTransaksi"){
            include "_Page/Transaksi/Transaksi.php";
            include "_Page/Transaksi/ModalTransaksi.php";
        }else if($Page=="DetailTransaksi"){
            include "_Page/Transaksi/DetailTransaksi.php";
            include "_Page/Transaksi/ModalTransaksi.php";
        }else if($Page=="Event"){
            include "_Page/EventHome/Event.php";
        }
    }

?>
