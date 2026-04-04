@extends('layouts.app2')

@section('content')
<div class="container pb-5">
    {{-- Header Pencarian --}}
    @if(request('search'))
        <div class="mb-4 pt-3">
            <h4>Hasil pencarian untuk: <span class="text-primary">"{{ request('search') }}"</span></h4>
            <a href="{{ route('dashboard') }}" class="btn btn-link btn-sm p-0 text-decoration-none">
                <i class="bi bi-x-circle"></i> Bersihkan Pencarian
            </a>
        </div>
    @endif

    {{-- Toolbar Atas --}}
    <div class="row">
        <div class="col-12 mb-3 pt-3">
    @if(session('clipboard'))
<div class="alert alert-info d-flex justify-content-between align-items-center p-2 mt-3 shadow-sm border-info">
    <span>
        <i class="bi bi-info-circle-fill me-2"></i> 
        Item di papan klip: <strong>{{ ucfirst(session('clipboard')['action']) }}</strong>
    </span>
    <div class="d-flex gap-2">
        {{-- Jika $currentFolder ada, pakai ID-nya. Jika null (Root), pakai 0 --}}
        <form action="{{ route('clipboard.paste', $currentFolder ? $currentFolder->id : 0) }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold">
                <i class="bi bi-clipboard-check"></i> Tempel di Sini
            </button>
        </form>
        
        <form action="{{ route('clipboard.clear') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-sm text-danger text-decoration-none">Batal</button>
        </form>
    </div>
</div>
@endif

            <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3">
                <div class="d-flex align-items-center overflow-hidden w-100">
                    @if($currentFolder)
                        <a href="{{ $backRoute }}" class="btn btn-outline-secondary btn-sm me-2 shadow-sm">
                            <i class="bi bi-arrow-left"></i> <span class="d-none d-sm-inline">Kembali</span>
                        </a>
                    @endif
                    <h4 class="mb-0 text-truncate fw-bold">
                        <i class="bi bi-folder2-open me-2 text-warning"></i>
                        {{ $currentFolder ? $currentFolder->name : 'Unit Saya' }}
                    </h4>
                </div>

                <div class="d-flex gap-2 w-100 w-md-auto">
                    <a href="{{ route('trash.index') }}" class="btn btn-outline-danger flex-fill">
                        <i class="bi bi-trash3-fill me-1"></i> Sampah
                    </a>
                    
                    <button class="btn btn-custom-outline flex-fill" data-bs-toggle="modal" data-bs-target="#newFolderModal">
                        <i class="bi bi-folder-plus-fill me-1"></i> Folder
                    </button>
                    <button class="btn btn-custom-primary flex-fill" data-bs-toggle="modal" data-bs-target="#uploadFileModal">
                        <i class="bi bi-cloud-arrow-up-fill me-1"></i> Unggah
                    </button>
                </div>
            </div>

            <nav aria-label="breadcrumb" class="mt-3 border-top pt-2">
                <ol class="breadcrumb mb-0 px-0 flex-nowrap overflow-auto">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}" class="text-decoration-none"><i class="bi bi-hdd-fill"></i> My Drive</a>
                    </li>
                    @if($currentFolder)
                        @foreach($currentFolder->getBreadcrumbs() as $crumb)
                            <li class="breadcrumb-item {{ $loop->last ? 'active' : '' }}">
                                <a href="{{ route('dashboard', ['folder' => $crumb->id]) }}" class="text-decoration-none">{{ $crumb->name }}</a>
                            </li>
                        @endforeach
                    @endif
                </ol>
            </nav>
        </div>
    </div>

    {{-- Form Utama untuk Multi-Delete --}}
    <form id="multiDeleteForm" action="{{ route('files.multiDelete') }}" method="POST">
        @csrf
        @method('DELETE')

        {{-- Floating Action Bar --}}
        <div id="multiDeleteActions" class="position-fixed bottom-0 start-50 translate-middle-x mb-4 d-none" style="z-index: 2000;">
            <div class="bg-dark text-white p-3 rounded-pill shadow-lg d-flex align-items-center gap-3">
                <span id="selectedCount" class="ms-2 fw-bold small">0 terpilih</span>
                <button type="button" class="btn btn-danger btn-sm rounded-pill px-3" onclick="confirmMultiDelete()">
                    <i class="bi bi-trash3-fill"></i> Hapus
                </button>
                <button type="button" class="btn btn-outline-light btn-sm rounded-pill px-3" onclick="submitClipboard('{{ route('clipboard.copy') }}')">
                    <i class="bi bi-files"></i> Salin
                </button>

                <button type="button" class="btn btn-outline-light btn-sm rounded-pill px-3" onclick="submitClipboard('{{ route('clipboard.cut') }}')">
                    <i class="bi bi-scissors"></i> Potong
                </button>
                <button type="button" id="cancelSelection" class="btn btn-outline-light btn-sm rounded-pill px-3">Batal</button>
            </div>
        </div>

        <div class="row g-3">
           {{-- Loop Folder --}}
            @foreach($folders as $folder)
            <div class="col-6 col-md-3 col-lg-2">
                <div class="card h-100 shadow-sm border-0 item-selectable custom-card">
                    <div class="card-body p-2 text-center position-relative">
                        <div class="form-check position-absolute" style="top: 5px; left: 8px; z-index: 10;">
                            <input class="form-check-input item-checkbox" type="checkbox" name="selected_folders[]" value="{{ $folder->id }}">
                        </div>

                        <div class="dropdown position-absolute" style="top: 5px; right: 5px; z-index: 10;">
                            <button class="btn btn-link btn-sm text-dark p-0 shadow-none" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu shadow border-0">
                                <li><button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#editFolderModal{{ $folder->id }}"><i class="bi bi-pencil me-2"></i> Ganti Nama</button></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    @if($folder->is_shared)
                                        <button type="button" class="dropdown-item text-success" onclick="copyShareLink('{{ $folder->share_token }}')">
                                            <i class="bi bi-link-45deg me-2"></i> Salin Link
                                        </button>
                                        <button type="button" class="dropdown-item text-danger" onclick="executeShare('{{ $folder->id }}', 'folder')">
                                            <i class="bi bi-x-circle me-2"></i> Berhenti Berbagi
                                        </button>
                                    @else
                                    

                                        <button type="button" 
                                            class="dropdown-item" 
                                            onclick="executeShare('{{ $folder->id }}', 'folder')">
                                        <i class="bi {{ $folder->is_shared ? 'bi-link-45deg text-success' : 'bi-share' }} me-2"></i> 
                                        {{ $folder->is_shared ? 'Hentikan Berbagi' : 'Bagikan Publik' }}
                                    </button>
                                    @endif
                                </li>

                                <li>
                                    {{-- Tombol ini sekarang memicu fungsi JS confirmSingleDelete --}}
                                   <button type="button" class="dropdown-item text-danger" 
                                        onclick="confirmSingleDelete('folder-delete-{{ $folder->id }}')">
                                        <i class="bi bi-trash me-2"></i> Hapus
                                    </button>
                                </li>
                            </ul>
                        </div>

                        <a href="{{ route('dashboard', ['folder' => $folder->id]) }}" class="text-decoration-none text-dark d-block pt-3">
                            <i class="bi bi-folder-fill text-warning" style="font-size: 3rem;"></i>
                            <p class="card-text text-truncate mt-2 mb-0 px-2 small {{       $folder->is_shared ? 'fw-bold text-primary' : '' }}">
                                @if($folder->is_shared) <i class="bi bi-globe small"></i> @endif 
                                {{ $folder->name }}
                            </p>
                        </a>
                    </div>
                </div>
            </div>

            {{-- FORM HAPUS SINGLE FOLDER (Ditaruh DI LUAR card tapi tetap dalam loop) --}}
            <form id="folder-delete-{{ $folder->id }}" action="{{ route('folders.destroy', $folder->id) }}" method="POST" style="display: none;">
                @csrf 
                @method('DELETE')
            </form>
            @endforeach

            {{-- Loop File --}}
{{-- Loop File --}}
            @foreach($files as $file)
            <div class="col-6 col-md-3 col-lg-2">
                <div class="card h-100 shadow-sm border-0 item-selectable custom-card">
                    <div class="card-body p-2 text-center position-relative">
                        <div class="form-check position-absolute" style="top: 5px; left: 8px; z-index: 10;">
                            <input class="form-check-input item-checkbox" type="checkbox" name="selected_files[]" value="{{ $file->id }}">
                        </div>

                        <div class="dropdown position-absolute" style="top: 5px; right: 5px; z-index: 10;">
                            <button class="btn btn-link btn-sm text-dark p-0 shadow-none" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu shadow border-0">
                                <li><button type="button" class="dropdown-item btn-preview" data-url="{{ asset('storage/' . $file->path) }}" data-type="{{ $file->mime_type }}" data-name="{{ $file->name }}" data-bs-toggle="modal" data-bs-target="#previewModal"><i class="bi bi-eye me-2"></i> Pratinjau</button></li>
                                <li><a class="dropdown-item" href="{{ route('files.download', $file->id) }}"><i class="bi bi-download me-2"></i> Download</a></li>
                                <li><button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#editFileModal{{ $file->id }}"><i class="bi bi-pencil me-2"></i> Ganti Nama</button></li>

                                <li>
                                    @if($file->is_shared)
                                        <button type="button" class="dropdown-item text-success" onclick="copyShareLink('{{ $file->share_token }}')">
                                            <i class="bi bi-link-45deg me-2"></i> Salin Link
                                        </button>
                                        <button type="button" class="dropdown-item text-danger" onclick="executeShare('{{ $file->id }}', 'file')">
                                            <i class="bi bi-x-circle me-2"></i> Berhenti Berbagi
                                        </button>
                                    @else
                                                                           <button type="button" 
                                            class="dropdown-item" 
                                            onclick="executeShare('{{ $file->id }}', 'file')">
                                        <i class="bi {{ $file->is_shared ? 'bi-link-45deg text-success' : 'bi-share' }} me-2"></i> 
                                        {{ $file->is_shared ? 'Hentikan Berbagi' : 'Bagikan Publik' }}
                                    </button>
                                        {{-- <form action="{{ route('share.toggle', [$file->id, 'file']) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                <i class="bi bi-share me-2"></i> Bagikan Publik
                                            </button>
                                        </form> --}}
                                    @endif
                                </li>


                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    {{-- Tombol ini sekarang memicu fungsi JS confirmSingleDelete --}}
                                   <button type="button" class="dropdown-item text-danger" 
                                        onclick="confirmSingleDelete('file-delete-{{ $file->id }}')">
                                        <i class="bi bi-trash me-2"></i> Hapus
                                    </button>
                                </li>
                            </ul>
                        </div>

                        <div class="pt-3">
                            @php
                                $icon = 'bi-file-earmark';
                                if(str_contains($file->mime_type, 'image')) $icon = 'bi-file-earmark-image text-success';
                                elseif(str_contains($file->mime_type, 'pdf')) $icon = 'bi-file-earmark-pdf text-danger';
                                elseif(str_contains($file->mime_type, 'word')) $icon = 'bi-file-earmark-word text-primary';
                            @endphp
                            <i class="bi {{ $icon }}" style="font-size: 3rem;"></i>
                            <p class="card-text text-truncate mt-2 mb-0 px-2 small {{ $file->is_shared ? 'fw-bold text-primary' : '' }}">
                                @if($file->is_shared) <i class="bi bi-globe small"></i> @endif 
                                {{ $file->name }}
                            </p>
                            <small class="text-muted" style="font-size: 0.7rem;">{{ $file->readable_size }}</small>
                        </div>
                    </div>
                </div>
            </div>

            {{-- FORM HAPUS SINGLE FILE (Ditaruh DI LUAR card tapi tetap dalam loop) --}}
            <form id="file-delete-{{ $file->id }}" action="{{ route('files.destroy', $file->id) }}" method="POST" style="display: none;">
                @csrf 
                @method('DELETE')
            </form>
            @endforeach
        </div>
    </form>

    @if($folders->isEmpty() && $files->isEmpty())
        <div class="text-center mt-5 py-5">
            <i class="bi bi-folder2 text-muted display-1"></i>
            <p class="text-muted mt-3">Folder ini masih kosong.</p>
        </div>
    @endif

    {{-- --- SEMUA MODAL DITARUH DI SINI --- --}}

    {{-- Modal New Folder --}}
    <div class="modal fade" id="newFolderModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content custom-modal">
                <form action="{{ route('folders.store') }}" method="POST">
                    @csrf
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold">Folder Baru</h5>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body py-4">
                        <label class="form-label small fw-bold text-muted">Nama Folder</label>
                        <input type="text" name="name" class="form-control custom-input" placeholder="Nama folder..." required autofocus>
                        <input type="hidden" name="parent_id" value="{{ request('folder') }}">
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-link text-muted fw-bold" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-custom-primary px-4">Buat Folder</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Upload File --}}
    <div class="modal fade" id="uploadFileModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content custom-modal">
                <form action="{{ route('files.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header border-0 pb-0">
                        <h5 class="modal-title fw-bold">Unggah File</h5>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body py-4">
                        <div class="upload-area text-center p-4">
                            <i class="bi bi-cloud-arrow-up-fill text-primary display-4 mb-3"></i>
                            <input type="file" name="file" class="form-control custom-input-file" required>
                        </div>
                        <input type="hidden" name="folder_id" value="{{ request('folder') }}">
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="submit" class="btn btn-custom-primary w-100">Mulai Unggah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Modal Preview --}}
    <div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content custom-modal overflow-hidden border-0">
                <div class="modal-header border-0 shadow-sm">
                    <h5 class="modal-title fw-bold" id="previewTitle">Pratinjau File</h5>
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0 bg-dark d-flex justify-content-center align-items-center" style="min-height: 70vh;">
                    <div id="previewContent" class="w-100 h-100"></div>
                </div>
                <div class="modal-footer border-0">
                    <a href="#" id="previewDownloadBtn" class="btn btn-custom-outline px-4">Unduh</a>
                    <button type="button" class="btn btn-custom-primary px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Edit Folder (Loop) --}}
    @foreach($folders as $folder)
        <div class="modal fade" id="editFolderModal{{ $folder->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content custom-modal">
                    <form action="{{ route('folders.update', $folder->id) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="modal-header border-0 pb-0"><h5 class="modal-title fw-bold">Ganti Nama Folder</h5></div>
                        <div class="modal-body py-4">
                            <input type="text" name="name" class="form-control custom-input" value="{{ $folder->name }}" required>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="submit" class="btn btn-custom-primary px-4">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        {{-- Form Hapus Single Folder --}}
        <form id="folder-delete-{{ $folder->id }}" action="{{ route('folders.destroy', $folder->id) }}" method="POST" class="d-none">
            @csrf @method('DELETE')
        </form>
    @endforeach

    {{-- Modal Edit File (Loop) --}}
    @foreach($files as $file)
        <div class="modal fade" id="editFileModal{{ $file->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content custom-modal">
                    <form action="{{ route('files.update', $file->id) }}" method="POST">
                        @csrf @method('PUT')
                        <div class="modal-header border-0 pb-0"><h5 class="modal-title fw-bold">Ganti Nama File</h5></div>
                        <div class="modal-body py-4">
                            <input type="text" name="name" class="form-control custom-input" value="{{ $file->name }}" required>
                        </div>
                        <div class="modal-footer border-0 pt-0">
                            <button type="submit" class="btn btn-custom-primary px-4">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        {{-- Form Hapus Single File --}}
        <form id="file-delete-{{ $file->id }}" action="{{ route('files.destroy', $file->id) }}" method="POST" class="d-none">
            @csrf @method('DELETE')
        </form>
    @endforeach

</div>
@endsection

@push('scripts')


@endpush