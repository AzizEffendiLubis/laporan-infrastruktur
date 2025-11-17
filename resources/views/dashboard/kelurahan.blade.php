@extends('layouts.app')

@section('title', 'Dashboard Kelurahan')

@section('content')
<div class="welcome-card">
    <h3><i class="bi bi-hand-wave"></i> Selamat Datang, {{ auth()->user()->name }}!</h3>
    <p>Kelurahan {{ auth()->user()->kelurahan }}</p>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    @php
        $statIcons = [
            'total' => ['icon' => 'bi-file-earmark-text', 'color' => 'primary'],
            'masuk' => ['icon' => 'bi-inbox', 'color' => 'primary'],
            'dikerjakan' => ['icon' => 'bi-tools', 'color' => 'warning'],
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

<div class="row g-4 mb-4">
    <!-- Laporan Terbaru -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-list-ul"></i> Laporan yang Diteruskan ke Kelurahan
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
                                    <th width="80">RT/RW</th>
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
                                    <td>{{ $laporan->rt }}/{{ $laporan->rw }}</td>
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
                                                'diteruskan_kelurahan' => 'primary',
                                                'sedang_dikerjakan' => 'info',
                                                'selesai' => 'success',
                                            ];
                                            $statusLabel = [
                                                'diteruskan_kelurahan' => 'Masuk',
                                                'sedang_dikerjakan' => 'Dikerjakan',
                                                'selesai' => 'Selesai',
                                            ];
                                        @endphp
                                        <span class="badge bg-{{ $statusClass[$laporan->status] ?? 'secondary' }}">
                                            {{ $statusLabel[$laporan->status] ?? $laporan->status }}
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
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-lightning"></i> Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('laporan.index') }}" class="btn btn-outline-primary">
                        <i class="bi bi-list-ul"></i> Kelola Semua Laporan
                    </a>
                    @if($stats['masuk'] > 0)
                    <a href="{{ route('laporan.index') }}" class="btn btn-primary">
                        <i class="bi bi-inbox-fill"></i> 
                        {{ $stats['masuk'] }} Laporan Masuk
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
        <div class="card border-primary">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0"><i class="bi bi-inbox"></i> Masuk ({{ $stats['masuk'] }})</h6>
            </div>
            <div class="card-body">
                @php
                    $masukLaporans = \App\Models\Laporan::where('kelurahan', auth()->user()->kelurahan)
                        ->where('status', 'diteruskan_kelurahan')
                        ->with('user')
                        ->latest()
                        ->take(3)
                        ->get();
                @endphp
                @if($masukLaporans->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($masukLaporans as $laporan)
                        <a href="{{ route('laporan.show', $laporan->id) }}" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">#{{ $laporan->id }} - {{ Str::limit($laporan->judul, 25) }}</h6>
                            </div>
                            <small class="text-muted">RT {{ $laporan->rt }}/{{ $laporan->rw }} - {{ $laporan->created_at->diffForHumans() }}</small>
                        </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center mb-0">Tidak ada laporan masuk</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-warning">
            <div class="card-header bg-warning text-dark">
                <h6 class="mb-0"><i class="bi bi-tools"></i> Dikerjakan ({{ $stats['dikerjakan'] }})</h6>
            </div>
            <div class="card-body">
                @php
                    $dikerjakanLaporans = \App\Models\Laporan::where('kelurahan', auth()->user()->kelurahan)
                        ->where('status', 'sedang_dikerjakan')
                        ->with('user')
                        ->latest()
                        ->take(3)
                        ->get();
                @endphp
                @if($dikerjakanLaporans->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($dikerjakanLaporans as $laporan)
                        <a href="{{ route('laporan.show', $laporan->id) }}" class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">#{{ $laporan->id }} - {{ Str::limit($laporan->judul, 25) }}</h6>
                            </div>
                            <small class="text-muted">RT {{ $laporan->rt }}/{{ $laporan->rw }} - {{ $laporan->created_at->diffForHumans() }}</small>
                        </a>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted text-center mb-0">Tidak ada laporan dikerjakan</p>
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
                    $selesaiLaporans = \App\Models\Laporan::where('kelurahan', auth()->user()->kelurahan)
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
                            <small class="text-muted">RT {{ $laporan->rt }}/{{ $laporan->rw }} - {{ $laporan->created_at->diffForHumans() }}</small>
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
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('chartLaporan');

    const labels = ['Masuk', 'Dikerjakan', 'Selesai'];
    const data = [
        {{ $stats['masuk'] ?? 0 }},
        {{ $stats['dikerjakan'] ?? 0 }},
        {{ $stats['selesai'] ?? 0 }}
    ];

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                label: 'Jumlah Laporan',
                data: data,
                backgroundColor: [
                    'rgba(59, 130, 246, 0.8)',   // biru (Masuk)
                    'rgba(251, 191, 36, 0.8)',   // kuning (Dikerjakan)
                    'rgba(52, 211, 153, 0.8)'    // hijau (Selesai)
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
                    text: 'Statistik Laporan Berdasarkan Status',
                    font: {
                        size: 14,
                        weight: 'bold'
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection