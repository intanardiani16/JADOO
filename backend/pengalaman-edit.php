<!DOCTYPE html>
<html>

<?php
ob_start();
session_start();
if(!isset($_SESSION['admin_USER']))
header("location:login.php");
?>

  <?php include "include\head.php";?>
    <body class="sb-nav-fixed">
        <?php include "include\menunav.php";?>

        <div id="layoutSidenav">
            <?php include "include\menu.php";?>

            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">

<?php 
ob_start();
/**Memanggil koneksi ke MySQL */
include("includes/config.php");

/** menerima data yang akan diubah */
$judul = $_GET["ubahpengalaman"];
$edit = mysqli_query($conn, "SELECT * FROM pengalaman WHERE JUDUL_TRAVEL='$judul'");
$row_edit = mysqli_fetch_array($edit);

/** Mengecek apakah tombol simpan sudah di pilih/klik atau belum */
if (isset($_POST['ubah']))
{
    $judul = $_POST['inputJUDUL'];
    $subjudul = $_POST['inputSUBJUDUL'];
    $keterangan = $_POST['inputKETERANGAN'];
    $video = $_POST['inputVIDEO'];
    $namafoto = $_FILES['fotopengalaman']['name']; /** untuk menampung data foto atau gambar */
    $file_tmp = $_FILES['fotopengalaman']['tmp_name'];
    $file_size = $_FILES['fotopengalaman']['size'];
    $max_size = 2 * 1024 * 1024;    // Maksimum 2MB

   // Cek ukuran file
    if ($file_size > $max_size) {
      echo "<script>alert('Ukuran file terlalu besar, maksimal 2MB.');</script>";
    } else {
      // Simpan file ke folder 'images' jika ukuran valid 
    move_uploaded_file($file_tmp, 'images/' .$namafoto);

    if ($namafoto == "") {
        mysqli_query($conn, "UPDATE pengalaman SET SUB_JUDUL='$subjudul', KETERANGAN='$keterangan', LINK_VIDEO='$video' WHERE JUDUL_TRAVEL='$judul'");
    } else {
        mysqli_query($conn, "UPDATE pengalaman SET SUB_JUDUL='$subjudul', KETERANGAN='$keterangan', LINK_VIDEO='$video' WHERE JUDUL_TRAVEL='$judul'");
    }

    header("location: pengalaman.php");
    }
}
ob_end_flush(); 
?>


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
</head>
<body>




<!-- membuat form input data kategori -->
<div class="row">
<div class="col-1"></div>
<div class="col-10">
<h1>Edit Pengalaman Wisata</h1>
<p>Pengalaman tentang Wisata Anda</p>
<form method="POST" enctype="multipart/form-data">
  <div class="row mb-3">
    <label for="JUDUL_TRAVEL" class="col-sm-2 col-form-label">Judul</label>
    <div class="col-sm-10">
      <input type="text" class="form-control" id="JUDUL_TRAVEL" name="inputJUDUL" value="<?php echo $row_edit["JUDUL_TRAVEL"]?>">
    </div>
  </div>
  <div class="row mb-3">
    <label for="SUB_JUDUL" class="col-sm-2 col-form-label">Subjudul</label>
    <div class="col-sm-10">
      <input type="text" class="form-control" id="SUB_JUDUL" name="inputSUBJUDUL" value="<?php echo $row_edit["SUB_JUDUL"]?>">
    </div>
  </div>
  <div class="row mb-3">
    <label for="KETERANGAN" class="col-sm-2 col-form-label">Keterangan</label>
    <div class="col-sm-10">
      <input type="text" class="form-control" id="KETERANGAN" name="inputKETERANGAN" value="<?php echo $row_edit["KETERANGAN"]?>">
    </div>
  </div>
  <div class="row mb-3">
    <label for="LINK_VIDEO" class="col-sm-2 col-form-label">Link Video Youtube</label>
    <div class="col-sm-10">
      <input type="text" class="form-control" id="LINK_VIDEO" name="inputVIDEO" value="<?php echo $row_edit["LINK_VIDEO"]?>">
    </div>
  </div>

  <!-- input file -->
  <div class="form-group row mb-3">
    <label for="file" class="col-sm-2 col-form-label">Foto</label>
    <div class="col-sm-10">
      <input type="file" class="form-control" id="file" name="fotopengalaman" value="<?php echo $row_edit["FOTO_TRAVEL"]?>">
      <p class="help-block">Unggah Foto</p>
    </div>
  </div>
  <!-- end input file -->

  <div class="form-group row">
    <div class="col-sm-2"></div>
        <div class="col-sm-10">
            <input type="submit" class="btn btn-success" value="Update" name="ubah">
            <input type="reset" class="btn btn-danger" value="Batal" onclick="window.location.href='pengalaman.php';">
        </div>
    </div>

</form>

<!-- form pencarian data -->
<form method="POST">
  <div class="form-group row mt-5">
    <label for="search" class="col-sm-2">Cari Judul</label>
    <div class="col-sm-6">
      <input type="text" name="search" class="form-control" id="search" 
      value="<?php if(isset($_POST["search"]))
      {echo $_POST["search"];}?>" placeholder="Cari Judul">
    </div>
    <input type="submit" name="kirim" value="Cari" class="col-sm-1 btn btn-primary">
  </div>
</form>
<!-- end form pencarian data -->

<table class="table table-striped table-success table-hover mt-5">
<!-- membuat judul -->
    <tr class="info">
        <th>Judul</th>
        <th>Subjudul</th>
        <th>Keterangan</th>
        <th>Video</th>
        <th>Foto Kategori</th>
        <th colspan="2">Aksi</th>
    </tr>

<!-- menampilkan data dari tabel kategori -->
    <?php { 
        /* pencarian data */
        if (isset($_POST["kirim"]))
        {
            $search = $_POST["search"];
            $query = mysqli_query($conn, "select * from pengalaman where JUDUL_TRAVEL like '%" .$search."%'");
        }else
        {
            $query = mysqli_query($conn, "select * from pengalaman");
        }
        /* end pencarian data */
        
    ?>
    <?php while ($row = mysqli_fetch_array($query))
        { ?>
            <tr class="danger">
                <td><?php echo $row['JUDUL_TRAVEL']; ?> </td>
                <td><?php echo $row['SUB_JUDUL']; ?> </td>
                <td><?php echo $row['KETERANGAN']; ?> </td>
                <td><?php echo $row['LINK_VIDEO']; ?> </td>
                <td>
                  <?php if ($row['FOTO_TRAVEL']==""){echo "<img src='images/noimage.png' width='88'/>";} else {?> 
                  <img src="images/<?php echo $row['FOTO_TRAVEL'] ?>" width="88" class="img-responsive" />
                  <?php }?>
                </td>
                <td>
    <div class="d-flex">
        <a href="pengalaman-edit.php?ubahpengalaman=<?php echo $row["JUDUL_TRAVEL"]; ?>" class="btn btn-success btn-sm me-2" title="EDIT">
            <i class="bi bi-pencil-square"></i>
        </a>
        <a href="pengalaman-hapus.php?hapuspengalaman=<?php echo $row["JUDUL_TRAVEL"]; ?>" class="btn btn-danger btn-sm" title="HAPUS">
            <i class="bi bi-trash"></i>
        </a>
    </div>
</td>
            </tr>
    <?php } ?>
    <?php }?>
    </table>

</div>
<div class="col-1"></div>
</div>

</body>

</main>
<?php include "include/footer.php";?>
</div>
</div>
<?php include "include/jsscript.php";?>

<?php
ob_end_flush();
?>

</html>
