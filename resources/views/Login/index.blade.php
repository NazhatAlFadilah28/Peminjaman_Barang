<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BarangKu</title>

    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicons -->
    <link href="{{ asset('assets/img/logo.webp') }}" rel="icon">
    <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    <!-- Vendor CSS -->
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">

    <!-- Main CSS -->
    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">

    <style>
        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #136ad5 0%, #223a58 100%);
        }

        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            max-width: 500px;
            width: 100%;
        }

        .login-header {
            background: linear-gradient(135deg, #136ad5 0%, #223a58 100%);
            padding: 30px;
            text-align: center;
            color: white;
        }

        .nav-tabs {
            border-bottom: none;
            background: #f8f9fa;
        }

        .nav-tabs .nav-link {
            border: none;
            padding: 15px 20px;
            font-weight: 600;
            color: #6c757d;
            border-radius: 0;
            flex: 1;
            text-align: center;
        }

        .nav-tabs .nav-link.active {
            background: white;
            color: #136ad5;
            border-bottom: 3px solid #136ad5;
        }

        .nav-tabs .nav-link:hover:not(.active) {
            background: #e9ecef;
            color: #495057;
        }

        .admin-icon {
            color: #dc3545;
        }

        .customer-icon {
            color: #0d6efd;
        }
    </style>
</head>

<body>

    <div class="login-page">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-5">
                    <div class="login-card">
                        <div class="login-header">
                            <i class="bi bi-box-seam fs-1"></i>
                            <h3 class="mt-2 fw-bold">BarangKu</h3>
                            <p class="mb-0 opacity-75">Sistem Peminjaman Barang</p>
                        </div>

                        <!-- Tabs for Admin and Pelanggan -->
                        <ul class="nav nav-tabs" id="loginTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="admin-tab" data-bs-toggle="tab" data-bs-target="#admin-panel" type="button" role="tab">
                                    <i class="bi bi-shield-lock me-2"></i>Admin
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="pelanggan-tab" data-bs-toggle="tab" data-bs-target="#pelanggan-panel" type="button" role="tab">
                                    <i class="bi bi-person me-2"></i>Pelanggan
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content p-4" id="loginTabsContent">
                            <!-- Admin Login Panel -->
                            <div class="tab-pane fade show active" id="admin-panel" role="tabpanel">
                                <h5 class="text-center mb-4">
                                    <i class="bi bi-shield-lock admin-icon me-2"></i>Login Admin
                                </h5>

                                <div class="alert alert-warning mb-4">
                                    <h6 class="alert-heading fw-bold"><i class="bi bi-info-circle me-2"></i>Akun Admin:</h6>
                                    <p class="mb-0">Email: <strong>admin@barangku.com</strong><br>Password: <strong>password</strong></p>
                                </div>

                                <form method="POST" action="{{ route('login') }}">
                                    @csrf
                                    <input type="hidden" name="role" value="admin">

                                    <div class="mb-3">
                                        <label for="admin-email" class="form-label">Email Admin</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="bi bi-envelope"></i>
                                            </span>
                                            <input type="email"
                                                class="form-control @error('email') is-invalid @enderror"
                                                id="admin-email"
                                                name="email"
                                                value="{{ old('email') }}"
                                                placeholder="Masukkan email admin"
                                                required
                                                autofocus>
                                        </div>
                                        @error('email')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="admin-password" class="form-label">Password</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="bi bi-lock"></i>
                                            </span>
                                            <input type="password"
                                                class="form-control @error('password') is-invalid @enderror"
                                                id="admin-password"
                                                name="password"
                                                placeholder="Masukkan password"
                                                required>
                                        </div>
                                        @error('password')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>

                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-danger btn-lg rounded-pill">
                                            <i class="bi bi-box-arrow-in-right me-2"></i> Masuk sebagai Admin
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <!-- Pelanggan Login Panel -->
                            <div class="tab-pane fade" id="pelanggan-panel" role="tabpanel">
                                <h5 class="text-center mb-4">
                                    <i class="bi bi-person customer-icon me-2"></i>Login Pelanggan
                                </h5>

                                <div class="alert alert-info mb-4">
                                    <h6 class="alert-heading fw-bold"><i class="bi bi-info-circle me-2"></i>Pelanggan Baru?</h6>
                                    <p class="mb-0">Daftar akun untuk meminjam barang.</p>
                                </div>

                                <form method="POST" action="{{ route('login') }}">
                                    @csrf
                                    <input type="hidden" name="role" value="pelanggan">

                                    <div class="mb-3">
                                        <label for="pelanggan-email" class="form-label">Email</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="bi bi-envelope"></i>
                                            </span>
                                            <input type="email"
                                                class="form-control @error('email') is-invalid @enderror"
                                                id="pelanggan-email"
                                                name="email"
                                                value="{{ old('email') }}"
                                                placeholder="Masukkan email Anda"
                                                required
                                                autofocus>
                                        </div>
                                        @error('email')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="pelanggan-password" class="form-label">Password</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="bi bi-lock"></i>
                                            </span>
                                            <input type="password"
                                                class="form-control @error('password') is-invalid @enderror"
                                                id="pelanggan-password"
                                                name="password"
                                                placeholder="Masukkan password"
                                                required>
                                        </div>
                                        @error('password')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>

                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                        <label class="form-check-label" for="remember">
                                            Ingat saya
                                        </label>
                                    </div>

                                    <div class="d-grid">
                                        <button type="submit" class="btn btn-primary btn-lg rounded-pill">
                                            <i class="bi bi-box-arrow-in-right me-2"></i> Masuk
                                        </button>
                                    </div>
                                </form>

                                <div class="text-center mt-4">
                                    <p class="text-muted mb-0">
                                        Belum punya akun?
                                        <a href="{{ route('register') }}" class="text-primary text-decoration-none">
                                            Daftar sekarang
                                        </a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Vendor JS Files -->
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>

</html>