<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    /**
     * Display a listing of the files.
     */
    public function index()
    {
        $files = File::latest()->get();
        return view('admin.files.index', compact('files'));
    }

    /**
     * Store a newly uploaded file in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'file'        => 'required|file|max:10240', // max 10MB
            'category'    => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
        ], [
            'file.required' => 'File wajib dipilih!',
            'file.file'     => 'File tidak valid!',
            'file.max'      => 'Ukuran file maksimal 10MB!',
            'category.required' => 'Kategori wajib dipilih!',
        ]);

        try {
            $uploadedFile = $request->file('file');
            $path = $uploadedFile->store('files', 'public');

            File::create([
                'original_name' => $uploadedFile->getClientOriginalName(),
                'file_path'     => $path,
                'extension'     => $uploadedFile->getClientOriginalExtension(),
                'size'          => $uploadedFile->getSize(),
                'category'      => $request->category,
                'description'   => $request->description,
            ]);

            return redirect()->back()->with('success', 'File berhasil diupload!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal upload file: ' . $e->getMessage());
        }
    }

    /**
     * Download the specified file.
     */
    public function download($id)
    {
        $file = File::findOrFail($id);

        if (!Storage::disk('public')->exists($file->file_path)) {
            return redirect()->back()->with('error', 'File tidak ditemukan di server!');
        }

        return Storage::disk('public')->download($file->file_path, $file->original_name);
    }

    /**
     * Remove the specified file from storage.
     */
    public function destroy($id)
    {
        $file = File::findOrFail($id);

        if (Storage::disk('public')->exists($file->file_path)) {
            Storage::disk('public')->delete($file->file_path);
        }

        $file->delete();

        return redirect()->back()->with('success', 'File berhasil dihapus!');
    }
}