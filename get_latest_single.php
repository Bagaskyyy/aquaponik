<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF8");
include_once 'koneksi.php';

// Ambil hanya 1 data paling baru
$sql = "SELECT * FROM tb_sensor ORDER BY id DESC LIMIT 1";
$hasil = mysqli_query($koneksi, $sql);

if (mysqli_num_rows($hasil) > 0) {
    echo json_encode(mysqli_fetch_assoc($hasil));
} else {
    echo json_encode(["status" => "kosong"]);
}
?>