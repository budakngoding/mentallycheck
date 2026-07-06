<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Assessment Selesai</title>

    <link href="{{ asset('sb-admin-2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('sb-admin-2/css/sb-admin-2.min.css') }}" rel="stylesheet">
</head>

<body class="bg-gradient-primary">

    <div class="container">

        <div class="row justify-content-center align-items-center pt-5" style="min-height: 100vh;">

            <div class="col-xl-8 col-lg-9 col-md-10">

                <div class="card o-hidden border-0 shadow-lg">
                    <div class="card-body p-5 text-center">

                        <div class="mb-4">
                            <i class="fas fa-check-circle text-success" style="font-size: 75px;"></i>
                        </div>

                        <h1 class="h3 text-gray-900 mb-3">
                            Assessment Berhasil Dikirim
                        </h1>

                        <p class="text-gray-700 mb-4">
                            Terima kasih. Data assessment Anda telah berhasil disimpan.
                        </p>

                        @if ($assessment)
                            <div class="card border-left-primary shadow mb-4 text-left">
                                <div class="card-body">

                                    <h5 class="font-weight-bold text-primary mb-3">
                                        <i class="fas fa-clipboard-list mr-1"></i>
                                        Hasil Assessment
                                    </h5>

                                    @if ($assessmentType === 'karyawan')
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <small class="text-muted">Nama Responden</small>
                                                <div class="font-weight-bold">
                                                    {{ $assessment->name }}
                                                </div>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <small class="text-muted">Jenis Assessment</small>
                                                <div class="font-weight-bold">
                                                    Assessment Burnout Karyawan
                                                </div>
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <small class="text-muted">Skor Kelelahan Emosional</small>
                                                <div class="font-weight-bold">
                                                    {{ $assessment->emotional_score }}
                                                </div>
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <small class="text-muted">Skor Depersonalisasi</small>
                                                <div class="font-weight-bold">
                                                    {{ $assessment->depersonalization_score }}
                                                </div>
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <small class="text-muted">Skor Prestasi Diri</small>
                                                <div class="font-weight-bold">
                                                    {{ $assessment->personal_achievement_score }}
                                                </div>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <small class="text-muted">Total Skor</small>
                                                <div class="h5 font-weight-bold text-gray-900">
                                                    {{ $assessment->total_score }}
                                                </div>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <small class="text-muted">Kategori</small>
                                                <div>
                                                    @if ($assessment->category === 'Tinggi')
                                                        <span class="badge badge-danger p-2">
                                                            {{ $assessment->category }}
                                                        </span>
                                                    @elseif ($assessment->category === 'Sedang')
                                                        <span class="badge badge-warning p-2">
                                                            {{ $assessment->category }}
                                                        </span>
                                                    @else
                                                        <span class="badge badge-success p-2">
                                                            {{ $assessment->category }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="alert alert-light border mt-3">
                                            <strong>Interpretasi:</strong><br>
                                            {{ $assessment->interpretation }}
                                        </div>

                                        @if ($assessment->category === 'Tinggi')
                                            <div class="alert alert-danger text-left">
                                                <h6 class="font-weight-bold">
                                                    <i class="fas fa-exclamation-triangle mr-1"></i>
                                                    Tindak Lanjut Diperlukan
                                                </h6>

                                                <p class="mb-2">
                                                    Berdasarkan hasil assessment, Anda berada pada kategori
                                                    <strong>burnout tinggi</strong>. Silakan melanjutkan ke tahap
                                                    <strong>tes wawancara</strong> untuk pendalaman kondisi dan
                                                    kebutuhan intervensi.
                                                </p>

                                                <a href="#" class="btn btn-danger">
                                                    <i class="fas fa-comments mr-1"></i>
                                                    Lanjut Tes Wawancara
                                                </a>
                                            </div>
                                        @elseif ($assessment->category === 'Sedang')
                                            <div class="alert alert-warning text-left">
                                                <h6 class="font-weight-bold">
                                                    <i class="fas fa-info-circle mr-1"></i>
                                                    Perlu Perhatian
                                                </h6>

                                                <p class="mb-0">
                                                    Terdapat gejala burnout yang perlu diperhatikan. Disarankan untuk
                                                    melakukan pemantauan, evaluasi beban kerja, dan konsultasi apabila
                                                    kondisi berlanjut.
                                                </p>
                                            </div>
                                        @else
                                            <div class="alert alert-success text-left">
                                                <h6 class="font-weight-bold">
                                                    <i class="fas fa-check mr-1"></i>
                                                    Kondisi Relatif Aman
                                                </h6>

                                                <p class="mb-0">
                                                    Burnout belum tampak signifikan. Tetap jaga keseimbangan kerja,
                                                    istirahat, dan kesehatan mental.
                                                </p>
                                            </div>
                                        @endif

                                    @elseif ($assessmentType === 'manajer')
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <small class="text-muted">Nama Responden</small>
                                                <div class="font-weight-bold">
                                                    {{ $assessment->name }}
                                                </div>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <small class="text-muted">Jenis Assessment</small>
                                                <div class="font-weight-bold">
                                                    Assessment Manajemen
                                                </div>
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <small class="text-muted">Total Skor</small>
                                                <div class="h5 font-weight-bold text-gray-900">
                                                    {{ $assessment->total_score }}
                                                </div>
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <small class="text-muted">Persentase</small>
                                                <div class="h5 font-weight-bold text-gray-900">
                                                    {{ number_format($assessment->percentage, 2) }}%
                                                </div>
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <small class="text-muted">Kategori</small>
                                                <div>
                                                    @if ($assessment->category === 'Sesuai')
                                                        <span class="badge badge-success p-2">
                                                            {{ $assessment->category }}
                                                        </span>
                                                    @else
                                                        <span class="badge badge-danger p-2">
                                                            {{ $assessment->category }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="alert alert-light border mt-3">
                                            <strong>Interpretasi:</strong><br>
                                            {{ $assessment->interpretation }}
                                        </div>

                                        @if ($assessment->category === 'Tidak Sesuai')
                                            <div class="alert alert-danger text-left">
                                                <h6 class="font-weight-bold">
                                                    <i class="fas fa-exclamation-triangle mr-1"></i>
                                                    Perlu Perbaikan Kebijakan
                                                </h6>

                                                <p class="mb-0">
                                                    Hasil assessment menunjukkan bahwa kebijakan atau program pencegahan
                                                    burnout belum sesuai. Perlu dilakukan evaluasi kebijakan, dukungan
                                                    psikologis, edukasi burnout, serta monitoring kesehatan mental
                                                    karyawan.
                                                </p>
                                            </div>
                                        @else
                                            <div class="alert alert-success text-left">
                                                <h6 class="font-weight-bold">
                                                    <i class="fas fa-check mr-1"></i>
                                                    Kebijakan Sudah Sesuai
                                                </h6>

                                                <p class="mb-0">
                                                    Hasil assessment menunjukkan bahwa kebijakan dan program manajemen
                                                    sudah mendukung pencegahan burnout.
                                                </p>
                                            </div>
                                        @endif
                                    @endif

                                </div>
                            </div>
                        @else
                            <div class="alert alert-info text-left">
                                Data hasil assessment tidak ditemukan pada sesi ini. Silakan kembali ke halaman utama.
                            </div>
                        @endif

                        <hr>

                        <div class="row mt-4">
                            <div class="col-md-6 mb-2">
                                <a href="{{ route('home') }}" class="btn btn-primary btn-block">
                                    <i class="fas fa-home mr-1"></i>
                                    Kembali ke Beranda
                                </a>
                            </div>

                            <div class="col-md-6 mb-2">
                                <a href="{{ route('assessment.employee') }}" class="btn btn-outline-primary btn-block">
                                    <i class="fas fa-user mr-1"></i>
                                    Isi Assessment Karyawan
                                </a>
                            </div>
                        </div>

                        <div class="mt-2">
                            <a href="{{ route('assessment.manager') }}" class="btn btn-outline-success btn-block">
                                <i class="fas fa-user-tie mr-1"></i>
                                Isi Assessment Manajer
                            </a>
                        </div>

                    </div>
                </div>

                <div class="text-center mt-4">
                    <small class="text-white">
                        &copy; {{ date('Y') }} Burnout Assessment Tools
                    </small>
                </div>

            </div>

        </div>

    </div>

    <script src="{{ asset('sb-admin-2/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('sb-admin-2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('sb-admin-2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('sb-admin-2/js/sb-admin-2.min.js') }}"></script>

</body>

</html>