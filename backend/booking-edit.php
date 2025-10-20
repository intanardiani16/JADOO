<!DOCTYPE html>
<html>

    <body class="sb-nav-fixed">
        <?php include "include/head.php"; ?>
        <?php include "include/menunav.php"; ?>

        <div id="layoutSidenav">
            <?php include "include/menu.php"; ?>

            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Wisata Yogyakarta</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">Booking Wisata yang ada di Daerah Yogyakarta</li>
                        </ol>

<?php
include("includes/config.php");

if (isset($_GET['ubahbooking'])) {
    $booking_ID = $_GET['ubahbooking'];

    // Mendapatkan data booking berdasarkan booking_ID
    $query = mysqli_query($conn, "SELECT * FROM booking WHERE booking_ID = '$booking_ID'");
    $data = mysqli_fetch_assoc($query);

    if (isset($_POST['Update'])) {
        // Ambil data dari form
        $subjudul = mysqli_real_escape_string($conn, $_POST['subjudul']);
        $judul = mysqli_real_escape_string($conn, $_POST['judul']);
        $isidestinasi = mysqli_real_escape_string($conn, $_POST['isidestinasi']);
        $isiharga = mysqli_real_escape_string($conn, $_POST['isiharga']);
        $isitransportasi = mysqli_real_escape_string($conn, $_POST['isitransportasi']);
        $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
        $rating = mysqli_real_escape_string($conn, $_POST['rating']);
        $people = mysqli_real_escape_string($conn, $_POST['people']);
        $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
        $juduldestinasi = mysqli_real_escape_string($conn, $_POST['juduldestinasi']);
        $judulharga = mysqli_real_escape_string($conn, $_POST['judulharga']);
        $judultransportasi = mysqli_real_escape_string($conn, $_POST['judultransportasi']);
        $aktivitas = mysqli_real_escape_string($conn, $_POST['aktivitas']);
        $nextaktivitas = mysqli_real_escape_string($conn, $_POST['nextaktivitas']);
        $persen = mysqli_real_escape_string($conn, $_POST['persen']);
        $teks = mysqli_real_escape_string($conn, $_POST['teks']);
  // Folder penyimpanan gambar
  $targetDir = "images/";

  // Proses unggah gambarharga
  if (isset($_FILES['gambarharga']) && $_FILES['gambarharga']['error'] == 0) {
      $gambarHargaName = basename($_FILES['gambarharga']['name']);
      $targetFilePath = $targetDir . $gambarHargaName;

      if (move_uploaded_file($_FILES['gambarharga']['tmp_name'], $targetFilePath)) {
          $query = "UPDATE booking SET gambarharga = '$gambarHargaName' WHERE booking_ID = '$booking_ID'";
          mysqli_query($conn, $query);
      }
  }

  // Proses unggah foto
  if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
      $fotoName = basename($_FILES['foto']['name']);
      $targetFilePath = $targetDir . $fotoName;

      if (move_uploaded_file($_FILES['foto']['tmp_name'], $targetFilePath)) {
          $query = "UPDATE booking SET foto = '$fotoName' WHERE booking_ID = '$booking_ID'";
          mysqli_query($conn, $query);
      }
  }

  // Proses unggah gambardestinasi
  if (isset($_FILES['gambardestinasi']) && $_FILES['gambardestinasi']['error'] == 0) {
      $gambarDestinasiName = basename($_FILES['gambardestinasi']['name']);
      $targetFilePath = $targetDir . $gambarDestinasiName;

      if (move_uploaded_file($_FILES['gambardestinasi']['tmp_name'], $targetFilePath)) {
          $query = "UPDATE booking SET gambardestinasi = '$gambarDestinasiName' WHERE booking_ID = '$booking_ID'";
          mysqli_query($conn, $query);
      }
  }

  // Proses unggah gambartransportasi
  if (isset($_FILES['gambartransportasi']) && $_FILES['gambartransportasi']['error'] == 0) {
      $gambarTransportasiName = basename($_FILES['gambartransportasi']['name']);
      $targetFilePath = $targetDir . $gambarTransportasiName;

      if (move_uploaded_file($_FILES['gambartransportasi']['tmp_name'], $targetFilePath)) {
          $query = "UPDATE booking SET gambartransportasi = '$gambarTransportasiName' WHERE booking_ID = '$booking_ID'";
          mysqli_query($conn, $query);
      }
  }
        // Update data
        $query = "UPDATE booking SET 
                    subjudul = '$subjudul',
                    judul = '$judul',
                    isidestinasi = '$isidestinasi',
                    isiharga = '$isiharga',
                    isitransportasi = '$isitransportasi',
                    lokasi = '$lokasi',
                    rating = '$rating',
                    people = '$people',
                    tanggal = '$tanggal',
                    juduldestinasi = '$juduldestinasi',
                    judulharga = '$judulharga',
                    judultransportasi = '$judultransportasi',
                    aktivitas = '$aktivitas',
                    nextaktivitas = '$nextaktivitas',
                    persen = '$persen',
                    teks = '$teks'
                  WHERE booking_ID = '$booking_ID'";

        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Data berhasil diperbarui'); window.location='booking.php';</script>";
        } else {
            echo "<script>alert('Gagal memperbarui data');</script>";
        }
    }
} else {
    echo "<script>alert('ID booking tidak ditemukan'); window.location='booking.php';</script>";
}
?>

<head>
    <title>Edit Booking</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <h1>Edit Booking</h1>
    <form method="POST">
        <div class="mb-3">
            <label for="subjudul" class="form-label">Subjudul</label>
            <input type="text" class="form-control" id="subjudul" name="subjudul" value="<?php echo $data['subjudul']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="judul" class="form-label">Judul</label>
            <input type="text" class="form-control" id="judul" name="judul" value="<?php echo $data['judul']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="isidestinasi" class="form-label">Isi Destinasi</label>
            <textarea class="form-control" id="isidestinasi" name="isidestinasi" required><?php echo $data['isidestinasi']; ?></textarea>
        </div>
        <div class="mb-3">
            <label for="isiharga" class="form-label">Isi Harga</label>
            <textarea class="form-control" id="isiharga" name="isiharga" required><?php echo $data['isiharga']; ?></textarea>
        </div>
        <div class="mb-3">
            <label for="isitransportasi" class="form-label">Isi Transportasi</label>
            <textarea class="form-control" id="isitransportasi" name="isitransportasi" required><?php echo $data['isitransportasi']; ?></textarea>
        </div>
        <div class="mb-3">
            <label for="lokasi" class="form-label">Lokasi</label>
            <input type="text" class="form-control" id="lokasi" name="lokasi" value="<?php echo $data['lokasi']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="rating" class="form-label">Rating</label>
            <input type="text" class="form-control" id="rating" name="rating" value="<?php echo $data['rating']; ?>" step="0.1" required>
        </div>
        <div class="mb-3">
            <label for="people" class="form-label">People</label>
            <input type="text" class="form-control" id="people" name="people" value="<?php echo $data['people']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal</label>
            <input type="text" class="form-control" id="tanggal" name="tanggal" value="<?php echo $data['tanggal']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="juduldestinasi" class="form-label">Judul Destinasi</label>
            <input type="text" class="form-control" id="juduldestinasi" name="juduldestinasi" value="<?php echo $data['juduldestinasi']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="judulharga" class="form-label">Judul Harga</label>
            <input type="text" class="form-control" id="judulharga" name="judulharga" value="<?php echo $data['judulharga']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="judultransportasi" class="form-label">Judul Transportasi</label>
            <input type="text" class="form-control" id="judultransportasi" name="judultransportasi" value="<?php echo $data['judultransportasi']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="aktivitas" class="form-label">Aktivitas</label>
            <input type="text" class="form-control" id="aktivitas" name="aktivitas" value="<?php echo $data['aktivitas']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="nextaktivitas" class="form-label">Next Aktivitas</label>
            <input type="text" class="form-control" id="nextaktivitas" name="nextaktivitas" value="<?php echo $data['nextaktivitas']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="persen" class="form-label">Persen</label>
            <input type="text" class="form-control" id="persen" name="persen" value="<?php echo $data['persen']; ?>" required>
        </div>
        <div class="mb-3">
            <label for="teks" class="form-label">Teks</label>
            <textarea class="form-control" id="teks" name="teks" required><?php echo $data['teks']; ?></textarea>
        </div>
        <div class="mb-3">
            <label for="gambarharga" class="form-label">Gambar Harga</label>
            <input type="file" class="form-control" id="gambarharga" name="gambarharga">
            <?php if (!empty($data['gambarharga'])): ?>
                <img src="images/<?php echo $data['gambarharga']; ?>" width="88" class="img-responsive mt-2" />
            <?php endif; ?>
        </div>
        <div class="mb-3">
            <label for="foto" class="form-label">Foto</label>
            <input type="file" class="form-control" id="foto" name="foto">
            <?php if (!empty($data['foto'])): ?>
                <img src="images/<?php echo $data['foto']; ?>" width="88" class="img-responsive mt-2" />
            <?php endif; ?>
        </div>
        <!-- Tambahkan input untuk gambardestinasi dan gambartransportasi -->
        <div class="mb-3">
            <label for="gambardestinasi" class="form-label">Gambar Destinasi</label>
            <input type="file" class="form-control" id="gambardestinasi" name="gambardestinasi">
            <?php if (!empty($data['gambardestinasi'])): ?>
                <img src="images/<?php echo $data['gambardestinasi']; ?>" width="88" class="img-responsive mt-2" />
            <?php endif; ?>
        </div>
        <div class="mb-3">
            <label for="gambartransportasi" class="form-label">Gambar Transportasi</label>
            <input type="file" class="form-control" id="gambartransportasi" name="gambartransportasi">
            <?php if (!empty($data['gambartransportasi'])): ?>
                <img src="images/<?php echo $data['gambartransportasi']; ?>" width="88" class="img-responsive mt-2" />
            <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary" name="Update">Update</button>
    </form>
    <table class="table table-striped table-success table-hover table-responsive mt-5">
    <thead class="table-info">
        <tr>
            <th>Booking ID</th>
            <th>Subjudul</th>
            <th>Judul</th>
            <th>Isi Destinasi</th>
            <th>Gambar Harga</th>
            <th>Isi Harga</th>
            <th>Isi Transportasi</th>
            <th>Foto</th>
            <th>Lokasi</th>
            <th>Rating</th>
            <th>People</th>
            <th>Tanggal</th>
            <th>Judul Destinasi</th>
            <th>Gambar Destinasi</th>
            <th>Judul Harga</th>
            <th>Judul Transportasi</th>
            <th>Gambar Transportasi</th>
            <th>Aktivitas</th>
            <th>Next Aktivitas</th>
            <th>Persen</th>
            <th>Teks</th>
            <th colspan="2">Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Memeriksa apakah ada data dikirim melalui form search
        if (isset($_POST["search"])) {
            $search = $_POST["search"];
            $query = mysqli_query($conn, "SELECT * FROM booking WHERE judul LIKE '%" . $search . "%'");
        } else {
            $query = mysqli_query($conn, "SELECT * FROM booking");
        }

        // Memeriksa apakah ada hasil query
        if ($query && mysqli_num_rows($query) > 0) {
            while ($row = mysqli_fetch_assoc($query)) {
                ?>
                <tr class="table-danger">
                    <td><?php echo $row['booking_ID']; ?></td>
                    <td><?php echo $row['subjudul']; ?></td>
                    <td><?php echo $row['judul']; ?></td>
                    <td><?php echo $row['isidestinasi']; ?></td>
                    <td>
                        <?php if (empty($row['gambarharga'])) { ?>
                            <img src='images/default.png' width='88' />
                        <?php } else { ?>
                            <img src="images/<?php echo $row['gambarharga']; ?>" width="88" class="img-responsive" />
                        <?php } ?>
                    </td>
                    <td><?php echo $row['isiharga']; ?></td>
                    <td><?php echo $row['isitransportasi']; ?></td>
                    <td>
                        <?php if (empty($row['foto'])) { ?>
                            <img src='images/default.png' width='88' />
                        <?php } else { ?>
                            <img src="images/<?php echo $row['foto']; ?>" width="88" class="img-responsive" />
                        <?php } ?>
                    </td>
                    <td><?php echo $row['lokasi']; ?></td>
                    <td><?php echo $row['rating']; ?></td>
                    <td><?php echo $row['people']; ?></td>
                    <td><?php echo $row['tanggal']; ?></td>
                    <td><?php echo $row['juduldestinasi']; ?></td>
                    <td>
                        <?php if (empty($row['gambardestinasi'])) { ?>
                            <img src='images/default.png' width='88' />
                        <?php } else { ?>
                            <img src="images/<?php echo $row['gambardestinasi']; ?>" width="88" class="img-responsive" />
                        <?php } ?>
                    </td>
                    <td><?php echo $row['judulharga']; ?></td>
                    <td><?php echo $row['judultransportasi']; ?></td>
                    <td>
                        <?php if (empty($row['gambartransportasi'])) { ?>
                            <img src='images/default.png' width='88' />
                        <?php } else { ?>
                            <img src="images/<?php echo $row['gambartransportasi']; ?>" width="88" class="img-responsive" />
                        <?php } ?>
                    </td>
                    <td><?php echo $row['aktivitas']; ?></td>
                    <td><?php echo $row['nextaktivitas']; ?></td>
                    <td><?php echo $row['persen']; ?></td>
                    <td><?php echo $row['teks']; ?></td>
                    <td>
                        <a href="booking-edit.php?ubahbooking=<?php echo $row['booking_ID']; ?>" class="btn btn-success btn-sm" title="EDIT">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                    </td>
                    <td>
                        <a href="booking-hapus.php?hapusbooking=<?php echo $row['booking_ID']; ?>" class="btn btn-danger btn-sm" title="HAPUS">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php
            }
        } else {
        }
        ?>
    </tbody>
</table>
</div>
    <div class="col-1"></div>
</div>
</main>
                <?php include "include/footer.php"; ?>
            </div>
        </div>
        <?php include "include/jsscript.php"; ?>
</body>
<?php
mysqli_close($conn);
?>
</html>
