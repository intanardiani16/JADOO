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
                            <li class="breadcrumb-item active">Berita Wisata yang ada di Daerah Yogyakarta</li>
                        </ol>

<?php
/** Memanggil koneksi ke MySQL **/
include("includes/config.php");

/** menerima data yang akan diubah */
$kodeberita = $_GET["ubahberita"];
$edit = mysqli_query($conn, "SELECT * FROM berita WHERE berita_ID='$kodeberita'");
$row_edit = mysqli_fetch_array($edit);

/** Mengecek apakah tombol simpan sudah di pilih/klik atau belum **/
if (isset($_POST['ubah'])) {
    $beritaID = $_POST['inputID'];
    $beritaJUDUL = $_POST['inputJUDUL'];
    $beritaISI = $_POST['inputISI'];
    $beritaSUMBER = $_POST['inputSUMBER'];
    $kategoriKODE = $_POST['kategoriID'];

    $namafoto = $_FILES['fotoberita']['name']; /** untuk menampung data foto atau gambar */
    $file_tmp = $_FILES['fotoberita']['tmp_name'];
    
    // Mengunggah file gambar jika ada
    if (!empty($namafoto)) {
        move_uploaded_file($file_tmp, 'images/' . $namafoto);
        $updateQuery = "UPDATE berita SET berita_JUDUL='$beritaJUDUL', berita_ISI='$beritaISI', berita_SUMBER='$beritaSUMBER', kategori_ID='$kategoriKODE', berita_FOTO='$namafoto' WHERE berita_ID='$kodeberita'";
    } else {
        $updateQuery = "UPDATE berita SET berita_JUDUL='$beritaJUDUL', berita_ISI='$beritaISI', berita_SUMBER='$beritaSUMBER', kategori_ID='$kategoriKODE' WHERE berita_ID='$kodeberita'";
    }

    mysqli_query($conn, $updateQuery);
    header("location:berita-input-output.php");
    exit;
}

$datakategori = mysqli_query($conn, "SELECT * FROM kategori");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Input Berita Wisata</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

<!-- membuat form input data kategori -->
<div class="row">
<div class="col-1"></div>
<div class="col-10">
  <h1>Edit Berita Wisata</h1>
  <h5>Berita tentang wisata di Jawa</h5>
<form method="POST" enctype="multipart/form-data">
  <div class="row mb-3 mt-5">
    <label for="beritaID" class="col-sm-2 col-form-label">Kode Berita Wisata</label>
    <div class="col-sm-10">
      <input type="text" class="form-control" id="beritaID" name="inputID" value="<?php echo isset($row_edit["berita_ID"]) ? $row_edit["berita_ID"] : ''; ?>">
    </div>
  </div>
  <div class="row mb-3">
    <label for="beritaJUDUL" class="col-sm-2 col-form-label">Judul Berita Wisata</label>
    <div class="col-sm-10">
      <input type="text" class="form-control" id="beritaJUDUL" name="inputJUDUL" value="<?php echo isset($row_edit["berita_JUDUL"]) ? $row_edit["berita_JUDUL"] : ''; ?>">
    </div>
  </div>
  <div class="row mb-3">
    <label for="beritaISI" class="col-sm-2 col-form-label">Isi Berita Wisata</label>
    <div class="col-sm-10">
      <input type="text" class="form-control" id="beritaISI" name="inputISI" value="<?php echo isset($row_edit["berita_ISI"]) ? $row_edit["berita_ISI"] : ''; ?>">
    </div>
  </div>
  <div class="row mb-3">
    <label for="beritaSUMBER" class="col-sm-2 col-form-label">Sumber Berita Wisata</label>
    <div class="col-sm-10">
      <input type="text" class="form-control" id="beritaSUMBER" name="inputSUMBER" value="<?php echo isset($row_edit["berita_SUMBER"]) ? $row_edit["berita_SUMBER"] : ''; ?>">
    </div>
  </div>

  <!--penggunaan select2-->
  <div class="row mb-3">
    <label for="kategoriID" class="col-sm-2 col-form-label">Kode Kategori</label>
    <div class="col-sm-10">
      <select class="form-control" id="kategoriID" name="kategoriID">
        <option><?php echo isset($row_edit["kategori_ID"]) ? $row_edit["kategori_ID"] : ''; ?></option>
        <?php while($row = mysqli_fetch_array($datakategori)) { ?>
        <option value="<?php echo $row["kategori_ID"]; ?>">
          <?php echo $row["kategori_ID"] . " - " . $row["kategori_NAMA"]; ?>
        </option>
        <?php } ?>
      </select>
    </div>
  </div>
  <!--end select2-->

  <!-- input file -->
     <div class="form-group row mb-3">
        <label for="file" class="col-sm-2 col-form-label">Foto Berita</label>
        <div class="col-sm-10">
            <input type="file" class="form-control" id="file" name="fotoberita">
            <p class="help-block"> Unggah Foto Berita</p>
        </div>
    </div>
    <!--end input file-->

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
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script>
$(document).ready(function() {
  $('#kategoriID').select2({
    closeOnSelect: true,
    allowClear: true, 
    placeholder: 'Pilih Kategori'
  });
});
</script>
</body>
</html>
