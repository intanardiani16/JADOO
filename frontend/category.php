<?php
if (!defined('aktif')) {
    die('Anda tidak bisa akses langsung ke file ini');
} else {
  include("../backend\includes\config.php");

    // Ambil kategori secara acak
    $kategori_query = mysqli_query($conn, "SELECT * FROM kategori ORDER BY RAND() LIMIT 1");
    $kategori = mysqli_fetch_assoc($kategori_query);

    // Jika ada kategori, ambil destinasi berdasarkan kategori terpilih
    if ($kategori) {
        $kategori_id = $kategori['kategori_ID'];
        $berita_query = mysqli_query($conn, "
            SELECT * FROM berita
            WHERE berita.kategori_ID = '$kategori_id'");
    }
?>
<section class="pt-5 pt-md-9" id="service">
    <div class="container">
        <div class="position-absolute z-index--1 end-0 d-none d-lg-block">
            <img src="assets/img/category/shape.svg" style="max-width: 200px" alt="service" />
        </div>
        <div class="mb-7 text-center">
            <h5 class="text-secondary">CATEGORY</h5>
            <h3 class="fs-xl-10 fs-lg-8 fs-7 fw-bold font-cursive text-capitalize">
                <?php echo htmlspecialchars($kategori['kategori_NAMA']); ?>
            </h3>
        </div>
        <div class="row">
            <?php if (mysqli_num_rows($berita_query) > 0) { ?>
                <?php while ($row = mysqli_fetch_assoc($berita_query)) { ?>
                    <div class="col-lg-3 col-sm-6 mb-6">
                        <div class="card service-card shadow-hover rounded-3 text-center align-items-center">
                            <div class="card-body p-xxl-5 p-4">
                                <img src="../backend/images/<?php echo htmlspecialchars($row['berita_FOTO']); ?>" 
                                     width="250" height="150" alt="Tidak Ada Foto" /> <br><br>
                                <h4 class="mb-3"><?php echo htmlspecialchars($row['berita_JUDUL']); ?></h4>
                                <p class="mb-0 fw-medium"><?php echo htmlspecialchars($row['berita_ISI']); ?></p>
                                <p class="text-muted mb-0"><?php echo htmlspecialchars($row['berita_SUMBER']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <p class="text-center">Tidak ada destinasi untuk kategori ini.</p>
            <?php } ?>
        </div>
    </div><!-- end of .container-->
</section>
<?php } ?>
