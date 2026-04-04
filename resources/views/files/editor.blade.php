@extends('layouts.app2')

@section('content')
<div class="container">
    <div class="col-lg-12 mb-3">
        <h4>Edit: {{ $file->name }}</h4>
        <form action="{{ route('files.updateContent', $file->id) }}" method="POST">
            @csrf
            @method('PUT') <div class="mb-3">
                <textarea name="content" id="editor" class="form-control">{{ $content }}</textarea>
            </div>

            <div class="d-flex justify-content-end">
                <a href="{{ route('dashboard') }}" class="btn btn-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
<script>
    ClassicEditor.create(document.querySelector('#editor')).catch(error => {
        console.error(error);
    });
</script>
@endsection