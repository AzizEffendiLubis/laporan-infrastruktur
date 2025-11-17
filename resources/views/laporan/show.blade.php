@extends('layouts.app')

@section('title', 'Detail Laporan')

@section('content')
<div class="page-header">
    <div class="d-flex align-items-center justify-content-between">
        <div>
            <h2><i class="bi bi-file-text"></i> Detail Laporan #{{ $laporan->id }}</h2>
            <p class="text-muted mb-0">Informasi lengkap laporan infrastruktur</p>
        </div>
        <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="row g-4">
    <!-- Informasi Laporan -->
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-info-circle"></i> Informasi Laporan</h5>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <h4 class="mb-3">{{ $laporan->judul }}</h4>
                    
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="badge bg-secondary">
                            <i class="bi bi-tag"></i> {{ $laporan->kategori }}
                        </span>
                        @php
                            $urgensiClass = [
                                'rendah' => 'success',
                                'sedang' => 'warning',
                                'tinggi' => 'danger',
                                'darurat' => 'danger'
                            ];
                        @endphp
                        <span class="badge bg-{{ $urgensiClass[$laporan->tingkat_urgensi] }}">
                            <i class="bi bi-exclamation-triangle"></i> {{ ucfirst($laporan->tingkat_urgensi) }}
                        </span>
                        @php
                            $statusClass = [
                                'pending' => 'warning',
                                'diproses_rt' => 'info',
                                'diteruskan_kelurahan' => 'primary',
                                'sedang_dikerjakan' => 'info',
                                'selesai' => 'success',
                                'ditolak' => 'danger'
                            ];
                        @endphp
                        <span class="badge bg-{{ $statusClass[$laporan->status] }}">
                            <i class="bi bi-clock-history"></i> {{ ucfirst(str_replace('_', ' ', $laporan->status)) }}
                        </span>
                    </div>
                    
                    <div class="mb-3">
                        <i class="bi bi-geo-alt text-danger"></i>
                        <strong>Lokasi:</strong> {{ $laporan->lokasi }}
                    </div>
                    
                    <div class="mb-3">
                        <strong><i class="bi bi-text-paragraph"></i> Deskripsi:</strong>
                        <p class="mt-2">{{ $laporan->deskripsi }}</p>
                    </div>
                </div>

                @if($laporan->foto && count($laporan->foto) > 0)
                <div class="mb-4">
                    <strong class="d-block mb-3"><i class="bi bi-images"></i> Foto Pendukung:</strong>
                    <div class="row g-3">
                        @foreach($laporan->foto as $foto)
                        <div class="col-6 col-md-4">
                            <div class="image-preview">
                                <img src="{{ asset('storage/' . $foto) }}" class="img-fluid" alt="Foto Laporan">
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                @if($laporan->catatan_rt)
                <div class="alert alert-info">
                    <strong><i class="bi bi-chat-left-text"></i> Catatan dari RT:</strong>
                    <p class="mb-0 mt-2">{{ $laporan->catatan_rt }}</p>
                </div>
                @endif

                @if($laporan->catatan_kelurahan)
                <div class="alert alert-primary">
                    <strong><i class="bi bi-chat-left-text"></i> Catatan dari Kelurahan:</strong>
                    <p class="mb-0 mt-2">{{ $laporan->catatan_kelurahan }}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Form Update Status untuk RT & Kelurahan -->
        @if((auth()->user()->isRT() && in_array($laporan->status, ['pending'])) || 
            (auth()->user()->isKelurahan() && in_array($laporan->status, ['diteruskan_kelurahan', 'sedang_dikerjakan'])))
        <div class="card">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="bi bi-gear"></i> Update Status Laporan</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('laporan.update-status', $laporan->id) }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Status Baru *</label>
                        <select name="status" class="form-select" required>
                            @if(auth()->user()->isRT())
                                <option value="diproses_rt">Sedang Diproses RT</option>
                                <option value="diteruskan_kelurahan">Teruskan ke Kelurahan</option>
                                <option value="ditolak">Tolak Laporan</option>
                            @else
                                <option value="sedang_dikerjakan">Sedang Dikerjakan</option>
                                <option value="selesai">Selesai</option>
                            @endif
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea name="{{ auth()->user()->isRT() ? 'catatan_rt' : 'catatan_kelurahan' }}" 
                                  class="form-control" rows="4" 
                                  placeholder="Berikan catatan atau penjelasan..." required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Update Status
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>

    <!-- Sidebar Info -->
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-person"></i> Pelapor</h5>
            </div>
            <div class="card-body">
                <div class="mb-2">
                    <strong>Nama:</strong><br>
                    {{ $laporan->user->name }}
                </div>
                <div class="mb-2">
                    <strong>Email:</strong><br>
                    {{ $laporan->user->email }}
                </div>
                <div class="mb-2">
                    <strong>Telepon:</strong><br>
                    {{ $laporan->user->phone ?? '-' }}
                </div>
                <div class="mb-2">
                    <strong>RT/RW:</strong><br>
                    {{ $laporan->rt }}/{{ $laporan->rw }}
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="bi bi-calendar"></i> Timeline</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted">Dibuat</small><br>
                    <strong>{{ $laporan->created_at->format('d M Y, H:i') }}</strong>
                </div>
                
                @if($laporan->tanggal_diteruskan)
                <div class="mb-3">
                    <small class="text-muted">Diteruskan</small><br>
                    <strong>{{ $laporan->tanggal_diteruskan->format('d M Y, H:i') }}</strong>
                </div>
                @endif
                
                @if($laporan->tanggal_selesai)
                <div class="mb-3">
                    <small class="text-muted">Selesai</small><br>
                    <strong>{{ $laporan->tanggal_selesai->format('d M Y, H:i') }}</strong>
                </div>
                @endif
                
                <div>
                    <small class="text-muted">Update Terakhir</small><br>
                    <strong>{{ $laporan->updated_at->format('d M Y, H:i') }}</strong>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
