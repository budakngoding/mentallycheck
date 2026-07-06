@extends('layouts.admin')

@section('title', 'Detail Assessment Karyawan')

@section('content')

    @php
        $likertLabels = [
            1 => 'Tidak Pernah',
            2 => 'Jarang',
            3 => 'Kadang-kadang',
            4 => 'Sering',
            5 => 'Sangat Sering',
        ];
    @endphp

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Detail Assessment Karyawan</h1>
            <p class="mb-0 text-muted">
                Detail identitas, jawaban, skor, dan interpretasi assessment.
            </p>
        </div>

        <div>
            <a href="{{ route('admin.employee.download', $assessment->id) }}" class="btn btn-success shadow-sm">
                <i class="fas fa-file-excel fa-sm text-white-50 mr-1"></i>
                Unduh Excel
            </a>

            <a href="{{ route('admin.employee.edit', $assessment->id) }}" class="btn btn-warning shadow-sm">
                <i class="fas fa-edit fa-sm text-white-50 mr-1"></i>
                Edit
            </a>

            <a href="{{ route('admin.employee.index') }}" class="btn btn-secondary shadow-sm">
                <i class="fas fa-arrow-left fa-sm text-white-50 mr-1"></i>
                Kembali
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">

        <div class="col-lg-5 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-user mr-1"></i>
                        Identitas Responden
                    </h6>
                </div>

                <div class="card-body">
                    <table class="table table-bordered mb-0">
                        <tr>
                            <th style="width: 40%;">Nama</th>
                            <td>{{ $assessment->name }}</td>
                        </tr>
                        <tr>
                            <th>Jenis Kelamin</th>
                            <td>{{ $assessment->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                        </tr>
                        <tr>
                            <th>Usia</th>
                            <td>{{ $assessment->age }} Tahun</td>
                        </tr>
                        <tr>
                            <th>Pendidikan</th>
                            <td>{{ $assessment->education }}</td>
                        </tr>
                        <tr>
                            <th>Unit Kerja</th>
                            <td>{{ $assessment->department ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Jabatan</th>
                            <td>{{ $assessment->position ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Masa Kerja</th>
                            <td>{{ $assessment->work_period ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Submit</th>
                            <td>
                                {{ $assessment->submitted_at ? \Carbon\Carbon::parse($assessment->submitted_at)->format('d-m-Y H:i') : '-' }}
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-7 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Hasil Assessment
                    </h6>
                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <div class="card border-left-primary h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Kelelahan Emosional
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $assessment->emotional_score }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="card border-left-info h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Depersonalisasi
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $assessment->depersonalization_score }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="card border-left-warning h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                        Prestasi Diri
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $assessment->personal_achievement_score }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="card border-left-danger h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                        Total Skor
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $assessment->total_score }}
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="mt-3">
                        <h6 class="font-weight-bold">Kategori</h6>

                        @if ($assessment->category == 'Tinggi')
                            <span class="badge badge-danger p-2">Burnout Tinggi</span>
                        @elseif ($assessment->category == 'Sedang')
                            <span class="badge badge-warning p-2">Burnout Sedang</span>
                        @else
                            <span class="badge badge-success p-2">Burnout Rendah</span>
                        @endif
                    </div>

                    <div class="alert alert-light border mt-3 mb-0">
                        <strong>Interpretasi:</strong><br>
                        {{ $assessment->interpretation ?? '-' }}
                    </div>

                    @if ($assessment->category == 'Tinggi')
                        <div class="alert alert-danger mt-3 mb-0">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            Responden ini masuk kategori burnout tinggi dan disarankan lanjut ke tahap wawancara.
                        </div>
                    @endif

                </div>
            </div>
        </div>

    </div>

    <div class="card shadow mb-4">

        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-clipboard-list mr-1"></i>
                Jawaban Assessment
            </h6>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="thead-light">
                        <tr class="text-center">
                            <th style="width: 60px;">No</th>
                            <th>Pertanyaan</th>
                            <th style="width: 120px;">Nilai</th>
                            <th style="width: 180px;">Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($questions as $no => $question)
                            @php
                                $field = 'q' . $no;
                                $answer = $assessment->{$field};
                            @endphp

                            <tr>
                                <td class="text-center">{{ $no }}</td>
                                <td>{{ $question }}</td>
                                <td class="text-center font-weight-bold">{{ $answer }}</td>
                                <td>{{ $likertLabels[$answer] ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <div class="card shadow mb-4 border-left-danger">
        <div class="card-body">
            <h6 class="font-weight-bold text-danger">
                <i class="fas fa-trash mr-1"></i>
                Hapus Data
            </h6>

            <p class="mb-3">
                Data yang sudah dihapus tidak dapat dikembalikan.
            </p>

            <form action="{{ route('admin.employee.destroy', $assessment->id) }}" method="POST"
                onsubmit="return confirm('Yakin ingin menghapus data assessment ini?')">
                @csrf
                @method('DELETE')

                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash mr-1"></i>
                    Hapus Data Assessment
                </button>
            </form>
        </div>
    </div>

@endsection
