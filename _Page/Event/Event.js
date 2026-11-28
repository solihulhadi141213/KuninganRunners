//Fungsi Menampilkan Peserta Event
function list_peserta_event() {
    var curent_page = $('#curent_page').val();
    var put_id_event = $('#put_id_event').val();
    var keyword = $('#keyword_peserta').val();
    
    // console.log("Current Page: ", curent_page);
    // console.log("ID Event: ", put_id_event);

    $('#TabelPesertaEvent').html('<tr><td colspan="3" class="text-center">Loading...</td></tr>');

    $.ajax({
        type: 'POST',
        url: '_Page/Event/TabelPeserta.php',
        data: {page: curent_page, id_event: put_id_event, keyword: keyword},
        success: function(response) {
            // console.log("Response Received: ", response);
            $('#TabelPesertaEvent').html(response);
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error: " + status + " - " + error);
            $('#TabelPesertaEvent').html('<tr><td colspan="3" class="text-center text-danger">Error Loading Data</td></tr>');
        }
    });

}
//Menampilkan List Peserta Event Pertama Kali
$(document).ready(function() {

    // Proses pendaftaran untuk member yang sudah login dari halaman Detail Event.
    $('#ProsesPendaftaranEvent').on('submit', function (event) {
        event.preventDefault();

        var form = this;
        var $submitButton = $('#ButtonPendaftaranEvent');
        var $notice = $('#NotifikasiPendaftaranEvent');
        var eventId = $(form).find('[name="id_event"]').val();

        $submitButton.prop('disabled', true);
        $notice.text('Memproses pendaftaran...');

        $.ajax({
            url: '_Page/Event/ProsesPendaftaranEvent.php',
            type: 'POST',
            data: $(form).serialize(),
            dataType: 'json'
        }).done(function (response) {
            if (Number(response.code) === 200) {
                $('#ModalPendaftaranEvent').modal('hide');
                Swal.fire({
                    title: 'Pendaftaran berhasil',
                    text: response.message || 'Anda berhasil terdaftar pada event ini.',
                    icon: 'success',
                    confirmButtonText: 'Lihat Detail Pendaftaran'
                }).then(function () {
                    window.location.href = 'index.php?Page=DetailPendaftaranEvent&id=' + encodeURIComponent(eventId);
                });
                return;
            }

            $notice.text(response.message || 'Pendaftaran belum berhasil. Silakan coba kembali.');
        }).fail(function () {
            $notice.text('Terjadi kesalahan saat mengirim pendaftaran. Silakan coba kembali.');
        }).always(function () {
            $submitButton.prop('disabled', false);
        });
    });
    
    list_peserta_event();

    //Ketika Next Di click
    $('#NextButton').on('click', function (e) {
        var current_page = parseInt($('#curent_page').val());  // Ambil nilai halaman saat ini
        var nextpage = current_page + 1;  // Decrement halaman
        $('#curent_page').val(nextpage);  // Update nilai halaman saat in
        list_peserta_event();
    });

    //Ketika Prev Di click
    $('#PrevButton').on('click', function (e) {
        var current_page = parseInt($('#curent_page').val());  // Ambil nilai halaman saat ini
        var prevPage = current_page - 1;  // Decrement halaman
        $('#curent_page').val(prevPage);  // Update nilai halaman saat in
        list_peserta_event();
    });
    
    //Ketika Pencarian Di Submit
    $('#FormPencarianPeserta').on('submit', function (e) {
        list_peserta_event();
    });

    // Menampilkan Form Simpan Transaksi
    $('#ModalSimpanTransaksi').on('show.bs.modal', function (e) {
        var id_event = $(e.relatedTarget).data('id1');
        var id_member_login = $(e.relatedTarget).data('id2');

        //Tempelkan nilai ke form
        $('#put_id_event2').val(id_event);
        $('#put_id_member_login2').val(id_member_login);

        //Kosongkan Notifikasi
        $('#NotifikasiSimpanTransaksi').html("");
    });

    //Proses Simpan Transaksi
    $('#ProsesSimpanTransaksi').on('submit', function (e) {
        e.preventDefault();
        var formData = new FormData(this);
        $('#NotifikasiSimpanTransaksi').html('Loading...');
        $.ajax({
            url             : '_Page/Event/ProsesSimpanTransaksi.php',
            type            : 'POST',
            data            : formData,
            contentType     : false,
            processData     : false,
            success: function (response) {
                $('#NotifikasiSimpanTransaksi').html(response);
                var NotifikasiSimpanTransaksiBerhasil=$('#NotifikasiSimpanTransaksiBerhasil').html();
                if(NotifikasiSimpanTransaksiBerhasil=="Success"){

                    $('#ModalSimpanTransaksi').modal('hide');
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Transaksi Berhasil Di Simpan.',
                        icon: 'success',
                        confirmButtonText: 'OK',
                        allowOutsideClick: true, 
                        allowEscapeKey: true       // biar bisa ditutup dengan tombol ESC
                    }).then((result) => {
                        if (result.isConfirmed || result.isDismissed) {
                            // Reload halaman setelah swal ditutup
                            location.reload();
                        }
                    });
                }
            }
        });
    });


    // Menampilkan Form Pembatalan Transaksi
    $('#ModalPembatalanTransaks').on('show.bs.modal', function (e) {
        var kode_transaksi = $(e.relatedTarget).data('id1');
        var id_member_login = $(e.relatedTarget).data('id2');

        //Tempelkan nilai ke form
        $('#put_kode_transaksi').val(kode_transaksi);
        $('#put_id_member_login').val(id_member_login);

        //Kosongkan Notifikasi
        $('#NotifikasiPembatalanTransaksi').html("");
    });

    $('#ProsesPembatalanTransaksi').on('submit', function (e) {
        e.preventDefault();
        var formData = new FormData(this);
        $('#NotifikasiPembatalanTransaksi').html('Loading...');
        $.ajax({
            url             : '_Page/Event/ProsesBatalkanTransaksi.php',
            type            : 'POST',
            data            : formData,
            contentType     : false,
            processData     : false,
            success: function (response) {
                $('#NotifikasiPembatalanTransaksi').html(response);
                var NotifikasiPembatalanTransaksiBerhasil=$('#NotifikasiPembatalanTransaksiBerhasil').html();
                if(NotifikasiPembatalanTransaksiBerhasil=="Success"){
                    $('#ModalPembatalanTransaks').modal('hide');
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Transaksi Berhasil Di Batalkan.',
                        icon: 'success',
                        confirmButtonText: 'OK',
                        allowOutsideClick: true,   // biar bisa ditutup dengan klik di luar
                        allowEscapeKey: true       // biar bisa ditutup dengan tombol ESC
                    }).then((result) => {
                        if (result.isConfirmed || result.isDismissed) {
                            // Reload halaman setelah swal ditutup
                            location.reload();
                        }
                    });
                }
            }
        });
    });

    // Menampilkan Form Pembayaran
    $('#ModalBayarEvent').on('show.bs.modal', function (e) {
        var kode_transaksi = $(e.relatedTarget).data('id');

        // ❗ Logika DIBALIK: jika TIDAK dicentang ➜ tampilkan pesan peringatan
        if (!$('#konfirmasi_pembayaran_pendaftaran').is(':checked')) {
            $('#FormBayarEvent').html(`
                <div class="alert alert-warning text-center mb-0">
                    <i class="bi bi-exclamation-triangle-fill fs-3 text-warning"></i><br>
                    <strong>Oops!</strong><br>
                    Silakan centang kotak konfirmasi pendaftaran terlebih dahulu untuk melanjutkan pembayaran.
                </div>
            `);
            return;
        } else {
            $('#FormBayarEvent').html("Loading...");
            $.ajax({
                type: 'POST',
                url: '_Page/Event/FormBayarEvent.php',
                data: { kode_transaksi: kode_transaksi },
                success: function (data) {
                    $('#FormBayarEvent').html(data);
                }
            });
        }
    });

    // Menampilkan Form Simpan Transaksi
    $('#ModalTambahPeserta').on('show.bs.modal', function (e) {
        var id_event = $(e.relatedTarget).data('id1');
        var id_member_login = $(e.relatedTarget).data('id2');

        //Kosongkan Notifikasi
        $('#NotifikasiSimpanTransaksi').html("");

        $.ajax({
            type: 'POST',
            url: '_Page/Event/FormTambahPeserta.php',
            data: { id_event: id_event, id_member_login: id_member_login },
            success: function (data) {
                $('#FormTambahPeserta').html(data);
            }
        });
    });

    //Proses Tambah Peserta
    $('#ProsesTambahPeserta').on('submit', function (e) {
        e.preventDefault();
        var formData = new FormData(this);
        $('#NotifikasiTambahPeserta').html('Loading...');
        $.ajax({
            url             : '_Page/Event/ProsesTambahPeserta.php',
            type            : 'POST',
            data            : formData,
            contentType     : false,
            processData     : false,
            success: function (response) {
                $('#NotifikasiTambahPeserta').html(response);
                var NotifikasiTambahPesertaBerhasil=$('#NotifikasiTambahPesertaBerhasil').html();
                if(NotifikasiTambahPesertaBerhasil=="Success"){
                    $('#ModalTambahPeserta').modal('hide');
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Peserta Berhasil Ditambahkan',
                        icon: 'success',
                        confirmButtonText: 'OK',
                        allowOutsideClick: true,   // biar bisa ditutup dengan klik di luar
                        allowEscapeKey: true       // biar bisa ditutup dengan tombol ESC
                    }).then((result) => {
                        if (result.isConfirmed || result.isDismissed) {
                            // Reload halaman setelah swal ditutup
                            location.reload();
                        }
                    });
                }
            }
        });
    });

    $('#ModalHapusPeserta').on('show.bs.modal', function (e) {
        var id_event_peserta = $(e.relatedTarget).data('id1');
        var id_member_login = $(e.relatedTarget).data('id2');

        //Kosongkan Notifikasi
        $('#NotifikasiHapusPeserta').html("");

        $.ajax({
            type: 'POST',
            url: '_Page/Event/FormHapusPeserta.php',
            data: { 
                id_event_peserta: id_event_peserta, 
                id_member_login: id_member_login 
            },
            success: function (data) {
                $('#FormHapusPeserta').html(data);
            }
        });
    });

    //Proses Tambah Peserta
    $('#ProsesHapusPeserta').on('submit', function (e) {
        e.preventDefault();
        var formData = new FormData(this);
        $('#NotifikasiHapusPeserta').html('Loading...');
        $.ajax({
            url             : '_Page/Event/ProsesHapusPeserta.php',
            type            : 'POST',
            data            : formData,
            contentType     : false,
            processData     : false,
            success: function (response) {
                $('#NotifikasiHapusPeserta').html(response);
                var NotifikasiHapusPesertaBerhasil=$('#NotifikasiHapusPesertaBerhasil').html();
                if(NotifikasiHapusPesertaBerhasil=="Success"){
                    $('#ModalHapusPeserta').modal('hide');
                    Swal.fire({
                        title: 'Berhasil!',
                        text: 'Peserta Berhasil Dihapus',
                        icon: 'success',
                        confirmButtonText: 'OK',
                        allowOutsideClick: true,   // biar bisa ditutup dengan klik di luar
                        allowEscapeKey: true       // biar bisa ditutup dengan tombol ESC
                    }).then((result) => {
                        if (result.isConfirmed || result.isDismissed) {
                            // Reload halaman setelah swal ditutup
                            location.reload();
                        }
                    });
                }
            }
        });
    });


});
