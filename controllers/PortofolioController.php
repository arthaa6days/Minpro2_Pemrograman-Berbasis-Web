<?php
include_once 'models/PortofolioModel.php';

class PortofolioController {
    private $model;

    public function __construct($koneksi) {
        $this->model = new PortofolioModel($koneksi);
    }

    public function index() {
        $profil = $this->model->getProfil();
        $skills = $this->model->getSkills();
        $experiences = $this->model->getExperiences();
        $certificates = $this->model->getCertificates();

        $keahlian = array_map(function($s) {
            return ['name' => $s['nama_keahlian'], 'level' => (int)$s['level']];
        }, $skills);

        $pengalaman = array_map(function($e) {
            return ['year' => $e['tahun'], 'title' => $e['judul'], 'company' => $e['perusahaan']];
        }, $experiences);

        $sertifikat = array_map(function($c) {
            return [
                'id' => $c['id'],
                'title' => $c['judul_sertifikat'],
                'issuer' => $c['penerbit'],
                'description' => $c['deskripsi'],
                'image' => 'assets/' . $c['gambar_sertifikat']
            ];
        }, $certificates);

        include 'views/landingpage/index.php';
    }

    public function admin() {
        $this->handleAdminActions();
        $profil = $this->model->getProfil();
        $skills = $this->model->getSkills();
        $experiences = $this->model->getExperiences();
        $certificates = $this->model->getCertificates();
        include 'views/adminpage/index.php';
    }

    private function handleAdminActions() {
        $allowed_extensions = ['png', 'jpg', 'jpeg', 'heic', 'webp'];

        // UPDATE PROFIL
        if (isset($_POST['update_profil'])) {
            $foto_profil_name = null;
            if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] == 0) {
                $ext = strtolower(pathinfo($_FILES['foto_profil']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, $allowed_extensions)) {
                    $foto_profil_name = time() . "_" . $_FILES['foto_profil']['name'];
                    move_uploaded_file($_FILES['foto_profil']['tmp_name'], "assets/" . $foto_profil_name);
                } else {
                    header("Location: arthaa?status=error&msg=Format file tidak didukung. Gunakan PNG, JPG, HEIC, atau WebP.");
                    exit;
                }
            }
            if ($this->model->updateProfil($_POST['nama_lengkap'], $_POST['nama_panggilan'], $_POST['headline'], $_POST['tentang_saya'], $foto_profil_name)) {
                header("Location: arthaa?status=success&msg=Profil berhasil diperbarui!");
            } else {
                header("Location: arthaa?status=error&msg=Gagal memperbarui profil.");
            }
            exit;
        }

        // TAMBAH SKILL
        if (isset($_POST['tambah_skill'])) {
            if ($this->model->addSkill($_POST['nama_keahlian'], $_POST['level'])) {
                header("Location: arthaa?status=success&msg=Keahlian berhasil ditambah!");
            } else {
                header("Location: arthaa?status=error&msg=Gagal menambah keahlian.");
            }
            exit;
        }

        // HAPUS SKILL
        if (isset($_GET['hapus_skill'])) {
            if ($this->model->deleteSkill($_GET['hapus_skill'])) {
                header("Location: arthaa?status=success&msg=Keahlian berhasil dihapus.");
            } else {
                header("Location: arthaa?status=error&msg=Gagal menghapus keahlian.");
            }
            exit;
        }

        // TAMBAH PENGALAMAN
        if (isset($_POST['tambah_pengalaman'])) {
            if ($this->model->addExperience($_POST['tahun'], $_POST['judul'], $_POST['perusahaan'])) {
                header("Location: arthaa?status=success&msg=Pengalaman berhasil ditambah!");
            } else {
                header("Location: arthaa?status=error&msg=Gagal menambah pengalaman.");
            }
            exit;
        }

        // HAPUS PENGALAMAN
        if (isset($_GET['hapus_pengalaman'])) {
            if ($this->model->deleteExperience($_GET['hapus_pengalaman'])) {
                header("Location: arthaa?status=success&msg=Pengalaman berhasil dihapus.");
            } else {
                header("Location: arthaa?status=error&msg=Gagal menghapus pengalaman.");
            }
            exit;
        }

        // TAMBAH SERTIFIKAT
        if (isset($_POST['tambah_sertifikat'])) {
            $gambar = $_FILES['gambar']['name'];
            $tmp = $_FILES['gambar']['tmp_name'];
            $ext = strtolower(pathinfo($gambar, PATHINFO_EXTENSION));

            if (in_array($ext, $allowed_extensions)) {
                $nama_gambar_baru = time() . "_" . $gambar;
                if (move_uploaded_file($tmp, "assets/" . $nama_gambar_baru)) {
                    if ($this->model->addCertificate($_POST['judul'], $_POST['penerbit'], $_POST['deskripsi'], $nama_gambar_baru)) {
                        header("Location: arthaa?status=success&msg=Sertifikat berhasil diunggah!");
                    } else {
                        header("Location: arthaa?status=error&msg=Gagal menyimpan data sertifikat.");
                    }
                } else {
                    header("Location: arthaa?status=error&msg=Gagal mengunggah file gambar.");
                }
            } else {
                header("Location: arthaa?status=error&msg=Format gambar tidak valid.");
            }
            exit;
        }

        // HAPUS SERTIFIKAT
        if (isset($_GET['hapus_sertifikat'])) {
            if ($this->model->deleteCertificate($_GET['hapus_sertifikat'])) {
                header("Location: arthaa?status=success&msg=Sertifikat berhasil dihapus.");
            } else {
                header("Location: arthaa?status=error&msg=Gagal menghapus sertifikat.");
            }
            exit;
        }
    }
}
?>
