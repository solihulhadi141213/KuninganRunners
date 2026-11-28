<?php
    session_start();
    // Koneksi Dan Pengaturan lainnya
    include "../../_Config/Connection.php";
    include "../../_Config/GlobalFunction.php";
    date_default_timezone_set("Asia/Jakarta");
    $kode_transaksi ="";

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
        $message ="Terjadi Kesalahan Pada Saat Membuat Token Akses Ke Server";
        echo '
            <div class="row">
                <div col-md-12>
                    <div class="alert alert-danger">'.$message.'</div>
                </div>
            </div>
        ';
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
        //Apabila Session Tidak Valid
        if($ValidasiSessionMember!=="Valid"){
            echo '
                <div class="row">
                    <div col-md-12>
                        <div class="alert alert-danger">'.$ValidasiSessionMember.'</div>
                    </div>
                </div>
            ';
        }else{

            //Validasi Parameter Yang Dibutuhan
            if(empty($_POST['alamt_pengiriman'])){
                echo '
                    <div class="row">
                        <div col-md-12>
                            <div class="alert alert-danger">Alamat pengiriman belum dipilih</div>
                        </div>
                    </div>
                ';
            }else{
                if(empty($_POST['kurir'])){
                    echo '
                        <div class="row">
                            <div col-md-12>
                                <div class="alert alert-danger">Kurir pengiriman belum dipilih</div>
                            </div>
                        </div>
                    ';
                }else{
                    if(empty($_POST['item_keranjang'])){
                        echo '
                            <div class="row">
                                <div col-md-12>
                                    <div class="alert alert-danger">Belum ada item barang yang dipilih</div>
                                </div>
                            </div>
                        ';
                    }else{
                        $alamatInput = $_POST['alamt_pengiriman'];
                        $kurirInput = $_POST['kurir'];
                        $item_keranjang = $_POST['item_keranjang'];
                        if (!is_scalar($alamatInput) || !is_scalar($kurirInput) || !is_array($item_keranjang)) {
                            echo '<div class="alert alert-danger">Data ongkir tidak valid.</div>';
                            exit;
                        }
                        $alamat = (string) $alamatInput;
                        $kurir = (string) $kurirInput;
                        //Hitung Berat
                        $berat_total = 0;
                        $item_keranjang =$_POST['item_keranjang'];
                        //Looping semua jumlah
                        foreach ($item_keranjang as $item_keranjang_list) {
                            if (!is_string($item_keranjang_list)) {
                                continue;
                            }
                            $explode = explode('|', $item_keranjang_list);
                            if (!isset($explode[5]) || !is_numeric($explode[5]) || (float) $explode[5] < 0) {
                                continue;
                            }
                            $berat_total += (float) $explode[5];
                        }
                        //Pecah alamat pengiriman
                        $explode=explode('-',$alamat);
                        $id_destination=$explode[0];
                        if(empty($id_destination)){
                            echo '
                                <div class="row">
                                    <div col-md-12>
                                        <div class="alert alert-danger">ID Tujuan Pengiriman Tidak Ditemukan!</div>
                                    </div>
                                </div>
                            ';
                        }else{
                            $id_member_login =$_SESSION['id_member_login'];
                            //Kiriim Service
                            $response=HitungOngkiir($url_server,$xtoken,$id_member_login,$id_destination,$kurir,$berat_total);
                            if(empty($response)){
                                echo '
                                    <div class="row">
                                        <div col-md-12>
                                            <div class="alert alert-danger">Tidak ada response dari service API server!</div>
                                        </div>
                                    </div>
                                ';
                            }else{
                                $response_arry = json_decode($response, true);
                                $shippingStatus = is_array($response_arry['response'] ?? null) ? $response_arry['response'] : [];
                                if (!is_array($response_arry) || (int) ($shippingStatus['code'] ?? 0) !== 200) {
                                    echo '
                                        <div class="row">
                                            <div col-md-12>
                                                <div class="alert alert-danger">Tidak ada response dari service API server!</div>
                                            </div>
                                        </div>
                                    ';
                                }else{
                                    $shippingOptions = is_array($response_arry['metadata'] ?? null) ? $response_arry['metadata'] : [];
                                    if(empty($shippingOptions)){
                                        echo '
                                            <div class="row">
                                                <div col-md-12>
                                                    <div class="alert alert-danger">Item Ongkir Tidak Ditemukan!</div>
                                                </div>
                                            </div>
                                        ';
                                    }else{
                                        echo '
                                            <div class="row mb-3">
                                                <div class="col-md-3"><small>Berat</small></div>
                                                <div class="col-md-9"><small class="text text-secondary">'.$berat_total.' Kg</small></div>
                                            </div>
                                        ';
                                        echo '
                                            <div class="row mb-3">
                                                <div class="col-md-3"><small>Pilh Ongkir/Paket</small></div>
                                                <div class="col-md-9">
                                        ';
                                                $no=1;
                                                foreach ($shippingOptions as $list) {
                                                    if (!is_array($list) || !is_scalar($list['service'] ?? null) || !is_numeric($list['cost'] ?? null)) {
                                                        continue;
                                                    }
                                                    $service = htmlspecialchars((string) $list['service'], ENT_QUOTES, 'UTF-8');
                                                    $description = htmlspecialchars((string) ($list['description'] ?? ''), ENT_QUOTES, 'UTF-8');
                                                    $cost = (float) $list['cost'];
                                                    $etd = htmlspecialchars((string) ($list['etd'] ?? ''), ENT_QUOTES, 'UTF-8');
                                                    //Foirmat Rupiah
                                                    $cost_format = 'Rp ' . number_format($cost, 0, ',', '.');
                                                    echo '
                                                        <div class="form-check mb-3">
                                                            <input class="form-check-input" type="radio" name="cost_ongkir_item" id="ongkir_item_'.$no.'" value="'.htmlspecialchars((string) $cost, ENT_QUOTES, 'UTF-8').'|'.$service.'">
                                                            <label class="form-check-label" for="ongkir_item_'.$no.'">
                                                                <small class="text-dark">'.$service.' ('.htmlspecialchars($cost_format, ENT_QUOTES, 'UTF-8').')</small><br>
                                                                <small>
                                                                    <span class="text-secondary">'.$description.' (Estimasi '.$etd.')</span>
                                                                </small>
                                                            </label>
                                                        </div>
                                                    ';
                                                    $no++;
                                                }
                                        echo '
                                                </div>
                                            </div>
                                        ';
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
