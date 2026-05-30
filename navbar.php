 <!-- NAVBAR -->

 <nav class="navbar-custom">
     <div class="nav-container d-flex justify-content-between align-items-center">
         <a href="view.php" class="nav-brand text-decoration-none">
             <i class="fas fa-fish-fins me-2"></i>AQUAPONIK BAKALAN
         </a>

         <div class="dropdown">
             <div class="notif-icon-box" id="notifDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer; position: relative;">
                 <i class="fas fa-bell"></i>
                 <span id="notif-count" class="notif-badge bg-danger" style="display: none; position: absolute; top: -2px; right: -2px; padding: 2px 6px; border-radius: 50%; color: white; font-size: 9px;">0</span>
             </div>

             <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-3" aria-labelledby="notifDropdown" style="width: 320px; border-radius: 12px; overflow: hidden;">
                 <li class="dropdown-header bg-light py-2 d-flex justify-content-between align-items-center">
                     <div>
                         <i class="fas fa-triangle-exclamation me-2 text-warning"></i>
                         <b>DETAIL ANOMALI</b>
                     </div>
                     <button type="button" class="btn-close" style="font-size: 0.7rem; cursor: pointer;" data-bs-dismiss="dropdown" aria-label="Close"></button>
                 </li>
                 <hr class="dropdown-divider m-0">
                 <div id="notif-content" style="max-height: 400px; overflow-y: auto; padding: 10px;">
                     <li class="text-center py-3 text-muted">Memuat data...</li>
                 </div>
             </ul>
         </div>
     </div>
 </nav>
 <style>
     /* Biar dropdown muncul di atas elemen lain */
     .dropdown-menu {
         z-index: 9999 !important;
     }

     /* Menghilangkan list-style bawaan di dalam content */
     #notif-content li {
         list-style: none;
     }

     /* Efek hover pada item notifikasi */
     .notif-item-detail {
         transition: 0.3s;
     }

     .notif-item-detail:hover {
         transform: scale(1.02);
     }
 </style>

 <!-- CSS NAVBAR -->
 <style>
     /* Container Utama Navbar */
     .navbar-custom {
         background-color: #008080;
         padding: 8px 0;
         color: white;
         position: sticky;
         top: 0;
         z-index: 1000;
         box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
     }

     .nav-container {
         max-width: 1150px;
         margin: 0 auto;
         display: flex;
         justify-content: space-between;
         align-items: center;
         padding: 0 20px;
     }

     /* Styling Brand/Tulisan Kiri */
     .nav-brand {
         font-weight: 600;
         color: white;
         text-decoration: none;
         font-size: 1.3rem;
         display: flex;
         align-items: center;
     }

     .nav-brand:hover {
         color: #e0f2f2;
     }

     /* Styling Ikon Lonceng */
     .nav-notif-wrapper {
         position: relative;
         cursor: pointer;
     }

     .notif-icon-box {
         width: 45px;
         height: 45px;
         display: flex;
         justify-content: center;
         align-items: center;
         border-radius: 7px;
         transition: 0.3s;
     }

     .notif-icon-box:hover {
         transform: scale(1.2);
     }

     .notif-icon-box i {
         font-size: 1.3rem;
     }

     /* Badge Angka Merah */
     .notif-badge {
         position: absolute;
         top: -2px;
         right: -2px;
         background-color: #ff4757;
         color: white;
         font-size: 0.7rem;
         padding: 2px 6px;
         border-radius: 50%;
         border: 2px solid #008080;
         font-weight: bold;
     }

     /* Dropdown Card Styling */
     .notif-dropdown-list {
         width: 320px;
         border: none;
         border-radius: 15px !important;
         padding: 10px !important;
         margin-top: 15px !important;
     }

     .notif-dropdown-list .dropdown-header {
         font-weight: bold;
         color: #333;
         padding: 10px 5px;
         border-bottom: 1px solid #eee;
         margin-bottom: 10px;
     }

     /* Media Query untuk HP */
     @media (max-width: 576px) {
         .nav-brand {
             font-size: 1rem;
         }

         .notif-icon-box {
             width: 38px;
             height: 38px;
         }
         
     }
 </style>



 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

 <script>
     $(document).ready(function() {
         // Jalankan pengecekan pertama kali saat halaman dibuka
         checkNotifications();

         // Event saat dropdown notifikasi ditutup
         $('#notifDropdown').on('hide.bs.dropdown', function() {
             let latestId = $(this).data('latest-id');
             if (latestId) {
                 // Tandai ID terakhir yang sudah dilihat
                 localStorage.setItem('lastSeenAnomaliId', latestId);
                 // Sembunyikan badge angka merah
                 $('#notif-count').hide();
             }
         });
         // Set interval agar mengecek otomatis setiap 5 detik (Realtime)
         setInterval(checkNotifications, 5000);

         function checkNotifications() {
             $.ajax({
                 url: 'get_notifikasi.php',
                 type: 'GET',
                 dataType: 'json',
                 success: function(data) {
                     updateNotifUI(data);
                 },
                 error: function() {
                     console.log("Gagal mengambil data notifikasi.");
                 }
             });
         }

         function updateNotifUI(data) {
             const notifCount = $('#notif-count');
             const notifContent = $('#notif-content');
             let html = '';

             // Ambil ID terakhir yang pernah dilihat dari memori browser
             let lastSeenId = localStorage.getItem('lastSeenAnomaliId') || 0;
             let newAnomaliCount = 0;

             if (data.details && data.details.length > 0) {
                 let latestId = data.details[0].id; // Data paling atas (terbaru)

                 data.details.forEach(item => {
                     // HITUNG: Hanya data yang ID-nya lebih besar dari lastSeenId yang nambah angka badge
                     if (parseInt(item.id) > parseInt(lastSeenId)) {
                         newAnomaliCount++;
                     }

                     // GAMBAR SEMUA: Tetap buat HTML untuk semua data agar list tidak kosong
                     let label = item.anomaliLevel == 2 ? "🚨 ANOMALI BERAT" : "⚠️ ANOMALI RINGAN";
                     let borderCol = item.anomaliLevel == 2 ? "#dc3545" : "#ffc107";
                     const cek = (val, min, max, unit) => {
                         let v = parseFloat(val);
                         return (v < min || v > max) ?
                             `<span style="color: #e74c3c; font-weight: bold;">❌ ${v}${unit}</span>` :
                             `<span style="color: #27ae60;">✅ ${v}${unit}</span>`;
                     };

                     html += `
            <li class="p-3 mb-3 shadow-sm" style="background: #ffffff; border-left: 5px solid ${borderCol}; border-radius: 10px; list-style: none;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge ${item.anomaliLevel == 2 ? 'bg-danger' : 'bg-warning text-dark'}" style="font-size: 10px;">${label}</span>
                    <small class="text-muted" style="font-size: 10px;">${item.waktu}</small>
                </div>
                <div class="row g-2" style="font-size: 11px;">
                    <div class="col-6">🌡️ <b>U:</b> ${cek(item.suhu_udara, 25, 35, '°C')}</div>
                    <div class="col-6">💧 <b>H:</b> ${cek(item.kelembapan, 60, 85, '%')}</div>
                    <div class="col-6">🌊 <b>A:</b> ${cek(item.suhu_air, 24, 30, '°C')}</div>
                    <div class="col-6">🧪 <b>pH:</b> ${cek(item.ph, 6.5, 16, '')}</div>
                    <div class="col-6">🌫️ <b>Krh:</b> ${cek(item.kekeruhan, 0, 1500, ' NTU')}</div>
                    <div class="col-6">📊 <b>TDS:</b> ${cek(item.tds, 200, 800, ' ppm')}</div>
                </div>
            </li>`;
                 });

                 // Simpan latestId ke element agar bisa diambil saat dropdown ditutup
                 $('#notifDropdown').data('latest-id', latestId);

             } else {
                 html = '<li class="text-center py-4 text-muted small">Semua Sensor Normal</li>';
             }

             // UPDATE BADGE: Angka merah hanya muncul jika ada yang benar-benar baru
             if (newAnomaliCount > 0) {
                 notifCount.text(newAnomaliCount).show();
             } else {
                 notifCount.hide();
             }

             // ISI LIST: Masukkan semua html yang sudah dibuat (isi tidak akan hilang)
             notifContent.html(html);
         }
     });
 </script>
 <!-- NAVBAE END -->