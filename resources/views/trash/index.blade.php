@extends('layouts.app2')

@section('content')
<div class="container pb-5">
    <div class="d-flex align-items-center justify-content-between mb-4 pt-3">
        <h4><i class="bi bi-trash3 text-danger me-2"></i> Tempat Sampah</h4>
        <div class="d-flex gap-2">
            {{-- Tombol Kosongkan Sampah --}}
            @if(!$trashedFolders->isEmpty() || !$trashedFiles->isEmpty())
                <button type="button" class="btn btn-danger btn-sm" onclick="confirmClearTrash()">
                    <i class="bi bi-fire"></i> Kosongkan Sampah
                </button>
            @endif
            
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    {{-- Form Tersembunyi untuk Kosongkan Sampah --}}
    <form id="clearTrashForm" action="{{ route('trash.clearAll') }}" method="POST" class="d-none">
        @csrf
        @method('DELETE')
    </form>

    <form id="multiTrashForm" method="POST">
        @csrf
        {{-- Floating Action Bar untuk Sampah --}}
        <div id="multiTrashActions" class="position-fixed bottom-0 start-50 translate-middle-x mb-4 d-none" style="z-index: 2000;">
            <div class="bg-dark text-white p-3 rounded-pill shadow-lg d-flex align-items-center gap-3">
                <span id="selectedCount" class="ms-2 fw-bold small">0 terpilih</span>
                <button type="button" class="btn btn-success btn-sm rounded-pill px-3" onclick="confirmMultiTrash('restore')">
                    <i class="bi bi-arrow-counterclockwise"></i> Pulihkan
                </button>
                <button type="button" class="btn btn-danger btn-sm rounded-pill px-3" onclick="confirmMultiTrash('delete')">
                    <i class="bi bi-x-circle"></i> Hapus Permanen
                </button>
                <button type="button" id="cancelSelection" class="btn btn-outline-light btn-sm rounded-pill px-3">Batal</button>
            </div>
        </div>

        <div class="row g-3">
            {{-- Loop Folder Terhapus --}}
            @foreach($trashedFolders as $folder)
            <div class="col-6 col-md-3 col-lg-2">
                <div class="card h-100 shadow-sm border-0 item-selectable bg-light opacity-75">
                    <div class="card-body p-2 text-center position-relative">
                        <div class="form-check position-absolute" style="top: 5px; left: 8px;">
                            <input class="form-check-input item-checkbox" type="checkbox" name="selected_folders[]" value="{{ $folder->id }}">
                        </div>

                        <div class="dropdown position-absolute" style="top: 5px; right: 5px;">
                            <button class="btn btn-link btn-sm text-muted p-0" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu shadow border-0">
                                <li><button type="button" class="dropdown-item" onclick="confirmSingleTrash('restore', 'restore-folder-{{ $folder->id }}')"><i class="bi bi-arrow-counterclockwise me-2"></i> Pulihkan</button></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><button type="button" class="dropdown-item text-danger" onclick="confirmSingleTrash('delete', 'force-delete-folder-{{ $folder->id }}')"><i class="bi bi-trash-fill me-2"></i> Hapus Permanen</button></li>
                            </ul>
                        </div>

                        <div class="pt-3">
                            <i class="bi bi-folder text-secondary" style="font-size: 3rem;"></i>
                            <p class="card-text text-truncate mt-2 mb-0 px-2 small fw-bold text-muted">{{ $folder->name }}</p>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

            {{-- Loop File Terhapus --}}
            @foreach($trashedFiles as $file)
            <div class="col-6 col-md-3 col-lg-2">
                <div class="card h-100 shadow-sm border-0 item-selectable bg-light opacity-75">
                    <div class="card-body p-2 text-center position-relative">
                        <div class="form-check position-absolute" style="top: 5px; left: 8px;">
                            <input class="form-check-input item-checkbox" type="checkbox" name="selected_files[]" value="{{ $file->id }}">
                        </div>
                        {{-- Dropdown Restore/Delete --}}
                        <div class="dropdown position-absolute" style="top: 5px; right: 5px;">
                            <button class="btn btn-link btn-sm text-muted p-0" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu shadow border-0">
                                <li><button type="button" class="dropdown-item" onclick="confirmSingleTrash('restore', 'restore-file-{{ $file->id }}')"><i class="bi bi-arrow-counterclockwise me-2"></i> Pulihkan</button></li>
                                <li><button type="button" class="dropdown-item text-danger" onclick="confirmSingleTrash('delete', 'force-delete-file-{{ $file->id }}')"><i class="bi bi-trash-fill me-2"></i> Hapus Permanen</button></li>
                            </ul>
                        </div>

                        <div class="pt-3 text-muted">
                            <i class="bi bi-file-earmark" style="font-size: 3rem;"></i>
                            <p class="card-text text-truncate mt-2 mb-0 px-2 small">{{ $file->name }}</p>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </form>

    @if($trashedFolders->isEmpty() && $trashedFiles->isEmpty())
        <div class="text-center mt-5 py-5">
            <i class="bi bi-trash text-muted display-1 opacity-25"></i>
            <p class="text-muted mt-3">Tempat sampah kosong.</p>
        </div>
    @endif
</div>

{{-- Hidden Forms for Single Action --}}
@foreach($trashedFolders as $folder)
    <form id="restore-folder-{{ $folder->id }}" action="{{ route('trash.restore', [$folder->id, 'folder']) }}" method="POST" class="d-none">@csrf</form>
    <form id="force-delete-folder-{{ $folder->id }}" action="{{ route('trash.forceDelete', [$folder->id, 'folder']) }}" method="POST" class="d-none">@csrf @method('DELETE')</form>
@endforeach

@foreach($trashedFiles as $file)
    <form id="restore-file-{{ $file->id }}" action="{{ route('trash.restore', [$file->id, 'file']) }}" method="POST" class="d-none">@csrf</form>
    <form id="force-delete-file-{{ $file->id }}" action="{{ route('trash.forceDelete', [$file->id, 'file']) }}" method="POST" class="d-none">@csrf @method('DELETE')</form>
@endforeach
@endsection