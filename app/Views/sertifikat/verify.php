<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<h1 class="h3 mb-3 text-gray-800">Verify Sertifikat</h1>
<hr>

<div class="card shadow mb-4">
    <div class="card-header bg-info py-3">
        <h6 class="m-0 font-weight-bold text-white">
            <i class="fas fa-shield-alt mr-2"></i> Verifikasi Sertifikat
        </h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered m-0">
                <tbody>
                    <tr>
                        <th width="250" class="bg-light">Nomor Sertifikat</th>
                        <td><?= $sertifikat['nomor_sertifikat'] ?></td>
                    </tr>
                    <tr>
                        <th class="bg-light">Nama Peserta</th>
                        <td><?= $sertifikat['nama_peserta'] ?></td>
                    </tr>
                    <tr>
                        <th class="bg-light">Nama Pelatihan</th>
                        <td><?= $sertifikat['nama_pelatihan'] ?></td>
                    </tr>
                    <tr>
                        <th class="bg-light">Penyelenggara</th>
                        <td><?= $sertifikat['penyelenggara'] ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if ($status == 'VALID') : ?>
    <div class="alert alert-success text-center p-4 shadow-sm border-0">
        <h3 class="font-weight-bold">
            <i class="fas fa-check-circle mr-2"></i> DATA VALID
        </h3>
        <p class="mb-0">Integritas sertifikat terverifikasi, data aman dari perubahan.</p>
    </div>
<?php else : ?>
    <div class="alert alert-danger text-center p-4 shadow-sm border-0">
        <h3 class="font-weight-bold">
            <i class="fas fa-times-circle mr-2"></i> DATA DIMANIPULASI
        </h3>
        <p class="mb-0">Peringatan! Hash tidak sesuai dengan data asli. Isinya telah dimodifikasi ilegal.</p>
    </div>
<?php endif; ?>

<div class="mt-4">
    <a href="/sertifikat" class="btn btn-secondary shadow-sm">
        <i class="fas fa-arrow-left mr-2"></i> Kembali
    </a>
</div>

<?= $this->endSection() ?>