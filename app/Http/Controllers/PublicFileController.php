<?php

namespace App\Http\Controllers;

use App\Models\File;
use Illuminate\Support\Facades\Storage;

class PublicFileController extends Controller
{
    /**
     * Download file untuk publik (tanpa login)
     */
    public function download($id)
    {
        $file = File::findOrFail($id);

        if (!Storage::disk('public')->exists($file->file_path)) {
            return redirect()->back()->with('error', 'File tidak ditemukan!');
        }

        return Storage::disk('public')->download($file->file_path, $file->original_name);
    }
}