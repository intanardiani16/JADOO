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
                            <li class="breadcrumb-item active">Provinsi Wisata yang ada di Daerah Yogyakarta</li>
                        </ol>


<?php
/** Memanggil koneksi ke MySQL **/
include("includes/config.php");

/** Mengecek apakah tombol sistem sudah dipilih/klik atau belum **/
if (isset($_POST['Simpan'])) {
    $provinsiID = $_POST['inputID'];
    $provinsiNAMA = $_POST['inputNAMA'];

    $namafoto = $_FILES['fotoprovinsi']['name'];
    $file_tmp = $_FILES['fotoprovinsi']['tmp_name'];
    $file_size = $_FILES['fotoprovinsi']['size'];
    $max_size = 2 * 1024 * 1024; // Maksimum 2MB
    
    if ($file_size > $max_size) {
        echo "<script>alert('Ukuran file terlalu besar, maksimal 2MB.');</script>";
    } else {

    // Memindahkan file ke folder 'images'
    move_uploaded_file($file_tmp, 'images/' . $namafoto);

    // Query Insert
    $insertQuery = "INSERT INTO provinsi (provinsi_ID, provinsi_NAMA, provinsi_FOTO) VALUES ('$provinsiID', '$provinsiNAMA', '$namafoto')";
    $result = mysqli_query($conn, $insertQuery);

    // if ($result) {
    //     echo "Data sukses diinput";
    // } else {
    //     echo "Gagal: " . mysqli_error($conn);
    // }

    // Redirect setelah data diinput
    // header("Location: provinsi.php");
    // exit;
}
}

/** Menampilkan data dari tabel provinsi **/
$query = mysqli_query($conn, "SELECT * FROM provinsi");
?>

<head>
    <meta charset="utf-8">
    <meta new="viewport" content="width=device-width, initial-scale=1">
    <title>Provinsi</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">

</head>
<body>

<!-- Membuat form input data provinsi -->
<div class="row">
    <div class="col-1"></div>
    <div class="col-10">
        <h1>Input Provinsi</h1> 
        <p>Berita tentang Provinsi wisata di Indonesia</p>
        <form method="POST" enctype="multipart/form-data">
            <div class="row mb-3 mt-5">
                <label for="provinsiID" class="col-sm-2 col-form-label">Kode Provinsi</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="provinsiID" name="inputID" placeholder="Kode Provinsi" required>
                </div>
            </div>
            <div class="row mb-3">
                <label for="provinsiNAMA" class="col-sm-2 col-form-label">Nama Provinsi</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="provinsiNAMA" name="inputNAMA" placeholder="Nama Provinsi" required>
                </div>
            </div>
            <div class="row mb-3">
                <label for="provinsiFOTO" class="col-sm-2 col-form-label">Foto Provinsi</label>
                <div class="col-sm-10">
                    <input type="file" class="form-control" id="file" name="fotoprovinsi" required>
                    <p class="help-block"> Unggah Foto Provinsi</p>
                </div>
            </div>
            <div class="form-group row">
                <div class="col-sm-2"></div>
                <div class="col-sm-10">
                    <input type="submit" class="btn btn-success" value="Simpan" name="Simpan">
                    <input type="reset" class="btn btn-danger" value="Batal">
                </div>
            </div>
        </form><br>

        <h1>Output Provinsi</h1>

        <!-- Form pencarian data -->
        <form method="POST">
            <div class="form-group row mt-5">
                <label for="search" class="col-sm-2">Cari Nama Provinsi</label>
                <div class="col-sm-6">
                    <input type="text" name="search" class="form-control" id="search"
                    value="<?php if (isset($_POST["search"])) { echo $_POST["search"]; } ?>" placeholder="Cari nama provinsi">
                </div>
                <input type="submit" name="kirim" value="Cari" class="col-sm-1 btn btn-primary">
            </div>
        </form>

        <table class="table table-striped table-success table-hover table-responsive mt-5">
            <thead class="table-info">
                <tr>
                    <th>Kode Provinsi</th>
                    <th>Nama Provinsi</th>
                    <th>Foto Provinsi</th>
                    <th colspan="2">Aksi</th>
                </tr>
            </thead>

            <tbody>
                <!-- Menampilkan data dari tabel provinsi -->
                <?php
                if (isset($_POST["kirim"])) {
                    $search = $_POST["search"];
                    $query = mysqli_query($conn, "SELECT * FROM provinsi WHERE provinsi_NAMA LIKE '%$search%'");
                } else {
                    $query = mysqli_query($conn, "SELECT * FROM provinsi");
                }

                if ($query && mysqli_num_rows($query) > 0) {
                    while ($row = mysqli_fetch_array($query)) {
                        ?>
                        <tr class="table-danger">
                            <td><?php echo $row['provinsi_ID']; ?></td>
                            <td><?php echo $row['provinsi_NAMA']; ?></td>
                            <td>
                                <?php if (empty($row['provinsi_FOTO'])) { ?>
                                    <img src='images/default.png' width='88' />
                                <?php } else { ?>
                                    <img src="images/<?php echo $row['provinsi_FOTO']; ?>" width="88" class="img-responsive" />
                                <?php } ?>
                            </td>
                            <td>
                                <a href="provinsi-edit.php?ubahprovinsi=<?php echo $row["provinsi_ID"]; ?>" class="btn btn-success btn-sm" title="EDIT">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                            </td>
                            <td>
                                <a href="provinsi-hapus.php?hapusprovinsi=<?php echo $row["provinsi_ID"]; ?>" class="btn btn-danger btn-sm" title="HAPUS">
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
</body>
</html>
