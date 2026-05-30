<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Aquaponik - Bakalan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
        }

        .main-card {
            margin-top: 25px;
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        /* Tambahkan atau update di bagian <style> */
       

        /* Card Sensor dengan Border Tipis */
        .card-sensor {
            border: 1px solid #dee2e6 !important;
            /* Border tipis abu-abu */
            border-radius: 15px;
            transition: 0.3s;
            background: #ffffff;
            cursor: pointer;
        }

        .card-sensor:hover {
            transform: translateY(-5px);
            border-color: #008080 !important;
            /* Berubah warna saat hover */
        }


        /* Circular Progress */
        .circle-container {
            position: relative;
            width: 140px;
            height: 140px;
            margin: 0 auto;
        }

        .circle-container svg {
            transform: rotate(-90deg);
            width: 140px;
            height: 140px;
        }

        .circle-bg {
            fill: none;
            stroke: #f1f1f1;
            stroke-width: 10;
        }

        .circle-progress {
            fill: none;
            stroke-width: 10;
            stroke-linecap: round;
            transition: stroke-dasharray 0.5s ease;
        }

        /* Update bagian .percentage di <style> */
        .percentage {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 1.2rem;
            /* Sesuaikan ukuran jika teks NTU/PPM terlalu besar */
            font-weight: bold;
            color: #333;
            text-align: center;
            /* Memastikan teks multi-baris tetap di tengah */
            width: 100%;
            /* Memastikan alignment bekerja maksimal */
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .sensor-label {
            font-weight: 700;
            color: #555;
            margin-top: 15px;
            text-transform: uppercase;
            font-size: 1rem;
        }

        /* Media Query Khusus HP */
        @media (max-width: 576px) {

            /* Full width di HP */
            .main-card {
                padding: 20px !important;
            }

            .col-6 {
                width: 100%;
            }

            /* Sensor jadi 1 kolom di HP */
            .badge {
                display: block !important;
                width: 100%;
                text-align: center;
                white-space: normal;
                /* Supaya teks otomatis turun kalau layar HP sangat kecil */
                padding: 8px !important;
                /* Biar lebih gemuk dan enak dilihat di HP */
            }
        }
    </style>
</head>

<body>

   
<style>
     /* Navbar Responsive */
     .nav-pills {
         gap: 10px;
     }

     .nav-pills .nav-link {
         border-radius: 50px;
         padding: 10px 25px;
         color: #008080;
         border: 2px solid #008080;
         transition: 0.3s;
         text-align: center;
     }

     .nav-link:hover {
         transform: translateY(-3px);
         background-color: #008080;
         color: white;
     }

     .nav-pills .nav-link.active {
         background-color: #008080;
         border-color: #008080;
         box-shadow: 0 4px 15px rgba(0, 128, 128, 0.3);
     }

     @media (max-width: 576px) {
         .nav-pills {
             flex-direction: column;
             width: 100%;
         }

         /* Tombol jadi ke bawah */
         .nav-pills .nav-link {
             width: 100%;
             margin: 5px 0;
         }
     }
 </style>

 <?php include 'navbar.php'; ?>
 
    <div class="container py-4 ">
        <div class="card main-card p-md-5 p-3 ">
            <h2 class="text-center fw-bold mb-1" style="color: #008080;">MONITORING AQUAPONIK</h2>
            <hr class="mb-4" style="border-top: 2px solid #008080; opacity: 1;">

            <ul class="nav nav-pills justify-content-center mb-5 mt-2" id="pills-tab">
                <li class="nav-item flex-fill">
                    <a class="nav-link active" href="view.php"><i class="fas fa-home me-2"></i>Dashboard</a>
                </li>
                <li class="nav-item flex-fill">
                    <a class="nav-link" href="table.php"><i class="fas fa-table me-2"></i>Data Tabel</a>
                </li>
                <li class="nav-item flex-fill">
                    <a class="nav-link" href="grafik.php"><i class="fas fa-chart-line me-2"></i>Grafik</a>
                </li>
            </ul>

            <div class="row g-4 justify-content-center">
                <?php
                // Daftar sensor: Judul, ID, Warna, Satuan, Max Value (untuk progress)
                $sensors = [
                    ["Suhu Udara", "suhu_u", "#ff6b6b", "°C", 50],
                    ["Kelembapan", "lembab", "#3ee9a7", "%", 100],
                    ["Kekeruhan", "keruh", "#ff9a43", " NTU", 3000],
                    ["TDS", "tds", "#e648fb", " PPM", 1000],
                    ["Suhu Air", "suhu_a", "#4ecdc4", "°C", 50],
                    ["pH Air", "ph", "#24ea4e", "", 14]
                ];

                foreach ($sensors as $s) : ?>
                    <div class="col-lg-4 col-md-6 col-6">
                        <a href="grafik.php" class="text-decoration-none">
                            <div class="card card-sensor p-4">
                                <div class="circle-container">
                                    <svg>
                                        <circle class="circle-bg" cx="70" cy="70" r="60"></circle>
                                        <circle id="circle_<?= $s[1]; ?>" class="circle-progress" cx="70" cy="70" r="60"
                                            style="stroke: <?= $s[2]; ?>; stroke-dasharray: 0, 377;"></circle>
                                    </svg>
                                    <div class="percentage" id="val_<?= $s[1]; ?>">0<?= $s[3]; ?></div>
                                </div>
                                <div class="sensor-label text-center"><?= $s[0]; ?></div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="text-center mt-5">
                <div class="badge bg-light text-dark border px-4 py-2">
                    <i class="far fa-clock me-1 text-info"></i> Last update: <span id="waktu_update">-</span>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function updateCircle(id, value, max) {
            let circle = document.getElementById('circle_' + id);
            let circumference = 2 * Math.PI * 60;
            let offset = circumference - (Math.min(value, max) / max) * circumference;
            circle.style.strokeDasharray = `${circumference - offset}, ${circumference}`;
        }

        function loadData() {
            $.getJSON('get_latest_single.php', function(data) {
                if (data.id) {
                    // Update Suhu Udara
                    $('#val_suhu_u').text(data.suhu_udara + '°C');
                    updateCircle('suhu_u', data.suhu_udara, 50);

                    // Update Kelembapan
                    $('#val_lembab').text(data.kelembapan + '%');
                    updateCircle('lembab', data.kelembapan, 100);

                    // Update Kekeruhan
                    $('#val_keruh').text(data.kekeruhan + ' NTU');
                    updateCircle('keruh', data.kekeruhan, 3000);

                    // Update TDS
                    $('#val_tds').text(data.tds + ' PPM');
                    updateCircle('tds', data.tds, 1000);

                    // Update Suhu Air
                    $('#val_suhu_a').text(data.suhu_air + '°C');
                    updateCircle('suhu_a', data.suhu_air, 50);

                    // Update pH
                    $('#val_ph').text(data.ph);
                    updateCircle('ph', data.ph, 14);

                    $('#waktu_update').text(data.waktu);
                }
            });
        }

        setInterval(loadData, 2000);
        loadData();
    </script>

    <footer style="background-color: #008080; margin-top: 50px; ">
        <div class="container-fluid py-3">
            <div class="text-center">
                <p class="text-white m-0"">
                Copyright 2026 | Aquaponik Bakalan
            </p>
        </div>
    </div>
</footer>

</body>

</html>