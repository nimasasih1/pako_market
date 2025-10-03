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
                <!-- Box Inbox / List Barang -->
                <div class="col-xl-6 col-lg-10 col-12 mb-3">
                    <div class="box" style="padding: 20px; box-shadow: 0 0 10px rgba(0,0,0,0.1); border-radius: 8px;">
                        <div class="box-header with-border d-flex justify-content-between align-items-center mb-2">
                            <h4 class="box-title">Daftar Barang</h4>
                            <div class="d-flex gap-2">
                                <label class="me-2">Tampilkan
                                    <select id="limitSelect" class="form-select form-select-sm d-inline-block" style="width:auto;">
                                        <option value="5">5</option>
                                        <option value="10" selected>10</option>
                                        <option value="25">25</option>
                                    </select> data
                                </label>
                                <input type="text" id="searchBarang" placeholder="Cari..." class="form-control form-control-sm">
                            </div>
                        </div>
                        <div class="box-body" style="overflow-x: auto;"> <!-- Tambah scroll horizontal -->
                            <table id="tableBarang" class="table table-bordered table-striped" style="min-width:800px;"> <!-- Tambah min-width -->
                                <thead class="table-dark">
                                    <tr>
                                        <th style="width:50px;">No</th> <!-- Kolom nomor -->
                                        <th onclick="sortTable(1)">Kode Barang</th>
                                        <th onclick="sortTable(2)">Nama Barang</th>
                                        <th onclick="sortTable(3)">Harga</th>
                                        <th onclick="sortTable(4)">Stok</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($barang)): ?>
                                        <?php $no = 1;
                                        foreach ($barang as $b): ?>
                                            <tr>
                                                <td><?= $no++; ?></td> <!-- Nomor urut -->
                                                <td><?= $b->kode_barang; ?></td>
                                                <td><?= $b->nama_barang; ?></td>
                                                <td data-order="<?= (float)$b->harga; ?>">Rp <?= number_format($b->harga, 0, ',', '.'); ?></td>
                                                <td><?= $b->stok; ?></td>
                                                <td>
                                                    <button class="btn btn-primary btn-sm btn-edit"
                                                        data-kode="<?= $b->kode_barang; ?>"
                                                        data-nama="<?= $b->nama_barang; ?>"
                                                        data-harga="<?= $b->harga; ?>"
                                                        data-stok="<?= $b->stok; ?>">
                                                        Edit
                                                    </button>
                                                    <a href="<?= site_url('barang/delete/' . $b->kode_barang) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center">Belum ada data barang</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>

                            <!-- Info & Pagination -->
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <div id="tableInfo" class="text-muted small"></div>
                                <div id="pagination"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Box Form Barang -->
                <div class="col-xl-4 col-12 mb-3">
                    <div class="box" style="padding: 20px; box-shadow: 0 0 10px rgba(0,0,0,0.1); border-radius: 8px;">
                        <div class="box-body pt-10">
                            <h4 class="mb-3"><?= isset($barang_edit) ? 'Edit Barang' : 'Tambah Barang'; ?></h4>

                            <!-- ALERT FLASH MESSAGE -->
                            <?php if ($this->session->flashdata('success')): ?>
                                <div class="alert alert-success alert-dismissible fade show py-2 px-3 mb-3" role="alert" style="font-size:14px;">
                                    <?= $this->session->flashdata('success'); ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>

                            <?php if ($this->session->flashdata('error')): ?>
                                <div class="alert alert-danger alert-dismissible fade show py-2 px-3 mb-3" role="alert" style="font-size:14px;">
                                    <?= $this->session->flashdata('error'); ?>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            <?php endif; ?>
                            <!-- END ALERT -->

                            <form method="post" action="<?= isset($barang_edit) ? site_url('barang/update/' . $barang_edit->kode_barang) : site_url('barang/store'); ?>" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label>Kode Barang</label>
                                    <input type="text" name="kode_barang" class="form-control text-dark" required
                                        value="<?= isset($barang_edit) ? $barang_edit->kode_barang : (isset($kode_baru) ? $kode_baru : ''); ?>"
                                        readonly>
                                </div>
                                <div class="mb-3">
                                    <label>Nama Barang</label>
                                    <input type="text" name="nama_barang" class="form-control" required value="<?= isset($barang_edit) ? $barang_edit->nama_barang : ''; ?>">
                                </div>
                                <div class="mb-3">
                                    <label>Harga</label>
                                    <input type="number" step="0.01" name="harga" class="form-control" required value="<?= isset($barang_edit) ? $barang_edit->harga : ''; ?>">
                                </div>
                                <div class="mb-3">
                                    <label>Stok</label>
                                    <input type="number" name="stok" class="form-control" required value="<?= isset($barang_edit) ? $barang_edit->stok : ''; ?>">
                                </div>
                                <button type="submit" class="btn btn-success"><?= isset($barang_edit) ? 'Update' : 'Simpan'; ?></button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="modal fade" id="editBarangModal" tabindex="-1" aria-labelledby="editBarangModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="editBarangForm" method="post" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editBarangModalLabel">Edit Barang</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>Kode Barang</label>
                            <input type="text" name="kode_barang" class="form-control" id="editKode" readonly>
                        </div>
                        <div class="mb-3">
                            <label>Nama Barang</label>
                            <input type="text" name="nama_barang" class="form-control" id="editNama" required>
                        </div>
                        <div class="mb-3">
                            <label>Harga</label>
                            <input type="number" step="0.01" name="harga" class="form-control" id="editHarga" required>
                        </div>
                        <div class="mb-3">
                            <label>Stok</label>
                            <input type="number" name="stok" class="form-control" id="editStok" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-success">Update</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    </div>
                </form>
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

    <!-- EduAdmin App -->
    <script src="<?= base_url('pako/main-horizontal/js/jquery.smartmenus.js') ?>"></script>
    <script src="<?= base_url('pako/main-horizontal/js/menus.js') ?>"></script>
    <script src="<?= base_url('pako/main-horizontal/js/template.js') ?>"></script>

    <!-- SCRIPT SEARCH & SORT TANPA LIBRARY -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const table = document.getElementById("tableBarang");
            const tbody = table.querySelector("tbody");
            const allRows = Array.from(tbody.querySelectorAll("tr"));
            const searchInput = document.getElementById("searchBarang");
            const limitSelect = document.getElementById("limitSelect");
            const pagination = document.getElementById("pagination");
            const info = document.getElementById("tableInfo");

            let currentPage = 1;
            let rowsPerPage = parseInt(limitSelect.value);

            function renderTable() {
                tbody.innerHTML = "";
                let filteredRows = allRows.filter(r => {
                    return r.innerText.toLowerCase().includes(searchInput.value.toLowerCase());
                });

                let totalRows = filteredRows.length;
                let totalPages = Math.ceil(totalRows / rowsPerPage);
                if (currentPage > totalPages) currentPage = totalPages || 1;

                let start = (currentPage - 1) * rowsPerPage;
                let end = start + rowsPerPage;
                filteredRows.slice(start, end).forEach(r => tbody.appendChild(r));

                // Update info
                let showingStart = totalRows === 0 ? 0 : start + 1;
                let showingEnd = Math.min(end, totalRows);
                info.textContent = `Menampilkan ${showingStart} - ${showingEnd} dari ${totalRows} data`;

                renderPagination(totalPages);
            }

            function renderPagination(totalPages) {
                pagination.innerHTML = "";
                if (totalPages <= 1) return;

                let prevBtn = document.createElement("button");
                prevBtn.innerText = "Prev";
                prevBtn.className = "btn btn-sm btn-light me-1";
                prevBtn.disabled = currentPage === 1;
                prevBtn.onclick = () => {
                    currentPage--;
                    renderTable();
                };
                pagination.appendChild(prevBtn);

                for (let i = 1; i <= totalPages; i++) {
                    let btn = document.createElement("button");
                    btn.innerText = i;
                    btn.className = "btn btn-sm " + (i === currentPage ? "btn-primary" : "btn-light");
                    btn.onclick = () => {
                        currentPage = i;
                        renderTable();
                    };
                    pagination.appendChild(btn);
                }

                let nextBtn = document.createElement("button");
                nextBtn.innerText = "Next";
                nextBtn.className = "btn btn-sm btn-light ms-1";
                nextBtn.disabled = currentPage === totalPages;
                nextBtn.onclick = () => {
                    currentPage++;
                    renderTable();
                };
                pagination.appendChild(nextBtn);
            }

            // Event listeners
            searchInput.addEventListener("keyup", () => {
                currentPage = 1;
                renderTable();
            });
            limitSelect.addEventListener("change", function() {
                rowsPerPage = parseInt(this.value);
                currentPage = 1;
                renderTable();
            });

            // Sorting
            window.sortTable = function(colIndex) {
                let asc = table.getAttribute("data-sort-dir") !== "asc";
                allRows.sort((a, b) => {
                    let aText = a.cells[colIndex].innerText.trim();
                    let bText = b.cells[colIndex].innerText.trim();
                    if (!isNaN(parseFloat(aText.replace(/[^0-9]/g, '')))) {
                        aText = parseFloat(aText.replace(/[^0-9]/g, ''));
                        bText = parseFloat(bText.replace(/[^0-9]/g, ''));
                    }
                    return asc ? (aText > bText ? 1 : -1) : (aText < bText ? 1 : -1);
                });
                table.setAttribute("data-sort-dir", asc ? "asc" : "desc");
                currentPage = 1;
                renderTable();
            };

            // Render awal
            renderTable();
        });

        document.querySelectorAll('.btn-edit').forEach(btn => {
            btn.addEventListener('click', function() {
                const kode = this.dataset.kode;
                const nama = this.dataset.nama;
                const harga = this.dataset.harga;
                const stok = this.dataset.stok;

                document.getElementById('editKode').value = kode;
                document.getElementById('editNama').value = nama;
                document.getElementById('editHarga').value = harga;
                document.getElementById('editStok').value = stok;

                // Set action form
                document.getElementById('editBarangForm').action = "<?= site_url('barang/update/'); ?>" + kode;

                // Tampilkan modal
                var editModal = new bootstrap.Modal(document.getElementById('editBarangModal'));
                editModal.show();
            });
        });
    </script>

    </div>
</body>

</html>