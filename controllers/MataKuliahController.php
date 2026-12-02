
<?php

class MataKuliahController
{
    private $model;

    public function __construct($model)
    {
        $this->model = $model;
    }

    // Menampilkan seluruh data
    public function index()
    {
        $mata_kuliah = $this->model->getAll();

        require 'views/index.php';
    }

    // Menampilkan form dan menyimpan data
    public function create()
    {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->validasi();

            if ($data) {
                try {
                    $this->model->create($data);

                    header("Location: index.php?msg=created");
                    exit;

                } catch (PDOException $e) {
                    $error = "Kode atau nama mata kuliah sudah digunakan.";
                }
            } else {
                $error = "Periksa kembali data yang dimasukkan.";
            }
        }

        require 'views/create.php';
    }

    // Menampilkan form edit dan memperbarui data
    public function edit()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id || !$mk = $this->model->getById($id)) {
            header("Location: index.php?msg=notfound");
            exit;
        }

        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->validasi();

            if ($data) {
                try {
                    $this->model->update($id, $data);

                    header("Location: index.php?msg=updated");
                    exit;

                } catch (PDOException $e) {
                    $error = "Kode atau nama mata kuliah sudah digunakan.";
                }
            } else {
                $error = "Periksa kembali data yang dimasukkan.";
            }
        }

        require 'views/edit.php';
    }

    // Menghapus data
    public function delete()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id && $this->model->getById($id)) {
            $this->model->delete($id);

            header("Location: index.php?msg=deleted");
            exit;
        }

        header("Location: index.php?msg=notfound");
        exit;
    }

    // Validasi input
    private function validasi()
    {
        $kode = trim($_POST['kode'] ?? '');
        $nama = trim($_POST['nama'] ?? '');
        $prodi = trim($_POST['prodi'] ?? '');
        $smt = filter_var($_POST['smt'] ?? null, FILTER_VALIDATE_INT);
        $sks = filter_var($_POST['sks'] ?? null, FILTER_VALIDATE_INT);
        $status = $_POST['status'] ?? '';

        $prodiValid = [
            'D3 Komputerisasi Akuntansi',
            'S1 Sistem Informasi',
            'S1 Rekayasa Perangkat Lunak'
        ];

        if (
            $kode === '' ||
            $nama === '' ||
            !in_array($prodi, $prodiValid, true) ||
            $smt === false || $smt < 1 || $smt > 8 ||
            $sks === false || $sks < 1 || $sks > 6 ||
            !in_array($status, ['Aktif', 'Tidak Aktif'], true)
        ) {
            return false;
        }

        return [
            'kode' => $kode,
            'nama' => $nama,
            'prodi' => $prodi,
            'smt' => $smt,
            'sks' => $sks,
            'status' => $status
        ];
    }
}
