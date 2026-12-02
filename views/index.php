
<?php
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$pesan = [
    'created'  => 'Data mata kuliah berhasil ditambahkan.',
    'updated'  => 'Data mata kuliah berhasil diperbarui.',
    'deleted'  => 'Data mata kuliah berhasil dihapus.',
    'notfound' => 'Data mata kuliah tidak ditemukan.'
];

$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Mata Kuliah | Akademik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7fb; font-family: Arial, sans-serif; }
        .navbar { background: #173b70; }
        .main-card { border: 0; border-radius: 14px; }
        .table thead { background: #edf2f8; }
        .badge-aktif { background: #d1fae5; color: #047857; }
        .badge-nonaktif { background: #fee2e2; color: #b91c1c; }
        .stat-card { border: 0; border-radius: 12px; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
            SISTEM INFORMASI AKADEMIK
        </a>
        <span class="text-white small">Manajemen Mata Kuliah</span>
    </div>
</nav>

<div class="container py-5">

    <div class="mb-4">
        <h3 class="fw-bold">Data Mata Kuliah</h3>
        <p class="text-secondary">
            Kelola informasi mata kuliah dan kurikulum akademik.
        </p>
    </div>

    <?php if (isset($pesan[$msg])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= e($pesan[$msg]) ?>
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card stat-card shadow-sm p-3">
                <div class="text-secondary small">Total Mata Kuliah</div>
                <h3 class="fw-bold mb-0"><?= count($mata_kuliah) ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card shadow-sm p-3">
                <div class="text-secondary small">Mata Kuliah Aktif</div>
                <h3 class="fw-bold text-success mb-0">
                    <?= count(array_filter($mata_kuliah,
                        fn($m) => $m['Status'] === 'Aktif')) ?>
                </h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card shadow-sm p-3">
                <div class="text-secondary small">Tidak Aktif</div>
                <h3 class="fw-bold text-danger mb-0">
                    <?= count(array_filter($mata_kuliah,
                        fn($m) => $m['Status'] === 'Tidak Aktif')) ?>
                </h3>
            </div>
        </div>
    </div>

    <div class="card main-card shadow-sm">
        <div class="card-body p-4">

            <div class="d-flex flex-wrap justify-content-between
                        align-items-center gap-3 mb-4">
                <div>
                    <h5 class="fw-bold mb-1">Daftar Mata Kuliah</h5>
                    <small class="text-secondary">
                        Data kurikulum akademik
                    </small>
                </div>

                <a href="index.php?action=create"
                   class="btn btn-primary">
                    + Tambah Mata Kuliah
                </a>
            </div>

            <div class="mb-3">
                <input type="text" id="search"
                       class="form-control"
                       placeholder="Cari kode, nama, atau program studi...">
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Kode</th>
                            <th>Nama Mata Kuliah</th>
                            <th>Program Studi</th>
                            <th>Semester</th>
                            <th>SKS</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="tableData">

                    <?php if (count($mata_kuliah) > 0): ?>

                        <?php $no = 1; ?>
                        <?php foreach ($mata_kuliah as $row): ?>

                            <tr>
                                <td><?= $no++ ?></td>

                                <td>
                                    <span class="fw-semibold">
                                        <?= e($row['KodeMataKuliah']) ?>
                                    </span>
                                </td>

                                <td><?= e($row['NamaMataKuliah']) ?></td>

                                <td><?= e($row['ProgramStudi']) ?></td>

                                <td><?= e($row['Semester']) ?></td>

                                <td><?= e($row['SKS']) ?></td>

                                <td>
                                    <?php if ($row['Status'] === 'Aktif'): ?>
                                        <span class="badge badge-aktif">
                                            Aktif
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-nonaktif">
                                            Tidak Aktif
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="index.php?action=edit&id=<?= (int)$row['IdMataKuliah'] ?>"
                                           class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <a href="index.php?action=delete&id=<?= (int)$row['IdMataKuliah'] ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Yakin ingin menghapus mata kuliah ini?')">
                                            Hapus
                                        </a>
                                    </div>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="8" class="text-center py-4">
                                Belum ada data mata kuliah.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <footer class="text-center text-secondary mt-4 small">
        Sistem Manajemen Data Mata Kuliah &copy; 2026
        <br>STMIK IKMI Cirebon
    </footer>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.getElementById('search').addEventListener('keyup', function() {
    let keyword = this.value.toLowerCase();

    document.querySelectorAll('#tableData tr').forEach(function(row) {
        row.style.display = row.innerText.toLowerCase().includes(keyword)
            ? ''
            : 'none';
    });
});
</script>

</body>
</html>
