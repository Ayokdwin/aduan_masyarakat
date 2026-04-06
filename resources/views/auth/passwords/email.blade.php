@extends('layouts.app')

@section('content')
<div class="auth-shell">
    <div class="auth-card">
        <div class="row g-0">
            <div class="col-lg-5">
                <div class="auth-panel auth-panel-brand d-flex flex-column justify-content-between">
                    <div>
                        <span class="auth-kicker">Reset Akses</span>
                        <h1>Atur ulang password tanpa alur yang membingungkan.</h1>
                        <p>Kirim link reset ke email Anda, lalu buat password baru untuk kembali masuk ke sistem pengaduan.</p>
                    </div>
                    <div class="auth-feature-list">
                        <div class="auth-feature">
                            <strong>Link reset cepat</strong>
                            <span>Sistem akan mengirim tautan pemulihan langsung ke email terdaftar.</span>
                        </div>
                        <div class="auth-feature">
                            <strong>Alur tetap konsisten</strong>
                            <span>Tampilan halaman pemulihan kini satu gaya dengan halaman auth lainnya.</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="auth-panel auth-panel-form">
                    <div class="auth-form-header">
                        <h2>{{ __('Reset Password') }}</h2>
                        <p>Masukkan email akun Anda dan kami akan kirimkan link untuk mengatur password baru.</p>
                    </div>

                    @if (session('status'))
                        <div class="auth-status" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="email" class="auth-label">{{ __('Email Address') }}</label>
                            <input id="email" type="email" class="form-control auth-input @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="nama@email.com">

                            @error('email')
                                <span class="invalid-feedback d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <button type="submit" class="btn auth-submit">
                            {{ __('Send Password Reset Link') }}
                        </button>
                    </form>

                    <div class="auth-divider">Ingat password Anda?</div>
                    <p class="auth-helper-text mt-3 mb-0">
                        <a class="auth-link" href="{{ route('login') }}">Kembali ke halaman login</a> untuk masuk seperti biasa.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
