<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Portfolio - <?php echo $profil['nama_lengkap'] ?? 'Artha'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .navbar {
            transition: transform 0.4s ease-in-out, background-color 0.3s ease !important;
            font-family: 'Poppins', sans-serif; /* Menggunakan Poppins di Navbar */
        }
        .navbar-nav .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
        }
        .navbar-nav .nav-link:hover {
            color: #ffffff !important;
            opacity: 1;
        }
        .navbar-hidden {
            transform: translateY(-100%);
        }
    </style>
</head>
<body>
    <div id="app">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm">
            <div class="container">
                <a class="navbar-brand fw-bold text-white d-flex align-items-center" href="#">
                    <img src="assets/Logo Portofolio.png" alt="Logo" height="40" class="d-inline-block align-text-top me-2">
                    Portofolio
                </a>
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link px-3" href="#home" @click="closeNavbar">Home</a></li>
                        <li class="nav-item"><a class="nav-link px-3" href="#about" @click="closeNavbar">About</a></li>
                        <li class="nav-item"><a class="nav-link px-3" href="#certificates" @click="closeNavbar">Certificates</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Home Section -->
        <section id="home" class="hero-section position-relative overflow-hidden">
            <div class="container position-relative py-5">
                <div class="row align-items-center flex-column-reverse flex-lg-row">
                    <div class="col-lg-6 text-center text-lg-start">
                        <h5 class="text-primary fw-bold mb-3 mt-4 mt-lg-0">Hi, I'm {{ shortName }}</h5>
                        <h1 class="display-3 fw-bold text-dark mb-3">Professional <span class="text-primary">Portfolio.</span></h1>
                        <p class="lead text-dark-emphasis mb-4 fs-4">{{ headline }}</p>
                        <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
                            <a href="#about" class="btn btn-primary btn-lg rounded-pill fw-bold">Learn More</a>
                        </div>
                    </div>
                    <div class="col-lg-6 text-center">
                        <div class="profile-container d-inline-block position-relative">
                            <div class="profile-glow"></div>
                            <img :src="formatImagePath(profileImage)" alt="Profile" class="profile-img">
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- About Me Section -->
        <section id="about" class="py-5 bg-white">
            <div class="container py-5">
                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <h2 class="section-title">About Me</h2>
                        <p class="fs-5 text-secondary">{{ aboutText }}</p>
                        <div class="mt-4">
                            <h5 class="fw-bold mb-3">Experience</h5>
                            <div v-for="exp in experiences" class="mb-3 border-start border-primary border-4 ps-3">
                                <span class="badge bg-primary mb-1">{{ exp.year }}</span>
                                <h6 class="fw-bold mb-0">{{ exp.title }}</h6>
                                <small class="text-muted">{{ exp.company }}</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <h5 class="fw-bold mb-4">Skills & Expertise</h5>
                        <div v-for="skill in skills" class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fw-medium">{{ skill.name }}</span>
                                <span class="text-muted">{{ skill.level }}%</span>
                            </div>
                            <div class="progress"><div class="progress-bar bg-primary" :style="{ width: skill.level + '%' }"></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Certificates Section -->
        <section id="certificates" class="py-5 bg-light">
            <div class="container py-5">
                <h2 class="section-title text-center mb-5">My Certificates</h2>
                <div class="row g-4">
                    <div v-for="cert in certificates" class="col-md-6 col-lg-4">
                        <div class="card h-100 shadow-sm border-0">
                            <img :src="formatImagePath(cert.image)" class="card-img-top" :alt="cert.title">
                            <div class="card-body text-center">
                                <small class="text-primary fw-bold">{{ cert.issuer }}</small>
                                <h5 class="card-title fw-bold">{{ cert.title }}</h5>
                                <p class="card-text text-muted small">{{ cert.description }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="text-center py-5">
            <div class="container">
                <ul class="list-inline mb-4">
                    <li class="list-inline-item"><a href="#home" class="text-white text-decoration-none px-3 opacity-75">Home</a></li>
                    <li class="list-inline-item"><a href="#about" class="text-white text-decoration-none px-3 opacity-75">About</a></li>
                    <li class="list-inline-item"><a href="#certificates" class="text-white text-decoration-none px-3 opacity-75">Certificates</a></li>
                </ul>
                <div class="social-links mb-3">
                    <a href="https://github.com/arthaa6days" target="_blank" class="text-white mx-2 fs-4"><i class="fab fa-github"></i></a>
                    <a href="https://www.instagram.com/vyartha_6/" target="_blank" class="text-white mx-2 fs-4"><i class="fab fa-instagram"></i></a>
                </div>
                <p class="mb-0 opacity-75">&copy; 2026 {{ name }}. All rights reserved.</p>
            </div>
        </footer>
    </div>

    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script>
        const { createApp } = Vue
        createApp({
            data() {
                return {
                    name: '<?php echo $profil['nama_lengkap'] ?? 'Artha'; ?>',
                    shortName: '<?php echo $profil['nama_panggilan'] ?? 'Artha'; ?>',
                    headline: '<?php echo $profil['headline'] ?? ''; ?>',
                    profileImage: '<?php echo $profil['foto_profil'] ?? 'assets/Profile 2.jpeg'; ?>',
                    aboutText: `<?php echo addslashes($profil['tentang_saya'] ?? ''); ?>`,
                    skills: <?php echo json_encode($keahlian); ?>,
                    experiences: <?php echo json_encode($pengalaman); ?>,
                    certificates: <?php echo json_encode($sertifikat); ?>
                }
            },
            methods: {
                    formatImagePath(path) {
                        if (!path) return 'assets/Profile 2.jpeg';
                        if (path.startsWith('assets/')) return path;
                        return 'assets/' + path;
                    },
                    closeNavbar() {
                        const navbarCollapse = document.getElementById('navbarNav');
                        if (navbarCollapse.classList.contains('show')) {
                            const bsCollapse = new bootstrap.Collapse(navbarCollapse);
                            bsCollapse.hide();
                        }
                    }
                }
            }).mount('#app')

        // Logika Hide/Show Navbar saat Scroll
        let lastScrollTop = 0;
        const navbar = document.querySelector('.navbar');

        window.addEventListener('scroll', function() {
            let scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            
            if (scrollTop > lastScrollTop && scrollTop > 100) {
                // Scroll Down - Sembunyikan
                navbar.classList.add('navbar-hidden');
            } else {
                // Scroll Up - Munculkan
                navbar.classList.remove('navbar-hidden');
            }
            lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
        });
    </script>
</body>
</html>
