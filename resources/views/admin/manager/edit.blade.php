@extends('layouts.admin')

@section('title', 'Edit Assessment Manajer')

@section('content')

    @php
        $yesNoOptions = [
            1 => 'Ya',
            0 => 'Tidak',
        ];
    @endphp

    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Edit Assessment Manajer</h1>
            <p class="mb-0 text-muted">
                Perbarui identitas dan jawaban. Skor serta kategori akan dihitung ulang otomatis.
            </p>
        </div>

        <a href="{{ route('admin.manager.show', $assessment->id) }}" class="btn btn-secondary shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50 mr-1"></i>
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang diisi.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.manager.update', $assessment->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card shadow mb-4">

            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-user-edit mr-1"></i>
                    Identitas Responden
                </h6>
            </div>

            <div class="card-body">

                <div class="form-row">

                    <div class="form-group col-md-6">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" name="name" id="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $assessment->name) }}" required>

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="gender">Jenis Kelamin</label>
                        <select name="gender" id="gender" class="form-control @error('gender') is-invalid @enderror"
                            required>
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="L" {{ old('gender', $assessment->gender) == 'L' ? 'selected' : '' }}>
                                Laki-laki
                            </option>
                            <option value="P" {{ old('gender', $assessment->gender) == 'P' ? 'selected' : '' }}>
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
                        <input type="number" name="age" id="age"
                            class="form-control @error('age') is-invalid @enderror"
                            value="{{ old('age', $assessment->age) }}" min="15" max="100" required>

                        @error('age')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-4">
                        <label for="education">Pendidikan Akhir</label>
                        <select name="education" id="education"
                            class="form-control @error('education') is-invalid @enderror" required>
                            <option value="">-- Pilih Pendidikan --</option>

                            @foreach (['SMA/SMK', 'D1', 'D2', 'D3', 'D4/S1', 'S2', 'S3', 'Lainnya'] as $education)
                                <option value="{{ $education }}"
                                    {{ old('education', $assessment->education) == $education ? 'selected' : '' }}>
                                    {{ $education }}
                                </option>
                            @endforeach
                        </select>

                        @error('education')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group col-md-4">
                        <label for="department">Unit Kerja</label>
                        <input type="text" name="department" id="department"
                            class="form-control @error('department') is-invalid @enderror"
                            value="{{ old('department', $assessment->department) }}">

                        @error('department')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <div class="form-row">

                    <div class="form-group col-md-6">
                        <label for="position">Jabatan</label>
                        <input type="text" name="position" id="position"
                            class="form-control @error('position') is-invalid @enderror"
                            value="{{ old('position', $assessment->position) }}">

                        @error('position')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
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

                <div class="alert alert-info">
                    <strong>Petunjuk:</strong>
                    Pilih <strong>Ya</strong> apabila kebijakan, prosedur, atau program tersedia dan diterapkan.
                    Pilih <strong>Tidak</strong> apabila belum tersedia atau belum diterapkan.
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="thead-light">
                            <tr class="text-center">
                                <th style="width: 60px;">No</th>
                                <th>Pernyataan</th>
                                <th style="width: 120px;">Ya</th>
                                <th style="width: 120px;">Tidak</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($questions as $no => $question)
                                @php
                                    $field = 'q' . $no;
                                    $currentValue = old($field, $assessment->{$field});
                                @endphp

                                <tr>
                                    <td class="text-center align-middle">
                                        {{ $no }}
                                    </td>

                                    <td class="align-middle">
                                        {{ $question }}

                                        @error($field)
                                            <div class="text-danger small mt-1">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </td>

                                    <td class="text-center align-middle">
                                        <input type="radio" name="{{ $field }}" value="1"
                                            {{ (string) $currentValue === '1' ? 'checked' : '' }} required>
                                    </td>

                                    <td class="text-center align-middle">
                                        <input type="radio" name="{{ $field }}" value="0"
                                            {{ (string) $currentValue === '0' ? 'checked' : '' }} required>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

        <div class="card shadow mb-4">

            <div class="card-body">
                <div class="row">

                    <div class="col-md-6 mb-2">
                        <a href="{{ route('admin.manager.show', $assessment->id) }}" class="btn btn-secondary btn-block">
                            <i class="fas fa-times mr-1"></i>
                            Batal
                        </a>
                    </div>

                    <div class="col-md-6 mb-2">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-save mr-1"></i>
                            Simpan Perubahan
                        </button>
                    </div>

                </div>
            </div>

        </div>

    </form>

@endsection
