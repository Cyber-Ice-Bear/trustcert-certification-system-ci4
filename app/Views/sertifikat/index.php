<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<?php if (session()->getFlashdata('success')) : ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: '<?= session()->getFlashdata('success') ?>',
            timer: 2000,
            showConfirmButton: false
        })
    </script>
<?php endif; ?>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">Data Sertifikat</h3>
        <div class="card-tools">
            <?php if (in_array(session()->get('role'), ['admin', 'operator'])) : ?>
                <button class="btn btn-primary" data-toggle="modal" data-target="#modalTambah">
                    <i class="fas fa-plus"></i> Tambah Data
                </button>
            <?php endif; ?>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-3">
            <span class="badge badge-info p-2">
                Login Sebagai : <?= ucfirst(session()->get('role')) ?>
            </span>
        </div>

        <form method="get" class="mb-3">
            <div class="row">
                <div class="col-md-4">
                    <input type="text" name="keyword" class="form-control" placeholder="Cari peserta..." value="<?= request()->getGet('keyword') ?>">
                </div>
                <div class="col-md-2">
                    <button class="btn btn-info">Search</button>
                </div>
            </div>
        </form>

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor</th>
                    <th>Peserta</th>
                    <th>Pelatihan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1 + (($pager->getCurrentPage() - 1) * $pager->getPerPage()); ?>
                <?php foreach ($sertifikat as $s) : ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= $s['nomor_sertifikat'] ?></td>
                        <td><?= $s['nama_peserta'] ?></td>
                        <td><?= $s['nama_pelatihan'] ?></td>
                        <td>
                            <?php if ($s['status_integrity'] == 'VALID') : ?>
                                <span class="badge badge-success">VALID</span>
                            <?php else : ?>
                                <span class="badge badge-danger">DIMANIPULASI</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (in_array(session()->get('role'), ['admin', 'operator'])) : ?>
                                <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editModal<?= $s['id'] ?>">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                            <?php endif; ?>

                            <?php if (session()->get('role') == 'admin') : ?>
                                <button class="btn btn-danger btn-sm tombol-hapus" data-url="/sertifikat/delete/<?= $s['id'] ?>">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            <?php endif; ?>

                            <a href="/sertifikat/verify/<?= $s['id'] ?>" class="btn btn-success btn-sm">
                                <i class="fas fa-shield-alt"></i> Verify
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="d-flex justify-content-center mt-3">
            <?= $pager->links() ?>
        </div>
    </div>
</div>

<?php foreach ($sertifikat as $s) : ?>
    <?php if (in_array(session()->get('role'), ['admin', 'operator'])) : ?>
        <div class="modal fade" id="editModal<?= $s['id'] ?>">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="/sertifikat/update/<?= $s['id'] ?>" method="post">
                        <div class="modal-header">
                            <h4 class="modal-title">Edit Sertifikat</h4>
                            <button type="button" class="close" data-dismiss="modal">
                                <span>&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label>Nomor Sertifikat</label>
                                <input type="text" name="nomor_sertifikat" class="form-control" value="<?= $s['nomor_sertifikat'] ?>">
                            </div>
                            <div class="form-group">
                                <label>Nama Peserta</label>
                                <input type="text" name="nama_peserta" class="form-control" value="<?= $s['nama_peserta'] ?>">
                            </div>
                            <div class="form-group">
                                <label>Nama Pelatihan</label>
                                <input type="text" name="nama_pelatihan" class="form-control" value="<?= $s['nama_pelatihan'] ?>">
                            </div>
                            <div class="form-group">
                                <label>Tanggal Pelatihan</label>
                                <input type="date" name="tanggal_pelatihan" class="form-control" value="<?= $s['tanggal_pelatihan'] ?>">
                            </div>
                            <div class="form-group">
                                <label>Penyelenggara</label>
                                <input type="text" name="penyelenggara" class="form-control" value="<?= $s['penyelenggara'] ?>">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-warning">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php endforeach; ?>

<?php if (in_array(session()->get('role'), ['admin', 'operator'])) : ?>
    <div class="modal fade" id="modalTambah">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="/sertifikat/store" method="post">
                    <div class="modal-header">
                        <h4 class="modal-title">Tambah Sertifikat</h4>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Nomor Sertifikat</label>
                            <input type="text" name="nomor_sertifikat" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Nama Peserta</label>
                            <input type="text" name="nama_peserta" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Nama Pelatihan</label>
                            <input type="text" name="nama_pelatihan" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Tanggal Pelatihan</label>
                            <input type="date" name="tanggal_pelatihan" class="form-control">
                        </div>
                        <div class="form-group">
                            <label>Penyelenggara</label>
                            <input type="text" name="penyelenggara" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php endif; ?>

<script>
    document.querySelectorAll('.tombol-hapus').forEach(button => {
        button.addEventListener('click', function() {
            const url = this.dataset.url;
            Swal.fire({
                title: 'Yakin?',
                text: "Data akan dihapus!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        });
    });
</script>

<?= $this->endSection() ?>