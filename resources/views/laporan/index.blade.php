@extends('layouts.app')

@section('title', 'Daftar Laporan')

@section('content')
<div class="page-header">
    <div class="d-flex align-items-center justify-content-between">
        <div>
            <h2><i class="bi bi-list-ul"></i> Daftar Laporan</h2>
            <p class="text-muted mb-0">Kelola dan pantau semua laporan infrastruktur</p>
        </div>
        @if(auth()->user()->isWarga())
        <a href="{{ route('laporan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Buat Laporan
        </a>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($laporans->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="60">#</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th width="150">Pelapor</th>
                            <th width="120">RT/RW</th>
                            <th width="100">Urgensi</th>
                            <th width="150">Status</th>
                            <th width="120">Tanggal</th>
                            <th width="100">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($laporans as $laporan)
                        <tr>
                            <td>
                                <div class="fw-bold text-primary">#{{ $laporan->id }}</div>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $laporan->judul }}</div>
                                <small class="text-muted">
                                    <i class="bi bi-geo-alt"></i> {{ Str::limit($laporan->lokasi, 30) }}
                                </small>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $laporan->kategori }}</span>
                            </td>
                            <td>{{ $laporan->user->name }}</td>
                            <td>{{ $laporan->rt }}/{{ $laporan->rw }}</td>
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
                                        'diproses_rt' => 'Diproses RT',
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
                                <small>{{ $laporan->created_at->format('d/m/Y') }}</small>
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

            <div class="mt-4">
                {{ $laporans->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 4rem; color: #cbd5e1;"></i>
                <h5 class="mt-3 text-muted">Belum Ada Laporan</h5>
                <p class="text-muted">
                    @if(auth()->user()->isWarga())
                        Mulai laporkan masalah infrastruktur di lingkungan Anda
                    @else
                        Belum ada laporan yang masuk
                    @endif
                </p>
                @if(auth()->user()->isWarga())
                <a href="{{ route('laporan.create') }}" class="btn btn-primary mt-3">
                    <i class="bi bi-plus-circle"></i> Buat Laporan Pertama
                </a>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
