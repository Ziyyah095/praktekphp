<?php
$host = "127.0.0.1"; 
$user = "root";
$pass = "Mysqlku#0405";
$db = "ecommerce";

$conn =mysqli_connect($host, $user, $pass, $db);
if(!$conn){
    die("koneksi gagal;".mysqli_connect_error());
} else{
    echo"koneksi berhasil";
}
?>