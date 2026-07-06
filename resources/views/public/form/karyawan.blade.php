@extends('layouts.form')

@section('content')
    <!-- Outer Row -->
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-12 col-md-9 pt-5">
            <div class="card shadow mb-4">
                <div class="card-header">
                    <h6 class="m-0 font-weight-bold text-primary">Identitas Diri</h6>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Terjadi kesalahan!</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('assessment.employee.store') }}" method="POST">
                        @csrf

                        <!-- DATA RESPONDEN -->
                        <h6 class="font-weight-bold text-gray-800 mb-3">
                            A. Data Responden
                        </h6>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label for="name">Nama Lengkap</label>
                                <input type="text" name="name" id="name" class="form-control"
                                    value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="gender">Jenis Kelamin</label>
                                <select name="gender" id="gender" class="form-control">
                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                    <option value="L" {{ old('gender') == 'L' ? 'selected' : '' }}>
                                        Laki-laki
                                    </option>
                                    <option value="P" {{ old('gender') == 'P' ? 'selected' : '' }}>
                                        Perempuan
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="age">Usia</label>
                                <input type="number" name="age" id="age" class="form-control"
                                    value="{{ old('age') }}" placeholder="Masukkan usia" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="education">Pendidikan</label>
                                <select name="education" id="education" class="form-control">
                                    <option value="">-- Pilih Pendidikan --</option>
                                    <option value="SMA/SMK" {{ old('education') == 'SMA/SMK' ? 'selected' : '' }}>
                                        SMA/SMK
                                    </option>
                                    <option value="D3" {{ old('education') == 'D3' ? 'selected' : '' }}>
                                        D3
                                    </option>
                                    <option value="S1" {{ old('education') == 'S1' ? 'selected' : '' }}>
                                        S1
                                    </option>
                                    <option value="S2" {{ old('education') == 'S2' ? 'selected' : '' }}>
                                        S2
                                    </option>
                                    <option value="S3" {{ old('education') == 'S3' ? 'selected' : '' }}>
                                        S3
                                    </option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="department">Unit Kerja</label>
                                <input type="text" name="department" id="department" class="form-control"
                                    value="{{ old('department') }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="masa_kerja">Masa Kerja</label>
                                <select name="masa_kerja" id="masa_kerja" class="form-control">
                                    <option value="">-- Pilih Masa Kerja --</option>
                                    <option value="< 1 Tahun" {{ old('masa_kerja') == '< 1 Tahun' ? 'selected' : '' }}>
                                        &lt; 1 Tahun
                                    </option>
                                    <option value="1 - 3 Tahun" {{ old('masa_kerja') == '1 - 3 Tahun' ? 'selected' : '' }}>
                                        1 - 3 Tahun
                                    </option>
                                    <option value="4 - 6 Tahun" {{ old('masa_kerja') == '4 - 6 Tahun' ? 'selected' : '' }}>
                                        4 - 6 Tahun
                                    </option>
                                    <option value="> 6 Tahun" {{ old('masa_kerja') == '> 6 Tahun' ? 'selected' : '' }}>
                                        &gt; 6 Tahun
                                    </option>
                                </select>
                            </div>

                        </div>

                        <hr>

                        <!-- KUESIONER -->
                        <h6 class="font-weight-bold text-gray-800 mb-3">
                            B. Kuesioner Burnout Assessment
                        </h6>

                        <div class="alert alert-info">
                            <strong>Petunjuk Pengisian:</strong>
                            Pilih salah satu jawaban sesuai kondisi yang Anda rasakan.
                            <br>
                            Skala penilaian:
                            <strong>1 = Sangat Tidak Setuju</strong>,
                            <strong>2 = Tidak Setuju</strong>,
                            <strong>3 = Netral</strong>,
                            <strong>4 = Setuju</strong>,
                            <strong>5 = Sangat Setuju</strong>.
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead class="thead-light text-center">
                                    <tr>
                                        <th style="width: 5%;">No</th>
                                        <th>Pertanyaan</th>
                                        <th style="width: 8%;">1</th>
                                        <th style="width: 8%;">2</th>
                                        <th style="width: 8%;">3</th>
                                        <th style="width: 8%;">4</th>
                                        <th style="width: 8%;">5</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($questions as $no => $teks)
                                        <tr>
                                            <td class="text-center align-middle">{{ $no }}</td>

                                            <td class="align-middle">
                                                {{ $teks }}

                                                @error('q' . $no)
                                                    <div class="text-danger small mt-1">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </td>

                                            @for ($nilai = 1; $nilai <= 5; $nilai++)
                                                <td class="text-center align-middle">
                                                    <input type="radio" name="q{{ $no }}"
                                                        value="{{ $nilai }}"
                                                        {{ old('q' . $no) == $nilai ? 'checked' : '' }} required>
                                                </td>
                                            @endfor
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <hr>

                        <!-- TOMBOL -->
                        <div class="text-right">
                            <a href="{{ route('home') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>

                            <button type="reset" class="btn btn-warning">
                                <i class="fas fa-undo"></i> Reset
                            </button>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Assessment
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection
