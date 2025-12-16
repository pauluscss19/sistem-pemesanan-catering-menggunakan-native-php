<?php
$host = "localhost";   
$user = "root";        
$pass = "";            
$db   = "aroha_catering"; 

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

define('ADMIN_NAME', 'AdminArohaCateringg');        // ganti
define('ADMIN_EMAIL', 'aroha.cateringg@gmail.com');   // ganti
define('ADMIN_NOTELP', '087859889780');   // ganti
define('ADMIN_PASSWORD', 'khususadminsajaoke'); // ganti (lebih kuat)

?>
