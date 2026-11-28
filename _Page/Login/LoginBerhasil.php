<?php
    $urlBack = isset($_SESSION['url_back']) ? (string) $_SESSION['url_back'] : '';
    unset($_SESSION['url_back']);
?>
<section class="home-section section login-success-section" aria-labelledby="login-success-title">
    <div class="container">
        <div class="home-section-heading">
            <p class="home-welcome">Wilujeng Sumping</p>
            <h2 id="login-success-title">Login Berhasil</h2>
        </div>
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <article class="home-about-card text-center">
                    <img src="assets/img/pendaftaran-selesai.png" alt="Login berhasil" class="img-fluid mb-4">
                    <p class="home-about-copy">Anda berhasil masuk ke akun Kuningan Runner&rsquo;s.</p>
                    <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                        <?php if ($urlBack !== '') { ?>
                            <a href="<?php echo htmlspecialchars($urlBack, ENT_QUOTES, 'UTF-8'); ?>" class="home-more-link">
                                <i class="bi bi-chevron-left" aria-hidden="true"></i> Kembali ke Sebelumnya
                            </a>
                        <?php } ?>
                        <a href="index.php?Page=Profil" class="home-more-link">
                            <i class="bi bi-person-circle" aria-hidden="true"></i> Halaman Profil Anda
                        </a>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>
