<!DOCTYPE html>
<html>

<?php 
ob_start();
session_start();
if(!isset($_SESSION['admin_USER']))
header("location: login.php");
?>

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
                            <li class="breadcrumb-item active">Destinasiwisata Wisata yang ada di Daerah Yogyakarta</li>
                        </ol>

<?php
include("includes/config.php");

/** menerima data yang akan diubah */
$destinasiID = $_GET["ubahdestinasiwisata"];
$edit = mysqli_query($conn, "SELECT * FROM destinasiwisata WHERE destinasi_ID='$destinasiID'");
$row_edit = mysqli_fetch_array($edit);

if (isset($_POST['ubah'])) {
    $destinasiID = $_POST['inputID'];
    $destinasiNAMA = $_POST['inputNAMA'];
    $destinasiALAMAT = $_POST['inputALAMAT'];
    $destinasiKET = $_POST['inputKET'];
    $kecamatanKODE = $_POST['kecamatanID'];

    $namafoto = $_FILES['fotodestinasi']['name']; /** untuk menampung data foto atau gambar */
    $file_tmp = $_FILES['fotodestinasi']['tmp_name'];

    // Mengunggah file gambar jika ada
    if (!empty($namafoto)) {
        move_uploaded_file($file_tmp, 'images/' . $namafoto);
        $updateQuery = "UPDATE destinasiwisata SET destinasi_NAMA ='$destinasiNAMA', destinasi_ALAMAT = '$destinasiALAMAT', destinasi_KET = '$destinasiKET', kecamatan_ID='$kecamatanKODE', destinasi_FOTO='$namafoto' WHERE destinasi_ID='$destinasiID'";
    } else {
        $updateQuery = "UPDATE destinasiwisata SET destinasi_NAMA ='$destinasiNAMA', destinasi_ALAMAT = '$destinasiALAMAT', destinasi_KET = '$destinasiKET', kecamatan_ID='$kecamatanKODE' WHERE destinasi_ID='$destinasiID'";
    }

    mysqli_query($conn, $updateQuery);
    header("location:destinasiwisata.php");
    exit;
}

$datakecamatan = mysqli_query($conn, "SELECT * FROM kecamatan");
if (!$datakecamatan) {
    die("Query gagal: " . mysqli_error($conn));
}
?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Destinasiwisata</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/css/select2.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
<div class="row">
    <div class="col-1"></div>
    <div class="col-10">
        <h1>Edit Destinasiwisata</h1>
        <p>Berita tentang destinasi wisata di Jawa</p>
        <form method="POST" enctype="multipart/form-data">
            <div class="row mb-3 mt-5">
                <label for="destinasiID" class="col-sm-2 col-form-label">Kode Destinasiwisata</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="destinasiID" name="inputID" 
                           value="<?php echo htmlspecialchars($row_edit["destinasi_ID"]); ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label for="destinasiNAMA" class="col-sm-2 col-form-label">Nama Destinasiwisata</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="destinasiNAMA" name="inputNAMA" 
                           value="<?php echo htmlspecialchars($row_edit["destinasi_NAMA"]); ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label for="destinasiALAMAT" class="col-sm-2 col-form-label">Alamat Destinasiwisata</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="destinasiALAMAT" name="inputALAMAT" 
                           value="<?php echo htmlspecialchars($row_edit["destinasi_ALAMAT"]); ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label for="destinasiKET" class="col-sm-2 col-form-label">Keterangan Destinasiwisata</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="destinasiKET" name="inputKET" 
                           value="<?php echo htmlspecialchars($row_edit["destinasi_KET"]); ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label for="kecamatanID" class="col-sm-2 col-form-label">Kode Kecamatan</label>
                <div class="col-sm-10">
                    <select class="form-control" id="kecamatanID" name="kecamatanID">
                        <option>Pilih Kode Kecamatan</option>
                        <?php while ($row = mysqli_fetch_array($datakecamatan)) { ?>
                            <option value="<?php echo htmlspecialchars($row["kecamatan_ID"]); ?>"
                                <?php echo ($row["kecamatan_ID"] == $row_edit["kecamatan_ID"]) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($row["kecamatan_ID"]) . " - " . htmlspecialchars($row["kecamatan_NAMA"]); ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
            </div>
            <div class="form-group row mb-3">
                <label for="file" class="col-sm-2 col-form-label">Foto Destinasiwisata</label>
                <div class="col-sm-10">
                    <input type="file" class="form-control" id="file" name="fotodestinasi">
                    <p class="help-block">Unggah Foto Destinasiwisata</p>
                </div>
            </div>
            <div class="form-group row">
                <div class="col-sm-2"></div>
                <div class="col-sm-10">
                    <input type="submit" class="btn btn-success" value="Update" name="ubah">
                    <input type="reset" class="btn btn-danger" value="Batal">
                </div>
            </div>
        </form>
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
// ob_end_flush();
?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/js/select2.min.js"></script>
<script>
    $(document).ready(function () {
        $('#kecamatanID').select2();
    });
</script>

</body>
</html>
