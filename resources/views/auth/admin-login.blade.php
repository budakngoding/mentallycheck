<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin | Burnout Assessment</title>

    <!-- Custom fonts for this template-->
    <link href="{{ asset('sb-admin-2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">

    <!-- Custom styles for this template-->
    <link href="{{ asset('sb-admin-2/css/sb-admin-2.min.css') }}" rel="stylesheet">
</head>

<body class="bg-gradient-primary">

    <div class="container">

        <div class="row justify-content-center align-items-center" style="min-height: 100vh;">

            <div class="col-xl-5 col-lg-6 col-md-8">

                <div class="card o-hidden border-0 shadow-lg">

                    <div class="card-body p-0">

                        <div class="p-5">

                            <div class="text-center mb-4">
                                <i class="fas fa-user-shield text-primary mb-3" style="font-size: 60px;"></i>

                                <h1 class="h4 text-gray-900 mb-2">
                                    Login Admin
                                </h1>

                                <p class="text-muted">
                                    Burnout Assessment Tools
                                </p>
                            </div>

                            @if (session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <strong>Login gagal.</strong>
                                    <ul class="mb-0 mt-2">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('admin.login.process') }}" class="user">
                                @csrf

                                <div class="form-group">
                                    <input type="email"
                                           name="email"
                                           class="form-control form-control-user @error('email') is-invalid @enderror"
                                           id="email"
                                           value="{{ old('email') }}"
                                           placeholder="Masukkan Email Admin"
                                           required
                                           autofocus>

                                    @error('email')
                                        <div class="invalid-feedback d-block ml-3">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <input type="password"
                                           name="password"
                                           class="form-control form-control-user @error('password') is-invalid @enderror"
                                           id="password"
                                           placeholder="Masukkan Password"
                                           required>

                                    @error('password')
                                        <div class="invalid-feedback d-block ml-3">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <div class="custom-control custom-checkbox small">
                                        <input type="checkbox"
                                               name="remember"
                                               class="custom-control-input"
                                               id="remember"
                                               {{ old('remember') ? 'checked' : '' }}>

                                        <label class="custom-control-label" for="remember">
                                            Ingat saya
                                        </label>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary btn-user btn-block">
                                    <i class="fas fa-sign-in-alt mr-1"></i>
                                    Login
                                </button>

                            </form>

                            <hr>

                            <div class="text-center">
                                <a class="small" href="{{ route('home') }}">
                                    <i class="fas fa-arrow-left mr-1"></i>
                                    Kembali ke Halaman Assessment
                                </a>
                            </div>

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

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('sb-admin-2/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('sb-admin-2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('sb-admin-2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('sb-admin-2/js/sb-admin-2.min.js') }}"></script>

</body>

</html>