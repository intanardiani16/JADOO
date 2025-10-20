<?php
if(!defined('aktif')) {
    die('anda tidak bisa akses langsung ke file ini');
    } else {
     /**Memanggil koneksi ke MySQL */
    include("..\backend\includes\config.php");
    $query = mysqli_query($conn, "select * from kategori");
    }
?>
 
<style>
footer {
    background-color: #34495e;
    color: #dcdcdc;
}
 
footer a {
    color: #1abc9c;
}
 
footer h4 {
    border-bottom: 1px solid white;
    padding-bottom: 5px;
    margin-bottom: 15px;
    color: #1abc9c;
}
 
footer ul {
    padding: 0;
    list-style: none;
}
 
footer li {
    margin-bottom: 10px;
    color: white;
}
 
footer p {
    margin-bottom: 0;
}
</style>
 
<footer class="bg-dark text-light py-5">
    <div class="container">
        <div class="row">
         
            <div class="col-md-4">
                <h4>pesonajawa.com</h4>
                <ul class="list-unstyled">
                    <li class="text-light">Wisata Jawa Mempesona</li>
                </ul>
                <h4>Pariwisata Solo</h4>
                <h4>Download SLIP App</h4>
            </div>
           
            <div class="col-md-4">
                <h4>KATEGORI</h4>
                <?php if (mysqli_num_rows($query) > 0) {?>
                <?php while($row=mysqli_fetch_array($query)) {?>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-light text-decoration-none"><?php echo $row['kategori_NAMA']?></a></li>
                </ul>
                <?php }} ?>
            </div>
           
            <div class="col-md-4">
                <h4>Contact Us</h4>
                <p class="text-light">admin@pesonajawa.com</p>
            </div>
        </div>
    </div>
</footer>
 
<?php ?>
 
 