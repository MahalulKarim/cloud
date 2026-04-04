@extends('layouts.app3')

@section('content')
<div class="card card-shared p-4">
    <div class="d-flex align-items-center mb-4">
        <i class="bi bi-folder-fill text-warning display-4 me-3"></i>
        <div>
            <h2 class="mb-0 fw-bold">{{ $folder->name }}</h2>
            <p class="text-muted mb-0">Folder ini dibagikan kepada Anda</p>
        </div>
    </div>

    <hr>

    <div class="row g-3">
        {{-- Sub Folder --}}
        @foreach($subFolders as $sub)
        <div class="col-6 col-md-4 col-lg-3 text-center">
            <i class="bi bi-folder-fill text-warning" style="font-size: 3rem;"></i>
            <p class="text-truncate small fw-bold mb-0">{{ $sub->name }}</p>
        </div>
        @endforeach

        {{-- File dalam Folder --}}
        @foreach($files as $file)
        <div class="col-6 col-md-4 col-lg-3 text-center">
            @php
                $icon = 'bi-file-earmark';
                if(str_contains($file->mime_type, 'image')) $icon = 'bi-file-earmark-image text-success';
                elseif(str_contains($file->mime_type, 'pdf')) $icon = 'bi-file-earmark-pdf text-danger';
            @endphp
            <i class="bi {{ $icon }}" style="font-size: 3rem;"></i>
            <p class="text-truncate small mb-1">{{ $file->name }}</p>
            <a href="{{ asset('storage/' . $file->path) }}" class="btn btn-sm btn-outline-primary rounded-pill" download>
                <i class="bi bi-download"></i> Unduh
            </a>
        </div>
        @endforeach
    </div>

    @if($subFolders->isEmpty() && $files->isEmpty())
        <div class="text-center py-5">
            <p class="text-muted">Folder ini kosong.</p>
        </div>
    @endif
</div>
@endsection