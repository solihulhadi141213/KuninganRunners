<?php
    if(empty($_POST['id_event_peserta'])){
        echo '
            <div class="alert alert-danger">ID Event Tidak Boleh Kosong!</div>
        ';
    }else{
        if(empty($_POST['id_member_login'])){
            echo '
                <div class="alert alert-danger">Sesi akses sudah berakhir! Silahkan login ulang.</div>
            ';
        }else{
            $id_event_peserta=$_POST['id_event_peserta'];
            $id_member_login=$_POST['id_member_login'];
            echo '
                <input type="hidden" name="id_event_peserta" value="'.$id_event_peserta.'">
                <input type="hidden" name="id_member_login" value="'.$id_member_login.'">

                <div class="alert alert-warning">Apakah anda yakin akan menghapus peserta tersebut?</div>
            ';
        }
    }
?>