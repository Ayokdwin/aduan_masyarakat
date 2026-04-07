@extends('layouts.app')

@section('content')
<div class="auth-shell">
    <div class="auth-card">
        <div class="row g-0">
            <div class="col-lg-5">
                <div class="auth-panel auth-panel-brand d-flex flex-column justify-content-between">
                    <div>
                        <span class="auth-kicker">Portal Aduan</span>
                        <h1>Masuk dan pantau laporan dengan lebih cepat.</h1>
                        <p>Akses akun Anda untuk mengirim pengaduan, memantau progres, dan menerima tanggapan dari petugas dalam satu tempat.</p>
                    </div>
                    <div class="auth-feature-list">
                        <div class="auth-feature">
                            <strong>Pelacakan status jelas</strong>
                            <span>Lihat perkembangan laporan dari masuk sampai ditanggapi.</span>
                        </div>
                        <div class="auth-feature">
                            <strong>Alur sederhana</strong>
                            <span>Form lebih fokus, nyaman dipakai di desktop maupun mobile.</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="auth-panel auth-panel-form">
                    <div class="auth-form-header">
                        <h2>{{ __('Login') }}</h2>
                        <p>Masukkan email dan password untuk melanjutkan ke dashboard pengaduan.</p>
                    </div>

                    @if (session('success'))
                        <div class="auth-status" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="auth-status" role="alert" style="border-color: rgba(220, 53, 69, 0.18); background: rgba(220, 53, 69, 0.08); color: #b42318;">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="auth-label">{{ __('Email Address') }}</label>
                            <input id="email" type="email" class="form-control auth-input @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="nama@email.com">

                            @error('email')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="auth-label">{{ __('Password') }}</label>
                            <div class="auth-input-wrap">
                                <input id="password" type="password" class="form-control auth-input @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Masukkan password">
                                <button type="button" class="auth-toggle-password" data-toggle-password="#password" aria-pressed="false">Show</button>
                            </div>

                            @error('password')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
                            <div class="form-check m-0">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label" for="remember">
                                    {{ __('Remember Me') }}
                                </label>
                            </div>

                            @if (Route::has('password.request'))
                                <a class="auth-link" href="{{ route('password.request') }}">
                                    {{ __('Forgot Your Password?') }}
                                </a>
                            @endif
                        </div>

                        <button type="submit" class="btn auth-submit">
                            {{ __('Login') }}
                        </button>
                    </form>

                    <div class="auth-divider">Belum punya akun?</div>
                    <p class="auth-helper-text mt-3 mb-0">
                        <a class="auth-link" href="{{ route('register') }}">Buat akun masyarakat</a> untuk mulai mengirim pengaduan.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
