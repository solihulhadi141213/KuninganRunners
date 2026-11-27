<header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">
        <a href="index.php" class="logo d-flex align-items-center">
            <?php if (empty($_GET['Page']) || (isset($_GET['Page']) && in_array($_GET['Page'], array('Login', 'Merch'), true))) { ?>
                <img src="assets/img/logo_head.png" alt="Kuningan Runners" class="home-brand-logo">
            <?php } else { ?>
                <h2 class="sitename text-warning"><?php echo $title_web; ?></h2>
            <?php } ?>
        </a>
        <nav id="navmenu" class="navmenu">
            <ul>
                <?php
                    if(empty($_GET['Page'])){
                        echo '<li><a href="#hero" class="active">Home</a></li>';
                        echo '<li><a href="#event">Event</a></li>';
                        echo '<li><a href="#product">Merch</a></li>';
                        echo '<li><a href="#about">About</a></li>';
                        echo '<li><a href="#blog-posts">Album</a></li>';
                        echo '<li><a href="#testimonials">Testimoni</a></li>';
                    }else{
                        if($_GET['Page']=="Login"){
                            echo '<li><a href="index.php">Home</a></li>';
                            echo '<li><a href="index.php#event">Event</a></li>';
                            echo '<li><a href="index.php#product">Merch</a></li>';
                            echo '<li><a href="index.php#about">About</a></li>';
                            echo '<li><a href="index.php#blog-posts">Album</a></li>';
                            echo '<li><a href="index.php#testimonials">Testimoni</a></li>';
                            echo '<li><a href="index.php?Page=Login" class="active">Login/Daftar</a></li>';
                        }else{
                        if($_GET['Page']=="Merch"){
                            echo '<li><a href="index.php">Home</a></li>';
                            echo '<li><a href="index.php#event">Event</a></li>';
                            echo '<li><a href="index.php?Page=Merch" class="active">Merch</a></li>';
                            echo '<li><a href="index.php#about">About</a></li>';
                            echo '<li><a href="index.php#blog-posts">Album</a></li>';
                            echo '<li><a href="index.php#testimonials">Testimoni</a></li>';
                            if(empty($_SESSION['id_member_login'])){
                                echo '<li><a href="index.php?Page=Login">Login/Daftar</a></li>';
                            }else{
                                echo '<li><a href="index.php?Page=Profil">Profil</a></li>';
                            }
                        }else{
                        if($_GET['Page']=="Galeri"){
                            echo '<li><a href="index.php">Beranda</a></li>';
                            echo '<li><a href="index.php?Page=Galeri" class="active">Galeri</a></li>';
                            if(empty($_SESSION['id_member_login'])){
                                echo '<li><a href="index.php?Page=Login" class="">Login/Daftar</a></li>';
                            }else{
                                echo '<li><a href="index.php?Page=Profil" class="">Profil</a></li>';
                            }
                        }else{
                            if($_GET['Page']=="Pendaftaran"){
                                echo '<li><a href="index.php">Beranda</a></li>';
                                echo '<li><a href="index.php?Page=Login">Login</a></li>';
                                echo '<li><a href="index.php?Page=Pendaftaran" class="active">Pendaftaran</a></li>';
                            }else{
                                if($_GET['Page']=="VerifikasiPendaftaran"){
                                    echo '<li><a href="index.php">Beranda</a></li>';
                                    echo '<li><a href="index.php?Page=Login">Login</a></li>';
                                    echo '<li><a href="index.php?Page=VerifikasiPendaftaran" class="active">Verifikasi</a></li>';
                                }else{
                                    if($_GET['Page']=="Pendaftaran-Berhasil"){
                                        echo '<li><a href="index.php">Beranda</a></li>';
                                        echo '<li><a href="" class="active">Verifikasi Akun</a></li>';
                                        if(empty($_SESSION['id_member_login'])){
                                            echo '<li><a href="index.php?Page=Login" class="">Login/Daftar</a></li>';
                                        }else{
                                            echo '<li><a href="index.php?Page=Profil" class="">Profil</a></li>';
                                        }
                                    }else{
                                        if($_GET['Page']=="Selesai"){
                                            echo '<li><a href="index.php">Beranda</a></li>';
                                            echo '<li><a href="" class="active">Pendaftaran Selesai</a></li>';
                                            echo '<li><a href="index.php?Page=Login">Login</a></li>';
                                        }else{
                                            if($_GET['Page']=="LoginBerhasil"){
                                                echo '<li><a href="index.php">Beranda</a></li>';
                                                echo '<li><a href="" class="active">Login Berhasil</a></li>';
                                                echo '<li><a href="index.php?Page=Profil">Profil</a></li>';
                                            }else{
                                                if($_GET['Page']=="ResetPassword"){
                                                    echo '<li><a href="index.php">Beranda</a></li>';
                                                    echo '<li><a href="" class="active">Reset Password</a></li>';
                                                    echo '<li><a href="index.php?Page=Login">Login</a></li>';
                                                }else{
                                                    if($_GET['Page']=="DetailEvent"){
                                                        echo '<li><a href="index.php">Beranda</a></li>';
                                                        echo '<li><a href="" class="active">Detail Event</a></li>';
                                                        if(empty($_SESSION['id_member_login'])){
                                                            echo '<li><a href="index.php?Page=Login" class="">Login/Daftar</a></li>';
                                                        }else{
                                                            echo '<li><a href="index.php?Page=Profil" class="">Profil</a></li>';
                                                        }
                                                    }else{
                                                        if($_GET['Page']=="DetailPendaftaranEvent"){
                                                            echo '<li><a href="index.php">Beranda</a></li>';
                                                            echo '<li><a href="" class="active">Detail Pendaftaran</a></li>';
                                                            if(empty($_SESSION['id_member_login'])){
                                                                echo '<li><a href="index.php?Page=Login" class="">Login/Daftar</a></li>';
                                                            }else{
                                                                echo '<li><a href="index.php?Page=Profil" class="">Profil</a></li>';
                                                            }
                                                        }else{
                                                            if($_GET['Page']=="RiwayatEvent"){
                                                                echo '<li><a href="index.php">Beranda</a></li>';
                                                                echo '<li><a href="" class="active">Riwayat Event</a></li>';
                                                                if(empty($_SESSION['id_member_login'])){
                                                                    echo '<li><a href="index.php?Page=Login" class="">Login/Daftar</a></li>';
                                                                }else{
                                                                    echo '<li><a href="index.php?Page=Profil" class="">Profil</a></li>';
                                                                }
                                                            }else{
                                                                if($_GET['Page']=="Merch"){
                                                                    echo '<li><a href="index.php">Beranda</a></li>';
                                                                    echo '<li><a href="" class="active">List Merchandise</a></li>';
                                                                    if(empty($_SESSION['id_member_login'])){
                                                                        echo '<li><a href="index.php?Page=Login" class="">Login/Daftar</a></li>';
                                                                    }else{
                                                                        echo '<li><a href="index.php?Page=Profil" class="">Profil</a></li>';
                                                                    }
                                                                }else{
                                                                    if($_GET['Page']=="DetailMerch"){
                                                                        echo '<li><a href="index.php">Beranda</a></li>';
                                                                        echo '<li><a href="index.php?Page=Merch">List Merchandise</a></li>';
                                                                        echo '<li><a href="" class="active">Detail Merchandise</a></li>';
                                                                        if(empty($_SESSION['id_member_login'])){
                                                                            echo '<li><a href="index.php?Page=Login" class="">Login/Daftar</a></li>';
                                                                        }else{
                                                                            echo '<li><a href="index.php?Page=Profil" class="">Profil</a></li>';
                                                                        }
                                                                    }else{
                                                                        if($_GET['Page']=="Keranjang"){
                                                                            echo '<li><a href="index.php">Beranda</a></li>';
                                                                            echo '<li><a href="" class="active">Keranjang</a></li>';
                                                                            if(empty($_SESSION['id_member_login'])){
                                                                                echo '<li><a href="index.php?Page=Login" class="">Login/Daftar</a></li>';
                                                                            }else{
                                                                                echo '<li><a href="index.php?Page=Profil" class="">Profil</a></li>';
                                                                            }
                                                                        }else{
                                                                            if($_GET['Page']=="RiwayatTransaksi"){
                                                                                echo '<li><a href="index.php">Beranda</a></li>';
                                                                                echo '<li><a href="" class="active">Riwayat Transaksi</a></li>';
                                                                                if(empty($_SESSION['id_member_login'])){
                                                                                    echo '<li><a href="index.php?Page=Login" class="">Login/Daftar</a></li>';
                                                                                }else{
                                                                                    echo '<li><a href="index.php?Page=Profil" class="">Profil</a></li>';
                                                                                }
                                                                            }else{
                                                                                if($_GET['Page']=="DetailTransaksi"){
                                                                                    echo '<li><a href="index.php">Beranda</a></li>';
                                                                                    echo '<li><a href="index.php?Page=RiwayatTransaksi">Riwayat Transaksi</a></li>';
                                                                                    echo '<li><a href="" class="active">Detail Transaksi</a></li>';
                                                                                    if(empty($_SESSION['id_member_login'])){
                                                                                        echo '<li><a href="index.php?Page=Login" class="">Login/Daftar</a></li>';
                                                                                    }else{
                                                                                        echo '<li><a href="index.php?Page=Profil" class="">Profil</a></li>';
                                                                                    }
                                                                                }else{
                                                                                    if($_GET['Page']=="Testimoni"){
                                                                                        echo '<li><a href="index.php">Beranda</a></li>';
                                                                                        echo '<li><a href="" class="active">Testimoni</a></li>';
                                                                                        if(empty($_SESSION['id_member_login'])){
                                                                                            echo '<li><a href="index.php?Page=Login" class="">Login/Daftar</a></li>';
                                                                                        }else{
                                                                                            echo '<li><a href="index.php?Page=Profil" class="">Profil</a></li>';
                                                                                        }
                                                                                    }else{
                                                                                        if($_GET['Page']=="Vidio"){
                                                                                            echo '<li><a href="index.php">Beranda</a></li>';
                                                                                            echo '<li><a href="" class="active">Vidio</a></li>';
                                                                                            if(empty($_SESSION['id_member_login'])){
                                                                                                echo '<li><a href="index.php?Page=Login" class="">Login/Daftar</a></li>';
                                                                                            }else{
                                                                                                echo '<li><a href="index.php?Page=Profil" class="">Profil</a></li>';
                                                                                            }
                                                                                        }else{
                                                                                            if($_GET['Page']=="Profil"){
                                                                                                echo '<li><a href="index.php">Beranda</a></li>';
                                                                                            }else{
                                                                                                echo '<li><a href="index.php">Beranda</a></li>';
                                                                                            }
                                                                                        }
                                                                                    }
                                                                                }
                                                                            }
                                                                        }
                                                                    }
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                        }
                        }
                    }
                    if(empty($_SESSION['id_member_login'])){
                        if(empty($_GET['Page'])){
                            echo '<li><a href="index.php?Page=Login" class="">Login/Daftar</a></li>';
                        }
                    }else{
                        if(empty($_GET['Page'])){
                            echo '<li><a href="index.php?Page=Profil" class="">Profil</a></li>';
                        }else{
                            if($_GET['Page']=="Profil"){
                                echo '<li><a href="" class="active">Profil</a></li>';
                                echo '<li><a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#ModalLogout">Logout</a></li>';
                            }
                        }
                    }
                ?>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>
    </div>
</header>
