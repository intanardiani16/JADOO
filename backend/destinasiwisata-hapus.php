<?php
    include "includes/config.php";
    if(isset($_GET['hapusdestinasiwisata']))
    {
        $destinasiID = $_GET["hapusdestinasiwisata"];
        mysqli_query($conn, "DELETE FROM destinasiwisata
            WHERE destinasi_ID = '$destinasiID'");
        echo "<script>alert('DATA BERHASIL DIHAPUS');
            document.location='destinasiwisata.php'</script>";
    }
?>