<?php
    include "includes/config.php";
    if(isset($_GET['hapustestimonial']))
    {
        $testimoniID = $_GET["hapustestimonial"];
        mysqli_query($conn, "DELETE FROM testimoni
            WHERE testimoni_ID = '$testimoniID'");
        echo "<script>alert('DATA BERHASIL DIHAPUS');
            document.location='testimonial.php'</script>";
    }
?>