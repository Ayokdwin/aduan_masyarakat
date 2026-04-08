@extends('admin.layout.app')
@section('title','Dashboard')
@section('content')
@php
    $cards = [
        ['label' => 'Laporan Masuk', 'value' => $pengaduan->count(), 'icon' => 'bi-chat-left-text', 'class' => 'badge-soft-primary'],
        ['label' => 'Sedang Diproses', 'value' => $pengaduan->where('status', 'proses')->count(), 'icon' => 'bi-hourglass-split', 'class' => 'badge-soft-warning'],
        ['label' => 'Selesai', 'value' => $pengaduan->where('status', 'selesai')->count(), 'icon' => 'bi-check-circle', 'class' => 'badge-soft-success'],
        ['label' => 'Administrator', 'value' => $user->where('level', 'administrator')->count(), 'icon' => 'bi-shield-lock', 'class' => 'badge-soft-primary'],
        ['label' => 'Petugas', 'value' => $user->where('level', 'petugas')->count(), 'icon' => 'bi-person-badge', 'class' => 'badge-soft-warning'],
        ['label' => 'Masyarakat', 'value' => $user->where('level', 'masyarakat')->count(), 'icon' => 'bi-people', 'class' => 'badge-soft-success'],
    ];
@endphp

<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
    <div>
        <h2 class="section-title">Ringkasan Dashboard</h2>
        <p class="section-subtitle">Pantau statistik utama sistem pengaduan tanpa komponen tambahan di luar Bootstrap.</p>
    </div>
    <a href="/admin/aduan_masuk" class="btn btn-primary rounded-4">
        <i class="bi bi-arrow-right-circle me-2"></i>Lihat Aduan
    </a>
</div>

<div class="row g-4">
    @foreach ($cards as $card)
        <div class="col-md-6 col-xl-4">
            <div class="stat-card">
                <div class="stat-icon {{ $card['class'] }}">
                    <i class="bi {{ $card['icon'] }}"></i>
                </div>
                <div class="text-muted small mb-2">{{ $card['label'] }}</div>
                <div class="display-6 fw-semibold">{{ $card['value'] }}</div>
            </div>
        </div><!-- /.container-fluid -->
    @endforeach
</div>
@endsection
