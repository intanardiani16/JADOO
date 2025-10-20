<?php
    include "includes/config.php";
    if(isset($_GET['hapuskecamatan']))
    {
        $kecamatanID = $_GET["hapuskecamatan"];
        mysqli_query($conn, "DELETE FROM kecamatan
            WHERE kecamatan_ID = '$kecamatanID'");
        echo "<script>alert('DATA BERHASIL DIHAPUS');
            document.location='kecamatan.php'</script>";
    }
?>