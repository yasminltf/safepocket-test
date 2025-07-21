<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;

class PrivateFileController extends Controller
{
    public function show(Request $request)
    {
        $path = $request->query('path');

        if (!$path)
            abort(404, 'File not found.');

        // Check admin permissions (adjust gate logic as needed)
        // if (!auth()->user() || !auth()->user()->is_admin)
        if (!auth()->user())
            abort(403, 'Unauthorized.');

        if (!Storage::disk('private')->exists($path))
            abort(404, 'File not found.');

        $mime = Storage::disk('private')->mimeType($path);
        $file = Storage::disk('private')->get($path);

        return response($file, 200)
            ->header('Content-Type', $mime);
    }
}
