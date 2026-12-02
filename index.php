
<?php

require_once 'config/Database.php';
require_once 'models/MataKuliah.php';
require_once 'controllers/MataKuliahController.php';

// Membuat koneksi database
$database = new Database();
$db = $database->getConnection();

// Membuat objek Model
$model = new MataKuliah($db);

// Membuat objek Controller
$controller = new MataKuliahController($model);

// Mengambil action dari URL
$action = $_GET['action'] ?? 'index';

try {

    switch ($action) {

        case 'index':
            $controller->index();
            break;

        case 'create':
            $controller->create();
            break;

        case 'edit':
            $controller->edit();
            break;

        case 'delete':
            $controller->delete();
            break;

        default:
            http_response_code(404);
            echo "404 - Halaman tidak ditemukan.";
            break;
    }

} catch (PDOException $e) {

    http_response_code(500);

    echo "<h3>Terjadi kesalahan database.</h3>";
    echo "<p>Silakan periksa konfigurasi database dan struktur tabel.</p>";
}
