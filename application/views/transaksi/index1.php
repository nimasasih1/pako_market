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
                        <?php $current = $this->uri->segment(1); ?>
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

        <!-- Main Content -->
        <!-- Main Content -->
        <div class="content-wrapper" style="margin-left:250px; padding:20px;">
            <div class="row justify-content-start">
                <!-- Arsip Transaksi -->
                <div class="col-lg-5 col-md-6 col-12 mb-3">
                    <div class="box p-4 shadow-sm rounded">
                        <h5 class="mb-3">Arsip Transaksi (Sementara)</h5>
                        <div class="table-responsive" style="max-height:350px; overflow-y:auto;">
                            <table class="table table-sm table-striped table-bordered align-middle" id="arsipTable">
                                <thead class="table-dark text-center">
                                    <tr>
                                        <th>No</th>
                                        <th>Username</th>
                                        <th>Nama Barang</th>
                                        <th>Jumlah</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                        <div id="totalBelanja" class="mt-2"><strong>Total:</strong> 0</div>
                        <form method="post" action="<?= site_url('transaksi/store'); ?>" id="formTransaksi">
                            <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>"
                                value="<?= $this->security->get_csrf_hash(); ?>">
                            <input type="hidden" name="items_json" id="items_json">
                            <button type="submit" id="btnSimpanTransaksi" class="btn btn-success btn-sm mt-2">Simpan Transaksi</button>
                        </form>
                    </div>
                </div>

                <!-- Form Input Transaksi -->
                <div class="col-lg-5 col-md-6 col-12 mb-3">
                    <div class="box p-4 shadow-sm rounded">
                        <h5 class="mb-3">Input Transaksi</h5>
                        <form onsubmit="return false;">
                            <div class="mb-2">
                                <label class="form-label">Username</label>
                                <select id="id_anggota" name="username" class="form-select">
                                    <?php foreach ($users as $user): ?>
                                        <option value="<?= $user->username ?>"><?= $user->username ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-2">
                                <label class="form-label">Nama Barang</label>
                                <select id="kode_barang" class="form-select form-select-sm" required>
                                    <option value="">-- Pilih Barang --</option>
                                    <?php foreach ($barang as $b): ?>
                                        <option value="<?= $b->kode_barang; ?>"
                                            data-harga="<?= $b->harga; ?>"
                                            data-nama="<?= htmlspecialchars($b->nama_barang, ENT_QUOTES); ?>"
                                            data-stok="<?= $b->stok; ?>">
                                            <?= $b->nama_barang; ?> (<?= $b->kode_barang ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-6 mb-2">
                                    <label class="form-label">Stok</label>
                                    <input type="text" id="stok_barang" class="form-control form-control-sm" readonly>
                                </div>
                                <div class="col-6 mb-2">
                                    <label class="form-label">Harga</label>
                                    <input type="text" id="harga_barang" class="form-control form-control-sm" readonly>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-4 mb-2">
                                    <label class="form-label">Jumlah</label>
                                    <input type="number" id="qty" class="form-control form-control-sm" min="1" value="1" required>
                                </div>
                                <div class="col-6 mb-2">
                                    <label class="form-label">Subtotal</label>
                                    <input type="text" id="subtotal" class="form-control form-control-sm" readonly>
                                </div>
                            </div>

                            <button type="button" id="btnTambahArsip" class="btn btn-primary btn-sm mt-2">Tambah ke Arsip</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>


        <!-- Footer -->
        <footer class="main-footer" style="clear: both; padding: 15px 20px; background: #f8f9fa; border-top: 1px solid #dee2e6;">
            <div class="pull-right d-none d-sm-inline-block" style="margin-right: 20px;">
                <ul class="nav nav-primary nav-dotted nav-dot-separated justify-content-center justify-content-md-end">
                    <li class="nav-item"><a class="nav-link" href="#">FAQ</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Support</a></li>
                </ul>
            </div>
            &copy; <?= date('Y'); ?> EduAdmin. All Rights Reserved.
        </footer>
    </div>

    <!-- Vendors JS -->
    <script src="<?= base_url('pako/main-horizontal/js/vendors.min.js') ?>"></script>
    <script src="<?= base_url('pako/assets/icons/feather-icons/feather.min.js') ?>"></script>
    
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(window).on('load', function() {
            $('#loader').fadeOut();
            $('.wrapper').fadeIn();
        });

        $(document).ready(function() {
            const fmtIDR = new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0
            });
            let arsip = [];

            function updateBarangInfo() {
                const selected = $('#kode_barang').find(':selected');
                const harga = parseFloat(selected.data('harga')) || 0;
                const stok = parseInt(selected.data('stok')) || 0;
                const qty = parseInt($('#qty').val()) || 0;
                $('#harga_barang').val(fmtIDR.format(harga));
                $('#stok_barang').val(stok);
                $('#subtotal').val(fmtIDR.format(harga * qty));
            }

            $('#kode_barang').change(updateBarangInfo);
            $('#qty').on('input', updateBarangInfo);

            $('#btnTambahArsip').click(function() {
                const id_anggota = $('#id_anggota').val();
                const nama_anggota = $('#id_anggota').find(':selected').text();
                const kode = $('#kode_barang').val();
                const nama = $('#kode_barang').find(':selected').data('nama');
                const harga = parseFloat($('#kode_barang').find(':selected').data('harga')) || 0;
                const stok = parseInt($('#kode_barang').find(':selected').data('stok')) || 0;
                const qty = parseInt($('#qty').val()) || 1;

                if (!id_anggota) {
                    Swal.fire('Pilih User', 'Silakan pilih user terlebih dahulu', 'warning');
                    return;
                }
                if (!kode) {
                    Swal.fire('Pilih Barang', 'Silakan pilih barang terlebih dahulu', 'warning');
                    return;
                }
                if (qty <= 0 || qty > stok) {
                    Swal.fire('Jumlah tidak valid', 'Jumlah minimal 1 dan tidak melebihi stok', 'warning');
                    return;
                }

                const subtotal = harga * qty;
                arsip.push({
                    id_anggota,
                    nama_anggota,
                    kode,
                    nama,
                    harga,
                    qty,
                    subtotal
                });
                renderArsip();
                $('#kode_barang').val('');
                $('#qty').val(1);
                $('#harga_barang').val('');
                $('#stok_barang').val('');
                $('#subtotal').val('');
            });

            function renderArsip() {
                const $tb = $('#arsipTable tbody').empty();
                let total = 0;
                arsip.forEach((it, idx) => {
                    total += it.subtotal;
                    const tr = $('<tr>');
                    tr.append(`<td>${idx+1}</td>`);
                    tr.append(`<td>${it.nama_anggota}</td>`);
                    tr.append(`<td>${it.nama}</td>`);
                    tr.append(`<td>${it.qty}</td>`);
                    tr.append(`<td><button class="btn btn-sm btn-danger btn-hapus" data-idx="${idx}">Hapus</button></td>`);
                    $tb.append(tr);
                });

                let diskon = 0;
                if (total >= 1000000) {
                    diskon = total * 0.1;
                    Swal.fire('Diskon 10%', `Total belanja ${fmtIDR.format(total)} → diskon 10% diterapkan`, 'success');
                }

                const totalAkhir = total - diskon;
                $('#totalBelanja').html(`<strong>Total:</strong> ${fmtIDR.format(totalAkhir)}`);
            }

            $(document).on('click', '.btn-hapus', function() {
                const idx = parseInt($(this).data('idx'));
                if (!isNaN(idx)) {
                    arsip.splice(idx, 1);
                    renderArsip();
                }
            });

            $('#formTransaksi').submit(function() {
                if (arsip.length === 0) {
                    Swal.fire('Arsip kosong', 'Tambahkan minimal 1 item', 'warning');
                    return false;
                }
                $('#items_json').val(JSON.stringify(arsip));
                return true;
            });

            if ($('#kode_barang').val()) {
                updateBarangInfo();
            }
        });
    </script>
</body>

</html>