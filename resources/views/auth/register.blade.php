@extends('layouts.app')

@section('content')
<div class="auth-shell">
    <div class="auth-card">
        <div class="row g-0">
            <div class="col-lg-5">
                <div class="auth-panel auth-panel-brand d-flex flex-column justify-content-between">
                    <div>
                        <span class="auth-kicker">Akun Baru</span>
                        <h1>Buat akun agar laporan Anda tercatat rapi.</h1>
                        <p>Daftar sebagai masyarakat untuk mengirim aduan, menyimpan histori laporan, dan memantau tanggapan secara langsung.</p>
                    </div>
                    <div class="auth-feature-list">
                        <div class="auth-feature">
                            <strong>Proses daftar singkat</strong>
                            <span>Isi data dasar sekali, lalu akun siap dipakai untuk melapor.</span>
                        </div>
                        <div class="auth-feature">
                            <strong>Tampilan lebih nyaman</strong>
                            <span>Bidang form lebih jelas, spacing lebih lapang, dan fokus input lebih tegas.</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="auth-panel auth-panel-form">
                    <div class="auth-form-header">
                        <h2>{{ __('Register') }}</h2>
                        <p>Lengkapi data berikut untuk membuat akun baru di Lapor Kang.</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="auth-label">{{ __('Name') }}</label>
                            <input id="name" type="text" class="form-control auth-input @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="Masukkan nama lengkap">

                            @error('name')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="auth-label">{{ __('Email Address') }}</label>
                            <input id="email" type="email" class="form-control auth-input @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com">

                            @error('email')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="auth-label">{{ __('Password') }}</label>
                                <div class="auth-input-wrap">
                                    <input id="password" type="password" class="form-control auth-input @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter">
                                    <button type="button" class="auth-toggle-password" data-toggle-password="#password" aria-pressed="false">Show</button>
                                </div>

                                @error('password')
                                    <span class="invalid-feedback d-block" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-4">
                                <label for="password-confirm" class="auth-label">{{ __('Confirm Password') }}</label>
                                <div class="auth-input-wrap">
                                    <input id="password-confirm" type="password" class="form-control auth-input" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi password">
                                    <button type="button" class="auth-toggle-password" data-toggle-password="#password-confirm" aria-pressed="false">Show</button>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn auth-submit">
                            {{ __('Register') }}
                        </button>
                    </form>

                    <div class="auth-divider">Sudah punya akun?</div>
                    <p class="auth-helper-text mt-3 mb-0">
                        <a class="auth-link" href="{{ route('login') }}">Masuk ke halaman login</a> untuk lanjut menggunakan sistem.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
