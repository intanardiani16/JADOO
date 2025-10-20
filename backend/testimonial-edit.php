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
$testimoniID = $_GET["ubahtestimonial"] ?? '';
$edit = mysqli_query($conn, "SELECT * FROM testimoni WHERE testimoni_ID='$testimoniID'");
$row_edit = $edit ? mysqli_fetch_array($edit) : [];

/** Mengecek apakah tombol sistem sudah dipilih/klik atau belum **/
if (isset($_POST['update'])) {
    $testimoniID = $_POST['inputID'];
    $testimoniJUDUL = $_POST['inputJUDUL'];
    $testimoniISI = $_POST['inputISI'];
    $testimoniNAMA = $_POST['inputNAMA'];
    $testimoniKOTANEGARA = $_POST['inputKOTANEGARA'];

    if (isset($_FILES['fototestimonial']) && !empty($_FILES['fototestimonial']['name'])) {
        $namafoto = $_FILES['fototestimonial']['name'];
        $file_tmp = $_FILES['fototestimonial']['tmp_name'];
        move_uploaded_file($file_tmp, 'images/' . $namafoto);

        $updateQuery = "UPDATE testimoni 
                        SET testimoni_JUDUL='$testimoniJUDUL', 
                            testimoni_ISI='$testimoniISI', 
                            testimoni_NAMA='$testimoniNAMA', 
                            testimoni_KOTANEGARA='$testimoniKOTANEGARA', 
                            testimoni_FOTO='$namafoto' 
                        WHERE testimoni_ID='$testimoniID'";
    } else {
        $updateQuery = "UPDATE testimoni 
                        SET testimoni_JUDUL='$testimoniJUDUL', 
                            testimoni_ISI='$testimoniISI', 
                            testimoni_NAMA='$testimoniNAMA', 
                            testimoni_KOTANEGARA='$testimoniKOTANEGARA' 
                        WHERE testimoni_ID='$testimoniID'";
    }

    if (mysqli_query($conn, $updateQuery)) {
        header("Location: testimonial.php");
        exit;
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Testimonial</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
</head>
<body>

<!-- Membuat form input data provinsi -->
<div class="row">
    <div class="col-1"></div>
    <div class="col-10">
        <h1>Edit Testimonial</h1> 
        <p>Berita tentang Testimonial wisata di Indonesia</p>
        <form method="POST" enctype="multipart/form-data">
            <div class="row mb-3 mt-5">
                <label for="testimoniID" class="col-sm-2 col-form-label">Kode Testimonial</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="testimoni_ID" name="inputID" 
                    value="<?php echo isset($row_edit['testimoni_ID']) ? $row_edit['testimoni_ID'] : ''; ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label for="testimoniJUDUL" class="col-sm-2 col-form-label">Judul Testimonial</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="testimoniJUDUL" name="inputJUDUL" 
                    value="<?php echo isset($row_edit['testimoni_JUDUL']) ? $row_edit['testimoni_JUDUL'] : ''; ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label for="testimoniISI" class="col-sm-2 col-form-label">Isi Testimonial</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="testimoniISI" name="inputISI" 
                    value="<?php echo isset($row_edit['testimoni_ISI']) ? $row_edit['testimoni_ISI'] : ''; ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label for="testimoniNAMA" class="col-sm-2 col-form-label">Nama Testimonial</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="testimoniNAMA" name="inputNAMA" 
                    value="<?php echo isset($row_edit['testimoni_NAMA']) ? $row_edit['testimoni_NAMA'] : ''; ?>">
                </div>
            </div>
            <div class="row mb-3">
                <label for="testimoniKOTANEGARA" class="col-sm-2 col-form-label">Kota Negara </label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="testimoniKOTANEGARA" name="inputKOTANEGARA" 
                    value="<?php echo isset($row_edit['testimoni_KOTANEGARA']) ? $row_edit['testimoni_KOTANEGARA'] : ''; ?>">
                </div>
            </div>

            <!-- Input file -->
            <div class="form-group row mb-3">
                <label for="file" class="col-sm-2 col-form-label">Foto testimonial</label>
                <div class="col-sm-10">
                    <input type="file" class="form-control" id="file" name="fototestimonial">
                    <p class="help-block">Unggah Foto Testimonial</p>
                </div>
            </div>
            <!-- End input file -->

            <div class="form-group row">
                <div class="col-sm-2"></div>
                <div class="col-sm-10">
                    <input type="submit" class="btn btn-success" value="Update" name="update">
                    <input type="reset" class="btn btn-danger" value="Batal">
                </div>
            </div>
        </form>

        <!-- Form pencarian data -->
        <form method="POST">
            <div class="form-group row mt-5">
                <label for="search" class="col-sm-2">Cari judul testimonial</label>
                <div class="col-sm-6">
                    <input type="text" name="search" class="form-control" id="search"
                    value="<?php if (isset($_POST['search'])) { echo $_POST['search']; } ?>" placeholder="Cari judul testimonial">
                </div>
                <input type="submit" name="kirim" value="Cari" class="col-sm-1 btn btn-primary">
            </div>
        </form>

        <table class="table table-striped table-success table-hover table-responsive mt-5">
            <thead class="table-info">
                <tr>
                    <th>Kode Testimonial</th>
                    <th>Judul Testimonial</th>
                    <th>Isi Testimonial</th>
                    <th>Nama Testimonial</th>
                    <th>Kota Negara </th>
                    <th>Foto Testimonial</th>
                    <th colspan="2">Aksi</th>
                </tr>
            </thead>

            <tbody>
                <!-- Menampilkan data dari tabel provinsi -->
                <?php
                if (isset($_POST['kirim'])) {
                    $search = $_POST['search'];
                    $query = mysqli_query($conn, "SELECT * FROM testimoni WHERE testimoni_JUDUL LIKE '%$search%'");
                } else {
                    $query = mysqli_query($conn, "SELECT * FROM testimoni");
                }

                if ($query && mysqli_num_rows($query) > 0) {
                    while ($row = mysqli_fetch_array($query)) {
                        ?>
                        <tr class="table-danger">
                            <td><?php echo $row['testimoni_ID']; ?></td>
                            <td><?php echo $row['testimoni_JUDUL']; ?></td>
                            <td><?php echo $row['testimoni_ISI']; ?></td>
                            <td><?php echo $row['testimoni_NAMA']; ?></td>
                            <td><?php echo $row['testimoni_KOTANEGARA']; ?></td>
                            <td>
                                <?php if (empty($row['testimoni_FOTO'])) { ?>
                                    <img src='images/default.png' width='88' />
                                <?php } else { ?>
                                    <img src="images/<?php echo $row['testimoni_FOTO']; ?>" width="88" class="img-responsive" />
                                <?php } ?>
                            </td>
                            <td>
                                <a href="testimonial-edit.php?ubahtestimonial=<?php echo $row['testimoni_ID']; ?>" class="btn btn-success btn-sm" title="EDIT">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                            </td>
                            <td>
                                <a href="testimonial-hapus.php?hapustestimonial=<?php echo $row['testimoni_ID']; ?>" class="btn btn-danger btn-sm" title="HAPUS">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php
                    }
                } else {
                    ?>
                    <tr>
                        <td colspan="5" class="text-center">Data tidak tersedia</td>
                    </tr>
                    <?php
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

</body>
</html>
