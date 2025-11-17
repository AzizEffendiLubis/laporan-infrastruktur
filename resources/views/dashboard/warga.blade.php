@extends('layouts.app')

@section('title', 'Dashboard Warga')

@section('content')
<div class="welcome-card">
    <h3><i class="bi bi-hand-wave"></i> Selamat Datang, {{ auth()->user()->name }}!</h3>
    <p>Warga - RT {{ auth()->user()->rt }}/{{ auth()->user()->rw }}, {{ auth()->user()->kelurahan }}</p>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    @php
        $statIcons = [
            'total' => ['icon' => 'bi-file-earmark-text', 'color' => 'primary'],
            'pending' => ['icon' => 'bi-clock-history', 'color' => 'warning'],
            'diproses' => ['icon' => 'bi-arrow-repeat', 'color' => 'primary'],
            'selesai' => ['icon' => 'bi-check-circle', 'color' => 'success'],
        ];
    @endphp

    @foreach($stats as $label => $value)
    <div class="col-md-6 col-lg-3">
        <div class="stat-card {{ $statIcons[$label]['color'] ?? 'primary' }}">
            <div class="stat-icon {{ $statIcons[$label]['color'] ?? 'primary' }}">
                <i class="bi {{ $statIcons[$label]['icon'] ?? 'bi-file-text' }}"></i>
            </div>
            <div class="stat-label">{{ ucfirst(str_replace('_', ' ', $label)) }}</div>
            <div class="stat-value">{{ $value }}</div>
        </div>
    </div>
    @endforeach
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-person-badge"></i> Informasi Akun</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label text-muted mb-1">Nama Lengkap</label>
                            <div class="fw-bold">{{ auth()->user()->name }}</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted mb-1">Email</label>
                            <div class="fw-bold">{{ auth()->user()->email }}</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted mb-1">No. Telepon</label>
                            <div class="fw-bold">{{ auth()->user()->phone ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label text-muted mb-1">Role</label>
                            <div>
                                <span class="badge bg-primary">Warga</span>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted mb-1">RT / RW</label>
                            <div class="fw-bold">{{ auth()->user()->rt }} / {{ auth()->user()->rw }}</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted mb-1">Kelurahan</label>
                            <div class="fw-bold">{{ auth()->user()->kelurahan }}</div>
                        </div>
                    </div>
                </div>
                @if(auth()->user()->alamat)
                <div class="mt-3 pt-3 border-top">
                    <label class="form-label text-muted mb-1">Alamat</label>
                    <div class="fw-bold">{{ auth()->user()->alamat }}</div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-plus-circle" style="font-size: 4rem; color: var(--primary-color);"></i>
                <h4 class="mt-3 mb-2">Punya Masalah Infrastruktur?</h4>
                <p class="text-muted mb-4">Laporkan sekarang dan kami akan segera menindaklanjutinya</p>
                <a href="{{ route('laporan.create') }}" class="btn btn-primary btn-lg">
                    <i class="bi bi-send"></i> Buat Laporan Baru
                </a>
            </div>
        </div>
    </div>
</div>
@endsection