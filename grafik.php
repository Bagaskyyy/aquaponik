<?php
include_once 'koneksi.php';

// Menangkap filter tanggal jika ada
$filter_tgl = isset($_GET['tanggal']) ? $_GET['tanggal'] : '';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grafik Analisa - Bakalan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

        /* Chart Card Style */
        .chart-card {
            border: 1px solid #dee2e6 !important;
            border-radius: 15px;
            background: #ffffff;
            padding: 20px;
            height: 100%;
        }

        .chart-container {
            position: relative;
            height: 250px;
            width: 100%;
        }

        .filter-box {
            background-color: #f1f3f5;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
        }

        .btn-filter-custom {
            width: 100%;
            padding: 8px 15px;
            background-color: #008080;
            /* Warna Teal khas Bagas Design */
            color: #ffffff;
            border: none;
            border-radius: 7px;
            /* Membuat sudut lebih melengkung (modern) */
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            /* Transisi halus untuk semua efek */
            box-shadow: 0 4px 15px rgba(0, 128, 128, 0.2);
            /* Shadow tipis */
            display: flex;
            align-items: center;
            justify-content: center;
            text-transform: uppercase;
        }

        /* Efek saat kursor di atas tombol */
        .btn-filter-custom:hover {
            background-color: #006666;
            /* Warna sedikit lebih gelap */
            transform: translateY(-2px);
            /* Tombol sedikit naik */
            box-shadow: 0 6px 20px rgba(0, 128, 128, 0.3);
        }

        /* Efek saat tombol diklik */
        .btn-filter-custom:active {
            transform: translateY(0);
            box-shadow: 0 2px 10px rgba(0, 128, 128, 0.2);
        }

        /* RESET */
        .btn-filter-custom-reset {
            width: 100%;
            padding: 7px 15px;
            /* Sesuaikan sedikit agar tingginya sama dengan tombol Filter */
            background-color: #ffffff;
            color: #008080;

            /* Perbaikan border agar muncul garis ijo */
            border: 2px solid #008080;

            border-radius: 7px;
            /* Disamakan 12px agar serasi dengan tombol Filter */
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 128, 128, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            text-transform: uppercase;
            text-decoration: none;
        }

        /* Efek Hover: Warnanya jadi kebalik (Invert) */
        .btn-filter-custom-reset:hover {
            background-color: #008080;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 128, 128, 0.2);
        }

        /* Efek Klik */
        .btn-filter-custom-reset:active {
            transform: translateY(0);
        }

        /* END RESET */

        /* Media Query Khusus HP */
        @media (max-width: 576px) {
            .nav-pills {
                flex-direction: column;
                width: 100%;
            }

            .nav-pills .nav-link {
                width: 100%;
                margin: 5px 0;
            }

            .main-card {
                padding: 20px !important;
            }

            .bg-light {
                position: center;
            }

            .info-badge {
                display: block !important;
                width: 100%;
                text-align: center;
                white-space: normal;
                /* Supaya teks otomatis turun kalau layar HP sangat kecil */
                padding: 8px !important;
                /* Biar lebih gemuk dan enak dilihat di HP */
            }

            .btn-filter-custom {
                padding: 8px;
                font-size: 15px;
            }

            .btn-filter-custom-reset {
                padding: 8;
                font-size: 15px;
            }
        }
    </style>
</head>

<body>
    <?php include 'navbar.php'; ?>

    <div class="container py-4">
        <div class="card main-card p-md-5 p-3">
            <h2 class="text-center fw-bold mb-1" style="color: #008080;">GRAFIK ANALISA</h2>
            <hr class="mb-4" style="border-top: 2px solid #008080; opacity: 1;">

            <ul class="nav nav-pills justify-content-center mb-5 mt-2">
                <li class="nav-item flex-fill">
                    <a class="nav-link" href="view.php"><i class="fas fa-home me-2"></i>Dashboard</a>
                </li>
                <li class="nav-item flex-fill">
                    <a class="nav-link" href="table.php"><i class="fas fa-table me-2"></i>Data Tabel</a>
                </li>
                <li class="nav-item flex-fill">
                    <a class="nav-link active" href="grafik.php"><i class="fas fa-chart-line me-2"></i>Grafik</a>
                </li>
            </ul>

            <div class="filter-box mb-4 p-4" style="background: #f1f3f5; border-radius: 15px;">
                <form action="" method="GET" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-secondary">FILTER TANGGAL</label>
                        <input type="date" name="tanggal" class="form-control" value="<?= $filter_tgl; ?>">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn-filter-custom">
                            <i class="fas fa-filter me-1"></i>FILTER
                        </button>
                    </div>
                    <?php if ($filter_tgl != ''): ?>
                        <div class="col-md-2">
                            <a href="grafik.php" class="btn-filter-custom-reset">
                                <i class="fa-solid fa-arrow-rotate-right me-1"></i>RESET
                            </a>
                        </div>
                    <?php endif; ?>
                    <div class="col-12 col-md text-center text-md-end mt-3 mt-md-0">
                        <span class="badge bg-light text-dark border p-2 info-badge">
                            <i class="fas fa-info-circle me-1 text-info"></i>
                            <?= $filter_tgl ? "Menampilkan data: $filter_tgl" : "Mode: Realtime (50 Data Terakhir)"; ?>
                        </span>
                    </div>
                </form>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="chart-card">
                        <h6 class="fw-bold mb-3"><i class="fas fa-thermometer-half me-2" style="color: #ff6b6b"></i>Suhu Udara (°C)</h6>
                        <div class="chart-container"><canvas id="chartSuhuU"></canvas></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="chart-card">
                        <h6 class="fw-bold mb-3"><i class="fas fa-tint me-2" style="color: #1ed58f"></i>Kelembapan (%)</h6>
                        <div class="chart-container"><canvas id="chartLembab"></canvas></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="chart-card">
                        <h6 class="fw-bold mb-3"><i class="fas fa-water me-2" style="color: #ff9a43"></i>Kekeruhan (NTU)</h6>
                        <div class="chart-container"><canvas id="chartKeruh"></canvas></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="chart-card">
                        <h6 class="fw-bold mb-3"><i class="fas fa-bolt me-2" style="color: #e648fb"></i>TDS (PPM)</h6>
                        <div class="chart-container"><canvas id="chartTDS"></canvas></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="chart-card">
                        <h6 class="fw-bold mb-3"><i class="fas fa-temperature-high me-2" style="color: #3fb8d6"></i>Suhu Air (°C)</h6>
                        <div class="chart-container"><canvas id="chartSuhuA"></canvas></div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="chart-card">
                        <h6 class="fw-bold mb-3"><i class="fas fa-vial me-2" style="color: #15af36"></i>pH Air</h6>
                        <div class="chart-container"><canvas id="chartPH"></canvas></div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <footer style="background-color: #008080; margin-top: 50px;">
        <div class="container-fluid py-3">
            <div class="text-center">
                <p class="text-white m-0"">
                Copyright 2026 | Aquaponik Bakalan
            </p>
        </div>
    </div>
</footer>

<script src=" https://code.jquery.com/jquery-3.6.0.min.js">
                    </script>
                    <script>
                        // Fungsi Helper untuk membuat grafik
                        function buildChart(id, label, color) {
                            return new Chart(document.getElementById(id), {
                                type: 'line',
                                data: {
                                    labels: [],
                                    datasets: [{
                                        label: label,
                                        data: [],
                                        borderColor: color,
                                        backgroundColor: color + '22',
                                        borderWidth: 2,
                                        fill: true,
                                        tension: 0.3,
                                        pointRadius: 2
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,
                                    plugins: {
                                        legend: {
                                            display: false
                                        }
                                    },
                                    scales: {
                                        x: {
                                            ticks: {
                                                maxRotation: 0,
                                                autoSkip: true,
                                                maxTicksLimit: 5
                                            }
                                        },
                                        y: {
                                            beginAtZero: false
                                        }
                                    }
                                }
                            });
                        }

                        // Inisialisasi semua 6 grafik
                        const cSuhuU = buildChart('chartSuhuU', 'Suhu Udara', '#ff6b6b');
                        const cLembab = buildChart('chartLembab', 'Kelembapan', '#3ee9a7');
                        const cKeruh = buildChart('chartKeruh', 'Kekeruhan', '#ff9a43');
                        const cTDS = buildChart('chartTDS', 'TDS', '#e648fb');
                        const cSuhuA = buildChart('chartSuhuA', 'Suhu Air', '#4ecdc4');
                        const cPH = buildChart('chartPH', 'pH', '#24ea4e');

                        function updateCharts() {
                            const urlParams = new URLSearchParams(window.location.search);
                            const tgl = urlParams.get('tanggal') || '';

                            $.getJSON('ambil_data.php?tanggal=' + tgl, function(data) {
                                if (data.length > 0) {
                                    const labels = data.map(i => i.waktu.split(' ')[1]); // Ambil Jam:Menit saja

                                    // Update data masing-masing grafik
                                    cSuhuU.data.labels = labels;
                                    cSuhuU.data.datasets[0].data = data.map(i => i.suhu_udara);
                                    cSuhuU.update('none');

                                    cLembab.data.labels = labels;
                                    cLembab.data.datasets[0].data = data.map(i => i.kelembapan);
                                    cLembab.update('none');

                                    cKeruh.data.labels = labels;
                                    cKeruh.data.datasets[0].data = data.map(i => i.kekeruhan);
                                    cKeruh.update('none');

                                    cTDS.data.labels = labels;
                                    cTDS.data.datasets[0].data = data.map(i => i.tds);
                                    cTDS.update('none');

                                    cSuhuA.data.labels = labels;
                                    cSuhuA.data.datasets[0].data = data.map(i => i.suhu_air);
                                    cSuhuA.update('none');

                                    cPH.data.labels = labels;
                                    cPH.data.datasets[0].data = data.map(i => i.ph);
                                    cPH.update('none');
                                }
                            });
                        }

                        // Interval update 5 detik hanya jika tidak sedang filter tanggal
                        const currentTgl = new URLSearchParams(window.location.search).get('tanggal');
                        if (!currentTgl) {
                            setInterval(updateCharts, 5000);
                        }
                        updateCharts();
                    </script>
</body>

</html>