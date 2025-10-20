<?php
    include "includes/config.php";
    if(isset($_GET['hapuskabupaten']))
    {
        $kabupatenID = $_GET["hapuskabupaten"];
        mysqli_query($conn, "DELETE FROM kabupaten
            WHERE kabupaten_ID = '$kabupatenID'");
        echo "<script>alert('DATA BERHASIL DIHAPUS');
            document.location='kabupaten.php'</script>";
    }
?>