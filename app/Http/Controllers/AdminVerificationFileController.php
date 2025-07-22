<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminVerificationFileController extends Controller
{
    public function serve($filename)
    {
        // Debug: Log the request
        \Log::info('Verification file request', ['filename' => $filename]);
        
        // Only allow admins to access this route
        if (!Auth::check() || !in_array(Auth::user()->email, ['skhammari@safepocket.eu', 'admin@safepocket.eu'])) {
            abort(403, 'Unauthorized access to verification files');
        }
        
        $path = storage_path('app/private/' . $filename);
        
        if (!file_exists($path)) {
            abort(404, 'File not found');
        }
        
        // Determine content type based on file extension
        $extension = pathinfo($filename, PATHINFO_EXTENSION);
        $contentType = match ($extension) {
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'mp4' => 'video/mp4',
            'mov' => 'video/quicktime',
            'avi' => 'video/x-msvideo',
            'webm' => 'video/webm',
            default => 'application/octet-stream',
        };
        
        return response()->file($path, [
            'Content-Type' => $contentType,
            'Content-Disposition' => 'inline; filename="' . basename($filename) . '"'
        ]);
    }
}
