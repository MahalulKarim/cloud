<?php  
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Folder;
use App\Models\File;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

public function index(Request $request)
{
    $search = $request->get('search');
    $currentFolderId = $request->get('folder');

    // Query Dasar
    $folderQuery = Folder::where('user_id', Auth::id());
    $fileQuery = File::where('user_id', Auth::id());

    if ($search) {
        $folders = $folderQuery->where('name', 'like', "%{$search}%")->get();
        $files = $fileQuery->where('name', 'like', "%{$search}%")->get();
    } else {
        // PERBAIKAN DI SINI:
        // Folder menggunakan 'parent_id'
        $folders = $folderQuery->where('parent_id', $currentFolderId)->get();
        
        // File menggunakan 'folder_id' (bukan parent_id)
        $files = $fileQuery->where('folder_id', $currentFolderId)->get();
    }

    $currentFolder = $currentFolderId ? Folder::find($currentFolderId) : null;
    $backRoute = $currentFolder ? ($currentFolder->parent_id ? route('dashboard', ['folder' => $currentFolder->parent_id]) : route('dashboard')) : null;

    return view('dashboard', compact('folders', 'files', 'currentFolder', 'backRoute', 'search'));
}
}