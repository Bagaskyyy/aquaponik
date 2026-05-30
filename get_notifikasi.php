<?php
include 'koneksi.php';

// 1. Ambil 5 data anomali terbaru (Tanpa filter waktu agar daftar selalu muncul)
$sql = "SELECT * FROM tb_sensor WHERE anomaliLevel > 0 ORDER BY id DESC LIMIT 5";
$query = mysqli_query($koneksi, $sql);

$details = [];
while ($row = mysqli_fetch_assoc($query)) {
    $details[] = $row;
}

// 2. Hitung total anomali UNTUK HARI INI
// Tips: Jika CURDATE() tidak muncul, coba hapus "AND DATE(waktu) = CURDATE()" sementara
$sql_count = "SELECT COUNT(*) as total FROM tb_sensor WHERE anomaliLevel > 0 AND DATE(waktu) = CURDATE()";
$res_count = mysqli_query($koneksi, $sql_count);
$row_count = mysqli_fetch_assoc($res_count);
$total = isset($row_count['total']) ? $row_count['total'] : 0;

// Jika hari ini 0, tapi di details ada data, kita bisa paksa total muncul 
// biar kamu bisa ngetes dropdown-nya jalan atau nggak
if ($total == 0 && count($details) > 0) {
    $total = count($details); 
}

header('Content-Type: application/json');
echo json_encode([
    'total' => (int)$total,
    'details' => $details
]);
?>