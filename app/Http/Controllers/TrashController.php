<?php

namespace App\Http\Controllers;

use App\Models\Folder;
use App\Models\File;
use Illuminate\Http\Request;

class TrashController extends Controller
{
    /**
     * Tampilkan daftar folder dan file yang sudah di-soft delete.
     */
    public function index()
    {
        $trashedFolders = Folder::onlyTrashed()->where('user_id', auth()->id())->get();
        $trashedFiles = File::onlyTrashed()->where('user_id', auth()->id())->get();

        return view('trash.index', compact('trashedFolders', 'trashedFiles'));
    }

    /**
     * Pulihkan data (Restore) Satuan.
     */
    public function restore($id, $type)
    {
        $model = ($type === 'folder') ? Folder::onlyTrashed() : File::onlyTrashed();
        $item = $model->where('user_id', auth()->id())->findOrFail($id);
        
        $item->restore();

        return redirect()->route('trash.index')->with('success', 'Item berhasil dipulihkan.');
    }

    /**
     * Hapus Permanen (Force Delete) Satuan.
     */
    public function forceDelete($id, $type)
    {
        $model = ($type === 'folder') ? Folder::onlyTrashed() : File::onlyTrashed();
        $item = $model->where('user_id', auth()->id())->findOrFail($id);

        // Jika file, hapus juga file fisik dari storage
        if ($type === 'file') {
            \Storage::disk('public')->delete($item->path);
        }

        $item->forceDelete();

        return redirect()->route('trash.index')->with('success', 'Item dihapus secara permanen.');
    }

    /**
     * Pulihkan Banyak Item Sekaligus (Bulk Restore).
     */
    public function multiRestore(Request $request)
    {
        if ($request->has('selected_folders')) {
            Folder::onlyTrashed()->whereIn('id', $request->selected_folders)->restore();
        }

        if ($request->has('selected_files')) {
            File::onlyTrashed()->whereIn('id', $request->selected_files)->restore();
        }

        return redirect()->route('trash.index')->with('success', 'Item terpilih berhasil dipulihkan.');
    }

    /**
     * Hapus Permanen Banyak Item (Bulk Force Delete).
     */
    public function multiForceDelete(Request $request)
    {
        if ($request->has('selected_folders')) {
            Folder::onlyTrashed()->whereIn('id', $request->selected_folders)->forceDelete();
        }

        if ($request->has('selected_files')) {
            $files = File::onlyTrashed()->whereIn('id', $request->selected_files)->get();
            foreach ($files as $file) {
                \Storage::disk('public')->delete($file->path);
                $file->forceDelete();
            }
        }

        return redirect()->route('trash.index')->with('success', 'Item terpilih dihapus secara permanen.');
    }

    public function clearAll()
    {
        $userId = auth()->id();

        // Ambil semua file di sampah untuk menghapus file fisik dari storage
        $trashedFiles = File::onlyTrashed()->where('user_id', $userId)->get();
        foreach ($trashedFiles as $file) {
            \Storage::disk('public')->delete($file->path);
        }

        // Hapus permanen semua
        Folder::onlyTrashed()->where('user_id', $userId)->forceDelete();
        File::onlyTrashed()->where('user_id', $userId)->forceDelete();

        return redirect()->route('trash.index')->with('success', 'Tempat sampah telah dikosongkan.');
    }
}