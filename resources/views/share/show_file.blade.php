@extends('layouts.app3')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card card-shared overflow-hidden">
            {{-- Bagian Atas: Preview Sederhana --}}
            <div class="bg-light p-5 text-center border-bottom">
                @php
                    $mime = $file->mime_type;
                    $icon = 'bi-file-earmark-text';
                    $color = 'text-secondary';

                    if(str_contains($mime, 'image')) {
                        $icon = 'bi-file-earmark-image';
                        $color = 'text-success';
                    } elseif(str_contains($mime, 'pdf')) {
                        $icon = 'bi-file-earmark-pdf';
                        $color = 'text-danger';
                    } elseif(str_contains($mime, 'word') || str_contains($mime, 'officedocument')) {
                        $icon = 'bi-file-earmark-word';
                        $color = 'text-primary';
                    } elseif(str_contains($mime, 'video')) {
                        $icon = 'bi-file-earmark-play';
                        $color = 'text-info';
                    } elseif(str_contains($mime, 'zip') || str_contains($mime, 'rar')) {
                        $icon = 'bi-file-earmark-zip';
                        $color = 'text-warning';
                    }
                @endphp
                
                <i class="bi {{ $icon }} {{ $color }}" style="font-size: 6rem;"></i>
                
                @if(str_contains($mime, 'image'))
                    <div class="mt-3">
                        <img src="{{ asset('storage/' . $file->path) }}" class="img-fluid rounded shadow-sm" style="max-height: 200px;" alt="Preview">
                    </div>
                @endif
            </div>

            {{-- Bagian Bawah: Detail & Tombol --}}
            <div class="card-body p-4 text-center">
                <h4 class="fw-bold text-dark mb-1 text-truncate">{{ $file->name }}</h4>
                <p class="text-muted mb-4">
                    <span class="badge bg-light text-dark border">{{ strtoupper(explode('/', $mime)[1] ?? 'FILE') }}</span>
                    <span class="mx-2">•</span>
                    {{ $file->readable_size }}
                </p>

                <div class="d-grid gap-2">
                    <a href="{{ asset('storage/' . $file->path) }}" class="btn btn-primary btn-lg rounded-pill shadow-sm py-3 fw-bold" download="{{ $file->name }}">
                        <i class="bi bi-cloud-arrow-down-fill me-2"></i> Unduh Sekarang
                    </a>
                    
                    <button type="button" class="btn btn-link btn-sm text-decoration-none text-muted mt-2" onclick="location.reload()">
                        <i class="bi bi-arrow-clockwise"></i> Segarkan Halaman
                    </button>
                </div>
            </div>
        </div>

        {{-- Info Tambahan --}}
        <div class="text-center mt-4">
            <div class="alert alert-info border-0 bg-white shadow-sm small">
                <i class="bi bi-shield-check-fill text-success me-1"></i> 
                File ini dipindai bebas dari virus dan aman untuk diunduh.
            </div>
        </div>
    </div>
</div>
@endsection