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
                            <li class="breadcrumb-item active">Identitas Mahasiswa</li>
                        </ol>

<?php
include("includes/config.php");

if (isset($_POST['Simpan'])) {
    $nama = $_POST['inputNAMA'];
    $nim = $_POST['inputNIM'];
    $keterangan = $_POST['inputKETERANGAN'];

    $namafoto = $_FILES['fotoidentitas']['name'];
    $file_tmp = $_FILES['fotoidentitas']['tmp_name'];
    $file_size = $_FILES['fotoidentitas']['size'];
    $max_size = 2 * 1024 * 1024; // Maksimum 2MB

    if ($file_size > $max_size) {
        echo "<script>alert('Ukuran file terlalu besar, maksimal 2MB.');</script>";
    } else {
        move_uploaded_file($file_tmp, 'images/' . $namafoto);
        $query = "INSERT INTO identitas (nama, nim, keterangan, foto) VALUES ('$nama', '$nim', '$keterangan', '$namafoto')";
        
        if (mysqli_query($conn, $query)) {
            // header("Location: identitas.php");
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    }
}

$query = mysqli_query($conn, "SELECT * FROM identitas");

?>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Identitas</title>

    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.9/css/select2.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
<div class="row">
    <div class="col-1"></div>
    <div class="col-10">
        <h1>Input Identitas</h1>
        <p>Identitas Tentang Mahasiswa</p>

        <form method="POST" enctype="multipart/form-data">
            <div class="row mb-3 mt-5">
                <label for="nama" class="col-sm-2 col-form-label">Nama Mahasiswa</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="nama" name="inputNAMA" placeholder="Nama Mahasiswa">
                </div>
            </div>
            <div class="row mb-3">
                <label for="nim" class="col-sm-2 col-form-label">NIM</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="nim" name="inputNIM" placeholder="NIM">
                </div>
            </div>
            <div class="row mb-3">
                <label for="keterangan" class="col-sm-2 col-form-label">Keterangan</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="keterangan" name="inputKETERANGAN" placeholder="Keteragan">
                </div>
            </div>

            <!-- Input Foto -->
            <div class="form-group row mb-3">
                <label for="file" class="col-sm-2 col-form-label">Foto Identitas</label>
                <div class="col-sm-10">
                    <input type="file" class="form-control" id="file" name="fotoidentitas">
                    <p class="help-block"> Unggah Foto</p>
                </div>
            </div>

            <!-- Tombol Simpan dan Batal -->
            <div class="form-group row">
                <div class="col-sm-2"></div>
                <div class="col-sm-10">
                    <input type="submit" class="btn btn-success" value="Simpan" name="Simpan">
                    <input type="reset" class="btn btn-danger" value="Batal">
                </div>
            </div>
        </form> <br>

        <h1>Output Identitas</h1>

        <!-- Form Pencarian -->
        <form method="POST">
            <div class="form-group row mt-5">
                <label for="search" class="col-sm-2">Cari Nama </label>
                <div class="col-sm-6">
                    <input type="text" name="search" class="form-control" id="search" placeholder="Cari nama">
                </div>
                <input type="submit" name="kirim" value="Cari" class="col-sm-1 btn btn-primary">
            </div>
        </form> 

        <!-- Tabel Kabupaten -->
        <table class="table table-striped table-success table-hover table-responsive mt-5">
            <thead class="table-info">
                <tr class="info">
                    <th>Nama Mahasiswa</th>
                    <th>NIM</th>
                    <th>Keterangan</th>
                    <th>Foto Identitas</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
    <?php 
    // Pencarian data
    if (isset($_POST["kirim"])) {
        $search = $_POST["search"];
        $query = mysqli_query($conn, "SELECT * FROM identitas WHERE nama LIKE '%" . $search . "%'");
    } else {
        $query = mysqli_query($conn, "SELECT * FROM identitas");
    }

    // Periksa apakah query berhasil
    if ($query && mysqli_num_rows($query) > 0) {
        while ($row = mysqli_fetch_assoc($query)) {
            // Mengambil data baris demi baris dari database
    ?>
            <tr class="table-danger">
                <td><?php echo $row['nama']; ?></td>
                <td><?php echo $row['nim']; ?></td>
                <td><?php echo $row['keterangan']; ?></td>
                <td>
                    <?php if (empty($row['foto'])) { ?>
                        <img src='images/default.png' width='88' />
                    <?php } else { ?>
                        <img src="images/<?php echo $row['foto'] ?>" width="88" class="img-responsive" />
                    <?php } ?>
                </td>
                <td>
                    <a href="identitas-edit.php?ubahidentitas=<?php echo $row["nama"]; ?>" class="btn btn-success btn-sm" title="EDIT">
                        <i class="bi bi-pencil-square"></i>
                    </a>
                    <a href="identitas-hapus.php?hapusidentitas=<?php echo $row["nama"]; ?>" class="btn btn-danger btn-sm" title="HAPUS">
                        <i class="bi bi-trash"></i>
                    </a>
                </td>
            </tr>
    <?php 
        }
    } else { 
        // Jika tidak ada data
    ?>
        <tr>
            <td colspan="5" class="text-center">Data tidak ditemukan.</td>
        </tr>
    <?php 
    } 
    ?>
</tbody>

        </table>

    </div>
    <div class="col-1"></div>
</div>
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
