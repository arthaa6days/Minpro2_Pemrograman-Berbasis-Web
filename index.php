<?php
// Router Utama
require_once 'koneksi.php';
require_once 'controllers/PortofolioController.php';

$controller = new PortofolioController($koneksi);

// Ambil parameter 'page' dari URL, default ke 'landing'
$page = isset($_GET['page']) ? $_GET['page'] : 'landing';

switch ($page) {
    case 'admin':
        $controller->admin();
        break;
    case 'landing':
    default:
        $controller->index();
        break;
}
?>
