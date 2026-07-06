@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

    @php
        $totalEmployees = $totalEmployees ?? 0;
        $totalManagers = $totalManagers ?? 0;

        $burnoutLow = $burnoutLow ?? 0;
        $burnoutMedium = $burnoutMedium ?? 0;
        $burnoutHigh = $burnoutHigh ?? 0;

        $managerSuitable = $managerSuitable ?? 0;
        $managerNotSuitable = $managerNotSuitable ?? 0;

        $totalBurnout = $burnoutLow + $burnoutMedium + $burnoutHigh;
        $totalManagerAssessment = $managerSuitable + $managerNotSuitable;

        $percentLow = $totalBurnout > 0 ? round(($burnoutLow / $totalBurnout) * 100, 1) : 0;
        $percentMedium = $totalBurnout > 0 ? round(($burnoutMedium / $totalBurnout) * 100, 1) : 0;
        $percentHigh = $totalBurnout > 0 ? round(($burnoutHigh / $totalBurnout) * 100, 1) : 0;

        $percentSuitable =
            $totalManagerAssessment > 0 ? round(($managerSuitable / $totalManagerAssessment) * 100, 1) : 0;
        $percentNotSuitable =
            $totalManagerAssessment > 0 ? round(($managerNotSuitable / $totalManagerAssessment) * 100, 1) : 0;
    @endphp

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Dashboard Admin</h1>
            <p class="mb-0 text-muted">
                Monitoring hasil assessment burnout karyawan dan assessment manajemen.
            </p>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row">

        <!-- Total Karyawan -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Assessment Karyawan
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $totalEmployees }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Manajer -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Assessment Manajer
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $totalManagers }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-tie fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Burnout Tinggi -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Burnout Tinggi
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $burnoutHigh }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Manajemen Sesuai -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Manajemen Sesuai
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $managerSuitable }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Burnout Cards -->
    <div class="row">

        <div class="col-lg-6 mb-4">

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-bar mr-1"></i>
                        Rekap Kategori Burnout Karyawan
                    </h6>
                </div>

                <div class="card-body">

                    <h4 class="small font-weight-bold">
                        Rendah
                        <span class="float-right">{{ $burnoutLow }} Responden / {{ $percentLow }}%</span>
                    </h4>
                    <div class="progress mb-4">
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $percentLow }}%"
                            aria-valuenow="{{ $percentLow }}" aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>

                    <h4 class="small font-weight-bold">
                        Sedang
                        <span class="float-right">{{ $burnoutMedium }} Responden / {{ $percentMedium }}%</span>
                    </h4>
                    <div class="progress mb-4">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $percentMedium }}%"
                            aria-valuenow="{{ $percentMedium }}" aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>

                    <h4 class="small font-weight-bold">
                        Tinggi
                        <span class="float-right">{{ $burnoutHigh }} Responden / {{ $percentHigh }}%</span>
                    </h4>
                    <div class="progress mb-4">
                        <div class="progress-bar bg-danger" role="progressbar" style="width: {{ $percentHigh }}%"
                            aria-valuenow="{{ $percentHigh }}" aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>

                    <div class="alert alert-light border mb-0">
                        <strong>Total Assessment Karyawan:</strong> {{ $totalBurnout }} responden
                    </div>

                </div>
            </div>

        </div>

        <div class="col-lg-6 mb-4">

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-pie mr-1"></i>
                        Rekap Assessment Manajemen
                    </h6>
                </div>

                <div class="card-body">

                    <h4 class="small font-weight-bold">
                        Sesuai
                        <span class="float-right">{{ $managerSuitable }} Responden / {{ $percentSuitable }}%</span>
                    </h4>
                    <div class="progress mb-4">
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $percentSuitable }}%"
                            aria-valuenow="{{ $percentSuitable }}" aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>

                    <h4 class="small font-weight-bold">
                        Tidak Sesuai
                        <span class="float-right">{{ $managerNotSuitable }} Responden / {{ $percentNotSuitable }}%</span>
                    </h4>
                    <div class="progress mb-4">
                        <div class="progress-bar bg-danger" role="progressbar" style="width: {{ $percentNotSuitable }}%"
                            aria-valuenow="{{ $percentNotSuitable }}" aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>

                    <div class="alert alert-light border mb-0">
                        <strong>Total Assessment Manajer:</strong> {{ $totalManagerAssessment }} responden
                    </div>

                </div>
            </div>

        </div>

    </div>

    <!-- Detail Summary Table -->
    <div class="row">

        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Detail Burnout Karyawan
                    </h6>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Kategori</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-center">Persentase</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <span class="badge badge-success">Rendah</span>
                                    </td>
                                    <td class="text-center">{{ $burnoutLow }}</td>
                                    <td class="text-center">{{ $percentLow }}%</td>
                                </tr>
                                <tr>
                                    <td>
                                        <span class="badge badge-warning">Sedang</span>
                                    </td>
                                    <td class="text-center">{{ $burnoutMedium }}</td>
                                    <td class="text-center">{{ $percentMedium }}%</td>
                                </tr>
                                <tr>
                                    <td>
                                        <span class="badge badge-danger">Tinggi</span>
                                    </td>
                                    <td class="text-center">{{ $burnoutHigh }}</td>
                                    <td class="text-center">{{ $percentHigh }}%</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    @if ($burnoutHigh > 0)
                        <div class="alert alert-danger mt-3 mb-0">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            Terdapat <strong>{{ $burnoutHigh }}</strong> responden dengan kategori burnout tinggi.
                            Responden kategori ini disarankan lanjut ke tahap wawancara.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Detail Assessment Manajemen
                    </h6>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Kategori</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-center">Persentase</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <span class="badge badge-success">Sesuai</span>
                                    </td>
                                    <td class="text-center">{{ $managerSuitable }}</td>
                                    <td class="text-center">{{ $percentSuitable }}%</td>
                                </tr>
                                <tr>
                                    <td>
                                        <span class="badge badge-danger">Tidak Sesuai</span>
                                    </td>
                                    <td class="text-center">{{ $managerNotSuitable }}</td>
                                    <td class="text-center">{{ $percentNotSuitable }}%</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    @if ($managerNotSuitable > 0)
                        <div class="alert alert-warning mt-3 mb-0">
                            <i class="fas fa-info-circle mr-1"></i>
                            Terdapat <strong>{{ $managerNotSuitable }}</strong> assessment manajemen yang belum sesuai.
                            Perlu evaluasi kebijakan dan program pencegahan burnout.
                        </div>
                    @endif
                </div>
            </div>
        </div>

    </div>

@endsection
