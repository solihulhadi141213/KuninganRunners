<?php
    $currentPage = isset($_GET['Page']) ? (string) $_GET['Page'] : '';
    $homePrefix = $currentPage === '' ? '' : 'index.php';
    $eventPages = array('RiwayatEvent', 'DetailEvent', 'DetailPendaftaranEvent');
    $merchPages = array('Merch', 'DetailMerch', 'Keranjang', 'RiwayatTransaksi', 'DetailTransaksi');
    $isLoggedIn = !empty($_SESSION['id_member_login']);
?>
<header id="header" class="header home-header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">
        <a href="index.php" class="logo d-flex align-items-center" aria-label="Kuningan Runners - Beranda">
            <img src="assets/img/logo_head.png" alt="Kuningan Runners" class="home-brand-logo">
        </a>
        <nav id="navmenu" class="navmenu" aria-label="Navigasi utama">
            <ul>
                <li><a href="<?php echo $homePrefix; ?>#hero"<?php echo $currentPage === '' ? ' class="active" aria-current="page"' : ''; ?>>Home</a></li>
                <li><a href="<?php echo $homePrefix; ?>#event"<?php echo in_array($currentPage, $eventPages, true) ? ' class="active" aria-current="page"' : ''; ?>>Event</a></li>
                <li><a href="<?php echo $homePrefix; ?>#product"<?php echo in_array($currentPage, $merchPages, true) ? ' class="active" aria-current="page"' : ''; ?>>Merch</a></li>
                <li><a href="<?php echo $homePrefix; ?>#about">About</a></li>
                <li><a href="<?php echo $homePrefix; ?>#blog-posts"<?php echo $currentPage === 'Galeri' ? ' class="active" aria-current="page"' : ''; ?>>Album</a></li>
                <li><a href="<?php echo $homePrefix; ?>#testimonials"<?php echo $currentPage === 'Testimoni' ? ' class="active" aria-current="page"' : ''; ?>>Testimoni</a></li>
                <?php if ($isLoggedIn) { ?>
                    <li><a href="index.php?Page=Profil"<?php echo $currentPage === 'Profil' ? ' class="active" aria-current="page"' : ''; ?>>Profil</a></li>
                <?php } else { ?>
                    <li><a href="index.php?Page=Login"<?php echo in_array($currentPage, array('Login', 'Pendaftaran'), true) ? ' class="active" aria-current="page"' : ''; ?>>Login/Daftar</a></li>
                <?php } ?>
            </ul>
            <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>
    </div>
</header>
