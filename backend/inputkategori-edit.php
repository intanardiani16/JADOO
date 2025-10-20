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
                            <li class="breadcrumb-item active">Kategori Wisata yang ada di Daerah Yogyakarta</li>
                        </ol>

<?php
/** Memanggil koneksi ke MySQL **/
include("includes/config.php");

/** Menerima data yang akan diubah **/
$kategoriID = $_GET["ubahkategori"];
$edit = mysqli_query($conn, "SELECT * FROM kategori WHERE kategori_ID='$kategoriID'");
$row_edit = mysqli_fetch_array($edit);

/** Mengecek apakah tombol simpan sudah diklik **/
if (isset($_POST['ubah'])) {
    $kategoriID = $_POST['inputID'];
    $kategoriNAMA = $_POST['inputNAMA'];
    $kategoriKET = $_POST['inputKET'];

    $namafoto = $_FILES['fotokategori']['name'];
    $file_tmp = $_FILES['fotokategori']['tmp_name'];
    $file_size = $_FILES['fotokategori']['size'];
    $max_size = 2 * 1024 * 1024; // Maksimum 2MB
    
    if ($file_size > $max_size) {
        echo "<script>alert('Ukuran file terlalu besar, maksimal 2MB.');</script>";
    } else {


    if (!empty($namafoto)) {
        move_uploaded_file($file_tmp, 'images/' . $namafoto);
        $updateQuery = "UPDATE kategori SET kategori_NAMA='$kategoriNAMA', kategori_KET='$kategoriKET', kategori_FOTO='$namafoto' WHERE kategori_ID='$kategoriID'";
    } else {
        $updateQuery = "UPDATE kategori SET kategori_NAMA='$kategoriNAMA', kategori_KET='$kategoriKET' WHERE kategori_ID='$kategoriID'";
    }

    if (mysqli_query($conn, $updateQuery)) {
        header("Location: inputkategori.php");
        
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
}

/** Menampilkan data dari tabel kategori **/
$query = mysqli_query($conn, "SELECT * FROM kategori");
?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kategori</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

<div class="row">
    <div class="col-1"></div>
    <div class="col-10">
        <h1>Edit Kategori Wisata</h1>
        <p>Berita tentang Kategori wisata di Jawa</p>
        <form method="POST" enctype="multipart/form-data">
            <div class="row mb-3 mt-5">
                <label for="kategoriID" class="col-sm-2 col-form-label">Kategori Wisata</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="kategoriID" name="inputID" value="<?php echo isset($row_edit['kategori_ID']) ? $row_edit['kategori_ID'] : ''; ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label for="kategoriNAMA" class="col-sm-2 col-form-label">Nama Kategori Wisata</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="kategoriNAMA" name="inputNAMA" value="<?php echo isset($row_edit['kategori_NAMA']) ? $row_edit['kategori_NAMA'] : ''; ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label for="kategoriKET" class="col-sm-2 col-form-label">Keterangan Kategori Wisata</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="kategoriKET" name="inputKET" value="<?php echo isset($row_edit['kategori_KET']) ? $row_edit['kategori_KET'] : ''; ?>">
                </div>
            </div>
            
            <!-- Input file -->
            <div class="form-group row mb-3">
                <label for="file" class="col-sm-2 col-form-label">Foto Kategori</label>
                <div class="col-sm-10">
                    <input type="file" class="form-control" id="file" name="fotokategori">
                    <p class="help-block">Unggah Foto Kategori</p>
                </div>
            </div>
            <!-- End input file -->

            <div class="form-group row">
                <div class="col-sm-2"></div>
                <div class="col-sm-10">
                    <input type="submit" class="btn btn-success" value="Update" name="ubah">
                    <input type="reset" class="btn btn-danger" value="Batal">
                </div>
            </div>
        </form>
        <br>

        <h1>Output Kategori</h1>
        <!-- Form pencarian data -->
        <form method="POST">
            <div class="form-group row mt-5">
                <label for="search" class="col-sm-2">Cari Nama kategori</label>
                <div class="col-sm-6">
                    <input type="text" name="search" class="form-control" id="search"
                           value="<?php if (isset($_POST["search"])) { echo $_POST["search"]; } ?>"
                           placeholder="Cari nama kategori">
                </div>
                <input type="submit" name="kirim" value="Cari" class="col-sm-1 btn btn-primary">
            </div>
        </form>

        <table class="table table-striped table-success table-hover table-responsive mt-5">
            <thead class="table-info">
                <tr>
                    <th>Kode</th>
                    <th>Nama Kategori</th>
                    <th>Keterangan Kategori</th>
                    <th>Foto Kategori</th>
                    <th colspan="4">Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php
            if (isset($_POST["kirim"])) {
                $search = $_POST["search"];
                $query = mysqli_query($conn, "SELECT * FROM kategori WHERE kategori_NAMA LIKE '%".$search."%'");
            } else {
                $query = mysqli_query($conn, "SELECT * FROM kategori");
            }

            if ($query && mysqli_num_rows($query) > 0) {
                while ($row = mysqli_fetch_array($query)) {
                    ?>
                    <tr class="table-danger">
                        <td><?php echo $row['kategori_ID']; ?></td>
                        <td><?php echo $row['kategori_NAMA']; ?></td>
                        <td><?php echo $row['kategori_KET']; ?></td>
                        <td>
                            <?php if (empty($row['kategori_FOTO'])) { ?>
                                <img src='images/default.png' width='88' />
                            <?php } else { ?>
                                <img src="images/<?php echo $row['kategori_FOTO']; ?>" width="88" class="img-responsive" />
                            <?php } ?>
                        </td>
                        <td>
                           <a href="inputkategori-edit.php?ubahkategori=<?php echo $row["kategori_ID"]; ?>" class="btn btn-success btn-sm" title="EDIT">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                        </td>
                        <td>
                            <a href="inputkategori-hapus.php?hapuskategori=<?php echo $row["kategori_ID"]; ?>" class="btn btn-danger btn-sm" title="HAPUS">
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

</html>
