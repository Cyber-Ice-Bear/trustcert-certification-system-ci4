<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrustCert Login</title>

    <link rel="stylesheet" href="<?= base_url('plugins/fontawesome-free/css/all.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('dist/css/adminlte.min.css') ?>">

    <style>
        body {
            background: linear-gradient(135deg, #071739, #0A4D68);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        .login-card {
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, .3);
            width: 420px;
            border: none;
        }

        .logo-icon {
            font-size: 60px;
            color: #17a2b8;
        }

        .btn-info {
            background-color: #17a2b8;
            border-color: #17a2b8;
            border-radius: 8px;
            padding: 10px;
            font-weight: 600;
        }
        
        .btn-info:hover {
            background-color: #138496;
            border-color: #117a8b;
        }

        .form-control {
            border-radius: 8px 0 0 8px;
        }

        .input-group-text {
            border-radius: 0 8px 8px 0;
        }
    </style>
</head>
<body>

<div class="card login-card">
    <div class="card-body p-4">
        
        <div class="text-center mb-4">
            <i class="fas fa-certificate logo-icon"></i>
            <h2 class="mt-2 font-weight-bold text-dark">TrustCert</h2>
            <p class="text-muted">Digital Certificate Verification</p>
        </div>

        <form action="/login/process" method="post">
            
            <div class="input-group mb-3">
                <input type="text" name="username" class="form-control" placeholder="Username" required>
                <div class="input-group-append">
                    <div class="input-group-text">
                        <span class="fas fa-user"></span>
                    </div>
                </div>
            </div>

            <div class="input-group mb-4">
                <input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
                <div class="input-group-append">
                    <div class="input-group-text" onclick="togglePassword()" style="cursor: pointer;" title="Lihat Password">
                        <span class="fas fa-eye" id="toggleIcon"></span>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-info btn-block">
                <i class="fas fa-sign-in-alt mr-2"></i> Login
            </button>

        </form>

    </div>
</div>

<script src="<?= base_url('plugins/jquery/jquery.min.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Fungsi Show/Hide Password sekaligus mengubah Icon mata
    function togglePassword() {
        const passwordField = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');
        
        if (passwordField.type === 'password') {
            passwordField.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordField.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }
</script>

<?php if (session()->getFlashdata('error')) : ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Login Gagal',
            text: '<?= session()->getFlashdata('error') ?>',
            confirmButtonColor: '#17a2b8'
        });
    </script>
<?php endif; ?>

</body>
</html>