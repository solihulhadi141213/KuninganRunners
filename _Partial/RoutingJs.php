<?php
    if(empty($_GET['Page'])){
        echo '<script src="_Page/Home/Home.js"></script>';
    }else{
        if($_GET['Page']=="Login"){
            echo '<script src="_Page/Login/Login.js"></script>';
        }else{
            if($_GET['Page']=="Pendaftaran"||$_GET['Page']=="Pendaftaran-Berhasil"){
                echo '<script src="_Page/Pendaftaran/Pendaftaran.js"></script>';
            }else{
                if($_GET['Page']=="VerifikasiPendaftaran"){
                    echo '<script src="_Page/Pendaftaran/Pendaftaran.js"></script>';
                }else{
                    if($_GET['Page']=="ResetPassword"||$_GET['Page']=="UbahPassword"){
                        // Gunakan versi waktu modifikasi agar browser memuat skrip reset password terbaru.
                        $resetPasswordJsPath = dirname(__DIR__) . '/_Page/ResetPassword/ResetPassword.js';
                        $resetPasswordJsVersion = is_file($resetPasswordJsPath) ? (string) filemtime($resetPasswordJsPath) : '1';
                        echo '<script src="_Page/ResetPassword/ResetPassword.js?v=' . rawurlencode($resetPasswordJsVersion) . '"></script>';
                    }else{
                        if($_GET['Page']=="Profil"){
                            echo '<script src="_Page/Profil/Profil.js"></script>';
                        }else{
                            if($_GET['Page']=="DetailEvent"){
                                echo '<script src="_Page/Event/Event.js?v=5"></script>';
                            }else{
                                if($_GET['Page']=="Galeri"){
                                    echo '<script src="_Page/Galeri/Galeri.js"></script>';
                                }else{
                                    if($_GET['Page']=="Merch"){
                                        echo '<script src="_Page/Merch/Merch.js"></script>';
                                    }else{
                                        if($_GET['Page']=="DetailMerch"){
                                            echo '<script src="_Page/Merch/Merch.js"></script>';
                                        }else{
                                            if($_GET['Page']=="Testimoni"){
                                                echo '<script src="_Page/Testimoni/Testimoni.js?v=2"></script>';
                                            }else{
                                                if($_GET['Page']=="Vidio"){
                                                    echo '<script src="_Page/Vidio/Vidio.js"></script>';
                                                }else{
                                                    if($_GET['Page']=="Keranjang"){
                                                        echo '<script src="_Page/Keranjang/Keranjang.js?v='.date('d-m-Y-H:i:s').'"></script>';
                                                    }else{
                                                        if($_GET['Page']=="Transaksi"||$_GET['Page']=="DetailTransaksi"){
                                                            echo '<script src="_Page/Transaksi/Transaksi.js"></script>';
                                                        }else{
                                                            if($_GET['Page']=="DetailPendaftaranEvent"){
                                                                echo '<script src="_Page/Event/Event.js?v=001"></script>';
                                                            }else{
                                                                if($_GET['Page']=="Event"){
                                                                    echo '<script src="_Page/EventHome/EventHome.js?v=001"></script>';
                                                                }else{
                                                                    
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
?>
