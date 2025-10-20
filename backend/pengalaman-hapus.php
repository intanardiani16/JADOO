<?php
    include "includes/config.php";
    if(isset($_GET['hapuspengalaman']))
    {
        $judul = $_GET["hapuspengalaman"];
        mysqli_query($conn, "DELETE FROM pengalaman
            WHERE JUDUL_TRAVEL = '$judul'");
        echo "<script>alert('DATA BERHASIL DIHAPUS');
            document.location='pengalaman.php'</script>";
    }
?>