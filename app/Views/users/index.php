<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<style>
    /* ROLE BADGES */
    .role-badge {
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        display: inline-block;
        font-size: 13px;
        font-weight: 600;
        text-align: center;
    }

    .role-admin { background: #dc3545; }
    .role-operator { background: #0d6efd; }
    .role-viewer { background: #198754; }

    /* CARD STYLE */
    .user-card {
        border: none !important;
        border-radius: 20px;
        overflow: hidden;
    }

    .user-card .card-header {
        background: #071739;
        color: white;
    }

    /* ALIGNMENT */
    .table td, .table th {
        vertical-align: middle !important;
    }

    .btn-action {
        border-radius: 10px;
    }
</style>

<div class="card user-card shadow">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="mb-0 h5 font-weight-bold">
                <i class="fas fa-users mr-2"></i> Kelola User
            </h3>
            <button class="btn btn-light btn-sm font-weight-bold shadow-sm" data-toggle="modal" data-target="#modalTambahUser">
                <i class="fas fa-user-plus mr-1"></i> Tambah User
            </button>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover m-0">
                <thead class="thead-light">
                    <tr>
                        <th width="80" class="text-center">ID</th>
                        <th>Username</th>
                        <th width="180" class="text-center">Role</th>
                        <th width="150" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u) : ?>
                        <tr>
                            <td class="text-center font-weight-bold text-muted"><?= $u['id'] ?></td>
                            <td><?= esc($u['username']) ?></td>
                            <td class="text-center">
                                <?php if ($u['role'] == 'admin') : ?>
                                    <span class="role-badge role-admin">Admin</span>
                                <?php elseif ($u['role'] == 'operator') : ?>
                                    <span class="role-badge role-operator">Operator</span>
                                <?php else : ?>
                                    <span class="role-badge role-viewer">Viewer</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-danger btn-sm tombol-hapus btn-action shadow-sm" data-url="/users/delete/<?= $u['id'] ?>" title="Hapus User">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahUser" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow">
            <form action="/users/store" method="post">
                
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-user-plus mr-2"></i> Tambah User
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username baru" required>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold">Role</label>
                        <select name="role" class="form-control custom-select">
                            <option value="admin">Admin</option>
                            <option value="operator">Operator</option>
                            <option value="viewer" selected>Viewer</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan User</button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.tombol-hapus').forEach(button => {
        button.addEventListener('click', function() {
            const url = this.dataset.url;

            Swal.fire({
                title: 'Hapus User?',
                text: 'Data user akan dihapus secara permanen dari sistem.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        });
    });
</script>

<?= $this->endSection() ?>