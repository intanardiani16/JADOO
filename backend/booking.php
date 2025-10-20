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

if (isset($_POST['Simpan'])) {
    $subjudul = $_POST['subjudul'];
    $judul = $_POST['judul'];
    $isidestinasi = $_POST['isidestinasi'];
    $gambarharga = $_FILES['gambarharga']['name'];
    $isiharga = $_POST['isiharga'];
    $isitransportasi = $_POST['isitransportasi'];
    $foto = $_FILES['foto']['name'];
    $lokasi = $_POST['lokasi'];
    $rating = $_POST['rating'];
    $people = $_POST['people'];
    $tanggal = $_POST['tanggal'];
    $juduldestinasi = $_POST['juduldestinasi'];
    $gambardestinasi = $_FILES['gambardestinasi']['name'];
    $judulharga = $_POST['judulharga'];
    $judultransportasi = $_POST['judultransportasi'];
    $gambartransportasi = $_FILES['gambartransportasi']['name'];
    $aktivitas = $_POST['aktivitas'];
    $nextaktivitas = $_POST['nextaktivitas'];
    $persen = $_POST['persen'];
    $teks = $_POST['teks'];
    $booking_ID = $_POST['booking_ID'];

    $max_size = 2 * 1024 * 1024; // Maksimum 2MB

    if ($_FILES['foto']['size'] > $max_size || $_FILES['gambardestinasi']['size'] > $max_size || $_FILES['gambartransportasi']['size'] > $max_size || $_FILES['gambarharga']['size'] > $max_size) {
        echo "<script>alert('Ukuran file terlalu besar, maksimal 2MB.');</script>";
    } else {
        if (move_uploaded_file($_FILES['foto']['tmp_name'], 'images/' . $foto) &&
            move_uploaded_file($_FILES['gambardestinasi']['tmp_name'], 'images/' . $gambardestinasi) &&
            move_uploaded_file($_FILES['gambartransportasi']['tmp_name'], 'images/' . $gambartransportasi) &&
            move_uploaded_file($_FILES['gambarharga']['tmp_name'], 'images/' . $gambarharga)) {

            $query = "INSERT INTO booking (subjudul, judul, isidestinasi, gambarharga, isiharga, isitransportasi, foto, lokasi, rating, people, tanggal, juduldestinasi, gambardestinasi, judulharga, judultransportasi, gambartransportasi, aktivitas, nextaktivitas, persen, teks, booking_ID) 
                      VALUES ('$subjudul', '$judul', '$isidestinasi', '$gambarharga', '$isiharga', '$isitransportasi', '$foto', '$lokasi', '$rating', '$people', '$tanggal', '$juduldestinasi', '$gambardestinasi', '$judulharga', '$judultransportasi', '$gambartransportasi', '$aktivitas', '$nextaktivitas', '$persen', '$teks', '$booking_ID')";
            $result = mysqli_query($conn, $query);
        } else {
            echo "Gagal mengunggah file.";
        }
    }
}
/** Menampilkan data dari tabel kategori **/
$query = mysqli_query($conn, "SELECT * FROM booking");
?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Booking</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
</head>

<div class="row">
    <div class="col-12">
        <h1>Input Booking</h1>
        <form method="POST" enctype="multipart/form-data">
    <div class="row mb-3 mt-5">
        <label for="subjudul" class="col-sm-2 col-form-label">Subjudul</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="subjudul" name="subjudul" placeholder="Masukkan Subjudul" required>
        </div>
    </div>
    <div class="row mb-3">
        <label for="judul" class="col-sm-2 col-form-label">Judul</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="judul" name="judul" placeholder="Masukkan Judul" required>
        </div>
    </div>
    <div class="row mb-3">
        <label for="isidestinasi" class="col-sm-2 col-form-label">Isi Destinasi</label>
        <div class="col-sm-10">
            <textarea class="form-control" id="isidestinasi" name="isidestinasi" placeholder="Masukkan Isi Destinasi" required></textarea>
        </div>
    </div>
    <div class="row mb-3">
        <label for="gambarharga" class="col-sm-2 col-form-label">Gambar Harga</label>
        <div class="col-sm-10">
            <input type="file" class="form-control" id="gambarharga" name="gambarharga" required>
            <p class="help-block">Unggah Gambar Harga</p>
        </div>
    </div>
    <div class="row mb-3">
        <label for="isiharga" class="col-sm-2 col-form-label">Isi Harga</label>
        <div class="col-sm-10">
            <textarea class="form-control" id="isiharga" name="isiharga" placeholder="Masukkan Isi Harga" required></textarea>
        </div>
    </div>
    <div class="row mb-3">
        <label for="isitransportasi" class="col-sm-2 col-form-label">Isi Transportasi</label>
        <div class="col-sm-10">
            <textarea class="form-control" id="isitransportasi" name="isitransportasi" placeholder="Masukkan Isi Transportasi" required></textarea>
        </div>
    </div>
    <div class="row mb-3">
        <label for="foto" class="col-sm-2 col-form-label">Foto</label>
        <div class="col-sm-10">
            <input type="file" class="form-control" id="foto" name="foto" required>
            <p class="help-block">Unggah Foto</p>
        </div>
    </div>
    <div class="row mb-3">
        <label for="lokasi" class="col-sm-2 col-form-label">Lokasi</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="lokasi" name="lokasi" placeholder="Masukkan Lokasi" required>
        </div>
    </div>
    <div class="row mb-3">
        <label for="rating" class="col-sm-2 col-form-label">Rating</label>
        <div class="col-sm-10">
            <input type="text" step="0.1" class="form-control" id="rating" name="rating" placeholder="Masukkan Rating" required>
        </div>
    </div>
    <div class="row mb-3">
        <label for="people" class="col-sm-2 col-form-label">People</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="people" name="people" placeholder="Masukkan Jumlah Orang" required>
        </div>
    </div>
    <div class="row mb-3">
        <label for="tanggal" class="col-sm-2 col-form-label">Tanggal Destinasi</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="tanggal" name="tanggal" placeholder="Masukkan Tanggal Destinasi" required>
        </div>
    </div>
    <div class="row mb-3">
        <label for="juduldestinasi" class="col-sm-2 col-form-label">Judul Destinasi</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="juduldestinasi" name="juduldestinasi" placeholder="Masukkan Judul Destinasi" required>
        </div>
    </div>
    <div class="row mb-3">
        <label for="gambardestinasi" class="col-sm-2 col-form-label">Gambar Destinasi</label>
        <div class="col-sm-10">
            <input type="file" class="form-control" id="gambardestinasi" name="gambardestinasi" required>
        </div>
    </div>
    <div class="row mb-3">
        <label for="judulharga" class="col-sm-2 col-form-label">Judul Harga</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="judulharga" name="judulharga" placeholder="Masukkan Judul Harga" required>
        </div>
    </div>
    <div class="row mb-3">
        <label for="judultransportasi" class="col-sm-2 col-form-label">Judul Transportasi</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="judultransportasi" name="judultransportasi" placeholder="Masukkan Judul Transportasi" required>
        </div>
    </div>
    <div class="row mb-3">
        <label for="gambartransportasi" class="col-sm-2 col-form-label">Gambar Transportasi</label>
        <div class="col-sm-10">
            <input type="file" class="form-control" id="gambartransportasi" name="gambartransportasi" required>
        </div>
    </div>
    <div class="row mb-3">
        <label for="aktivitas" class="col-sm-2 col-form-label">Aktivitas</label>
        <div class="col-sm-10">
            <textarea class="form-control" id="aktivitas" name="aktivitas" placeholder="Masukkan Aktivitas" required></textarea>
        </div>
    </div>
    <div class="row mb-3">
        <label for="nextaktivitas" class="col-sm-2 col-form-label">Next Aktivitas</label>
        <div class="col-sm-10">
            <textarea class="form-control" id="nextaktivitas" name="nextaktivitas" placeholder="Masukkan Next Aktivitas" required></textarea>
        </div>
    </div>
    <div class="row mb-3">
        <label for="persen" class="col-sm-2 col-form-label">Persen</label>
        <div class="col-sm-10">
            <input type="number" step="0.1" class="form-control" id="persen" name="persen" placeholder="Masukkan Persen" required>
        </div>
    </div>
    <div class="row mb-3">
        <label for="teks" class="col-sm-2 col-form-label">Teks</label>
        <div class="col-sm-10">
            <textarea class="form-control" id="teks" name="teks" placeholder="Masukkan Teks" required></textarea>
        </div>
    </div>
    <div class="row mb-3">
        <label for="booking_ID" class="col-sm-2 col-form-label">Booking ID</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="booking_ID" name="booking_ID" placeholder="Masukkan Booking ID" required>
        </div>
    </div>
    <div class="form-group row">
        <div class="col-sm-2"></div>
        <div class="col-sm-10">
            <input type="submit" class="btn btn-success" value="Simpan" name="Simpan">
            <input type="reset" class="btn btn-danger" value="Batal">
        </div>
    </div>
</form>

    <h1>Output Kategori</h1>
        <form method="POST">
            <div class="form-group row mt-5">
                <label for="search" class="col-sm-2">Cari Judul Booking</label>
                <div class="col-sm-6">
                    <input type="text" name="search" class="form-control" id="search"
                           value="<?php if (isset($_POST["search"])) { echo $_POST["search"]; } ?>"
                           placeholder="Cari judul booking">
                </div>
                <input type="submit" name="kirim" value="Cari" class="col-sm-1 btn btn-primary">
            </div>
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
