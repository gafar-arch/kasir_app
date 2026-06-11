<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Register - Kasir App</title>

    <!-- Fontawesome -->
    <link href="{{ asset('sbadmin/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">

    <!-- SB Admin -->
    <link href="{{ asset('sbadmin/css/sb-admin-2.min.css') }}" rel="stylesheet">
</head>

<body class="bg-gradient-primary">

<div class="container">

    <div class="row justify-content-center align-items-center" style="min-height: 100vh;">

        <div class="col-xl-5 col-lg-6 col-md-9">

            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">

                    <div class="p-5">

                        <div class="text-center mb-4">
                            <h1 class="h4 text-gray-900 font-weight-bold">
                                Buat Akun Baru
                            </h1>
                            <p class="text-muted small">
                                Silakan daftar untuk menggunakan sistem kasir
                            </p>
                        </div>

                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <!-- Nama -->
                            <div class="form-group">
                                <label class="text-gray-800 font-weight-bold small pl-2">
                                    Nama Lengkap
                                </label>

                                <input
                                    type="text"
                                    name="name"
                                    class="form-control form-control-user @error('name') is-invalid @enderror"
                                    placeholder="Masukkan nama lengkap"
                                    value="{{ old('name') }}"
                                    required
                                    autofocus
                                >

                                @error('name')
                                    <span class="invalid-feedback pl-2">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="form-group">
                                <label class="text-gray-800 font-weight-bold small pl-2">
                                    Alamat Email
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    class="form-control form-control-user @error('email') is-invalid @enderror"
                                    placeholder="nama@email.com"
                                    value="{{ old('email') }}"
                                    required
                                >

                                @error('email')
                                    <span class="invalid-feedback pl-2">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div class="form-group">
                                <label class="text-gray-800 font-weight-bold small pl-2">
                                    Kata Sandi
                                </label>

                                <input
                                    type="password"
                                    name="password"
                                    class="form-control form-control-user @error('password') is-invalid @enderror"
                                    placeholder="••••••••"
                                    required
                                >

                                @error('password')
                                    <span class="invalid-feedback pl-2">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <!-- Konfirmasi Password -->
                            <div class="form-group">
                                <label class="text-gray-800 font-weight-bold small pl-2">
                                    Konfirmasi Kata Sandi
                                </label>

                                <input
                                    type="password"
                                    name="password_confirmation"
                                    class="form-control form-control-user"
                                    placeholder="••••••••"
                                    required
                                >
                            </div>

                            <!-- Submit -->
                            <button type="submit"
                                class="btn btn-primary btn-user btn-block font-weight-bold">

                                <i class="fas fa-user-plus mr-1"></i>
                                Daftar
                            </button>

                        </form>

                        <hr>

                        <div class="text-center">
                            <a class="small" href="{{ route('login') }}">
                                Sudah punya akun? Login
                            </a>
                        </div>

                    </div>

                </div>
            </div>

        </div>

    </div>

</div>

<!-- JS -->
<script src="{{ asset('sbadmin/vendor/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('sbadmin/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('sbadmin/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
<script src="{{ asset('sbadmin/js/sb-admin-2.min.js') }}"></script>

</body>
</html>