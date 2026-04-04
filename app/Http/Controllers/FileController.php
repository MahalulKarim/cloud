<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\File;
use App\Models\Folder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class FileController extends Controller
{
    // 1. UPLOAD FILE
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:51200', // Maksimal 50MB
            'folder_id' => 'nullable|exists:folders,id'
        ]);

        if ($request->hasFile('file')) {
            $uploadedFile = $request->file('file');
            
            // Simpan file fisik ke folder 'storage/app/public/uploads/{user_id}'
            $path = $uploadedFile->store('uploads/' . Auth::id(), 'public');

            File::create([
                'name' => $uploadedFile->getClientOriginalName(),
                'path' => $path,
                'mime_type' => $uploadedFile->getMimeType(),
                'size' => $uploadedFile->getSize(),
                'user_id' => Auth::id(),
                'folder_id' => $request->folder_id,
            ]);

            return back()->with('success', 'File berhasil diunggah!');
        }

        return back()->with('error', 'Gagal mengunggah file.');
    }

    // 2. DOWNLOAD FILE
    public function download(File $file)
    {
        if ($file->user_id !== Auth::id()) abort(403);
        
        // Mengunduh file dengan nama aslinya
        return Storage::disk('public')->download($file->path, $file->name);
    }

    // 3. RENAME FILE (EDIT)
    public function update(Request $request, File $file)
    {
        if ($file->user_id !== Auth::id()) abort(403);

        $request->validate(['name' => 'required|string|max:255']);

        $file->update(['name' => $request->name]);

        return back()->with('success', 'Nama file berhasil diubah!');
    }

    // 4. HAPUS FILE
    public function destroy(File $file)
    {
        if ($file->user_id !== Auth::id()) abort(403);

        // Hapus fisik file dari storage
        if (Storage::disk('public')->exists($file->path)) {
            Storage::disk('public')->delete($file->path);
        }

        // Hapus record dari database
        $file->delete();

        return back()->with('success', 'File berhasil dihapus!');
    }

    public function editContent(File $file) {
        if ($file->user_id !== auth()->id()) abort(403);

        // Load file docx
        $phpWord = \PhpOffice\PhpWord\IOFactory::load(storage_path('app/public/' . $file->path));
        
        // Konversi ke HTML untuk ditampilkan di Editor
        $htmlWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'HTML');
        
        // Simpan sementara ke string
        ob_start();
        $htmlWriter->save('php://output');
        $content = ob_get_contents();
        ob_end_clean();

        return view('files.editor', compact('file', 'content'));
    }

    public function updateContent(Request $request, File $file) {
        $phpWord = new \PhpOffice\PhpWord\PhpWord();
        $section = $phpWord->addSection();
        
        // Tambahkan konten HTML dari editor ke file Docx
        \PhpOffice\PhpWord\Shared\Html::addHtml($section, $request->content);

        // Simpan kembali ke storage
        $objWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
        $fullPath = storage_path('app/public/' . $file->path);
        $objWriter->save($fullPath);

        return redirect()->route('dashboard')->with('success', 'Dokumen berhasil diperbarui!');
    }

    public function multiDelete(Request $request)
    {
        // Hapus Folder yang dipilih
        if ($request->has('selected_folders')) {
            Folder::whereIn('id', $request->selected_folders)
                ->where('user_id', auth()->id())
                ->delete();
        }

        // Hapus File yang dipilih (Serta file fisiknya)
        if ($request->has('selected_files')) {
            $files = File::whereIn('id', $request->selected_files)
                        ->where('user_id', auth()->id())
                        ->get();

            foreach ($files as $file) {
                Storage::disk('public')->delete($file->path);
                $file->delete();
            }
        }

        return back()->with('success', 'Item terpilih berhasil dihapus.');
    }

}