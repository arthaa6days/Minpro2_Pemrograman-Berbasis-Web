<?php
require_once 'koneksi.php';
require_once 'models/PortofolioModel.php';

$model = new PortofolioModel($koneksi);
$profil = $model->getProfil();
$certs = $model->getCertificates();

echo "=== DEBUG PROFIL ===\n";
print_r($profil);

echo "\n=== DEBUG SERTIFIKAT ===\n";
print_r($certs);

echo "\n=== PENGECEKAN FILE FISIK ===\n";
if ($profil && !empty($profil['foto_profil'])) {
    echo "Pengecekan foto profil (" . $profil['foto_profil'] . "): " . (file_exists($profil['foto_profil']) ? "ADA" : "TIDAK ADA") . "\n";
}

foreach ($certs as $c) {
    echo "Pengecekan cert (" . $c['gambar_sertifikat'] . "): " . (file_exists($c['gambar_sertifikat']) ? "ADA" : "TIDAK ADA") . "\n";
}
?>
