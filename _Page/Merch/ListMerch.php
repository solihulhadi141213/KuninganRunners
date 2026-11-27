<?php
    session_start();
    include "../../_Config/Connection.php";
    include "../../_Config/GlobalFunction.php";
    //Menangkan xtoken dari session
    if(empty($_SESSION['xtoken'])){
        echo '<div class="row mb-4">';
        echo '  <div class="col-md-12">';
        echo '      <div class="card mb-3">';
        echo '          <div class="card-body text-center text-danger">';
        echo '              <small>Tidak Ada Sesi Token</small>';
        echo '          </div>';
        echo '      </div>';
        echo '  </div>';
        echo '</div>';
    }else{
        $xtoken=$_SESSION['xtoken'];
        //Buka Fungsi List Barang
        // Empat kolom dikali tiga baris menghasilkan dua belas produk per halaman.
        $limit=12;
        $page=isset($_POST['page']) ? max(1, (int) $_POST['page']) : 1;
        $OrderBy="id_barang";
        $ShortBy="DESC";
        // Ambil metadata halaman pertama untuk mengetahui batas asli yang diterapkan API.
        $WebDataBarang=WebListBarang($url_server,$xtoken,$limit,1,$OrderBy,$ShortBy);
        $WebDataBarang=json_decode($WebDataBarang, true);
        if(!isset($WebDataBarang['response']['code']) || (int) $WebDataBarang['response']['code']!==200){
            echo '<div class="row mb-4">';
            echo '  <div class="col-md-12">';
            echo '      <div class="card mb-3">';
            echo '          <div class="card-body text-center text-danger">';
            echo '              <small>'.htmlspecialchars((string) ($WebDataBarang['response']['message'] ?? 'Gagal memuat merchandise.'), ENT_QUOTES, 'UTF-8').'</small>';
            echo '          </div>';
            echo '      </div>';
            echo '  </div>';
            echo '</div>';
        }else{
            $metadata=is_array($WebDataBarang['metadata'] ?? null) ? $WebDataBarang['metadata'] : array();
            $list_barang=is_array($metadata['list_barang'] ?? null) ? $metadata['list_barang'] : array();
            $total_data=(int) ($metadata['jumlah_data'] ?? count($list_barang));
            $source_limit=(int) ($metadata['limit'] ?? 0);
            if(count($list_barang) > 0){
                $source_limit=$source_limit > 0 ? min($source_limit, count($list_barang)) : count($list_barang);
            }elseif($source_limit < 1){
                $source_limit=$limit;
            }
            $jumlah_halaman=max(1, (int) ceil($total_data / $limit));
            $page_sekarang=min($page, $jumlah_halaman);
            $source_page_count=max(1, (int) ceil($total_data / $source_limit));
            $source_offset=($page_sekarang - 1) * $limit;
            $source_page=(int) floor($source_offset / $source_limit) + 1;
            $offset_in_source=$source_offset % $source_limit;

            if($source_page > 1){
                $sourceResponse=json_decode(WebListBarang($url_server,$xtoken,$limit,$source_page,$OrderBy,$ShortBy), true);
                $sourceMetadata=is_array($sourceResponse['metadata'] ?? null) ? $sourceResponse['metadata'] : array();
                $list_barang=is_array($sourceMetadata['list_barang'] ?? null) ? $sourceMetadata['list_barang'] : array();
            }
            $list_barang=array_slice($list_barang, $offset_in_source);
            while(count($list_barang) < $limit && $source_page < $source_page_count){
                $source_page++;
                $sourceResponse=json_decode(WebListBarang($url_server,$xtoken,$limit,$source_page,$OrderBy,$ShortBy), true);
                if(!isset($sourceResponse['response']['code']) || (int) $sourceResponse['response']['code']!==200){
                    break;
                }
                $sourceMetadata=is_array($sourceResponse['metadata'] ?? null) ? $sourceResponse['metadata'] : array();
                $nextList=is_array($sourceMetadata['list_barang'] ?? null) ? $sourceMetadata['list_barang'] : array();
                $list_barang=array_merge($list_barang, $nextList);
            }
            $list_barang=array_slice($list_barang, 0, $limit);
            if(empty($list_barang)){
                echo '<div class="row mb-4">';
                echo '  <div class="col-md-12">';
                echo '      <div class="card mb-3">';
                echo '          <div class="card-body text-center text-danger">';
                echo '              <small>Belum Ada Data Yang Ditampilkan</small>';
                echo '          </div>';
                echo '      </div>';
                echo '  </div>';
                echo '</div>';
            }else{
                echo '<div class="merch-product-grid">';
                foreach($list_barang as $list_barang_arry){
                    $id_barang=$list_barang_arry['id_barang'];
                    $nama_barang=htmlspecialchars((string) $list_barang_arry['nama_barang'], ENT_QUOTES, 'UTF-8');
                    $kategori=$list_barang_arry['kategori'];
                    $satuan=$list_barang_arry['satuan'];
                    $harga=$list_barang_arry['harga'];
                    $stok=$list_barang_arry['stok'];
                    $image=$list_barang_arry['image'];
                    //Mengubah Gambar
                    $new_width=500;
                    $new_height=500;
                    $ImageBase64=resizeImage($image, $new_width, $new_height);
                    //Format Rupiah
                    $harga_format='Rp ' . number_format((float) $harga, 0, ',', '.');
                    $id_barang_url=rawurlencode((string) $id_barang);
?>
                <div class="merch-product-grid-item">
                    <a href="index.php?Page=DetailMerch&amp;id=<?php echo $id_barang_url; ?>" class="home-content-card home-product-card merch-product-card">
                        <div class="home-product-image">
                            <img src="data:image/jpeg;base64,<?php echo htmlspecialchars((string) $ImageBase64, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo $nama_barang; ?>" loading="lazy">
                        </div>
                        <div class="home-product-details">
                            <div><strong><?php echo $harga_format; ?></strong><span><?php echo $nama_barang; ?></span></div>
                            <span class="home-product-action">Lihat</span>
                        </div>
                    </a>
                </div>
<?php
                }
                echo '</div>';
                echo '<div class="row mb-4 mt-4">';
                echo '  <section id="blog-pagination" class="blog-pagination section">';
                echo '      <div class="container">';
                echo '          <div class="d-flex justify-content-center">';
                echo '              <ul>';
                if($jumlah_halaman>1){
                    for ($i=1; $i <=$jumlah_halaman; $i++) { 
                        if($i==$page_sekarang){
                            echo '<li><a href="javascript:void(0);" class="page active">'.$i.'</a></li>';
                        }else{
                            echo '<li><a href="javascript:void(0);" class="page">'.$i.'</a></li>';
                        }
                    }
                }
                echo '              </ul>';
                echo '          </div>';
                echo '      </div>';
                echo '  </section>';
                echo '</div>';
            }
        }
    }
?>
<script>
    $(document).on('click', '.page', function () {
        // Ambil nilai teks dari elemen yang diklik
        let pageValue = $(this).text();
        $('#put_page').val(pageValue);
        ShowMerchandiseList();
    });
</script>
