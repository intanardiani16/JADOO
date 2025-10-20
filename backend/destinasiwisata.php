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
                            <li class="breadcrumb-item active">Destinasiwisata yang ada di Daerah Yogyakarta</li>
                        </ol>

<?php
include("includes/config.php");

if (isset($_POST['Simpan'])) {
    $destinasiID = $_POST['inputID'];
    $destinasiNAMA = $_POST['inputNAMA'];
    $destinasiALAMAT = $_POST['inputALAMAT'];
    $destinasiKET = $_POST['inputKET'];
    $kecamatanKODE = $_POST['kecamatanID'];

    $namafoto = $_FILES['fotodestinasi']['name'];
    $file_tmp = $_FILES['fotodestinasi']['tmp_name'];
    $file_size = $_FILES['fotodestinasi']['size'];
    $max_size = 2 * 1024 * 1024; // Maksimum 2MB

    if ($file_size > $max_size) {
        echo "<script>alert('Ukuran file terlalu besar, maksimal 2MB.');</script>";
    } else {
        move_uploaded_file($file_tmp, 'images/' . $namafoto);
        $query = "INSERT INTO destinasiwisata (destinasi_ID, destinasi_NAMA, destinasi_ALAMAT, destinasi_KET, kecamatan_ID, destinasi_FOTO) VALUES ('$destinasiID', '$destinasiNAMA', '$destinasiALAMAT', '$destinasiKET', '$kecamatanKODE', '$namafoto')";
        
        if (mysqli_query($conn, $query)) {
            // header("Location: destinasiwisata.php");
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}

$datakecamatan = mysqli_query($conn, "SELECT * FROM kecamatan");

?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Destinasiwisata</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/css/select2.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

<div class="row">
<div class="col-1"></div>
<div class="col-10">
<h1>Input Destinasiwisata</h1>
<p> Berita tentang destinasi wisata di Jawa</p>
<form method="POST" enctype="multipart/form-data">
    <div class="row mb-3 mt-5">
        <label for="destinasiID" class="col-sm-2 col-form-label">Kode Destinasiwisata</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="destinasiID" name="inputID" placeholder="Kode Destinasiwisata">
        </div>
    </div>
    <div class="row mb-3">
        <label for="destinasiNAMA" class="col-sm-2 col-form-label">Nama Destinasiwisata</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="destinasiNAMA" name="inputNAMA" placeholder="Nama Destinasiwisata">
        </div>
    </div>
    <div class="row mb-3">
        <label for="destinasiALAMAT" class="col-sm-2 col-form-label">Alamat Destinasiwisata</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="destinasiALAMAT" name="inputALAMAT" placeholder="Alamat Destinasiwisata">
        </div>
    </div>
    <div class="row mb-3">
        <label for="destinasiKET" class="col-sm-2 col-form-label">Keterangan Destinasiwisata</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="destinasiKET" name="inputKET" placeholder="Keterangan Destinasiwisata">
        </div>
    </div>
    
    <div class="row mb-3">
        <label for="kecamatan_ID" class="col-sm-2 col-form-label">Kode Kecamatan</label>
        <div class="col-sm-10">
            <select class="form-control" id="kecamatanID" name="kecamatanID">
                <option>Pilih Kode Kecamatan</option>
                <?php while($row = mysqli_fetch_array($datakecamatan)) { ?>
                    <option value="<?php echo $row["kecamatan_ID"]?>">
                        <?php echo $row["kecamatan_ID"] . " - " . $row["kecamatan_NAMA"]?>
                    </option>
                <?php } ?>
            </select>
        </div>
    </div>

    <div class="form-group row mb-3">
        <label for="file" class="col-sm-2 col-form-label">Foto Destinasiwisata</label>
        <div class="col-sm-10">
            <input type="file" class="form-control" id="file" name="fotodestinasi">
            <p class="help-block"> Unggah Foto Destinasiwisata</p>
        </div>
    </div>

    <div class="form-group row">
        <div class="col-sm-2"></div>
        <div class="col-sm-10">
            <input type="submit" class="btn btn-success" value="Simpan" name="Simpan">
            <input type="reset" class="btn btn-danger" value="Batal">
        </div>
    </div>
</form> <br>

<h1> Output Destinasiwisata </h1>

<!-- Form Pencarian -->
<form method="POST">
            <div class="form-group row mt-5">
                <label for="search" class="col-sm-2">Cari Nama Kecamatan</label>
                <div class="col-sm-6">
                    <input type="text" name="search" class="form-control" id="search" placeholder="Cari nama destinasiwisata">
                </div>
                <input type="submit" name="kirim" value="Cari" class="col-sm-1 btn btn-primary">
            </div>
        </form>

<table class="table table-striped table-success table-hover table-responsive mt-5">
    <thead class="table-info">
        <tr class="info">
            <th>Kode Destinasiwisata</th>
            <th>Nama Destinasiwisata</th>
            <th>Alamat Destinasiwisata</th>
            <th>Keterangan Destinasi</th>
            <th>Kode Kecamatan</th>
            <th>Nama Kecamatan</th>
            <th>Foto Destinasi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php
            if (isset($_POST["kirim"])) {
                $search = $_POST["search"];
                $query = mysqli_query($conn, "SELECT * FROM destinasiwisata JOIN kecamatan ON destinasiwisata.kecamatan_ID = kecamatan.kecamatan_ID WHERE destinasiwisata.destinasi_NAMA LIKE '%$search%'");
                } else {
                $query = mysqli_query($conn, "SELECT * FROM destinasiwisata JOIN kecamatan ON destinasiwisata.kecamatan_ID = kecamatan.kecamatan_ID");
                }

            if ($query && mysqli_num_rows($query) > 0) {
                while ($row = mysqli_fetch_array($query)) {
                ?>
                <tr class="table-danger">
                    <td><?php echo $row['destinasi_ID']; ?></td>
                    <td><?php echo $row['destinasi_NAMA']; ?></td>
                    <td><?php echo $row['destinasi_ALAMAT']; ?></td>
                    <td><?php echo $row['destinasi_KET']; ?></td>
                    <td><?php echo $row['kecamatan_ID']; ?></td>
                    <td><?php echo $row['kecamatan_NAMA']; ?></td>
                    <td>
    <?php if (empty($row['destinasi_FOTO'])) { ?>
        <img src='images/default.png' width='88' />
    <?php } else { ?>
        <img src="images/<?php echo $row['destinasi_FOTO'] ?>" width="88" class="img-responsive" />
    <?php } ?>
</td>
<td>
    <div class="d-flex justify-content-around">
        <a href="destinasiwisata-edit.php?ubahdestinasiwisata=<?php echo $row["destinasi_ID"]; ?>" class="btn btn-success btn-sm me-1" title="EDIT">
            <i class="bi bi-pencil-square"></i>
        </a>
        <a href="destinasiwisata-hapus.php?hapusdestinasiwisata=<?php echo $row["destinasi_ID"]; ?>" class="btn btn-danger btn-sm " title="HAPUS">
            <i class="bi bi-trash"></i>
        </a>
    </div>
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
</div>

</main>
                <?php include "include/footer.php"; ?>
            </div>
        </div>
        <?php include "include/jsscript.php"; ?>
</body>
<?php
mysqli_close($conn);
ob_end_flush();
?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('#kecamatan_ID').select2();
    });
</script>

</body>
</html>