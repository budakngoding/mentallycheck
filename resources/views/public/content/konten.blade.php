@extends('layouts.public')

@section('content')
    <div class="col-lg-6 col-md-6 mb-4 d-flex justify-content-center">
        <div class="card border-primary" style="width: 24rem;">
            <img class="card-img-top pt-3" src="{{ asset('sb-admin-2/img/user/karyawan.svg') }}" height="200px">
            <div class="card-body text-center">
                <h5 class="card-title">Karyawan</h5>
                <p class="card-text">
                    Pilih menu ini jika Anda mengisi assessment sebagai karyawan.
                </p>
                <a href="{{ route('assessment.employee') }}" class="btn btn-primary">Pilih Karyawan</a>
            </div>
        </div>
    </div>

    <div class="col-lg-6 col-md-6 mb-4 d-flex justify-content-center">
        <div class="card" style="width: 24rem;">
            <img class="card-img-top pt-3" src="{{ asset('sb-admin-2/img/user/manajer.svg') }}" height="200px">
            <div class="card-body text-center">
                <h5 class="card-title">Manajer</h5>
                <p class="card-text">
                    Pilih menu ini jika Anda mengisi assessment sebagai manajer.
                </p>
                <a href="{{ route('assessment.manager') }}" class="btn btn-primary">Pilih Manajer</a>
            </div>
        </div>
    </div>
@endsection
