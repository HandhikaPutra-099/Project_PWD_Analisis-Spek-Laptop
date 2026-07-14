<?php
$koneksi = mysqli_connect("localhost:8111","root","","analisis");

if(!$koneksi){
    die("Koneksi Error! ". mysqli_connect_error());
}

?>