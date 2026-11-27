<section class="login-page section" aria-labelledby="login-title">
    <div class="container">
        <header class="login-heading">
            <p class="home-welcome">Wilujeng Sumping</p>
            <h1 id="login-title">Masuk ke Kuningan Runner&rsquo;s</h1>
            <p>Masuk untuk melanjutkan aktivitas komunitas Anda.</p>
        </header>

        <form action="javascript:void(0);" id="ProsesLogin" class="login-form">
            <div class="login-card">
                <div class="login-card-heading">
                    <span class="login-icon" aria-hidden="true"><i class="bi bi-person-lock"></i></span>
                    <h2>Form Login</h2>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Alamat Email</label>
                    <input type="email" class="form-control" name="email" id="email" autocomplete="email">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" id="password" autocomplete="current-password">
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" id="tampilkan_password">
                    <label class="form-check-label" for="tampilkan_password">Tampilkan Password</label>
                </div>

                <div class="login-notification" id="NotifikasiLogin" aria-live="polite">
                    <!-- Notifikasi Login Akan Muncul Disini -->
                </div>

                <button type="submit" class="login-submit" id="ButtonLogin">
                    <i class="bi bi-key" aria-hidden="true"></i> Login
                </button>

                <div class="login-links">
                    <a href="index.php?Page=Pendaftaran" class="login-register-link">
                        <i class="bi bi-pencil" aria-hidden="true"></i> Daftar Baru
                    </a>
                    <p>Sudah mempunyai akun tetapi lupa password? Kami akan mengirimkan tautan reset ke email Anda.</p>
                    <a href="index.php?Page=ResetPassword" class="login-reset-link">
                        <i class="bi bi-arrow-clockwise" aria-hidden="true"></i> Reset Password
                    </a>
                </div>
            </div>
        </form>
    </div>
</section>
