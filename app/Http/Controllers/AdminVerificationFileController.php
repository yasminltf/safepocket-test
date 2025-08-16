<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class AdminVerificationFileController extends Controller
{
    public function serve($filename)
    {
        // Debug: Log the request
        Log::info('Verification file request', ['filename' => $filename]);
        
        // Only allow admins to access this route
        if (!Auth::check() || !in_array(Auth::user()->email, ['skhammari@safepocket.eu', 'admin@safepocket.eu'])) {
            abort(403, 'Unauthorized access to verification files');
        }
        
        // Determine the appropriate storage disk based on file path
        $disk = $this->getDiskForPath($filename);
        
        // Check if file exists on the appropriate disk
        if (!Storage::disk($disk)->exists($filename)) {
            abort(404, 'File not found');
        }
        
        // For S3 disks, stream the file content
        if ($disk === 'hetzner') {
            try {
                // Get MIME type from file extension for S3 files
                $extension = pathinfo($filename, PATHINFO_EXTENSION);
                $mimeType = match ($extension) {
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
                
                $fileStream = Storage::disk($disk)->readStream($filename);
                
                return response()->stream(function () use ($fileStream) {
                    fpassthru($fileStream);
                    fclose($fileStream);
                }, 200, [
                    'Content-Type' => $mimeType,
                    'Content-Disposition' => 'inline; filename="' . basename($filename) . '"',
                    'Cache-Control' => 'public, max-age=3600'
                ]);
            } catch (\Exception $e) {
                Log::error('Failed to serve S3 file: ' . $e->getMessage(), [
                    'filename' => $filename,
                    'error' => $e->getMessage()
                ]);
                abort(500, 'Failed to serve file');
            }
        } else {
            // For local disks, use the original method
            $path = Storage::disk($disk)->path($filename);
            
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
    
    /**
     * Determine the appropriate storage disk based on file path
     */
    private function getDiskForPath($path)
    {
        if (str_starts_with($path, 'id-documents/') || 
            str_starts_with($path, 'selfie-videos/') ||
            str_starts_with($path, 'verification-addresses/')) {
            return 'hetzner';
        }
        
        // Default to local private disk for other files
        return 'private';
    }
}
