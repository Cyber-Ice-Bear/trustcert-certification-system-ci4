<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h2 class="mb-3">👋 Selamat Datang di TrustCert</h2>
                <p class="text-muted">
                    Sistem verifikasi sertifikat digital berbasis SHA-256 hashing untuk menjaga integritas dan keamanan data sertifikasi.
                </p>
                <hr>
                
                <div class="row text-center">
                    <div class="col-md-4 mb-2">
                        <a href="/sertifikat" class="btn btn-primary btn-block">
                            <i class="fas fa-certificate mr-2"></i> Kelola Sertifikat
                        </a>
                    </div>
                    <div class="col-md-4 mb-2">
                        <a href="/sertifikat" class="btn btn-success btn-block">
                            <i class="fas fa-shield-alt mr-2"></i> Verify Data
                        </a>
                    </div>
                    <div class="col-md-4 mb-2">
                        <a href="/logout" class="btn btn-danger btn-block">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3><?= $totalSertifikat ?></h3>
                <p>Total Sertifikat</p>
            </div>
            <div class="icon">
                <i class="fas fa-file-contract"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3><?= $valid ?></h3>
                <p>Data Valid</p>
            </div>
            <div class="icon">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3><?= $rusak ?></h3>
                <p>Data Rusak</p>
            </div>
            <div class="icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3><?= $totalUser ?></h3>
                <p>Total User</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>