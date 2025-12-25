@extends('layouts.app')

@section('content')
<style>
body {
    background: linear-gradient(135deg, #6B73FF 0%, #000DFF 100%);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    font-family: 'Nunito', sans-serif;
    color: #333;
}

/* Judul Utama */
.login-title {
    color: #222;
    font-size: 2rem;
    font-weight: bold;
    margin-bottom: 30px;
    text-align: center;
}

/* Card login */
.login-card {
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    width: 100%;
    max-width: 400px;
}

.login-card .card-header {
    background-color: #4B6EF6;
    color: white;
    font-weight: bold;
    text-align: center;
    font-size: 1.4rem;
}

.login-card .form-control {
    border-radius: 50px;
    padding: 10px 20px;
    border: 1px solid #ced4da;
    color: #333;
}

.login-card .btn-primary {
    border-radius: 50px;
    padding: 10px 25px;
    background-color: #4B6EF6;
    border: none;
    transition: 0.3s;
}

.login-card .btn-primary:hover {
    background-color: #3a55d1;
}

.login-card .btn-link {
    color: #4B6EF6;
    text-decoration: none;
}

.login-card .btn-link:hover {
    text-decoration: underline;
}

.form-check-label {
    color: #333;
}

/* Footer copyright */
.login-footer {
    margin-top: 20px;
    color: #333;
    font-size: 0.9rem;
    text-align: center;
}
</style>

<!-- Judul Utama -->
<div class="login-title">
    Sistem Informasi Absensi Karyawan
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card login-card">
                <div class="card-header">{{ __('Login') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label">{{ __('Alamat E-Mail') }}</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                            @error('email')
                            <span class="invalid-feedback d-block" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label for="password" class="form-label">{{ __('Password') }}</label>
                            <input id="password" type="password"
                                class="form-control @error('password') is-invalid @enderror" name="password" required
                                autocomplete="current-password">
                            @error('password')
                            <span class="invalid-feedback d-block" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>

                        <!-- Remember Me -->
                        <div class="mb-3 form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember"
                                {{ old('remember') ? 'checked' : '' }}>
                            <label class="form-check-label" for="remember">
                                {{ __('Ingat Saya') }}
                            </label>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-between align-items-center">
                            <button type="submit" class="btn btn-primary">
                                {{ __('Login') }}
                            </button>
                            <a class="btn btn-link" href="{{ route('register') }}">
                                {{ __('Register Admin') }}
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<div class="login-footer">
    &copy; {{ date('Y') }} Puspita Sari
</div>
@endsection