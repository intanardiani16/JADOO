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
                            <li class="breadcrumb-item active">Kabupaten Wisata yang ada di Daerah Yogyakarta</li>
                        </ol>

<?php
include("includes/config.php");

/** menerima data yang akan diubah */
$kabupatenID = $_GET["ubahkabupaten"];
$edit = mysqli_query($conn, "SELECT * FROM kabupaten WHERE kabupaten_ID='$kabupatenID'");
$row_edit = mysqli_fetch_array($edit);

if (isset($_POST['ubah'])) {
    $kabupatenID = $_POST['inputID'];
    $kabupatenNAMA = $_POST['inputNAMA'];
    $provinsiKODE = $_POST['provinsiID'];

    $namafoto = $_FILES['fotokabupaten']['name']; /** untuk menampung data foto atau gambar */
    $file_tmp = $_FILES['fotokabupaten']['tmp_name'];
    
    // Mengunggah file gambar jika ada
    if (!empty($namafoto)) {
        move_uploaded_file($file_tmp, 'images/' . $namafoto);
        $updateQuery = "UPDATE kabupaten SET kabupaten_NAMA='$kabupatenNAMA', provinsi_ID='$provinsiKODE', kabupaten_FOTO='$namafoto' WHERE kabupaten_ID='$kabupatenID'";
    } else {
        $updateQuery = "UPDATE kabupaten SET kabupaten_NAMA='$kabupatenNAMA', provinsi_ID='$provinsiKODE' WHERE kabupaten_ID='$kabupatenID'";
    }

    mysqli_query($conn, $updateQuery);
    header("location:kabupaten.php");
    exit;
}

$dataprovinsi = mysqli_query($conn, "SELECT * FROM provinsi");

?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kabupaten</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/css/select2.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
</head>

<!-- membuat form input data kategori -->
<body>
<div class="row">
    <div class="col-1"></div>
    <div class="col-10">
        <h1>Edit Kabupaten</h1>
        <p>Berita tentang kabupaten wisata di Jawa</p>

        <form method="POST" enctype="multipart/form-data">
            <div class="row mb-3 mt-5">
                <label for="kabupatenID" class="col-sm-2 col-form-label">Kode Kabupaten</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="kabupatenID" name="inputID" value="<?php echo isset($row_edit["kabupaten_ID"]) ? $row_edit["kabupaten_ID"] : ''; ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label for="kabupatenNAMA" class="col-sm-2 col-form-label">Nama Kabupaten</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="kabupatenNAMA" name="inputNAMA" value="<?php echo isset($row_edit["kabupaten_NAMA"]) ? $row_edit["kabupaten_NAMA"] : ''; ?>">
                </div>
            </div>

    <!--penggunaan select2-->
    <div class="row mb-3">
    <label for="provinsiID" class="col-sm-2 col-form-label">Kode Provinsi</label>
    <div class="col-sm-10">
      <select class="form-control" id="provinsiID" name="provinsiID">
        <option><?php echo isset($row_edit["provinsi_ID"]) ? $row_edit["provinsi_ID"] : ''; ?></option>
        <?php while($row = mysqli_fetch_array($dataprovinsi)) { ?>
        <option value="<?php echo $row["provinsi_ID"]; ?>">
          <?php echo $row["provinsi_ID"] . " - " . $row["provinsi_NAMA"]; ?>
        </option>
        <?php } ?>
      </select>
    </div>
  </div>
  <!--end select2-->

            <!-- Input Foto Kabupaten -->
            <div class="form-group row mb-3">
                <label for="file" class="col-sm-2 col-form-label">Foto Kabupaten</label>
                <div class="col-sm-10">
                    <input type="file" class="form-control" id="file" name="fotokabupaten">
                    <p class="help-block"> Unggah Foto Kabupaten</p>
                </div>
            </div>
            <!--end input foto kabupaten-->

            <!-- Tombol Simpan dan Batal -->
            <div class="form-group row">
                <div class="col-sm-2"></div>
                <div class="col-sm-10">
                    <input type="submit" class="btn btn-success" value="Update" name="ubah">
                    <input type="reset" class="btn btn-danger" value="Batal">
                </div>
            </div>
        </form> <br>

        <h1>Output Kabupaten</h1>

        <!-- Form Pencarian -->
        <form method="POST">
            <div class="form-group row mt-5">
                <label for="search" class="col-sm-2">Cari Nama Kabupaten</label>
                <div class="col-sm-6">
                    <input type="text" name="search" class="form-control" id="search" placeholder="Cari nama Kabupaten">
                </div>
                <input type="submit" name="kirim" value="Cari" class="col-sm-1 btn btn-primary">
            </div>
        </form>

        <!-- Tabel Kabupaten -->
        <table class="table table-striped table-success table-hover table-responsive mt-5">
            <thead class="table-info">
                <tr class="info">
                    <th>Kode Kabupaten</th>
                    <th>Nama Kabupaten</th>
                    <th>Kode Provinsi</th>
                    <th>Nama Provinsi</th>
                    <th>Foto Kabupaten</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if (isset($_POST["kirim"])) {
                    $search = $_POST["search"];
                    $query = mysqli_query($conn, "SELECT * FROM kabupaten JOIN provinsi ON kabupaten.provinsi_ID = provinsi.provinsi_ID WHERE kabupaten.kabupaten_NAMA LIKE '%$search%'");
                } else {
                    $query = mysqli_query($conn, "SELECT * FROM kabupaten JOIN provinsi ON kabupaten.provinsi_ID = provinsi.provinsi_ID");
                }

                if ($query && mysqli_num_rows($query) > 0) {
                    while ($row = mysqli_fetch_array($query)) {
                ?>
                    <tr class="table-danger">
                        <td><?php echo $row['kabupaten_ID']; ?></td>
                        <td><?php echo $row['kabupaten_NAMA']; ?></td>
                        <td><?php echo $row['provinsi_ID']; ?></td>
                        <td><?php echo $row['provinsi_NAMA']; ?></td>
                        <td>
                            <?php if (empty($row['kabupaten_FOTO'])) { ?>
                                <img src='images/default.png' width='88' />
                            <?php } else { ?>
                                <img src="images/<?php echo $row['kabupaten_FOTO'] ?>" width="88" class="img-responsive" />
                            <?php } ?>
                        </td>
                        <td>
                            <a href="kabupaten-edit.php?ubahkabupaten=<?php echo $row["kabupaten_ID"]; ?>" class="btn btn-success btn-sm" title="EDIT">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="kabupaten-hapus.php?hapuskabupaten=<?php echo $row["kabupaten_ID"]; ?>" class="btn btn-danger btn-sm" title="HAPUS">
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
// ob_end_flush();
?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('#provinsi_ID').select2({
            placeholder: 'Pilih Provinsi',
            allowClear: true
        });
    });
</script>

</body>
</html>
