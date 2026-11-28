<?php
    session_start();
    date_default_timezone_set('Asia/Jakarta');
    if(empty($_POST['id_web_vidio'])){
        echo '<div class="row">';
        echo '  <div class="col-md-12 text-center">';
        echo '      <small class="text-danger">';
        echo '          <i>Tidak Ada ID Vidio Yang Dipilih!</i>';
        echo '      </small>';
        echo '  </div>';
        echo '</div>';
    }else{
        $idRaw = $_POST['id_web_vidio'];
        if (!is_scalar($idRaw)) {
            echo '<div class="text-danger text-center"><small>ID video tidak valid.</small></div>';
            return;
        }
        $id_web_vidio = validateAndSanitizeInput((string) $idRaw);
        include "../../_Config/Connection.php";
        include "../../_Config/GlobalFunction.php";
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
        if(empty($xtoken)){
            echo '<div class="row">';
            echo '  <div class="col-md-12 text-center">';
            echo '      <small class="text-danger">';
            echo '          <i>Terjadi Kesalahan Pada Saat Membuat Token!</i>';
            echo '      </small>';
            echo '  </div>';
            echo '</div>';
        }else{
            $_SESSION['datetime_expired'] = $datetime_expired;
            $_SESSION['xtoken'] = $xtoken;
            $DetailVidio=WebDetailVidio($url_server,$xtoken,$id_web_vidio);
            $arry_detail_vidio = is_string($DetailVidio) ? json_decode($DetailVidio, true) : null;
            $detailStatus = is_array($arry_detail_vidio['response'] ?? null) ? $arry_detail_vidio['response'] : [];
            if (!is_array($arry_detail_vidio) || (int) ($detailStatus['code'] ?? 0) !== 200) {
                $detailError = htmlspecialchars((string) ($detailStatus['message'] ?? 'Detail video tidak dapat dimuat.'), ENT_QUOTES, 'UTF-8');
                echo '<div class="row">';
                echo '  <div class="col-md-12 text-center">';
                echo '      <small class="text-danger">';
                echo '          <i>'.$detailError.'</i>';
                echo '      </small>';
                echo '  </div>';
                echo '</div>';
            }else{
                $metadata = is_array($arry_detail_vidio['metadata'] ?? null) ? $arry_detail_vidio['metadata'] : [];
                $title_vidio = htmlspecialchars((string) ($metadata['title_vidio'] ?? ''), ENT_QUOTES, 'UTF-8');
                $deskripsi = htmlspecialchars((string) ($metadata['deskripsi'] ?? ''), ENT_QUOTES, 'UTF-8');
                $datetime = is_scalar($metadata['datetime'] ?? null) ? (string) $metadata['datetime'] : '';
                // Iframe tetap dirender sebagai HTML embed yang disediakan backend.
                $iframe = is_string($metadata['iframe'] ?? null) ? $metadata['iframe'] : '';
                //Format Tanggal
                $strtotime=strtotime($datetime);
                $datetime_format = $strtotime !== false ? date('d M Y H:i', $strtotime) : '';
                echo '<div class="row mt-4">';
                echo '  <div class="col-md-12">';
                echo '      '.$iframe.'';
                echo '  </div>';
                echo '</div>';
                echo '<div class="row mb-4">';
                echo '  <div class="col-md-12 text-center">';
                echo '      <h4>'.$title_vidio.'</h4>';
                echo '      <small><i>'.$datetime_format.'</i></small>';
                echo '      <p>';
                echo '          <i class="bi bi-quote quote-icon-left"></i><small>'.$deskripsi.'</small><i class="bi bi-quote quote-icon-right"></i>';
                echo '      </p>';
                echo '  </div>';
                echo '</div>';
                echo '<div class="row mb-4">';
                echo '  <div class="col-md-12 text-center">';
                echo '      <button type="button" class="button-back" data-bs-dismiss="modal">';
                echo '          <i class="bi bi-x-circle"></i> Tutup';
                echo '      </button>';
                echo '  </div>';
                echo '</div>';
            }
        }
    }
?>
