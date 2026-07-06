@extends('layouts.admin')

@section('title', 'Assessment Manajer')

@section('content')

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Assessment Manajer</h1>
            <p class="mb-0 text-muted">
                Data hasil assessment kesiapan manajemen dalam pencegahan burnout.
            </p>
        </div>

        <a href="{{ route('admin.manager.downloadAll') }}" class="btn btn-success shadow-sm">
            <i class="fas fa-file-excel fa-sm text-white-50 mr-1"></i>
            Unduh Semua Data
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-filter mr-1"></i>
                Filter Data
            </h6>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.manager.index') }}" method="GET">
                <div class="form-row align-items-end">

                    <div class="form-group col-md-5">
                        <label for="search">Pencarian</label>
                        <input type="text" name="search" id="search" class="form-control"
                            value="{{ request('search') }}" placeholder="Cari nama, unit kerja, jabatan, atau kategori">
                    </div>

                    <div class="form-group col-md-4">
                        <label for="category">Kategori</label>
                        <select name="category" id="category" class="form-control">
                            <option value="">-- Semua Kategori --</option>
                            <option value="Sesuai" {{ request('category') == 'Sesuai' ? 'selected' : '' }}>
                                Sesuai
                            </option>
                            <option value="Tidak Sesuai" {{ request('category') == 'Tidak Sesuai' ? 'selected' : '' }}>
                                Tidak Sesuai
                            </option>
                        </select>
                    </div>

                    <div class="form-group col-md-3">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-search mr-1"></i>
                            Cari
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4">

        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-user-tie mr-1"></i>
                Data Assessment Manajer
            </h6>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr class="text-center">
                            <th style="width: 50px;">No</th>
                            <th>Nama</th>
                            <th>JK</th>
                            <th>Usia</th>
                            <th>Pendidikan</th>
                            <th>Unit Kerja</th>
                            <th>Jabatan</th>
                            <th>Total Skor</th>
                            <th>Persentase</th>
                            <th>Kategori</th>
                            <th>Tanggal Submit</th>
                            <th style="width: 170px;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($assessments as $index => $assessment)
                            <tr>
                                <td class="text-center">
                                    {{ $assessments->firstItem() + $index }}
                                </td>

                                <td>{{ $assessment->name }}</td>

                                <td class="text-center">
                                    {{ $assessment->gender }}
                                </td>

                                <td class="text-center">
                                    {{ $assessment->age }}
                                </td>

                                <td>{{ $assessment->education }}</td>

                                <td>{{ $assessment->department ?? '-' }}</td>

                                <td>{{ $assessment->position ?? '-' }}</td>

                                <td class="text-center font-weight-bold">
                                    {{ $assessment->total_score }}
                                </td>

                                <td class="text-center">
                                    {{ number_format($assessment->percentage, 2) }}%
                                </td>

                                <td class="text-center">
                                    @if ($assessment->category == 'Sesuai')
                                        <span class="badge badge-success p-2">Sesuai</span>
                                    @else
                                        <span class="badge badge-danger p-2">Tidak Sesuai</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $assessment->submitted_at ? \Carbon\Carbon::parse($assessment->submitted_at)->format('d-m-Y H:i') : '-' }}
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('admin.manager.show', $assessment->id) }}"
                                        class="btn btn-info btn-sm" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route('admin.manager.edit', $assessment->id) }}"
                                        class="btn btn-warning btn-sm" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <a href="{{ route('admin.manager.download', $assessment->id) }}"
                                        class="btn btn-success btn-sm" title="Unduh Excel">
                                        <i class="fas fa-file-excel"></i>
                                    </a>

                                    <form action="{{ route('admin.manager.destroy', $assessment->id) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus data assessment manajer ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="text-center text-muted">
                                    Belum ada data assessment manajer.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $assessments->links() }}
            </div>

        </div>
    </div>

@endsection
