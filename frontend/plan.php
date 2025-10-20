<?php
if(!defined('aktif')) {
    die('Anda tidak bisa akses langsung ke file ini');
} else {
    // Memanggil koneksi ke MySQL
    include("..\backend\includes\config.php");

    // Perbaiki query SQL
    $query = mysqli_query($conn, "SELECT destinasiwisata.destinasi_NAMA, destinasiwisata.destinasi_FOTO, 
                                  destinasiwisata.destinasi_KET, kabupaten.kabupaten_NAMA 
                                  FROM destinasiwisata
                                  JOIN kabupaten ON kabupaten.kabupaten_ID = kabupaten.kabupaten_ID");

    if (!$query) {
        die("Query Error: " . mysqli_error($conn));
    }
?>

<section class="pt-5" id="destination">
    <div class="container">
        <div class="position-absolute start-100 bottom-0 translate-middle-x d-none d-xl-block ms-xl-n4">
            <img src="assets/img/dest/shape.svg" alt="destination" />
        </div>
        <div class="mb-7 text-center">
            <h3 class="fs-xl-10 fs-lg-8 fs-7 fw-bold font-cursive text-capitalize">PLAN YOUR TRIP NOW</h3>
        </div>
        <div class="row">
            <?php if (mysqli_num_rows($query) > 0) { ?>
                <?php while($row = mysqli_fetch_array($query)) { ?>
                    <div class="col-md-4 mb-4">
                        <div class="card overflow-hidden">
                            <img src="..\backend\images\<?php echo $row['destinasi_FOTO']; ?>" alt="Tidak ada foto" style="height: 250px; width: 420px" />
                            <div class="card-body py-4 px-3">
                                <p class="fs-1 fw-medium text-center"><?php echo $row['kabupaten_NAMA']; ?></p>
                                <h4 class="fw-bold text-center mt-2 mb-4">
                                    <a class="link-900 text-decoration-none stretched-link" href="#!"><?php echo $row['destinasi_NAMA']; ?></a>
                                </h4>
                                <p class="text-secondary">Intan</p>
                                <div class="d-flex align-items-center">
                                    <span class="fs-0 fw-medium text-center text-secondary"><?php echo $row['destinasi_KET']; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            <?php } ?>
        </div>
    </div>
</section>
<?php } ?>
