<?php
include_once 'koneksi.php';

// 1. Ambil Parameter Filter Tanggal
$filter_tgl = isset($_GET['tanggal']) ? $_GET['tanggal'] : '';

// 2. Pagination Logic
$limit = 25;
$page = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
$offset = ($page - 1) * $limit;

// 3. Bangun Query SQL berdasarkan Filter
if ($filter_tgl != '') {
    // Mode Filter: Ambil data pada tanggal tertentu
    $where_clause = "WHERE DATE(waktu) = '$filter_tgl'";
} else {
    // Mode Default: Semua data
    $where_clause = "";
}

// Query ambil data dengan limit dan offset
$sql = "SELECT * FROM tb_sensor $where_clause ORDER BY id DESC LIMIT $limit OFFSET $offset";
$hasil = mysqli_query($koneksi, $sql);

// 4. Hitung Total Data (juga harus ikut filter)
$total_query = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM tb_sensor $where_clause");
$total_data = mysqli_fetch_assoc($total_query)['total'];
$total_halaman = ceil($total_data / $limit);
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabel Analisa - Bakalan</title>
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

        /* Navbar */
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

        /* Tombol Elegant Kustom */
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
        /* Tabel Style */
        .table-container {
            border: 1px solid #dee2e6;
            border-radius: 15px;
            overflow: hidden;
            background: white;
        }

        .table thead {
            background-color: #008080;
        }

        .table th {
            text-align: center;
            background-color: #008080 !important;
            color: white !important;
            font-size: 0.8rem;
            text-transform: uppercase;
            padding: 15px;
            border: none;
        }

        .table td {
            text-align: center;
            padding: 12px 15px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f1f1;
            font-size: 0.9rem;
        }

        .page-link {
            color: #008080;
            border-radius: 5px;
        }

        .page-item.active .page-link {
            background-color: #008080;
            border-color: #008080;
        }

        .info-badge-table {
            display: inline-block;
            padding: 8px 15px;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 10px;
            font-size: 0.85rem;
            color: #444;
        }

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

            .info-badge-table {
                display: block;
                width: 100%;
                text-align: center;
                margin-top: 10px;
            }

            .btn-filter-custom {
                padding: 8px;
                font-size: 15px;
            }

            .btn-filter-custom-reset {
                padding: 8;
                font-size: 15px;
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
        }
    </style>
</head>

<body>

 <?php include 'navbar.php'; ?>

    <div class="container py-4">
        <div class="card main-card p-md-5 p-3">
            <h2 class="text-center fw-bold mb-1" style="color: #008080;">TABEL ANALISA</h2>
            <hr class="mb-4" style="border-top: 2px solid #008080; opacity: 1;">

            <ul class="nav nav-pills justify-content-center mb-5 mt-2">
                <li class="nav-item flex-fill"><a class="nav-link" href="view.php"><i class="fas fa-home me-2"></i>Dashboard</a></li>
                <li class="nav-item flex-fill"><a class="nav-link active" href="table.php"><i class="fas fa-table me-2"></i>Data Tabel</a></li>
                <li class="nav-item flex-fill"><a class="nav-link" href="grafik.php"><i class="fas fa-chart-line me-2"></i>Grafik</a></li>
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

                    <?php if ($filter_tgl != '') : ?>
                        <div class="col-md-2">
                            <a href="table.php" class="btn-filter-custom-reset">
                                <i class="fa-solid fa-arrow-rotate-right me-1"></i>RESET
                            </a>
                        </div>
                    <?php endif; ?>
                    <div class="col-12 col-md text-center text-md-end mt-3 mt-md-0">
                        <span class="badge bg-light text-dark border p-2 info-badge">
                            <i class="fas fa-info-circle me-1 text-info"></i>
                            <?= $filter_tgl ? "Menampilkan data: $filter_tgl" : "Mode: Menampilkan seluruh data"; ?>
                        </span>
                    </div>
                </form>
            </div>

            <div class="table-container shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th>Waktu</th>
                                <th>Suhu Udara</th>
                                <th>Kelembapan</th>
                                <th>Kekeruhan</th>
                                <th>TDS</th>
                                <th>Suhu Air</th>
                                <th>pH</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = $offset + 1;
                            if (mysqli_num_rows($hasil) > 0):
                                while ($row = mysqli_fetch_assoc($hasil)):
                            ?>
                                    <tr>
                                        <td class="text-center fw-bold text-secondary"><?= $no++; ?></td>
                                        <td class="text-nowrap small"><?= $row['waktu']; ?></td>
                                        <td><?= $row['suhu_udara']; ?>°C</td>
                                        <td><?= $row['kelembapan']; ?>%</td>
                                        <td><?= $row['kekeruhan']; ?> <small class="text-muted">NTU</small></td>
                                        <td><?= $row['tds']; ?> <small class="text-muted">PPM</small></td>
                                        <td><?= $row['suhu_air']; ?>°C</td>
                                        <td><?= $row['ph']; ?></td>
                                    </tr>
                                <?php
                                endwhile;
                            else:
                                ?>
                                <tr>
                                    <td colspan="8" class="py-5 text-center text-muted">Tidak ada data ditemukan untuk tanggal ini.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4 gap-3">
                <div class="text-secondary small">
                    Showing <?= min($offset + 1, $total_data); ?> to <?= min($offset + $limit, $total_data); ?> of <?= $total_data; ?> entries
                </div>
                <nav>
                    <ul class="pagination pagination-sm m-0">
                        <li class="page-item <?= ($page <= 1) ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?tanggal=<?= $filter_tgl; ?>&halaman=<?= $page - 1; ?>"><i class="fas fa-chevron-left"></i></a>
                        </li>
                        <?php for ($i = 1; $i <= $total_halaman; $i++): ?>
                            <?php if ($i == $page || ($i >= $page - 1 && $i <= $page + 1)): ?>
                                <li class="page-item <?= ($i == $page) ? 'active' : ''; ?>">
                                    <a class="page-link" href="?tanggal=<?= $filter_tgl; ?>&halaman=<?= $i; ?>"><?= $i; ?></a>
                                </li>
                            <?php endif; ?>
                        <?php endfor; ?>
                        <li class="page-item <?= ($page >= $total_halaman) ? 'disabled' : ''; ?>">
                            <a class="page-link" href="?tanggal=<?= $filter_tgl; ?>&halaman=<?= $page + 1; ?>"><i class="fas fa-chevron-right"></i></a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </div>

    <footer style="background-color: #008080; margin-top: 50px;">
        <div class="container-fluid py-3 text-center">
            <p class="text-white m-0 fw-bold" style="letter-spacing: 1px;">AQUAPONIK BAKALAN 2026</p>
        </div>
    </footer>

</body>

</html>