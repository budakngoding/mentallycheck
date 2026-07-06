<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Burnout Assessment Tools</title>

    <!-- Fontawesome SB Admin 2 -->
    <link href="{{ asset('sb-admin-2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">

    <!-- SB Admin 2 CSS -->
    <link href="{{ asset('sb-admin-2/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <style>
        .hero-section {
            min-height: 100vh;
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            position: relative;
            overflow: hidden;
        }

        .hero-pattern {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0.08;
            background-image: radial-gradient(#ffffff 1px, transparent 1px);
            background-size: 30px 30px;
        }

        .landing-navbar {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(8px);
        }

        .hero-title {
            font-size: 2.8rem;
            font-weight: 800;
            color: #ffffff;
        }

        .hero-subtitle {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.85);
            line-height: 1.8;
        }

        .assessment-card {
            transition: all 0.3s ease;
            border-radius: 1rem;
        }

        .assessment-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 1rem 2rem rgba(0, 0, 0, 0.18) !important;
        }

        .icon-circle-lg {
            width: 80px;
            height: 80px;
            border-radius: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem auto;
            font-size: 2rem;
        }

        .section-white {
            background: #ffffff;
        }

        .step-number {
            width: 45px;
            height: 45px;
            border-radius: 100%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .hero-title {
                font-size: 2rem;
            }
        }
    </style>
</head>

<body>

    <!-- Hero Section -->
    <section class="hero-section">

        <div class="hero-pattern"></div>

        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark landing-navbar">
            <div class="container">
                <a class="navbar-brand font-weight-bold" href="{{ route('home') }}">
                    <i class="fas fa-brain mr-2"></i>
                    Burnout Assessment Tools
                </a>

                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarLanding"
                    aria-controls="navbarLanding" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarLanding">
                    <ul class="navbar-nav ml-auto">
                        <li class="nav-item">
                            <a href="#assessment" class="nav-link">Mulai Assessment</a>
                        </li>

                        <li class="nav-item">
                            <a href="#alur" class="nav-link">Alur Pengisian</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Hero Content -->
        <div class="container position-relative">
            <div class="row align-items-center" style="min-height: calc(100vh - 80px);">

                <div class="col-lg-6 mb-5 mb-lg-0">
                    <h1 class="hero-title mb-4">
                        Sistem Assessment Burnout Karyawan
                    </h1>

                    <p class="hero-subtitle mb-4">
                        Aplikasi ini digunakan sebagai alat skrining awal untuk melihat kondisi burnout karyawan
                        serta kesiapan manajemen dalam mendukung pencegahan burnout di lingkungan kerja.
                    </p>

                    <div class="d-flex flex-column flex-sm-row">
                        <a href="#assessment" class="btn btn-light btn-lg shadow-sm mr-sm-3 mb-3 mb-sm-0">
                            <i class="fas fa-play-circle mr-1"></i>
                            Mulai Assessment
                        </a>

                        <a href="#alur" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-info-circle mr-1"></i>
                            Lihat Alur
                        </a>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card shadow-lg border-0 assessment-card">
                        <div class="card-body p-5 text-center">

                            <div class="icon-circle-lg bg-primary text-white">
                                <i class="fas fa-clipboard-check"></i>
                            </div>

                            <h4 class="font-weight-bold text-gray-900 mb-3">
                                Pilih Jenis Assessment
                            </h4>

                            <p class="text-muted mb-4">
                                Silakan pilih jenis assessment sesuai dengan peran atau jabatan Anda.
                            </p>

                            <a href="{{ route('assessment.employee') }}" class="btn btn-primary btn-block btn-lg mb-3">
                                <i class="fas fa-user mr-1"></i>
                                Assessment Karyawan
                            </a>

                            <a href="{{ route('assessment.manager') }}" class="btn btn-success btn-block btn-lg">
                                <i class="fas fa-user-tie mr-1"></i>
                                Assessment Manajer
                            </a>

                        </div>
                    </div>
                </div>

            </div>
        </div>

    </section>

    <!-- Assessment Cards Section -->
    <section id="assessment" class="section-white py-5">
        <div class="container">

            <div class="text-center mb-5">
                <h2 class="h3 text-gray-900 font-weight-bold">
                    Mulai Assessment
                </h2>
                <p class="text-muted">
                    Pilih form assessment sesuai kategori responden.
                </p>
            </div>

            <div class="row justify-content-center">

                <!-- Karyawan -->
                <div class="col-lg-5 col-md-6 mb-4">
                    <div class="card assessment-card shadow border-0 h-100">
                        <div class="card-body p-5 text-center">

                            <div class="icon-circle-lg bg-primary text-white">
                                <i class="fas fa-users"></i>
                            </div>

                            <h4 class="font-weight-bold text-gray-900">
                                Assessment Karyawan
                            </h4>

                            <p class="text-muted my-4">
                                Digunakan untuk mengisi skrining burnout berdasarkan kondisi yang dirasakan
                                dalam pekerjaan.
                            </p>

                            <ul class="list-unstyled text-left text-muted mb-4">
                                <li class="mb-2">
                                    <i class="fas fa-check text-success mr-2"></i>
                                    Mengisi identitas responden
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check text-success mr-2"></i>
                                    Menjawab pernyataan assessment
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check text-success mr-2"></i>
                                    Mendapatkan kategori hasil
                                </li>
                            </ul>

                            <a href="{{ route('assessment.employee') }}" class="btn btn-primary btn-block">
                                <i class="fas fa-arrow-right mr-1"></i>
                                Isi Assessment Karyawan
                            </a>

                        </div>
                    </div>
                </div>

                <!-- Manajer -->
                <div class="col-lg-5 col-md-6 mb-4">
                    <div class="card assessment-card shadow border-0 h-100">
                        <div class="card-body p-5 text-center">

                            <div class="icon-circle-lg bg-success text-white">
                                <i class="fas fa-user-tie"></i>
                            </div>

                            <h4 class="font-weight-bold text-gray-900">
                                Assessment Manajer
                            </h4>

                            <p class="text-muted my-4">
                                Digunakan untuk menilai kesiapan kebijakan dan dukungan manajemen terhadap
                                pencegahan burnout.
                            </p>

                            <ul class="list-unstyled text-left text-muted mb-4">
                                <li class="mb-2">
                                    <i class="fas fa-check text-success mr-2"></i>
                                    Mengisi identitas manajer
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check text-success mr-2"></i>
                                    Menjawab pilihan Ya/Tidak
                                </li>
                                <li class="mb-2">
                                    <i class="fas fa-check text-success mr-2"></i>
                                    Mendapatkan kategori kesesuaian
                                </li>
                            </ul>

                            <a href="{{ route('assessment.manager') }}" class="btn btn-success btn-block">
                                <i class="fas fa-arrow-right mr-1"></i>
                                Isi Assessment Manajer
                            </a>

                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- Alur Section -->
    <section id="alur" class="py-5 bg-light">
        <div class="container">

            <div class="text-center mb-5">
                <h2 class="h3 text-gray-900 font-weight-bold">
                    Alur Pengisian Assessment
                </h2>
                <p class="text-muted">
                    Ikuti langkah sederhana berikut untuk menyelesaikan assessment.
                </p>
            </div>

            <div class="row text-center">

                <div class="col-md-3 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="step-number bg-primary text-white mb-3">
                                1
                            </div>
                            <h6 class="font-weight-bold">Pilih Form</h6>
                            <p class="text-muted small mb-0">
                                Pilih assessment karyawan atau manajer sesuai peran Anda.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="step-number bg-primary text-white mb-3">
                                2
                            </div>
                            <h6 class="font-weight-bold">Isi Identitas</h6>
                            <p class="text-muted small mb-0">
                                Lengkapi data diri seperti nama, usia, pendidikan, unit kerja, dan jabatan.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="step-number bg-primary text-white mb-3">
                                3
                            </div>
                            <h6 class="font-weight-bold">Jawab Pertanyaan</h6>
                            <p class="text-muted small mb-0">
                                Jawab seluruh pertanyaan sesuai kondisi yang sebenarnya.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="step-number bg-primary text-white mb-3">
                                4
                            </div>
                            <h6 class="font-weight-bold">Lihat Hasil</h6>
                            <p class="text-muted small mb-0">
                                Sistem akan menampilkan kategori dan informasi tindak lanjut.
                            </p>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- Info Section -->
    <section class="py-5 section-white">
        <div class="container">

            <div class="row align-items-center">

                <div class="col-lg-6 mb-4 mb-lg-0">
                    <h3 class="font-weight-bold text-gray-900 mb-3">
                        Catatan Penting
                    </h3>

                    <p class="text-muted">
                        Assessment ini digunakan sebagai skrining awal dan bahan monitoring. Hasil yang muncul
                        bukan merupakan diagnosis medis, namun dapat menjadi dasar untuk tindak lanjut,
                        evaluasi beban kerja, atau wawancara lanjutan apabila diperlukan.
                    </p>
                </div>

                <div class="col-lg-6">
                    <div class="card border-left-info shadow">
                        <div class="card-body">
                            <h5 class="font-weight-bold text-info">
                                <i class="fas fa-shield-alt mr-1"></i>
                                Kerahasiaan Data
                            </h5>
                            <p class="mb-0 text-muted">
                                Data yang diisi akan digunakan untuk kebutuhan monitoring dan evaluasi internal.
                                Pastikan seluruh jawaban diberikan secara jujur sesuai kondisi yang dirasakan.
                            </p>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- Footer -->
    <footer class="py-4 bg-white">
        <div class="container">
            <div class="text-center text-muted small">
                &copy; {{ date('Y') }} Burnout Assessment Tools. All Rights Reserved.
            </div>
        </div>
    </footer>

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('sb-admin-2/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('sb-admin-2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('sb-admin-2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- SB Admin 2 scripts -->
    <script src="{{ asset('sb-admin-2/js/sb-admin-2.min.js') }}"></script>

</body>

</html>
