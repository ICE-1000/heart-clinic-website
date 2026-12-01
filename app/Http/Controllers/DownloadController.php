<?php

namespace App\Http\Controllers;

use App\Models\Download;
use Illuminate\Support\Facades\Storage;

class DownloadController extends Controller
{
    public function show(string $slug)
    {
        $download = Download::published()->where('slug', $slug)->firstOrFail();
        $download->increment('view_count');

        return view('downloads.show', compact('download'));
    }

    public function file(string $slug)
    {
        $download = Download::published()->where('slug', $slug)->firstOrFail();
        abort_unless($download->file_path && Storage::disk('public')->exists($download->file_path), 404);
        $download->increment('download_count');

        return Storage::disk('public')->download($download->file_path, $download->file_name ?: basename($download->file_path));
    }
}
