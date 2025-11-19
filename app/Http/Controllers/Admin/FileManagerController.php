<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\Response as BaseResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileManagerController extends Controller
{
    /**
     * Show the file manager interface
     */
    public function index()
    {
        // Double-check admin access
        $this->ensureAdminAccess();

        return view('admin.file-manager.index');
    }

    /**
     * Get directory contents
     */
    public function getContents(Request $request): JsonResponse
    {
        // Double-check admin access
        $this->ensureAdminAccess();

        try {
            $path = $request->get('path', '');
            $disk = 'hetzner';

            // Security: Prevent directory traversal attacks
            $path = $this->sanitizePath($path ?? '');

            $contents = [];

            // Get directories
            $directories = Storage::disk($disk)->directories($path);
            foreach ($directories as $directory) {
                $contents[] = [
                    'name' => basename($directory),
                    'path' => $directory,
                    'type' => 'directory',
                    'size' => null,
                    'last_modified' => null,
                    'url' => null
                ];
            }

            // Get files
            $files = Storage::disk($disk)->files($path);
            foreach ($files as $file) {
                try {
                    $size = Storage::disk($disk)->size($file);
                    $lastModified = Storage::disk($disk)->lastModified($file);
                    $mimeType = $this->getMimeType($file);

                    $fileData = [
                        'name' => basename($file),
                        'path' => $file,
                        'type' => 'file',
                        'size' => $this->formatBytes($size),
                        'last_modified' => $lastModified ? date('Y-m-d H:i:s', $lastModified) : 'Unknown',
                        'url' => $this->generateTemporaryUrl($file, $disk),
                        'mime_type' => $mimeType
                    ];

                    // Get user information for id-documents and selfie-videos
                    $userInfo = $this->getUserForFile($file);
                    if ($userInfo) {
                        $fileData['user'] = $userInfo;
                    }

                    $contents[] = $fileData;
                } catch (\Exception $e) {
                    // Skip files that can't be read
                    Log::warning('Failed to read file metadata: ' . $file, ['error' => $e->getMessage()]);
                }
            }

            // Sort: directories first, then files alphabetically
            usort($contents, function ($a, $b) {
                if ($a['type'] !== $b['type']) {
                    return $a['type'] === 'directory' ? -1 : 1;
                }
                return strcasecmp($a['name'], $b['name']);
            });

            return response()->json([
                'success' => true,
                'data' => [
                    'contents' => $contents,
                    'current_path' => $path,
                    'parent_path' => $this->getParentPath($path),
                    'breadcrumbs' => $this->generateBreadcrumbs($path)
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('File manager error: ' . $e->getMessage(), [
                'path' => $request->get('path'),
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to load directory contents: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create a new directory
     */
    public function createDirectory(Request $request): JsonResponse
    {
        // Double-check admin access
        $this->ensureAdminAccess();

        try {
            $request->validate([
                'path' => 'nullable|string',
                'name' => 'required|string|regex:/^[a-zA-Z0-9\-\_\.]+$/'
            ]);

            $parentPath = $this->sanitizePath($request->get('path', ''));
            $directoryName = $request->get('name');
            $fullPath = $parentPath ? $parentPath . '/' . $directoryName : $directoryName;

            // Check if directory already exists
            if (Storage::disk('hetzner')->exists($fullPath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Directory already exists'
                ], 400);
            }

            // Create directory (S3 doesn't have real directories, but we can create an empty file as marker)
            Storage::disk('hetzner')->put($fullPath . '/.keep', '');

            return response()->json([
                'success' => true,
                'message' => 'Directory created successfully',
                'data' => [
                    'path' => $fullPath
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Create directory error: ' . $e->getMessage(), [
                'request' => $request->all(),
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create directory: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Upload file
     */
    public function uploadFile(Request $request): JsonResponse
    {
        // Double-check admin access
        $this->ensureAdminAccess();

        try {
            $request->validate([
                'path' => 'nullable|string',
                'file' => 'required|file|max:10240' // 10MB max
            ]);

            $uploadPath = $this->sanitizePath($request->get('path', ''));
            $file = $request->file('file');
            $fileName = $file->getClientOriginalName();
            $fullPath = $uploadPath ? $uploadPath . '/' . $fileName : $fileName;

            // Check if file already exists
            if (Storage::disk('hetzner')->exists($fullPath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'File already exists'
                ], 400);
            }

            // Upload to S3
            $stream = fopen($file->getRealPath(), 'r');
            Storage::disk('hetzner')->writeStream($fullPath, $stream);
            fclose($stream);

            return response()->json([
                'success' => true,
                'message' => 'File uploaded successfully',
                'data' => [
                    'path' => $fullPath,
                    'size' => $this->formatBytes($file->getSize()),
                    'mime_type' => $file->getMimeType()
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Upload file error: ' . $e->getMessage(), [
                'request' => $request->all(),
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to upload file: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete file or directory
     */
    public function delete(Request $request): JsonResponse
    {
        // Double-check admin access
        $this->ensureAdminAccess();

        try {
            $request->validate([
                'path' => 'required|string',
                'type' => 'required|in:file,directory'
            ]);

            $path = $this->sanitizePath($request->get('path'));
            $type = $request->get('type');

            if (empty($path)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid file path'
                ], 400);
            }

            if ($type === 'directory') {
                // Delete all files in directory
                $files = Storage::disk('hetzner')->allFiles($path);
                $deletedCount = 0;

                foreach ($files as $file) {
                    try {
                        Storage::disk('hetzner')->delete($file);
                        $deletedCount++;
                    } catch (\Exception $e) {
                        Log::warning('Failed to delete file in directory', [
                            'file' => $file,
                            'error' => $e->getMessage()
                        ]);
                    }
                }

                // Delete the directory marker file if it exists
                $keepFile = $path . '/.keep';
                if (Storage::disk('hetzner')->exists($keepFile)) {
                    Storage::disk('hetzner')->delete($keepFile);
                }

                // For S3, directories don't really exist, but we can try to delete the "directory" itself
                // by attempting to delete any remaining files with the directory prefix
                try {
                    // Try to use deleteDirectory if available (though S3 doesn't have real directories)
                    Storage::disk('hetzner')->deleteDirectory($path);
                } catch (\Exception $e) {
                    // Ignore if deleteDirectory fails, as S3 doesn't have real directories
                    Log::debug('deleteDirectory not applicable for S3', ['path' => $path]);
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Directory deleted successfully',
                    'data' => ['deleted_files' => $deletedCount]
                ]);
            } else {
                // Delete single file
                if (!Storage::disk('hetzner')->exists($path)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'File not found'
                    ], 404);
                }

                $deleted = Storage::disk('hetzner')->delete($path);

                if (!$deleted) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to delete file'
                    ], 500);
                }

                return response()->json([
                    'success' => true,
                    'message' => 'File deleted successfully'
                ]);
            }

        } catch (\Exception $e) {
            Log::error('Delete error: ' . $e->getMessage(), [
                'request' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete ' . $request->get('type') . ': ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Download file
     */
    public function download(Request $request): BaseResponse
    {
        // Double-check admin access
        $this->ensureAdminAccess();

        try {
            $request->validate([
                'path' => 'required|string'
            ]);

            $path = $this->sanitizePath($request->get('path'));

            if (empty($path)) {
                abort(400, 'Invalid file path');
            }

            if (!Storage::disk('hetzner')->exists($path)) {
                abort(404, 'File not found');
            }

            // Use readStream for better memory efficiency, especially for large files
            try {
                $mimeType = $this->getMimeType($path);
                $fileName = basename($path);
                $fileStream = Storage::disk('hetzner')->readStream($path);

                return response()->stream(function () use ($fileStream) {
                    fpassthru($fileStream);
                    if (is_resource($fileStream)) {
                        fclose($fileStream);
                    }
                }, 200, [
                    'Content-Type' => $mimeType,
                    'Content-Disposition' => 'attachment; filename="' . $fileName . '"'
                ]);
            } catch (\Exception $streamException) {
                // Fallback to get() if readStream fails
                Log::warning('readStream failed for download, falling back to get()', [
                    'path' => $path,
                    'error' => $streamException->getMessage()
                ]);

                $fileContent = Storage::disk('hetzner')->get($path);
                $fileName = basename($path);
                $mimeType = $this->getMimeType($path);

                return response($fileContent, 200, [
                    'Content-Type' => $mimeType,
                    'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
                    'Content-Length' => strlen($fileContent)
                ]);
            }

        } catch (\Exception $e) {
            Log::error('Download error: ' . $e->getMessage(), [
                'request' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            abort(500, 'Failed to download file: ' . $e->getMessage());
        }
    }

    /**
     * Get file preview (for images, videos, etc.)
     */
    public function preview(Request $request): BaseResponse
    {
        // Double-check admin access
        $this->ensureAdminAccess();

        try {
            $request->validate([
                'path' => 'required|string'
            ]);

            $path = $this->sanitizePath($request->get('path'));

            if (empty($path)) {
                abort(400, 'Invalid file path');
            }

            if (!Storage::disk('hetzner')->exists($path)) {
                abort(404, 'File not found');
            }

            // Use readStream for better memory efficiency, especially for large files
            try {
                $mimeType = $this->getMimeType($path);
                $fileStream = Storage::disk('hetzner')->readStream($path);

                return response()->stream(function () use ($fileStream) {
                    fpassthru($fileStream);
                    if (is_resource($fileStream)) {
                        fclose($fileStream);
                    }
                }, 200, [
                    'Content-Type' => $mimeType,
                    'Cache-Control' => 'public, max-age=3600'
                ]);
            } catch (\Exception $streamException) {
                // Fallback to get() if readStream fails
                Log::warning('readStream failed, falling back to get()', [
                    'path' => $path,
                    'error' => $streamException->getMessage()
                ]);

                $fileContent = Storage::disk('hetzner')->get($path);
                $mimeType = $this->getMimeType($path);

                return response($fileContent, 200, [
                    'Content-Type' => $mimeType,
                    'Cache-Control' => 'public, max-age=3600'
                ]);
            }

        } catch (\Exception $e) {
            Log::error('Preview error: ' . $e->getMessage(), [
                'request' => $request->all(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            abort(500, 'Failed to preview file: ' . $e->getMessage());
        }
    }

    /**
     * Get storage statistics
     */
    public function getStats(): JsonResponse
    {
        // Double-check admin access
        $this->ensureAdminAccess();

        try {
            $disk = 'hetzner';

            // Get total file count
            $allFiles = Storage::disk($disk)->allFiles();
            $totalFiles = count($allFiles);

            // Calculate total size
            $totalSize = 0;
            foreach ($allFiles as $file) {
                try {
                    $totalSize += Storage::disk($disk)->size($file);
                } catch (\Exception $e) {
                    // Skip files that can't be read
                    Log::warning('Failed to read file size: ' . $file, ['error' => $e->getMessage()]);
                }
            }

            // Get directory count
            $allDirectories = Storage::disk($disk)->allDirectories();
            $totalDirectories = count($allDirectories);

            return response()->json([
                'success' => true,
                'data' => [
                    'total_files' => $totalFiles,
                    'total_directories' => $totalDirectories,
                    'total_size' => $this->formatBytes($totalSize),
                    'total_size_bytes' => $totalSize
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Stats error: ' . $e->getMessage(), [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to get storage statistics: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Sanitize file path to prevent directory traversal attacks
     */
    private function sanitizePath(?string $path): string
    {
        // Handle null or empty paths
        if (empty($path)) {
            return '';
        }

        // Remove any null bytes
        $path = str_replace(chr(0), '', $path);

        // Remove any backslashes (Windows path protection)
        $path = str_replace('\\', '/', $path);

        // Remove leading/trailing slashes
        $path = trim($path, '/');

        // Security: Prevent directory traversal attacks by removing any double dots
        // This must be done after normalizing the path
        if (str_contains($path, '..')) {
            Log::warning('Directory traversal attempt detected in file manager', ['path' => $path]);
            return '';
        }

        // Additional security: allow common filename characters but prevent dangerous patterns
        // Allow: alphanumeric, spaces, hyphens, underscores, dots, parentheses, brackets, and forward slashes
        // This regex allows valid filenames while still preventing most injection attacks
        if (!preg_match('/^[a-zA-Z0-9\s\-\_\.\/\(\)\[\]]+$/', $path)) {
            Log::warning('Suspicious path detected in file manager', ['path' => $path]);
            return '';
        }

        return $path;
    }

    /**
     * Get parent path
     */
    private function getParentPath(string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        $parent = dirname($path);
        return $parent === '.' ? '' : $parent;
    }

    /**
     * Generate breadcrumbs for navigation
     */
    private function generateBreadcrumbs(string $path): array
    {
        if (empty($path)) {
            return [];
        }

        $parts = explode('/', $path);
        $breadcrumbs = [];
        $currentPath = '';

        foreach ($parts as $part) {
            $currentPath = $currentPath ? $currentPath . '/' . $part : $part;
            $breadcrumbs[] = [
                'name' => $part,
                'path' => $currentPath
            ];
        }

        return $breadcrumbs;
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes(int $bytes): string
    {
        if ($bytes === 0) {
            return '0 B';
        }

        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $factor = floor(log($bytes, 1024));

        return round($bytes / pow(1024, $factor), 2) . ' ' . $units[$factor];
    }

    /**
     * Get MIME type for a file
     */
    private function getMimeType(string $path): string
    {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));

        return match ($extension) {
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
            'xls' => 'application/vnd.ms-excel',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'txt' => 'text/plain',
            'zip' => 'application/zip',
            'rar' => 'application/x-rar-compressed',
            default => 'application/octet-stream',
        };
    }

    /**
     * Generate temporary URL for S3 files
     */
    private function generateTemporaryUrl(string $path, string $disk): ?string
    {
        try {
            if (Storage::disk($disk)->exists($path)) {
                // Return a route to preview the file
                return route('admin.file-manager.preview', ['path' => $path]);
            }
        } catch (\Exception $e) {
            // If file check fails, return null
            Log::warning('Failed to check file existence: ' . $path, [
                'error' => $e->getMessage()
            ]);
        }

        return null;
    }

    /**
     * Get user information for files in id-documents and selfie-videos directories
     */
    private function getUserForFile(string $filePath): ?array
    {
        // Only check for id-documents and selfie-videos
        if (!str_starts_with($filePath, 'id-documents/') && !str_starts_with($filePath, 'selfie-videos/')) {
            return null;
        }

        try {
            // Query UserVerification to find matching file paths
            $verification = UserVerification::where('id_front_path', $filePath)
                ->orWhere('id_back_path', $filePath)
                ->orWhere('selfie_video_path', $filePath)
                ->with('user:id,name,email')
                ->first();

            if ($verification && $verification->user) {
                return [
                    'id' => $verification->user->id,
                    'name' => $verification->user->name,
                    'email' => $verification->user->email,
                    'files_downloaded' => $verification->files_downloaded ?? false,
                ];
            }
        } catch (\Exception $e) {
            Log::warning('Failed to get user for file: ' . $filePath, [
                'error' => $e->getMessage()
            ]);
        }

        return null;
    }

    /**
     * Ensure only admin users can access this controller
     */
    private function ensureAdminAccess(): void
    {
        if (!Auth::check()) {
            abort(401, 'Unauthorized access');
        }

        $user = Auth::user();

        // Check if user has admin privileges (same logic as AdminMiddleware)
        if (!in_array($user->email, [
            'skhammari@safepocket.eu',
            'admin@safepocket.eu',
            'support@safepocket.eu'
        ])) {
            Log::warning('Unauthorized access attempt to file manager', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'ip' => request()->ip(),
                'user_agent' => request()->userAgent()
            ]);
            abort(403, 'Access denied. Admin privileges required.');
        }

        // Log successful admin access for audit trail
        Log::info('Admin file manager access', [
            'user_id' => $user->id,
            'user_email' => $user->email,
            'action' => request()->route()->getActionName(),
            'ip' => request()->ip()
        ]);
    }
}
