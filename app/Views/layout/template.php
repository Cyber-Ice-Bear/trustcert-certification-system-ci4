<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'TrustCert' ?></title>

    <link rel="stylesheet" href="<?= base_url('plugins/fontawesome-free/css/all.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('dist/css/adminlte.min.css') ?>">

    <style>
        body {
            background: #f4f7fc;
            font-family: 'Segoe UI', sans-serif;
        }

        .content-wrapper {
            background: #f4f7fc !important;
        }

        /* NAVBAR */
        .main-header {
            background: #0A2342 !important;
            border: none !important;
        }

        /* SIDEBAR */
        .main-sidebar {
            background: #071739 !important;
        }

        .brand-link {
            border-bottom: 1px solid rgba(255, 255, 255, .08) !important;
        }

        .brand-text {
            font-size: 22px;
            font-weight: 600;
            color: white !important;
        }

        /* ACTIVE MENU */
        .nav-sidebar .nav-link.active {
            background: #1E88E5 !important;
            border-radius: 10px;
        }

        .nav-sidebar .nav-link {
            border-radius: 10px;
            margin-bottom: 5px;
        }

        /* CARD */
        .card {
            border: none !important;
            border-radius: 18px !important;
            box-shadow: 0 8px 20px rgba(0, 0, 0, .08);
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, .12);
        }

        .small-box {
            border-radius: 18px;
        }

        /* BUTTON */
        .btn {
            border-radius: 10px;
            transition: .3s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        /* PAGINATION */
        .pagination {
            justify-content: center;
            margin-top: 20px;
        }

        .page-item {
            margin: 0 4px;
        }

        .page-link {
            border: none !important;
            border-radius: 10px !important;
            padding: 10px 16px;
            font-weight: 600;
            color: #1E88E5;
            box-shadow: 0 2px 6px rgba(0, 0, 0, .08);
        }

        .page-link:hover {
            background: #1E88E5;
            color: white;
        }

        .page-item.active .page-link {
            background: #1E88E5;
            color: white;
            box-shadow: 0 4px 10px rgba(30, 136, 229, .3);
        }

        /* FOOTER */
        .main-footer {
            border-top: none !important;
            background: white;
            text-align: center;
        }

        /* SCROLLBAR */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-thumb {
            background: #1E88E5;
            border-radius: 10px;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini">

<div class="wrapper">

    <nav class="main-header navbar navbar-expand navbar-dark">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#">☰</a>
            </li>
        </ul>
    </nav>

    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="#" class="brand-link">
            <span class="brand-text">
                <i class="fas fa-shield-alt mr-2"></i> TrustCert
            </span>
            <div class="text-center text-light mt-2 mb-2">
                <small><?= ucfirst(session()->get('role')) ?></small>
            </div>
        </a>

        <div class="sidebar">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                    
                    <li class="nav-item">
                        <a href="/dashboard" class="nav-link">
                            <i class="nav-icon fas fa-home"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <?php if (session()->get('role') == 'admin') : ?>
                        <li class="nav-item">
                            <a href="/users" class="nav-link">
                                <i class="nav-icon fas fa-users"></i>
                                <p>Kelola User</p>
                            </a>
                        </li>
                    <?php endif; ?>

                    <li class="nav-item">
                        <a href="/sertifikat" class="nav-link">
                            <i class="nav-icon fas fa-certificate"></i>
                            <p>Sertifikat</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="/logout" class="nav-link">
                            <i class="nav-icon fas fa-sign-out-alt"></i>
                            <p>Logout</p>
                        </a>
                    </li>

                </ul>
            </nav>
        </div>
    </aside>

    <div class="content-wrapper">
        <section class="content pt-3">
            <div class="container-fluid">
                <?= $this->renderSection('content') ?>
            </div>
        </section>
    </div>

    <footer class="main-footer">
        <strong>TrustCert © 2026</strong>
        <br>
        <small>Digital Trust Certification System</small>
    </footer>

</div>

<script src="<?= base_url('plugins/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('dist/js/adminlte.min.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>
</html>