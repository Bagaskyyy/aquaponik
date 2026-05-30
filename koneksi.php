<?php
//konfigurasi koneksi database
$host = 'localhost'; 
$user = 'root'; //username default database
$password = ''; //password default 
$database ='aquaponik_db'; //nama database

//koneksi
$koneksi = new mysqli($host, $user, $password, $database, 3307);

//cek koneksi
if($koneksi->connect_error) {
//jika gagal, hentikan program dan menampilkan pesan error
die("Koneksi gagal: " . $koneksi->connect_error);
}
//echo "koneksi berhasil";
?>