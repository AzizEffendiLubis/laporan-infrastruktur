@extends('layouts.app')

@section('title', 'Dashboard RT')

@section('content')
<div class="welcome-card">
    <h3><i class="bi bi-hand-wave"></i> Selamat Datang, {{ auth()->user()->name }}!</h3>
    <p>Ketua RT {{ auth()->user()->rt }}/{{ auth()->user()->rw }}, {{ auth()->user()->kelurahan }}</p>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    @php
        $statIcons = [
            'total' => ['icon' => 'bi-file-earmark-text', 'color' => 'primary'],
            'pending' => ['icon' => 'bi-clock-history', 'color' => 'warning'],
            'diproses' => ['icon' => 'bi-arrow-repeat', 'color' => 'primary'],
            'diteruskan' => ['icon' => 'bi-send', 'color' => 'primary'],
            'selesai' => ['icon' => 'bi-check-circle', 'color' => 'success'],
        ];
    @endphp

    @foreach($stats as $label => $value)
    <div class="col-md-6 col-lg-{{ count($stats) <= 4 ? '3' : '2' }}">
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

<div class="row g-4 mb-4">
    <!-- Laporan Terbaru -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-list-ul"></i> Laporan Terbaru dari Warga RT {{ auth()->user()->rt }}
                </h5>
                <a href="{{ route('laporan.index') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-arrow-right"></i> Lihat Semua
                </a>
            </div>
            <div class="card-body p-0">
                @if($recentLaporans->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th width="60">#</th>
                                    <th>Judul</th>
                                    <th width="100">Pelapor</th>
                                    <th width="100">Kategori</th>
                                    <th width="100">Urgensi</th>
                                    <th width="120">Status</th>
                                    <th width="80">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentLaporans as $laporan)
                                <tr>
                                    <td class="fw-bold text-primary">#{{ $laporan->id }}</td>
                                    <td>
                                        <div class="fw-bold">{{ Str::limit($laporan->judul, 40) }}</div>
                                        <small class="text-muted">
                                            <i class="bi bi-geo-alt"></i> {{ Str::limit($laporan->lokasi, 30) }}
                                        </small>
                                    </td>
                                    <td>{{ $laporan->user->name }}</td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $laporan->kategori }}</span>
                                    </td>
                                    <td>
                                        @php
                                            $urgensiClass = [
                                                'rendah' => 'success',
                                                'sedang' => 'warning',
                                                'tinggi' => 'danger',
                                                'darurat' => 'danger'
                                            ];
                                        @endphp
                                        <span class="badge bg-{{ $urgensiClass[$laporan->tingkat_urgensi] }}">
                                            {{ ucfirst($laporan->tingkat_urgensi) }}
                                        </span>
                                    </td>
                                    <td>
                                        @php
                                            $statusClass = [
                                                'pending' => 'warning',
                                                'diproses_rt' => 'info',
                                                'diteruskan_kelurahan' => 'primary',
                                                'sedang_dikerjakan' => 'info',
                                                'selesai' => 'success',
                                                'ditolak' => 'danger'
                                            ];
                                            $statusLabel = [
                                                'pending' => 'Pending',
                                                'diproses_rt' => 'Diproses',
                                                'diteruskan_kelurahan' => 'Diteruskan',
                                                'sedang_dikerjakan' => 'Dikerjakan',
                                                'selesai' => 'Selesai',
                                                'ditolak' => 'Ditolak'
                                            ];
                                        @endphp
                                        <span class="badge bg-{{ $statusClass[$laporan->status] }}">
                                            {{ $statusLabel[$laporan->status] }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('laporan.show', $laporan->id) }}" class="btn btn-sm btn-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 3rem; color: #cbd5e1;"></i>
                        <p class="text-muted mt-3">Belum ada laporan masuk</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Statistik & Chart -->
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="bi bi-pie-chart"></i> Statistik Laporan
                </h5>
            </div>
            <div class="card-body">
                @if($chartData && $chartData->count() > 0)
                    <canvas id="chartLaporan" style="max-height: 250px;"></canvas>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-bar-chart" style="font-size: 3rem; color: #cbd5e1;"></i>
                        <p class="text-muted mt-3 mb-0">Data belum tersedia</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="bi bi-lightning"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('laporan.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-list-ul"></i> Kelola Semua Laporan
                    </a>
                    @if($stats['pending'] > 0)
                    <a href="{{ route('laporan.index') }}" class="btn btn-warning">
                        <i class="bi bi-exclamation-circle"></i> 
                        {{ $stats['pending'] }} Laporan Pending
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Laporan Berdasarkan Status -->
<div class="row g-4">
    <div class="col-md-4">
        <div class="card border-warning">
            <div class="card-header bg-warning text-dark">
                <h6 class="mb-0"><i class="bi bi-clock"></i> Pending ({{ $stats['pending'] }})</h6>
            </div>
            <div class="card-body">
                @php
                    $pendingLaporans = \App\Models\Laporan::where('rt', auth()->user()->rt)
                        ->where('rw', auth()->user()->rw)
                        ->where('status', 'pending')
                        ->with('user')
                        ->latest()
                        ->take(3)
                        ->get();
                @endphp
                @if($pendingLaporans->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($pendingLaporans as $laporan)
                        <a href="{{ route('laporan.show', $laporan->id) }}" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">#{{ $laporan->id }} - {{ Str::limit($laporan->judul, 25) }}</h6>
                            </div>
                            <small class="text-muted">{{ $laporan->created_at->diffForHumans() }}</small>
                        </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center mb-0">Tidak ada laporan pending</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-info">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0"><i class="bi bi-arrow-repeat"></i> Diproses ({{ $stats['diproses'] }})</h6>
            </div>
            <div class="card-body">
                @php
                    $diprosesLaporans = \App\Models\Laporan::where('rt', auth()->user()->rt)
                        ->where('rw', auth()->user()->rw)
                        ->where('status', 'diproses_rt')
                        ->with('user')
                        ->latest()
                        ->take(3)
                        ->get();
                @endphp
                @if($diprosesLaporans->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($diprosesLaporans as $laporan)
                        <a href="{{ route('laporan.show', $laporan->id) }}" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">#{{ $laporan->id }} - {{ Str::limit($laporan->judul, 25) }}</h6>
                            </div>
                            <small class="text-muted">{{ $laporan->created_at->diffForHumans() }}</small>
                        </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center mb-0">Tidak ada laporan diproses</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-success">
            <div class="card-header bg-success text-white">
                <h6 class="mb-0"><i class="bi bi-check-circle"></i> Selesai ({{ $stats['selesai'] }})</h6>
            </div>
            <div class="card-body">
                @php
                    $selesaiLaporans = \App\Models\Laporan::where('rt', auth()->user()->rt)
                        ->where('rw', auth()->user()->rw)
                        ->where('status', 'selesai')
                        ->with('user')
                        ->latest()
                        ->take(3)
                        ->get();
                @endphp
                @if($selesaiLaporans->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($selesaiLaporans as $laporan)
                        <a href="{{ route('laporan.show', $laporan->id) }}" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">#{{ $laporan->id }} - {{ Str::limit($laporan->judul, 25) }}</h6>
                            </div>
                            <small class="text-muted">{{ $laporan->created_at->diffForHumans() }}</small>
                        </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center mb-0">Belum ada laporan selesai</p>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
@if($chartData && $chartData->count() > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('chartLaporan');
    const labels = {!! json_encode($chartData->pluck('kategori')) !!};
    const data = {!! json_encode($chartData->pluck('total')) !!};

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Laporan',
                data: data,
                backgroundColor: [
                    'rgba(102, 126, 234, 0.8)',
                    'rgba(118, 75, 162, 0.8)',
                    'rgba(237, 100, 166, 0.8)',
                    'rgba(255, 154, 158, 0.8)',
                    'rgba(250, 208, 196, 0.8)',
                    'rgba(52, 211, 153, 0.8)',
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        font: { size: 11 }
                    }
                },
                title: {
                    display: true,
                    text: 'Laporan per Kategori',
                    font: {
                        size: 14,
                        weight: 'bold'
                    }
                }
            }
        }
    });
</script>
@endif
@endpush
@endsection