<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Assessment Manajer</title>

    <!-- Custom fonts for this template-->
    <link href="{{ asset('sb-admin-2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">

    <!-- Custom styles for this template-->
    <link href="{{ asset('sb-admin-2/css/sb-admin-2.min.css') }}" rel="stylesheet">
</head>

<body class="bg-gradient-primary">

    <div class="container">

        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-11 col-md-12">

                <div class="card o-hidden border-0 shadow-lg my-5">

                    <div class="card-body p-0">

                        <div class="p-5">

                            <div class="text-center mb-4">
                                <h1 class="h4 text-gray-900 mb-2">
                                    Assessment Manajemen
                                </h1>
                                <p class="text-muted">
                                    Skrining kebijakan dan kesiapan manajemen dalam pencegahan burnout karyawan.
                                </p>
                            </div>

                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <strong>Periksa kembali data Anda.</strong>
                                    <ul class="mb-0 mt-2">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('assessment.manager.store') }}" method="POST">
                                @csrf

                                <div class="card border-left-primary shadow mb-4">
                                    <div class="card-body">

                                        <h5 class="font-weight-bold text-primary mb-3">
                                            <i class="fas fa-user-tie mr-1"></i>
                                            Identitas Responden
                                        </h5>

                                        <div class="form-row">

                                            <div class="form-group col-md-6">
                                                <label for="name">Nama Lengkap</label>
                                                <input type="text"
                                                       name="name"
                                                       id="name"
                                                       class="form-control @error('name') is-invalid @enderror"
                                                       value="{{ old('name') }}"
                                                       placeholder="Masukkan nama lengkap"
                                                       required>

                                                @error('name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label for="gender">Jenis Kelamin</label>
                                                <select name="gender"
                                                        id="gender"
                                                        class="form-control @error('gender') is-invalid @enderror"
                                                        required>
                                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                                    <option value="L" {{ old('gender') == 'L' ? 'selected' : '' }}>
                                                        Laki-laki
                                                    </option>
                                                    <option value="P" {{ old('gender') == 'P' ? 'selected' : '' }}>
                                                        Perempuan
                                                    </option>
                                                </select>

                                                @error('gender')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                        </div>

                                        <div class="form-row">

                                            <div class="form-group col-md-4">
                                                <label for="age">Usia</label>
                                                <input type="number"
                                                       name="age"
                                                       id="age"
                                                       class="form-control @error('age') is-invalid @enderror"
                                                       value="{{ old('age') }}"
                                                       placeholder="Contoh: 35"
                                                       min="15"
                                                       max="100"
                                                       required>

                                                @error('age')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="form-group col-md-4">
                                                <label for="education">Pendidikan Akhir</label>
                                                <select name="education"
                                                        id="education"
                                                        class="form-control @error('education') is-invalid @enderror"
                                                        required>
                                                    <option value="">-- Pilih Pendidikan --</option>
                                                    <option value="SMA/SMK" {{ old('education') == 'SMA/SMK' ? 'selected' : '' }}>
                                                        SMA/SMK
                                                    </option>
                                                    <option value="D1" {{ old('education') == 'D1' ? 'selected' : '' }}>
                                                        D1
                                                    </option>
                                                    <option value="D2" {{ old('education') == 'D2' ? 'selected' : '' }}>
                                                        D2
                                                    </option>
                                                    <option value="D3" {{ old('education') == 'D3' ? 'selected' : '' }}>
                                                        D3
                                                    </option>
                                                    <option value="D4/S1" {{ old('education') == 'D4/S1' ? 'selected' : '' }}>
                                                        D4/S1
                                                    </option>
                                                    <option value="S2" {{ old('education') == 'S2' ? 'selected' : '' }}>
                                                        S2
                                                    </option>
                                                    <option value="S3" {{ old('education') == 'S3' ? 'selected' : '' }}>
                                                        S3
                                                    </option>
                                                    <option value="Lainnya" {{ old('education') == 'Lainnya' ? 'selected' : '' }}>
                                                        Lainnya
                                                    </option>
                                                </select>

                                                @error('education')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="form-group col-md-4">
                                                <label for="department">Unit Kerja</label>
                                                <input type="text"
                                                       name="department"
                                                       id="department"
                                                       class="form-control @error('department') is-invalid @enderror"
                                                       value="{{ old('department') }}"
                                                       placeholder="Contoh: SDM / Akademik">

                                                @error('department')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                        </div>

                                        <div class="form-row">

                                            <div class="form-group col-md-6">
                                                <label for="position">Jabatan</label>
                                                <input type="text"
                                                       name="position"
                                                       id="position"
                                                       class="form-control @error('position') is-invalid @enderror"
                                                       value="{{ old('position') }}"
                                                       placeholder="Contoh: Kepala Unit / Manajer / Koordinator">

                                                @error('position')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                        </div>

                                    </div>
                                </div>

                                <div class="card shadow mb-4">
                                    <div class="card-header py-3">
                                        <h5 class="m-0 font-weight-bold text-primary">
                                            <i class="fas fa-clipboard-list mr-1"></i>
                                            Pertanyaan Assessment Manajemen
                                        </h5>
                                    </div>

                                    <div class="card-body">

                                        <div class="alert alert-info">
                                            <strong>Petunjuk:</strong>
                                            Pilih <strong>Ya</strong> apabila kebijakan, prosedur, atau program tersedia
                                            dan diterapkan. Pilih <strong>Tidak</strong> apabila belum tersedia atau belum diterapkan.
                                        </div>

                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead class="thead-light">
                                                    <tr class="text-center">
                                                        <th style="width: 60px;">No</th>
                                                        <th>Pernyataan</th>
                                                        <th style="width: 100px;">Ya</th>
                                                        <th style="width: 100px;">Tidak</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @foreach ($questions as $no => $teks)
                                                        <tr>
                                                            <td class="text-center align-middle">
                                                                {{ $no }}
                                                            </td>

                                                            <td class="align-middle">
                                                                {{ $teks }}

                                                                @error('q' . $no)
                                                                    <div class="text-danger small mt-1">
                                                                        {{ $message }}
                                                                    </div>
                                                                @enderror
                                                            </td>

                                                            <td class="text-center align-middle">
                                                                <input type="radio"
                                                                       name="q{{ $no }}"
                                                                       value="1"
                                                                       {{ old('q' . $no) == '1' ? 'checked' : '' }}
                                                                       required>
                                                            </td>

                                                            <td class="text-center align-middle">
                                                                <input type="radio"
                                                                       name="q{{ $no }}"
                                                                       value="0"
                                                                       {{ old('q' . $no) == '0' ? 'checked' : '' }}
                                                                       required>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-2">
                                        <a href="{{ route('home') }}" class="btn btn-secondary btn-block">
                                            <i class="fas fa-arrow-left mr-1"></i>
                                            Kembali
                                        </a>
                                    </div>

                                    <div class="col-md-6 mb-2">
                                        <button type="submit" class="btn btn-primary btn-block">
                                            <i class="fas fa-paper-plane mr-1"></i>
                                            Submit Assessment
                                        </button>
                                    </div>
                                </div>

                            </form>

                        </div>

                    </div>

                </div>

                <div class="text-center mb-4">
                    <small class="text-white">
                        &copy; {{ date('Y') }} Burnout Assessment Tools
                    </small>
                </div>

            </div>

        </div>

    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('sb-admin-2/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('sb-admin-2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('sb-admin-2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('sb-admin-2/js/sb-admin-2.min.js') }}"></script>

</body>

</html>