
<?php
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$kode = $_POST['kode'] ?? $mk['KodeMataKuliah'];
$nama = $_POST['nama'] ?? $mk['NamaMataKuliah'];
$prodi = $_POST['prodi'] ?? $mk['ProgramStudi'];
$smt = $_POST['smt'] ?? $mk['Semester'];
$sks = $_POST['sks'] ?? $mk['SKS'];
$status = $_POST['status'] ?? $mk['Status'];

$daftarProdi = [
    'D3 Komputerisasi Akuntansi',
    'S1 Sistem Informasi',
    'S1 Rekayasa Perangkat Lunak'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Mata Kuliah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7fb; }
        .form-card { border: 0; border-radius: 14px; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark" style="background:#173b70">
    <div class="container">
        <a href="index.php" class="navbar-brand fw-bold">
            SISTEM INFORMASI AKADEMIK
        </a>
    </div>
</nav>

<div class="container py-5">

    <div class="card form-card shadow-sm mx-auto"
         style="max-width:750px">

        <div class="card-body p-4 p-md-5">

            <h3 class="fw-bold mb-2">Edit Mata Kuliah</h3>
            <p class="text-secondary mb-4">
                Perbarui informasi mata kuliah.
            </p>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <form action="index.php?action=edit&id=<?= (int)$mk['IdMataKuliah'] ?>"
                  method="POST">

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Kode Mata Kuliah
                    </label>
                    <input type="text" name="kode"
                           class="form-control"
                           maxlength="20"
                           value="<?= e($kode) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Mata Kuliah
                    </label>
                    <input type="text" name="nama"
                           class="form-control"
                           maxlength="100"
                           value="<?= e($nama) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Program Studi
                    </label>

                    <select name="prodi" class="form-select" required>
                        <option value="">-- Pilih Program Studi --</option>

                        <?php foreach ($daftarProdi as $p): ?>
                            <option value="<?= e($p) ?>"
                                <?= $prodi === $p ? 'selected' : '' ?>>
                                <?= e($p) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Semester
                        </label>
                        <input type="number" name="smt"
                               class="form-control"
                               min="1" max="8"
                               value="<?= e($smt) ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            SKS
                        </label>
                        <input type="number" name="sks"
                               class="form-control"
                               min="1" max="6"
                               value="<?= e($sks) ?>" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold d-block">
                        Status Mata Kuliah
                    </label>

                    <div class="form-check form-check-inline">
                        <input type="radio" name="status"
                               id="aktif" value="Aktif"
                               class="form-check-input"
                               <?= $status === 'Aktif' ? 'checked' : '' ?>
                               required>
                        <label for="aktif" class="form-check-label">
                            Aktif
                        </label>
                    </div>

                    <div class="form-check form-check-inline">
                        <input type="radio" name="status"
                               id="tidak_aktif" value="Tidak Aktif"
                               class="form-check-input"
                               <?= $status === 'Tidak Aktif' ? 'checked' : '' ?>>
                        <label for="tidak_aktif" class="form-check-label">
                            Tidak Aktif
                        </label>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                    <a href="index.php" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>

</body>
</html>
