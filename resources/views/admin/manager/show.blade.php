@extends('layouts.admin')

@section('title', 'Detail Assessment Manajer')

@section('content')

    @php
        $answerLabels = [
            1 => 'Ya',
            0 => 'Tidak',
        ];
    @endphp

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Detail Assessment Manajer</h1>
            <p class="mb-0 text-muted">
                Detail identitas, jawaban, skor, dan interpretasi assessment manajemen.
            </p>
        </div>

        <div>
            <a href="{{ route('admin.manager.download', $assessment->id) }}" class="btn btn-success shadow-sm">
                <i class="fas fa-file-excel fa-sm text-white-50 mr-1"></i>
                Unduh Excel
            </a>

            <a href="{{ route('admin.manager.edit', $assessment->id) }}" class="btn btn-warning shadow-sm">
                <i class="fas fa-edit fa-sm text-white-50 mr-1"></i>
                Edit
            </a>

            <a href="{{ route('admin.manager.index') }}" class="btn btn-secondary shadow-sm">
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
                        <i class="fas fa-user-tie mr-1"></i>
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
                        <i class="fas fa-chart-pie mr-1"></i>
                        Hasil Assessment Manajemen
                    </h6>
                </div>

                <div class="card-body">

                    <div class="row">

                        <div class="col-md-4 mb-3">
                            <div class="card border-left-primary h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Total Skor
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $assessment->total_score }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="card border-left-info h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Persentase
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ number_format($assessment->percentage, 2) }}%
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <div class="card border-left-success h-100 py-2">
                                <div class="card-body">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Maksimal Skor
                                    </div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        20
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="mt-3">
                        <h6 class="font-weight-bold">Kategori</h6>

                        @if ($assessment->category == 'Sesuai')
                            <span class="badge badge-success p-2">Sesuai</span>
                        @else
                            <span class="badge badge-danger p-2">Tidak Sesuai</span>
                        @endif
                    </div>

                    <div class="alert alert-light border mt-3 mb-0">
                        <strong>Interpretasi:</strong><br>
                        {{ $assessment->interpretation ?? '-' }}
                    </div>

                    @if ($assessment->category == 'Tidak Sesuai')
                        <div class="alert alert-warning mt-3 mb-0">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            Hasil assessment menunjukkan bahwa kebijakan atau program manajemen belum cukup sesuai.
                            Perlu evaluasi kebijakan, dukungan psikologis, edukasi burnout, dan monitoring kesehatan mental
                            karyawan.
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
                Jawaban Assessment Manajemen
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
                            <th style="width: 120px;">Jawaban</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($questions as $no => $question)
                            @php
                                $field = 'q' . $no;
                                $answer = (int) $assessment->{$field};
                            @endphp

                            <tr>
                                <td class="text-center">{{ $no }}</td>
                                <td>{{ $question }}</td>
                                <td class="text-center font-weight-bold">{{ $answer }}</td>
                                <td class="text-center">
                                    @if ($answer === 1)
                                        <span class="badge badge-success p-2">Ya</span>
                                    @else
                                        <span class="badge badge-danger p-2">Tidak</span>
                                    @endif
                                </td>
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

            <form action="{{ route('admin.manager.destroy', $assessment->id) }}" method="POST"
                onsubmit="return confirm('Yakin ingin menghapus data assessment manajer ini?')">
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
