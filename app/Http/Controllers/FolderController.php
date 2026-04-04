<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Folder;
use Illuminate\Support\Facades\Auth;

class FolderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|exists:folders,id'
        ]);

        Folder::create([
            'name' => $request->name,
            'user_id' => auth()->id(),
            'parent_id' => $request->parent_id,
        ]);

        // Pesan ini akan ditangkap oleh Script SweetAlert2 di atas
        return back()->with('success', 'Folder berhasil dibuat!');
    }

    public function update(Request $request, Folder $folder)
    {
        // Pastikan folder milik user yang login
        if ($folder->user_id !== auth()->id()) {
            return back()->with('error', 'Akses ditolak!');
        }

        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $folder->update([
            'name' => $request->name
        ]);

        return back()->with('success', 'Nama folder berhasil diubah!');
    }

    public function destroy(Folder $folder)
    {
        if ($folder->user_id !== auth()->id()) {
            return back()->with('error', 'Akses ditolak!');
        }

        // Soft Delete (Sesuai skema migrasi kita sebelumnya)
        $folder->delete();

        return back()->with('success', 'Folder dipindahkan ke sampah!');
    }
}