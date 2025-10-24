<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class FileController extends Controller
{
    /**
     * Determine the appropriate storage disk based on file path
     */
    private function getDiskForPath($path)
    {
        if (str_starts_with($path, 'transaction-files/') || 
            str_starts_with($path, 'chat-files/') || 
            str_starts_with($path, 'delivery-images/') ||
            str_starts_with($path, 'shipping-receipts/') ||
            str_starts_with($path, 'id-documents/') ||
            str_starts_with($path, 'selfie-videos/')) {
            return 'hetzner';
        }
        
        // Default to local private disk for other files
        return 'private';
    }

    /**
     * Generic admin method to serve any file
     */
    public function getFile($filePath)
    {
        try {
            // Decode the file path
            $decodedPath = urldecode($filePath);
            
            // Determine the appropriate storage disk
            $disk = $this->getDiskForPath($decodedPath);
            
            // Check if file exists
            if (!Storage::disk($disk)->exists($decodedPath)) {
                abort(404, 'File not found');
            }

            // Check if this is a download request
            $isDownload = request()->has('download') && request()->get('download') === '1';
            
            // Get file info - use file extension for MIME type
            $extension = pathinfo($decodedPath, PATHINFO_EXTENSION);
            $mimeType = match ($extension) {
                'jpg', 'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'gif' => 'image/gif',
                'webp' => 'image/webp',
                'svg' => 'image/svg+xml',
                'mp4' => 'video/mp4',
                'mov' => 'video/quicktime',
                'avi' => 'video/x-msvideo',
                'webm' => 'video/webm',
                'pdf' => 'application/pdf',
                'doc' => 'application/msword',
                'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                default => 'application/octet-stream',
            };
            
            // For S3 disks, stream the file content
            if ($disk === 'hetzner') {
                $fileStream = Storage::disk($disk)->readStream($decodedPath);
                
                // If it's a download request, add download headers
                $headers = [
                    'Content-Type' => $mimeType,
                    'Cache-Control' => 'public, max-age=3600'
                ];
                
                if ($isDownload) {
                    $fileName = basename($decodedPath);
                    $headers['Content-Disposition'] = 'attachment; filename="' . $fileName . '"';
                }
                
                return response()->stream(function () use ($fileStream) {
                    fpassthru($fileStream);
                    fclose($fileStream);
                }, 200, $headers);
            } else {
                // For local disks, use the original method
                $fullPath = Storage::disk($disk)->path($decodedPath);
                
                if ($isDownload) {
                    return response()->download($fullPath);
                } else {
                    return response()->file($fullPath, [
                        'Content-Type' => $mimeType,
                        'Cache-Control' => 'public, max-age=3600'
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::error('Admin failed to serve file: ' . $e->getMessage(), [
                'file_path' => $filePath,
                'error' => $e->getMessage()
            ]);
            abort(500, 'Failed to serve file');
        }
    }

    /**
     * Admin method to serve transaction files
     */
    public function getTransactionFile($filePath)
    {
        try {
            // Reconstruct the full path since we're now receiving just the filename
            $fullPath = 'transaction-files/' . urldecode($filePath);

            // Determine the appropriate storage disk
            $disk = $this->getDiskForPath($fullPath);
            
            // Check if file exists
            if (!Storage::disk($disk)->exists($fullPath)) {
                abort(404, 'File not found');
            }

            // Check if this is a download request
            $isDownload = request()->has('download') && request()->get('download') === '1';
            
            // For S3 disks, we need to handle file serving differently
            if ($disk === 'hetzner') {
                // Get file info from S3 - use file extension for MIME type
                $extension = pathinfo($fullPath, PATHINFO_EXTENSION);
                $mimeType = match ($extension) {
                    'jpg', 'jpeg' => 'image/jpeg',
                    'png' => 'image/png',
                    'gif' => 'image/gif',
                    'webp' => 'image/webp',
                    'mp4' => 'video/mp4',
                    'mov' => 'video/quicktime',
                    'avi' => 'video/x-msvideo',
                    'webm' => 'video/webm',
                    'pdf' => 'application/pdf',
                    'doc' => 'application/msword',
                    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    default => 'application/octet-stream',
                };
                
                // For images, return as image response with caching (unless it's a download request)
                if (str_starts_with($mimeType, 'image/') && !$isDownload) {
                    // Stream the file content directly from S3
                    $fileStream = Storage::disk($disk)->readStream($fullPath);
                    return response()->stream(function () use ($fileStream) {
                        fpassthru($fileStream);
                        fclose($fileStream);
                    }, 200, [
                        'Content-Type' => $mimeType,
                        'Cache-Control' => 'public, max-age=3600'
                    ]);
                }
                
                // For other files or download requests, return as download
                $fileName = basename($fullPath);
                $fileStream = Storage::disk($disk)->readStream($fullPath);
                return response()->stream(function () use ($fileStream) {
                    fpassthru($fileStream);
                    fclose($fileStream);
                }, 200, [
                    'Content-Type' => $mimeType,
                    'Content-Disposition' => 'attachment; filename="' . $fileName . '"'
                ]);
            } else {
                // For local disks, use the original method
                $localFullPath = Storage::disk($disk)->path($fullPath);
                $fileInfo = pathinfo($localFullPath);
                $mimeType = mime_content_type($localFullPath);
                
                // For images, return as image response with caching (unless it's a download request)
                if (str_starts_with($mimeType, 'image/') && !$isDownload) {
                    return response()->file($localFullPath, [
                        'Content-Type' => $mimeType,
                        'Cache-Control' => 'public, max-age=3600'
                    ]);
                }
                
                // For other files or download requests, return as download
                return response()->download($localFullPath);
            }
        } catch (\Exception $e) {
            Log::error('Admin failed to serve transaction file: ' . $e->getMessage(), [
                'file_path' => $filePath,
                'error' => $e->getMessage()
            ]);
            abort(500, 'Failed to serve file');
        }
    }

    /**
     * Admin method to serve shipping receipts
     */
    public function getShippingReceipt($filePath)
    {
        try {
            // Decode the file path
            $decodedPath = urldecode($filePath);
            
            // Determine the appropriate storage disk
            $disk = $this->getDiskForPath($decodedPath);
            
            // Check if file exists
            if (!Storage::disk($disk)->exists($decodedPath)) {
                abort(404, 'Shipping receipt not found');
            }

            // Check if this is a download request
            $isDownload = request()->has('download') && request()->get('download') === '1';
            
            // Get file info - use file extension for MIME type
            $extension = pathinfo($decodedPath, PATHINFO_EXTENSION);
            $mimeType = match ($extension) {
                'jpg', 'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'gif' => 'image/gif',
                'webp' => 'image/webp',
                'mp4' => 'video/mp4',
                'mov' => 'video/quicktime',
                'avi' => 'video/x-msvideo',
                'webm' => 'video/webm',
                'pdf' => 'application/pdf',
                'doc' => 'application/msword',
                'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                default => 'application/octet-stream',
            };
            
            // For S3 disks, stream the file content
            if ($disk === 'hetzner') {
                $fileStream = Storage::disk($disk)->readStream($decodedPath);
                
                // If it's a download request, add download headers
                $headers = [
                    'Content-Type' => $mimeType,
                    'Cache-Control' => 'public, max-age=3600'
                ];
                
                if ($isDownload) {
                    $fileName = basename($decodedPath);
                    $headers['Content-Disposition'] = 'attachment; filename="' . $fileName . '"';
                }
                
                return response()->stream(function () use ($fileStream) {
                    fpassthru($fileStream);
                    fclose($fileStream);
                }, 200, $headers);
            } else {
                // For local disks, use the original method
                $fullPath = Storage::disk($disk)->path($decodedPath);
                
                if ($isDownload) {
                    return response()->download($fullPath);
                } else {
                    return response()->file($fullPath, [
                        'Content-Type' => $mimeType,
                        'Cache-Control' => 'public, max-age=3600'
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::error('Admin failed to serve shipping receipt: ' . $e->getMessage(), [
                'file_path' => $filePath,
                'error' => $e->getMessage()
            ]);
            abort(500, 'Failed to serve shipping receipt');
        }
    }

    /**
     * Admin method to serve delivery images
     */
    public function getDeliveryImage($filePath)
    {
        try {
            // Decode the file path
            $decodedPath = urldecode($filePath);
            
            // Determine the appropriate storage disk
            $disk = $this->getDiskForPath($decodedPath);
            
            // Check if file exists
            if (!Storage::disk($disk)->exists($decodedPath)) {
                abort(404, 'Delivery image not found');
            }

            // Check if this is a download request
            $isDownload = request()->has('download') && request()->get('download') === '1';
            
            // Get file info - use file extension for MIME type
            $extension = pathinfo($decodedPath, PATHINFO_EXTENSION);
            $mimeType = match ($extension) {
                'jpg', 'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'gif' => 'image/gif',
                'webp' => 'image/webp',
                'mp4' => 'video/mp4',
                'mov' => 'video/quicktime',
                'avi' => 'video/x-msvideo',
                'webm' => 'video/webm',
                'pdf' => 'application/pdf',
                default => 'application/octet-stream',
            };
            
            // For S3 disks, stream the file content
            if ($disk === 'hetzner') {
                $fileStream = Storage::disk($disk)->readStream($decodedPath);
                
                // If it's a download request, add download headers
                $headers = [
                    'Content-Type' => $mimeType,
                    'Cache-Control' => 'public, max-age=3600'
                ];
                
                if ($isDownload) {
                    $fileName = basename($decodedPath);
                    $headers['Content-Disposition'] = 'attachment; filename="' . $fileName . '"';
                }
                
                return response()->stream(function () use ($fileStream) {
                    fpassthru($fileStream);
                    fclose($fileStream);
                }, 200, $headers);
            } else {
                // For local disks, use the original method
                $fullPath = Storage::disk($disk)->path($decodedPath);
                
                if ($isDownload) {
                    return response()->download($fullPath);
                } else {
                    return response()->file($fullPath, [
                        'Content-Type' => $mimeType,
                        'Cache-Control' => 'public, max-age=3600'
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::error('Admin failed to serve delivery image: ' . $e->getMessage(), [
                'file_path' => $filePath,
                'error' => $e->getMessage()
            ]);
            abort(500, 'Failed to serve delivery image');
        }
    }
}
