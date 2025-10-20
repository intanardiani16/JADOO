<?php
    include "includes/config.php";
    if(isset($_GET['hapusbooking']))
    {
        $booking_ID = $_GET["hapusbooking"];
        mysqli_query($conn, "DELETE FROM booking
            WHERE booking_ID = '$booking_ID'");
        echo "<script>alert('DATA BERHASIL DIHAPUS');
            document.location='booking.php'</script>";
    }
?>