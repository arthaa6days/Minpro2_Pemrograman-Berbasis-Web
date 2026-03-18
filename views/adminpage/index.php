<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Portofolio</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #0d6efd;
            --secondary-bg: #f8faff;
            --card-shadow: 0 10px 30px rgba(13, 110, 253, 0.05);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--secondary-bg);
            color: #2d3436;
        }

        /* Navbar Style */
        .navbar-admin {
            background: linear-gradient(135deg, var(--primary-color) 0%, #60a5fa 100%) !important;
            padding: 1rem 0;
            box-shadow: 0 4px 20px rgba(13, 110, 253, 0.15);
        }

        /* Card Customization */
        .card {
            border: 1px solid #e2e8f0; /* Menambahkan border halus */
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            margin-bottom: 30px;
            background-color: #fff;
        }

        .card:hover {
            border-color: var(--primary-color);
            box-shadow: 0 15px 35px rgba(13, 110, 253, 0.08);
        }

        .card-header {
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 1.25rem 1.5rem;
            border-radius: 20px 20px 0 0 !important;
            font-weight: 700;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .card-body {
            padding: 1.5rem;
        }

        /* Form Controls */
        .form-control, .form-select {
            border-radius: 12px;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            background-color: #fcfcfc;
        }

        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1);
            border-color: var(--primary-color);
        }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, #60a5fa 100%) !important;
            border: none;
            border-radius: 12px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            color: white !important;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(13, 110, 253, 0.2);
            opacity: 0.9;
        }

        .btn-success {
            background: linear-gradient(135deg, #10b981 0%, #34d399 100%) !important;
            border: none;
            border-radius: 10px;
            color: white !important;
        }

        .btn-success:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        /* Progress Bar */
        .progress-bar {
            background: linear-gradient(90deg, var(--primary-color) 0%, #60a5fa 100%) !important;
        }

        .btn-danger-custom {
            color: #ef4444;
            background: #fee2e2;
            border: none;
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 0.85rem;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-danger-custom:hover {
            background: #ef4444;
            color: #fff;
        }

        /* Table Styling */
        .table {
            vertical-align: middle;
        }

        .table thead th {
            border: none;
            background-color: #f8fafc;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            padding: 1rem;
        }

        /* Certificate Item */
        .cert-item {
            background: #fff;
            border-radius: 15px;
            padding: 10px;
            border: 1px solid #f1f5f9;
        }

        .cert-img {
            height: 100px;
            width: 100%;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark navbar-admin mb-5">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
                <img src="assets/Logo Portofolio.png" alt="Logo" height="40" class="d-inline-block align-text-top me-2">
                Admin Panel
            </a>
            <a href="index.php" class="btn btn-light btn-sm fw-bold px-3 rounded-pill">
                <i class="fas fa-external-link-alt me-1"></i> Preview Site
            </a>
        </div>
    </nav>

    <div class="container">
        <div class="row">
            <!-- 1. KELOLA PROFIL -->
            <div class="col-12 mb-4">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-id-card text-primary"></i> 1. Informasi Profil Utama
                    </div>
                    <div class="card-body">
                        <form action="arthaa" method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label small fw-bold text-muted">Nama Lengkap</label>
                                    <input type="text" name="nama_lengkap" class="form-control" value="<?php echo $profil['nama_lengkap'] ?? ''; ?>" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label small fw-bold text-muted">Nama Panggilan</label>
                                    <input type="text" name="nama_panggilan" class="form-control" value="<?php echo $profil['nama_panggilan'] ?? ''; ?>" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label small fw-bold text-muted">Foto Profil (Opsional)</label>
                                    <input type="file" name="foto_profil" class="form-control">
                                </div>
                                <div class="col-md-12 mb-3">
                                    <label class="form-label small fw-bold text-muted">Headline (Slogan)</label>
                                    <input type="text" name="headline" class="form-control" value="<?php echo $profil['headline'] ?? ''; ?>">
                                </div>
                                <div class="col-md-12 mb-4">
                                    <label class="form-label small fw-bold text-muted">Tentang Saya</label>
                                    <textarea name="tentang_saya" class="form-control" rows="4"><?php echo $profil['tentang_saya'] ?? ''; ?></textarea>
                                </div>
                            </div>
                            <button type="submit" name="update_profil" class="btn btn-primary px-4">
                                <i class="fas fa-save me-2"></i> Simpan Perubahan Profil
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- 2. KELOLA SKILL -->
            <div class="col-lg-6 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <i class="fas fa-laptop-code text-primary"></i> 
                    </div>
                    <div class="card-body">
                        <form action="arthaa" method="POST" class="mb-4">
                            <div class="p-3 bg-light rounded-4 border">
                                <div class="row g-2">
                                    <div class="col-7">
                                        <input type="text" name="nama_keahlian" placeholder="Nama Skill" class="form-control form-control-sm border-0 shadow-none" required>
                                    </div>
                                    <div class="col-3">
                                        <input type="number" name="level" placeholder="%" class="form-control form-control-sm border-0 shadow-none text-center" required>
                                    </div>
                                    <div class="col-2">
                                        <button type="submit" name="tambah_skill" class="btn btn-success btn-sm w-100 h-100">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Skill</th>
                                        <th>Level</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($skills as $s): ?>
                                    <tr>
                                        <td class="fw-bold"><?php echo $s['nama_keahlian']; ?></td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="progress flex-grow-1" style="height: 6px;">
                                                    <div class="progress-bar" style="width: <?php echo $s['level']; ?>%"></div>
                                                </div>
                                                <small class="text-muted"><?php echo $s['level']; ?>%</small>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            <a href="arthaa?hapus_skill=<?php echo $s['id']; ?>" class="btn-danger-custom" onclick="return confirm('Hapus skill ini?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. KELOLA PENGALAMAN -->
            <div class="col-lg-6 mb-4">
                <div class="card h-100">
                    <div class="card-header">
                        <i class="fas fa-briefcase text-primary"></i> 3. Pengalaman
                    </div>
                    <div class="card-body">
                        <form action="arthaa" method="POST" class="mb-4">
                            <div class="p-3 bg-light rounded-4 border">
                                <div class="row g-2">
                                    <div class="col-sm-4"><input type="text" name="tahun" placeholder="Tahun" class="form-control form-control-sm border-0 shadow-none" required></div>
                                    <div class="col-sm-8"><input type="text" name="judul" placeholder="Jabatan" class="form-control form-control-sm border-0 shadow-none" required></div>
                                    <div class="col-10 mt-2">
                                        <input type="text" name="perusahaan" placeholder="Organisasi/Perusahaan" class="form-control form-control-sm border-0 shadow-none" required>
                                    </div>
                                    <div class="col-2 mt-2">
                                        <button type="submit" name="tambah_pengalaman" class="btn btn-success btn-sm w-100 h-100">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Tahun</th>
                                        <th>Jabatan</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($experiences as $e): ?>
                                    <tr>
                                        <td class="small"><?php echo $e['tahun']; ?></td>
                                        <td class="fw-bold"><?php echo $e['judul']; ?></td>
                                        <td class="text-end">
                                            <a href="arthaa?hapus_pengalaman=<?php echo $e['id']; ?>" class="btn-danger-custom">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. KELOLA SERTIFIKAT -->
            <div class="col-12 mb-5">
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-certificate text-primary"></i> 4. Kelola Sertifikat
                    </div>
                    <div class="card-body">
                        <form action="arthaa" method="POST" enctype="multipart/form-data" class="mb-4 p-4 bg-light rounded-4">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Judul Sertifikat</label>
                                    <input type="text" name="judul" class="form-control border-0" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Penerbit</label>
                                    <input type="text" name="penerbit" class="form-control border-0" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">File Gambar</label>
                                    <input type="file" name="gambar" class="form-control border-0" required>
                                </div>
                                <div class="col-md-12">
                                    <textarea name="deskripsi" placeholder="Deskripsi Singkat" class="form-control border-0" rows="1"></textarea>
                                </div>
                            </div>
                            <button type="submit" name="tambah_sertifikat" class="btn btn-primary mt-3 px-4">
                                <i class="fas fa-upload me-2"></i> Unggah Sertifikat
                            </button>
                        </form>
                        
                        <div class="row g-3">
                            <?php foreach($certificates as $c): ?>
                            <div class="col-xl-3 col-lg-4 col-md-6">
                                <div class="cert-item shadow-sm">
                                    <img src="assets/<?php echo $c['gambar_sertifikat']; ?>" class="cert-img">
                                    <div class="px-2 pb-2">
                                        <h6 class="fw-bold text-truncate mb-1" title="<?php echo $c['judul_sertifikat']; ?>"><?php echo $c['judul_sertifikat']; ?></h6>
                                        <p class="small text-muted mb-2"><?php echo $c['penerbit']; ?></p>
                                        <a href="arthaa?hapus_sertifikat=<?php echo $c['id']; ?>" class="btn btn-outline-danger btn-sm w-100 rounded-pill" onclick="return confirm('Hapus?')">
                                            <i class="fas fa-trash-alt me-1"></i> Hapus
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Cek Parameter URL untuk Status
        const urlParams = new URLSearchParams(window.location.search);
        const status = urlParams.get('status');
        const msg = urlParams.get('msg');

        if (status && msg) {
            Swal.fire({
                icon: status === 'success' ? 'success' : 'error',
                title: status === 'success' ? 'Berhasil!' : 'Terjadi Kesalahan',
                text: msg,
                confirmButtonColor: '#0d6efd',
                timer: 3000,
                timerProgressBar: true
            }).then(() => {
                // Bersihkan URL dari parameter setelah alert ditutup
                window.history.replaceState({}, document.title, window.location.pathname);
            });
        }
    </script>
</body>
</html>
