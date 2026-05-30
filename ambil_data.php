<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF8");
include_once 'koneksi.php';

// Cek apakah ada kiriman filter tanggal dari grafik.php
$tanggal = isset($_GET['tanggal']) ? $_GET['tanggal'] : '';

if ($tanggal != '') {
    // MODE FILTER: Ambil semua data pada tanggal yang dipilih
    // Menggunakan DATE(waktu) agar mencocokkan hanya tanggalnya saja tanpa jam
    $sql = "SELECT * FROM tb_sensor WHERE DATE(waktu) = '$tanggal' ORDER BY id ASC";
} else {
    // MODE REALTIME: Ambil 50 data terbaru jika tidak ada filter
    $sql = "SELECT * FROM tb_sensor ORDER BY id DESC LIMIT 50";
}

$hasil = mysqli_query($koneksi, $sql);
$data_array = array();

while ($row = mysqli_fetch_assoc($hasil)) {
    $data_array[] = $row;
}

// KHUSUS MODE REALTIME: Kita balik urutannya (Reverse)
// Karena LIMIT 10 DESC mengambil data terbaru (misal id 100, 99, 98)
// Tapi Grafik butuh data urut dari kiri ke kanan (98, 99, 100)
if ($tanggal == '') {
    $data_array = array_reverse($data_array);
}

echo json_encode($data_array);
?>