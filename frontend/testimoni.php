<DOCTYPE html>
<html>

<?php
    include("../backend\includes\config.php");
    $query = mysqli_query($conn, "SELECT * FROM testimoni");
    ?>
<section id="testimonial">
    <div class="container">
        <div class="row">
            <?php if (mysqli_num_rows($query) > 0) { ?>
                <div class="col-lg-5">
                    <div class="mb-8 text-start">
                        <h5 class="text-secondary">Testimonials</h5>
                        <h3 class="fs-xl-10 fs-lg-8 fs-7 fw-bold font-cursive text-capitalize">
                            What people say about Us.
                        </h3>
                    </div>
                </div>
                <div class="col-lg-1"></div>
                <div class="col-lg-6">
                    <div class="pe-7 ps-5 ps-lg-0">
                        <div class="carousel slide carousel-fade position-static" id="testimonialIndicator" data-bs-ride="carousel">
                            <div class="carousel-indicators">
                                <?php
                                // Loop untuk membuat tombol indikator carousel
                                $index = 0;
                                mysqli_data_seek($query, 0); // Kembalikan pointer ke awal
                                while ($index < mysqli_num_rows($query)) {
                                    $activeClass = $index === 0 ? 'active' : '';
                                    echo "<button class='$activeClass' type='button' data-bs-target='#testimonialIndicator' data-bs-slide-to='$index' aria-current='true' aria-label='Testimonial $index'></button>";
                                    $index++;
                                }
                                ?>
                            </div>
                            <div class="carousel-inner">
                                <?php
                                // Reset hasil query untuk menampilkan data
                                mysqli_data_seek($query, 0);
                                $first = true;
                                while ($row = mysqli_fetch_array($query)) {
                                    $activeClass = $first ? 'active' : '';
                                    $first = false;
                                    ?>
                                    <div class="carousel-item position-relative <?php echo $activeClass; ?>">
                                        <div class="card shadow" style="border-radius:10px;">
                                            <div class="position-absolute start-0 top-0 translate-middle">
                                                <img class="rounded-circle fit-cover" src="images/<?php echo $row['testimoni_FOTO'] ?>" height="65" width="65" alt="" />
                                            </div>
                                            <div class="card-body p-4">
                                                <h2 class="text-secondary"><?php echo $row['testimoni_JUDUL']; ?></h2>
                                                <p class="fw-medium mb-4"><?php echo $row['testimoni_ISI']; ?></p>
                                                <h5 class="text-secondary"><?php echo $row['testimoni_NAMA']; ?></h5>
                                                <p class="fw-medium fs--1 mb-0"><?php echo $row['testimoni_KOTANEGARA']; ?></p>
                                            </div>
                                        </div>
                                        <div class="card shadow-sm position-absolute top-0 z-index--1 mb-3 w-100 h-100" style="border-radius:10px;transform:translate(25px, 25px)"> </div>
                                    </div>
                                <?php } ?>
                            </div>
                            <div class="carousel-navigation d-flex flex-column flex-between-center position-absolute end-0 top-lg-50 bottom-0 translate-middle-y z-index-1 me-3 me-lg-0" style="height:60px;width:20px;">
                                <button class="carousel-control-prev position-static" type="button" data-bs-target="#testimonialIndicator" data-bs-slide="prev">
                                    <img src="assets/img/icons/up.svg" width="16" alt="icon" />
                                </button>
                                <button class="carousel-control-next position-static" type="button" data-bs-target="#testimonialIndicator" data-bs-slide="next">
                                    <img src="assets/img/icons/down.svg" width="16" alt="icon" />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>
<?php  ?>
</html>
