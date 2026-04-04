<?php

namespace App\Http\Controllers;

use App\Models\File;
use App\Models\Folder;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class ShareController extends Controller
{
    /**
     * Mengaktifkan atau menonaktifkan fitur berbagi.
     */
    public function toggle($id, $type)
    {
        // Tentukan model berdasarkan tipe (folder atau file)
        $model = ($type === 'folder') ? Folder::class : File::class;
        
        // Pastikan hanya pemilik yang bisa mengubah status share
        $item = $model::where('user_id', auth()->id())->findOrFail($id);

        if (!$item->is_shared) {
            // Jika belum dishare: aktifkan dan buat token unik
            $item->is_shared = true;
            $item->share_token = Str::random(32);
            $message = 'Berhasil membagikan item ke publik.';
        } else {
            // Jika sudah dishare: matikan
            $item->is_shared = false;
            // Token tidak perlu dihapus, agar jika dishare lagi linknya tetap sama (opsional)
            $message = 'Akses publik telah dinonaktifkan.';
        }

        $item->save();

        return back()->with('success', $message);
    }

    /**
     * Menampilkan halaman publik berdasarkan token.
     */
    public function show($token)
    {
        // Cari di Folder dulu
        $folder = Folder::where('share_token', $token)->where('is_shared', true)->first();
        if ($folder) {
            // Jika folder, tampilkan isinya (asumsi relasi children & files sudah ada)
            $subFolders = $folder->children; 
            $files = $folder->files;
            return view('share.show_folder', compact('folder', 'subFolders', 'files'));
        }

        // Jika bukan folder, cari di File
        $file = File::where('share_token', $token)->where('is_shared', true)->firstOrFail();
        
        return view('share.show_file', compact('file'));
    }
}