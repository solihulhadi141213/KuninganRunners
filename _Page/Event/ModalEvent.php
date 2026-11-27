<div class="modal fade" id="ModalTambahPeserta" tabindex="-1">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <form action="javascript:void(0);" id="ProsesTambahPeserta">
                <div class="modal-header border-0">
                    <h5 class="modal-title text-dark">
                        <i class="bi bi-plus"></i> Tambah Peserta
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-12 mb-3" id="FormTambahPeserta">
                            <!-- Notifikasi Pembatalan Transaksi -->
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12 mb-3" id="NotifikasiTambahPeserta">
                            <!-- Notifikasi Pembatalan Transaksi -->
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12 mb-3 text-center">
                            <button type="submit" class="button_pendaftaran">
                                <i class="bi bi-save"></i> Simpan
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="ModalHapusPeserta" tabindex="-1">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <form action="javascript:void(0);" id="ProsesHapusPeserta">
                <div class="modal-header border-0">
                    <h5 class="modal-title text-dark">
                        <i class="bi bi-trash"></i> Hapus Peserta
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-12 mb-3" id="FormHapusPeserta">
                            <!-- Form Hapus Peserta -->
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12 mb-3" id="NotifikasiHapusPeserta">
                            <!-- Notifikasi Hapus Peserta -->
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12 mb-3 text-center">
                            <button type="submit" class="button_batal">
                                <i class="bi bi-check"></i> Hapus Peserta
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="modal fade" id="ModalBayarEvent" tabindex="-1">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title text-dark">
                    <i class="bi bi-coin"></i> Form Pembayaran
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-12" id="FormBayarEvent">
                        <!-- Form Pembayaran Akan Muncul Disini -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="ModalSimpanTransaksi" tabindex="-1">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <form action="javascript:void(0);" id="ProsesSimpanTransaksi">
                <input type="hidden" name="id_event" id="put_id_event2" value="">
                <input type="hidden" name="id_member_login" id="put_id_member_login2" value="">
                <div class="modal-header border-0">
                    <h5 class="modal-title text-dark">
                        <i class="bi bi-save"></i> Simpan Transaksi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-12 text-center">
                           <img src="assets/img/2768911.png" width="70%">
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12 text-center">
                            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                <small>Apakah anda yakin akan mempersiapkan pembayaran untuk transaksi ini?</small>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12 mb-3" id="NotifikasiSimpanTransaksi">
                            <!-- Notifikasi Pembatalan Transaksi -->
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12 mb-3 text-center">
                            <button type="submit" class="button_more">
                                <i class="bi bi-check-circle"></i> Ya, Lanjutkan
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="ModalPembatalanTransaks" tabindex="-1">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <form action="javascript:void(0);" id="ProsesPembatalanTransaksi">
                <input type="hidden" name="kode_transaksi" id="put_kode_transaksi" value="<?php echo $kode_transaksi; ?>">
                <input type="hidden" name="id_member_login" id="put_id_member_login" value="<?php echo $id_member_login; ?>">
                <div class="modal-header border-0">
                    <h5 class="modal-title text-dark">
                        <i class="bi bi-trash"></i> Batalkan Transaksi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                           <img src="assets/img/batalkan_transaksi.png" width="100%">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 text-center">
                            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                <small>Apakah anda yakin akan membatalkan transaksi ini?</small>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12 mb-3" id="NotifikasiPembatalanTransaksi">
                            <!-- Notifikasi Pembatalan Transaksi -->
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-12 mb-3 text-center">
                            <button type="submit" class="button_more" id="ButtonPembatalanEvent">
                                <i class="bi bi-check-circle"></i> Ya, Batalkan
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>