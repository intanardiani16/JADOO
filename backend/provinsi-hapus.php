<?php
    include "includes/config.php";
    if(isset($_GET['hapusprovinsi']))
    {
        $provinsiID = $_GET["hapusprovinsi"];
        mysqli_query($conn, "DELETE FROM provinsi
            WHERE provinsi_ID = '$provinsiID'");
        echo "<script>alert('DATA BERHASIL DIHAPUS');
            document.location='provinsi.php'</script>";
    }
?>