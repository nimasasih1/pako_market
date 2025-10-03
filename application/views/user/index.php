<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tambah User Baru</title>
  <link rel="icon" href="<?= base_url('pako/main-horizontal/images/favicon.ico') ?>">

  <!-- Vendors Style-->
  <link rel="stylesheet" href="<?= base_url('pako/main-horizontal/css/vendors_css.css') ?>">
  <link rel="stylesheet" href="<?= base_url('pako/main-horizontal/css/horizontal-menu.css') ?>"> 
  <link rel="stylesheet" href="<?= base_url('pako/main-horizontal/css/style.css') ?>">
  <link rel="stylesheet" href="<?= base_url('pako/main-horizontal/css/skin_color.css') ?>">  
</head>

<body class="hold-transition theme-primary bg-img" style="background-image: url(<?= base_url('pako/main-horizontal/images/auth-bg/bg-1.jpg') ?>)">
<div class="container h-p100">
    <div class="row align-items-center justify-content-md-center h-p100">  
        <div class="col-12">
            <div class="row justify-content-center g-0">
                <div class="col-lg-6 col-md-6 col-12">
                    <div class="bg-white rounded10 shadow-lg">]
                        
                        <div class="content-top-agile p-20 pb-0">
                            <h2 class="text-primary">Login</h2>
                            <p class="mb-0">Isi form berikut untuk</p>                          
                        </div>
                        <div class="p-40">
                            <!-- Pesan sukses / error -->
                            <?php if($this->session->flashdata('success')): ?>
                                <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
                            <?php endif; ?>
                            <?php if($this->session->flashdata('error')): ?>
                                <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
                            <?php endif; ?>

                            <form method="post" action="<?= site_url('auth/process_login'); ?>">
                                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" 
                                       value="<?= $this->security->get_csrf_hash(); ?>">

                                <div class="form-group mb-3">
                                    <label for="username" class="form-label">Username</label>
                                    <input type="text" name="username" id="username" class="form-control" required>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="password" class="form-label">Password</label>
                                    <input type="password" name="password" id="password" class="form-control" required>
                                </div>

                                <div class="text-center">
                                    <button type="submit" class="btn btn-success mt-10">Submit</button>
                                </div>
                            </form>    
                        </div>                      
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Vendor JS -->
<script src="<?= base_url('pako/main-horizontal/js/vendors.min.js') ?>"></script>
<script src="<?= base_url('pako/main-horizontal/js/pages/chat-popup.js') ?>"></script>
<script src="<?= base_url('pako/main-horizontal/assets/icons/feather-icons/feather.min.js') ?>"></script>  
</body>
</html>
