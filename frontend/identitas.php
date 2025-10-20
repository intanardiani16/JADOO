<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Identitas Mahasiswa</title>
</head>
<body>
<?php
    include("../backend/includes/config.php"); // Sesuaikan dengan path Anda

    // Query untuk mengambil data dari tabel identitas
    $query = mysqli_query($conn, "SELECT * FROM identitas");

    // Periksa apakah ada data yang ditemukan
    if ($query && mysqli_num_rows($query) > 0) {
?>
    <div class="row justify-content-center">
        <?php
        // Looping melalui data hasil query
        while ($row = mysqli_fetch_assoc($query)) {
        ?>
        <div class="col-md-3 d-flex justify-content-center">
            <div class="test-item active text-center">
                <div class="client-item">
                    <img style="width: 150px; height: 150px;" class="border rounded-circle p-2 mx-auto mb-3"
                         src="../backend/images/<?php echo $row['foto'] ?: 'default.png'; ?>" alt="Tidak ada foto" />
                    <h4 class="text-secondary fw-medium">
                        <a class="link-900 text-decoration-none stretched-link" href="#!"><?php echo htmlspecialchars($row['nama']); ?></a>
                    </h4>
                    <span class="fs-1 fw-medium"><?php echo htmlspecialchars($row['nim']); ?></span>
                    <p class="mb-0 fw-medium"><?php echo htmlspecialchars($row['keterangan']); ?></p>
                </div>
            </div>
        </div>
        <?php
        } // Akhir loop while
        ?>
    </div>
<?php
    } else {
        echo "<p class='text-center'>Tidak ada data ditemukan.</p>";
    }
?>
</body>
</html>
