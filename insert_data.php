<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once 'koneksi.php';

// Ambil data JSON yang dikirim ESP32
$data_json = file_get_contents("php://input");
$data = json_decode($data_json, true);

$respon = array();

if ($data === null) {
    $respon['status'] = 'gagal';
    $respon['pesan'] = 'Format JSON salah';
    echo json_encode($respon);
    exit;
}

// Cek apakah semua field termasuk anomaliLevel sudah ada
if (isset($data['suhu_udara'], $data['kelembapan'], $data['kekeruhan'], $data['tds'], $data['suhu_air'], $data['ph'], $data['anomaliLevel'])) {
    
    // Samakan nama variabel dengan yang di query
    $suhu_u  = mysqli_real_escape_string($koneksi, $data['suhu_udara']);
    $lembab  = mysqli_real_escape_string($koneksi, $data['kelembapan']);
    $keruh   = mysqli_real_escape_string($koneksi, $data['kekeruhan']);
    $tds     = mysqli_real_escape_string($koneksi, $data['tds']);
    $suhu_a  = mysqli_real_escape_string($koneksi, $data['suhu_air']);
    $ph      = mysqli_real_escape_string($koneksi, $data['ph']);
    $anomali = mysqli_real_escape_string($koneksi, $data['anomaliLevel']); // Ambil data anomali

    // Query SQL (Pastikan nama kolom di database sesuai)
    $sql = "INSERT INTO tb_sensor (suhu_udara, kelembapan, kekeruhan, tds, suhu_air, ph, anomaliLevel) 
            VALUES ('$suhu_u', '$lembab', '$keruh', '$tds', '$suhu_a', '$ph', '$anomali')";
            
    if (mysqli_query($koneksi, $sql)) {
        $respon['status'] = 'sukses';
        $respon['pesan'] = 'Data & Anomali berhasil disimpan';
    } else {
        $respon['status'] = 'gagal';
        $respon['pesan'] = 'Database Error: ' . mysqli_error($koneksi);
    }
} else {
    $respon['status'] = 'gagal';
    $respon['pesan'] = 'Data tidak lengkap (anomaliLevel mungkin belum dikirim)';
}

echo json_encode($respon);
?>