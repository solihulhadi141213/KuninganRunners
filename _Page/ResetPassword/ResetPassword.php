<section class="login-page section" aria-labelledby="reset-password-title">
    <div class="container">
        <header class="login-heading">
            <h1 id="reset-password-title">Reset Password</h1>
            <p>Kami akan mengirimkan tautan untuk mengubah password ke email Anda.</p>
        </header>

        <form action="javascript:void(0);" id="ProsesResetPassword" class="login-form">
            <div class="login-card">
                <div class="login-card-heading">
                    <span class="login-icon" aria-hidden="true"><i class="bi bi-key"></i></span>
                    <h2>Permintaan Reset</h2>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Alamat Email</label>
                    <input type="email" class="form-control" name="email" id="email" autocomplete="email" required>
                </div>

                <div class="mb-3">
                    <label for="captcha" class="form-label">Kode Captcha</label>
                    <div class="d-flex flex-column align-items-start gap-2 mb-2">
                        <img src="_Page/Pendaftaran/Captcha.php" alt="Gambar captcha" width="100%" class="border rounded-2">
                        <button type="button" class="btn btn-link p-0 text-decoration-none" id="ReloadCaptcha">
                            <i class="bi bi-arrow-clockwise" aria-hidden="true"></i> Muat ulang Captcha
                        </button>
                    </div>
                    <input type="text" class="form-control" name="captcha" id="captcha" autocomplete="off" required>
                </div>

                <div class="login-notification" id="NotifikasiResetPassword" aria-live="polite"></div>

                <button type="submit" class="login-submit" id="ButtonResetPassword">
                    <i class="bi bi-send" aria-hidden="true"></i> Kirim Permintaan
                </button>

                <div class="login-links">
                    <a href="index.php?Page=Login" class="login-reset-link">
                        <i class="bi bi-chevron-left" aria-hidden="true"></i> Kembali ke Halaman Login
                    </a>
                </div>
            </div>
        </form>
    </div>
</section>
