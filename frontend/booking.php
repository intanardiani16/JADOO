<?php
if (!defined('aktif')) {
    die('anda tidak bisa akses langsung ke file ini');
} else {
  // Koneksi ke database
  include "../backend/includes/config.php";

  // Query untuk mengambil data travel
  $query = mysqli_query($conn, "SELECT * FROM booking")
  
    ?>
<section id="booking">

        <div class="container">
          <div class="row align-items-center">
          <?php if(mysqli_num_rows($query)>0) {?>
            <?php while($row=mysqli_fetch_array($query)) {?>
            <div class="col-lg-6">
              <div class="mb-4 text-start">
                <h5 class="text-secondary"><?php echo $row['subjudul']; ?> </h5>
                <h3 class="fs-xl-10 fs-lg-8 fs-7 fw-bold font-cursive text-capitalize"><?php echo $row['judul']; ?></h3>
              </div>
              <div class="d-flex align-items-start mb-5">
                <div class="bg-primary me-sm-4 me-3 p-3" style="border-radius: 13px"> <img src="../frontend/images/lokasii.png" width="22" height="20" alt="steps" /></div>
                <div class="flex-1">
                  <h5 class="text-secondary fw-bold fs-0"><?php echo $row['juduldestinasi']; ?></h5>
                  <p><?php echo $row['isidestinasi']; ?> <br class="d-none d-sm-block"></p>
                </div>
              </div>
              <div class="d-flex align-items-start mb-5">
                <div class="bg-danger me-sm-4 me-3 p-3" style="border-radius: 13px"> <img src="../frontend/images/harga.png" width="22" alt="steps" /></div>
                <div class="flex-1">
                  <h5 class="text-secondary fw-bold fs-0"><?php echo $row['judulharga']; ?> </h5>
                  <p><?php echo $row['isiharga']; ?> <br class="d-none d-sm-block"></p>
                </div>
              </div>
              <div class="d-flex align-items-start mb-5">
                <div class="bg-info me-sm-4 me-3 p-3" style="border-radius: 13px"> <img src="../frontend/images/trans.png" width="22" alt="steps" /></div>
                <div class="flex-1">
                <h5 class="text-secondary fw-bold fs-0"><?php echo $row['judultransportasi']; ?> </h5>
                <p><?php echo $row['isitransportasi']; ?> <br class="d-none d-sm-block"></p>
                </div>
              </div>
            </div>
            <div class="col-lg-6 d-flex justify-content-center align-items-start">
              <div class="card position-relative shadow" style="max-width: 370px;">
                <div class="position-absolute z-index--1 me-10 me-xxl-0" style="right:-160px;top:-210px;"> <img src="assets/img/steps/bg.png" style="max-width:550px;" alt="shape" /></div>
                <div class="card-body p-3"> <img class="mb-4 mt-2 rounded-2 w-100" src="../frontend/images/yogya.jpg" alt="booking" />
                  <div>
                    <h5 class="fw-medium"><?php echo $row['lokasi']; ?></h5>
                    <p class="fs--1 mb-3 fw-medium"><?php echo $row['tanggal']; ?></p>
                    <div class="icon-group mb-4"> <span class="btn icon-item"> <img src="assets/img/steps/leaf.svg" alt=""/></span><span class="btn icon-item"> <img src="assets/img/steps/map.svg" alt=""/></span><span class="btn icon-item"> <img src="assets/img/steps/send.svg" alt=""/></span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                      <div class="d-flex align-items-center mt-n1"><img class="me-3" src="assets/img/steps/building.svg" width="18" alt="building" /><span class="fs--1 fw-medium"><?php echo $row['people']; ?></span></div>
                      <div class="show-onhover position-relative">
                        <div class="card hideEl shadow position-absolute end-0 start-xl-50 bottom-100 translate-xl-middle-x ms-3" style="width: 260px;border-radius:18px;">
                          <div class="card-body py-3">
                            <div class="d-flex">
                              <div style="margin-right: 10px"> <img class="rounded-circle" src="../frontend/images/bali.jpeg" width="50" alt="favorite" /></div>
                              <div>
                                <p class="fs--1 mb-1 fw-medium"><?php echo $row['aktivitas']; ?> </p>
                                <h5 class="fw-medium mb-3"><?php echo $row['nextaktivitas']; ?></h5>
                                <h6 class="fs--1 fw-medium mb-2"><span><?php echo $row['persen']; ?></span><?php echo $row['teks'];?></h6>
                                <div class="progress" style="height: 6px;">
                                  <div class="progress-bar" role="progressbar" style="width: 40%;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <button class="btn"> <img src="assets/img/steps/heart.svg" width="20" alt="step" /></button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <?php }}?>
          </div>
        </div><!-- end of .container-->

      </section>
      <?php } ?>
