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
                            <li class="breadcrumb-item active">Kecamatan Wisata yang ada di Daerah Yogyakarta</li>
                        </ol>


<?php
include("includes/config.php");

if (isset($_POST['Simpan'])) {
    $kecamatanID = $_POST['inputID'];
    $kecamatanNAMA = $_POST['inputNAMA'];
    $kabupatenKODE = $_POST['kabupatenID'];

    $namafoto = $_FILES['fotokecamatan']['name'];
    $file_tmp = $_FILES['fotokecamatan']['tmp_name'];
    $file_size = $_FILES['fotokecamatan']['size'];
    $max_size = 2 * 1024 * 1024; // Maksimum 2MB

    if ($file_size > $max_size) {
        echo "<script>alert('Ukuran file terlalu besar, maksimal 2MB.');</script>";
    } else {
        move_uploaded_file($file_tmp, 'images/' . $namafoto);
        $query = "INSERT INTO kecamatan (kecamatan_ID, kecamatan_NAMA, kabupaten_ID, kecamatan_FOTO) VALUES ('$kecamatanID', '$kecamatanNAMA', '$kabupatenKODE', '$namafoto')";
        
        if (mysqli_query($conn, $query)) {
            // header("Location: kecamatan.php");
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}

$datakabupaten = mysqli_query($conn, "SELECT * FROM kabupaten");

?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kecamatan</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/css/select2.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

<div class="row">
<div class="col-1"></div>
<div class="col-10">
<h1>Input Kecamatan</h1>
<p> Berita tentang kecamatan wisata di Jawa</p>
<form method="POST" enctype="multipart/form-data">
    <div class="row mb-3 mt-5">
        <label for="kecamatanID" class="col-sm-2 col-form-label">Kode kecamatan</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="kecamatanID" name="inputID" placeholder="Kode Kecamatan">
        </div>
    </div>
    <div class="row mb-3">
        <label for="kecamatanNAMA" class="col-sm-2 col-form-label">Nama kecamatan</label>
        <div class="col-sm-10">
            <input type="text" class="form-control" id="kecamatanNAMA" name="inputNAMA" placeholder="Nama Kecamatan">
        </div>
    </div>
    
    <div class="row mb-3">
        <label for="kabupaten_ID" class="col-sm-2 col-form-label">Kode Kabupaten</label>
        <div class="col-sm-10">
            <select class="form-control" id="kabupatenID" name="kabupatenID">
                <option>Pilih Kode Kabupaten</option>
                <?php while($row = mysqli_fetch_array($datakabupaten)) { ?>
                    <option value="<?php echo $row["kabupaten_ID"]?>">
                        <?php echo $row["kabupaten_ID"] . " - " . $row["kabupaten_NAMA"]?>
                    </option>
                <?php } ?>
            </select>
        </div>
    </div>

    <div class="form-group row mb-3">
        <label for="file" class="col-sm-2 col-form-label">Foto Kecamatan</label>
        <div class="col-sm-10">
            <input type="file" class="form-control" id="file" name="fotokecamatan">
            <p class="help-block"> Unggah Foto Kecamatan</p>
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

<h1> Output Kecamatan </h1>

 <!-- Form Pencarian -->
 <form method="POST">
            <div class="form-group row mt-5">
                <label for="search" class="col-sm-2">Cari Nama Kecamatan</label>
                <div class="col-sm-6">
                    <input type="text" name="search" class="form-control" id="search" placeholder="Cari nama kecamatan">
                </div>
                <input type="submit" name="kirim" value="Cari" class="col-sm-1 btn btn-primary">
            </div>
        </form>

<table class="table table-striped table-success table-hover table-responsive mt-5">
    <thead class="table-info">
        <tr class="info">
            <th>Kode Kecamatan</th>
            <th>Nama Kecamatan</th>
            <th>Kode Kabupaten</th>
            <th>Nama Kabupaten</th>
            <th>Foto Kecamatan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
            if (isset($_POST["kirim"])) {
                $search = $_POST["search"];
                $query = mysqli_query($conn, "SELECT * FROM kecamatan JOIN kabupaten ON kecamatan.kabupaten_ID = kabupaten.kabupaten_ID WHERE kecamatan.kecamatan_NAMA LIKE '%$search%'");
                } else {
                $query = mysqli_query($conn, "SELECT * FROM kecamatan JOIN kabupaten ON kecamatan.kabupaten_ID = kabupaten.kabupaten_ID");
                }

            if ($query && mysqli_num_rows($query) > 0) {
                while ($row = mysqli_fetch_array($query)) {
                ?>
            <tr class="table-danger">
                <td><?php echo $row['kecamatan_ID']; ?></td>
                <td><?php echo $row['kecamatan_NAMA']; ?></td>
                <td><?php echo $row['kabupaten_ID']; ?></td>
                <td><?php echo $row['kabupaten_NAMA']; ?></td>
                <td>
    <?php if (empty($row['kecamatan_FOTO'])) { ?>
        <img src='images/default.png' width='88' />
    <?php } else { ?>
        <img src="images/<?php echo $row['kecamatan_FOTO'] ?>" width="88" class="img-responsive" />
    <?php } ?>
    </td>
    <td>
    <a href="kecamatan-edit.php?ubahkecamatan=<?php echo $row["kecamatan_ID"]; ?>" class="btn btn-success btn-sm" title="EDIT">
     <i class="bi bi-pencil-square"></i>
    </a>
    <a href="kecamatan-hapus.php?hapuskecamatan=<?php echo $row["kecamatan_ID"]; ?>" class="btn btn-danger btn-sm" title="HAPUS">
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
ob_end_flush();
?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('#kabupaten_ID').select2();
    });
</script>

</body>
</html>