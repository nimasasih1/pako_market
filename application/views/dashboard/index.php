<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="<?= base_url('pako/images/favicon.ico') ?>">

    <title>EduAdmin - Dashboard MailBox</title>

    <!-- Vendors Style -->
    <link rel="stylesheet" href="<?= base_url('pako/main-horizontal/css/vendors_css.css') ?>">

    <!-- Style -->
    <link rel="stylesheet" href="<?= base_url('pako/main-horizontal/css/horizontal-menu.css') ?>">
    <link rel="stylesheet" href="<?= base_url('pako/main-horizontal/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('pako/main-horizontal/css/skin_color.css') ?>">
</head>

<body class="layout-top-nav light-skin theme-primary">
    <div class="wrapper">
        <div id="loader"></div>

        <!-- Header -->
        <header class="main-header">
            <div class="inside-header">
                <div class="d-flex align-items-center logo-box justify-content-start">
                    <a href="index.html" class="logo">
                        <div class="logo-lg">
                            <span class="light-logo"><img src="<?= base_url('pako/images/logo-dark-text.png') ?>" alt="logo"></span>
                            <span class="dark-logo"><img src="<?= base_url('pako/images/logo-light-text.png') ?>" alt="logo"></span>
                        </div>
                    </a>
                </div>
                <!-- Header Navbar -->
                <nav class="navbar navbar-static-top">
                    <div class="app-menu">
                        <ul class="header-megamenu nav">
                            <li class="btn-group nav-item d-none d-xl-inline-block">
                                <a href="contact_app_chat.html" class="waves-effect waves-light nav-link svg-bt-icon" title="Chat">
                                    <i class="icon-Chat"><span class="path1"></span><span class="path2"></span></i>
                                </a>
                            </li>
                            <li class="btn-group nav-item d-none d-xl-inline-block">
                                <a href="mailbox.html" class="waves-effect waves-light nav-link svg-bt-icon" title="Mailbox">
                                    <i class="icon-Mailbox"><span class="path1"></span><span class="path2"></span></i>
                                </a>
                            </li>
                            <li class="btn-group nav-item d-none d-xl-inline-block">
                                <a href="extra_taskboard.html" class="waves-effect waves-light nav-link svg-bt-icon" title="Taskboard">
                                    <i class="icon-Clipboard-check"><span class="path1"></span><span class="path2"></span><span class="path3"></span></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="navbar-custom-menu r-side">
                        <ul class="nav navbar-nav">
                            <li class="btn-group nav-item d-lg-inline-flex d-none">
                                <a href="#" data-provide="fullscreen" class="waves-effect waves-light nav-link full-screen" title="Full Screen">
                                    <i class="icon-Expand-arrows"><span class="path1"></span><span class="path2"></span></i>
                                </a>
                            </li>
                            <li class="dropdown user user-menu">
                                <a href="#" class="waves-effect waves-light dropdown-toggle" data-bs-toggle="dropdown" title="User">
                                    <i class="icon-User"><span class="path1"></span><span class="path2"></span></i>
                                </a>
                                <ul class="dropdown-menu animated flipInX">
                                    <li class="user-body">
                                        <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#profileModal"><i class="ti-user text-muted me-2"></i> <?= $this->session->userdata('username') ?> Profil</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item"
                                            href="<?= base_url('auth/logout') ?>"
                                            onclick="return confirm('Apakah Anda yakin ingin logout?');">
                                            <i class="ti-lock text-muted me-2"></i> Logout
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li>
                                <a href="#" data-toggle="control-sidebar" title="Setting" class="waves-effect waves-light">
                                    <i class="icon-Settings"><span class="path1"></span><span class="path2"></span></i>
                                </a>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </header>

        <!-- Sidebar Folders & Labels -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <div class="sidebar">
                <!-- Folders -->
                <div class="box">
                    <div class="box-header with-border">
                        <h4 class="box-title">Folders</h4>
                    </div>
                    <div class="box-body no-padding mailbox-nav">
                        <?php $current = $this->uri->segment(1); // Segmen pertama URL 
                        ?>
                        <ul class="nav nav-pills flex-column">
                            <li class="nav-item">
                                <a class="nav-link <?= $current == 'dashboard' ? 'active' : '' ?>" href="<?= base_url('dashboard/index') ?>">
                                    <i class="ion ion-ios-email-outline"></i>Beranda
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $current == 'barang' ? 'active' : '' ?>" href="<?= base_url('barang/index') ?>">
                                    <i class="ion ion-paper-airplane"></i>Produk
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $current == 'transaksi' && $this->uri->segment(2) == 'create' ? 'active' : '' ?>" href="<?= base_url('transaksi/create') ?>">
                                    <i class="ion ion-email-unread"></i>Transaksi
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $current == 'transaksi' && $this->uri->segment(2) == 'index' ? 'active' : '' ?>" href="<?= base_url('transaksi/index') ?>">
                                    <i class="ion ion-star"></i>Laporan Transaksi
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Modal Profil -->
        <div class="modal fade" id="profileModal" tabindex="-1" aria-labelledby="profileModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-sm modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="profileModalLabel">Profil User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <p><strong>Username:</strong> <?= $this->session->userdata('username'); ?></p>
                        <p><strong>Role:</strong> <?= $this->session->userdata('akses'); ?></p>
                    </div>
                    <div class="modal-footer">
                        <a href="<?= base_url('auth/logout') ?>" class="btn btn-danger btn-sm">Logout</a>
                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="content-wrapper" style="margin-left: 260px; padding: 20px;">
            <div class="row">

                <!-- Card Statistik -->
                <div class="col-md-3 col-sm-6 col-12 mb-3">
                    <div class="small-box bg-primary">
                        <div class="inner">
                            <h4><?= $jumlah_barang ?? 0; ?></h4>
                            <p>Jumlah Barang</p>
                        </div>
                        <div class="icon"><i class="fa fa-cubes"></i></div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6 col-12 mb-3">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h4><?= $jumlah_transaksi ?? 0; ?></h4>
                            <p>Jumlah Transaksi</p>
                        </div>
                        <div class="icon"><i class="fa fa-shopping-cart"></i></div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6 col-12 mb-3">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h4><?= $jumlah_anggota ?? 0; ?></h4>
                            <p>Jumlah Anggota</p>
                        </div>
                        <div class="icon"><i class="fa fa-users"></i></div>
                    </div>
                </div>

                <!-- Grafik Transaksi Harian -->
                <div class="content-wrapper" style="margin-left: -10px; padding: 20px;">
                    <div class="row">
                        <div class="col-12" style="width: 1000px; max-width: 100%;">
                            <div class="box">
                                <div class="box-header with-border d-flex justify-content-between align-items-center">
                                    <h3 class="box-title">Grafik Transaksi Harian</h3>
                                    <div>
                                        <label for="maxLimit" class="me-2">Batas Maksimum:</label>
                                        <input type="number" id="maxLimit" class="form-control d-inline-block" style="width:180px;">
                                    </div>
                                </div>
                                <div class="box-body">
                                    <canvas id="transaksiChart" height="500"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <footer class="main-footer" style="clear: both; padding: 15px 20px; background: #f8f9fa; border-top: 1px solid #dee2e6;">
                    <div class="pull-right d-none d-sm-inline-block" style="margin-right: 20px;">
                        <ul class="nav nav-primary nav-dotted nav-dot-separated justify-content-center justify-content-md-end">
                            <li class="nav-item"><a class="nav-link" href="javascript:void(0)">FAQ</a></li>
                            <li class="nav-item"><a class="nav-link" href="#">Purchase Now</a></li>
                        </ul>
                    </div>
                    <span>&copy; 2021 <a href="https://www.multipurposethemes.com/">Multipurpose Themes</a>. All Rights Reserved.</span>
                </footer>

                <!-- Vendor JS -->
                <script src="<?= base_url('pako/main-horizontal/js/vendors.min.js') ?>"></script>
                <script src="<?= base_url('pako/main-horizontal/js/pages/chat-popup.js') ?>"></script>
                <script src="<?= base_url('pako/assets/icons/feather-icons/feather.min.js') ?>"></script>
                <script src="<?= base_url('pako/assets/vendor_plugins/iCheck/icheck.js') ?>"></script>
                <script src="<?= base_url('pako/assets/vendor_plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js') ?>"></script>
                <script src="<?= base_url('pako/main-horizontal/js/pages/mailbox.js') ?>"></script>
                <script src="<?= base_url('pako/main-horizontal/js/pages/form-compose.js') ?>"></script>
                <script src="<?= base_url('pako/main-horizontal/js/jquery.smartmenus.js') ?>"></script>
                <script src="<?= base_url('pako/main-horizontal/js/menus.js') ?>"></script>
                <script src="<?= base_url('pako/main-horizontal/js/template.js') ?>"></script>

                <!-- ChartJS -->
                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

                <script>
                    const tanggalHarian = <?= json_encode($tanggal_harian ?? []); ?>;
                    const totalHarian = <?= json_encode($total_harian ?? []); ?>;

                    const savedMaxLimit = localStorage.getItem('maxLimit');
                    const maxLimitInput = document.getElementById('maxLimit');
                    // Menggunakan let agar bisa diubah
                    let batasMaksimum = savedMaxLimit ? parseFloat(savedMaxLimit) : 20000000; 
                    maxLimitInput.value = batasMaksimum;

                    const ctx = document.getElementById('transaksiChart').getContext('2d');
                    let transaksiChart; // Deklarasi variabel chart

                    function createOrUpdateChart() {
                        // 1. Hitung nilai maksimum dari data agar tahu tinggi maksimum grafik
                        const maxData = Math.max(...totalHarian, batasMaksimum);
                        // Targetkan sekitar 15 garis Y untuk resolusi yang lebih baik.
                        const targetSteps = 15; 
                        const stepSize = Math.ceil(maxData / targetSteps);
                        const finalStepSize = Math.max(1, stepSize); // Minimal 1

                        const dataConfig = {
                            labels: tanggalHarian,
                            datasets: [{
                                label: 'Total Nominal Transaksi',
                                data: totalHarian,
                                backgroundColor: totalHarian.map(v => v >= batasMaksimum ? 'rgba(255, 0, 0, 0.6)' : 'rgba(54, 162, 235, 0.6)'),
                                borderColor: totalHarian.map(v => v >= batasMaksimum ? 'rgba(255, 0, 0, 1)' : 'rgba(54, 162, 235, 1)'),
                                borderWidth: 1
                            }]
                        };

                        const optionsConfig = {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    // ✅ PERBAIKAN: Tetapkan nilai Max secara eksplisit
                                    max: maxData, 
                                    ticks: {
                                        // ✅ PERBAIKAN: Tetapkan stepSize hasil perhitungan
                                        stepSize: finalStepSize, 
                                        callback: function(value) {
                                            // Hanya tampilkan label untuk tick yang ada
                                            return 'Rp ' + value.toLocaleString('id-ID');
                                        }
                                    },
                                    grid: {
                                        color: 'rgba(180, 180, 180, 0.3)',
                                        drawBorder: true,
                                        lineWidth: 1
                                    }
                                }
                            },
                            plugins: {
                                legend: {
                                    display: true,
                                    position: 'top'
                                }
                            }
                        };
                        
                        // Cek apakah chart sudah ada
                        if (transaksiChart) {
                            // Update data dan options
                            transaksiChart.data = dataConfig;
                            transaksiChart.options = optionsConfig;
                            transaksiChart.update();
                        } else {
                            // Buat chart baru jika belum ada
                            transaksiChart = new Chart(ctx, {
                                type: 'bar',
                                data: dataConfig,
                                options: optionsConfig
                            });
                        }
                    }

                    // Panggil fungsi untuk inisialisasi chart
                    createOrUpdateChart(); 
                    
                    // Update warna & batas maksimum secara dinamis
                    maxLimitInput.addEventListener('input', function() {
                        batasMaksimum = parseFloat(this.value);
                        localStorage.setItem('maxLimit', batasMaksimum);

                        // Panggil fungsi update
                        createOrUpdateChart();
                    });
                </script>
            </div>
</body>

</html>