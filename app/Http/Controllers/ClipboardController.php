<?php
namespace App\Http\Controllers;

use App\Models\File;
use App\Models\Folder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ClipboardController extends Controller
{
    public function copy(Request $request) {
        session(['clipboard' => [
            'folders' => $request->selected_folders ?? [],
            'files' => $request->selected_files ?? [],
            'action' => 'copy'
        ]]);
        return back()->with('success', 'Item disalin ke papan klip.');
    }

    public function cut(Request $request) {
        session(['clipboard' => [
            'folders' => $request->selected_folders ?? [],
            'files' => $request->selected_files ?? [],
            'action' => 'cut'
        ]]);
        return back()->with('success', 'Item siap dipindahkan.');
    }

public function paste(Request $request, $target_folder_id = null) 
{
    $cb = session('clipboard');
    if (!$cb) return back()->with('error', 'Papan klip kosong.');

    // Jika ID adalah 0, artinya user ingin paste di ROOT (halaman utama)
    $destinationId = ($target_folder_id == 0) ? null : $target_folder_id;

    // 1. Proses Folder
    if (!empty($cb['folders'])) {
        foreach ($cb['folders'] as $id) {
            $folder = Folder::where('user_id', auth()->id())->find($id);
            // Validasi: Jangan pindahkan folder ke dalam dirinya sendiri
            if ($folder && $id != $destinationId) {
                $folder->update(['parent_id' => $destinationId]);
            }
        }
    }

    // 2. Proses File
    if (!empty($cb['files'])) {
        foreach ($cb['files'] as $id) {
            $file = File::where('user_id', auth()->id())->find($id);
            if (!$file) continue;

            if ($cb['action'] == 'cut') {
                $file->update(['folder_id' => $destinationId]);
            } else {
                // Logika Copy (Duplikasi)
                $newPath = 'uploads/' . auth()->id() . '/' . time() . '_' . $file->name;
                if (\Storage::disk('public')->exists($file->path)) {
                    \Storage::disk('public')->copy($file->path, $newPath);
                    
                    $newFile = $file->replicate();
                    $newFile->folder_id = $destinationId;
                    $newFile->path = $newPath;
                    $newFile->save();
                }
            }
        }
    }

    session()->forget('clipboard');
    return back()->with('success', 'Berhasil menempel item.');
}
    public function clear() {
        session()->forget('clipboard');
        return back()->with('success', 'Papan klip dikosongkan.');
    }
}