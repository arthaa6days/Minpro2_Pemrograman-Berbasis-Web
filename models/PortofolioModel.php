<?php
class PortofolioModel {
    private $db;

    public function __construct($koneksi) {
        $this->db = $koneksi;
    }

    // PROFIL
    public function getProfil() {
        $query = mysqli_query($this->db, "SELECT * FROM profil LIMIT 1");
        return mysqli_fetch_assoc($query);
    }

    public function updateProfil($nama_lengkap, $nama_panggilan, $headline, $tentang_saya, $foto_profil = null) {
        $check = $this->getProfil();
        if ($check) {
            $sql = "UPDATE profil SET nama_lengkap='$nama_lengkap', nama_panggilan='$nama_panggilan', headline='$headline', tentang_saya='$tentang_saya'";
            if ($foto_profil) {
                // Hapus foto lama jika ada
                if ($check['foto_profil'] && file_exists($check['foto_profil'])) {
                    unlink($check['foto_profil']);
                }
                $sql .= ", foto_profil='assets/$foto_profil'";
            }
            $sql .= " WHERE id=1";
            return mysqli_query($this->db, $sql);
        } else {
            $foto = $foto_profil ? "assets/$foto_profil" : "";
            return mysqli_query($this->db, "INSERT INTO profil (nama_lengkap, nama_panggilan, headline, tentang_saya, foto_profil) VALUES ('$nama_lengkap', '$nama_panggilan', '$headline', '$tentang_saya', '$foto')");
        }
    }

    // KEAHLIAN (SKILLS)
    public function getSkills() {
        $query = mysqli_query($this->db, "SELECT * FROM keahlian");
        $data = [];
        while($row = mysqli_fetch_assoc($query)) $data[] = $row;
        return $data;
    }

    public function addSkill($nama, $level) {
        return mysqli_query($this->db, "INSERT INTO keahlian (nama_keahlian, level) VALUES ('$nama', '$level')");
    }

    public function deleteSkill($id) {
        return mysqli_query($this->db, "DELETE FROM keahlian WHERE id=$id");
    }

    // PENGALAMAN
    public function getExperiences() {
        $query = mysqli_query($this->db, "SELECT * FROM pengalaman ORDER BY id DESC");
        $data = [];
        while($row = mysqli_fetch_assoc($query)) $data[] = $row;
        return $data;
    }

    public function addExperience($tahun, $judul, $perusahaan) {
        return mysqli_query($this->db, "INSERT INTO pengalaman (tahun, judul, perusahaan) VALUES ('$tahun', '$judul', '$perusahaan')");
    }

    public function deleteExperience($id) {
        return mysqli_query($this->db, "DELETE FROM pengalaman WHERE id=$id");
    }

    // SERTIFIKAT
    public function getCertificates() {
        $query = mysqli_query($this->db, "SELECT * FROM sertifikat ORDER BY id DESC");
        $data = [];
        while($row = mysqli_fetch_assoc($query)) $data[] = $row;
        return $data;
    }

    public function addCertificate($judul, $penerbit, $deskripsi, $gambar) {
        $foto = "assets/" . $gambar;
        return mysqli_query($this->db, "INSERT INTO sertifikat (judul_sertifikat, penerbit, deskripsi, gambar_sertifikat) VALUES ('$judul', '$penerbit', '$deskripsi', '$foto')");
    }

    public function deleteCertificate($id) {
        $query = mysqli_query($this->db, "SELECT gambar_sertifikat FROM sertifikat WHERE id = $id");
        $data = mysqli_fetch_assoc($query);
        if ($data) {
            $path = $data['gambar_sertifikat'];
            if (file_exists($path)) unlink($path);
        }
        return mysqli_query($this->db, "DELETE FROM sertifikat WHERE id = $id");
    }
}
?>
