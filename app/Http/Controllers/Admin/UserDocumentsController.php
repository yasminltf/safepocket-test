<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;

class UserDocumentsController extends Controller
{
    public function index()
    {
        $this->ensureAdminAccess();

        return view('admin.user-documents.index');
    }

    public function getDocuments(): JsonResponse
    {
        $this->ensureAdminAccess();

        try {
            $verifications = UserVerification::with(['user', 'user.verificationAddress'])->get();
            
            $documents = [];
            
            foreach ($verifications as $verification) {
                $userId = $verification->user_id;
                $displayUserId = $userId + 5000;
                $userName = $verification->user->name ?? 'Unknown';
                $userEmail = $verification->user->email ?? 'N/A';
                $filesDownloaded = $verification->files_downloaded ?? false;
                $verificationStatus = $verification->verification_status ?? 'pending';
                
                $fileTypes = [
                    'id_front' => $verification->id_front_path,
                    'id_back' => $verification->id_back_path,
                    'selfie' => $verification->selfie_path,
                    'selfie_video' => $verification->selfie_video_path,
                ];
                
                foreach ($fileTypes as $type => $path) {
                    if ($path) {
                        $exists = false;
                        $size = null;
                        
                        try {
                            $exists = Storage::disk('hetzner')->exists($path);
                            if ($exists) {
                                $size = $this->formatBytes(Storage::disk('hetzner')->size($path));
                            }
                        } catch (\Exception $e) {
                            Log::warning('Failed to check file: ' . $path, ['error' => $e->getMessage()]);
                        }
                        
                        $documents[] = [
                            'id' => $verification->id . '_' . $type,
                            'user_id' => $userId,
                            'display_user_id' => $displayUserId,
                            'user_name' => $userName,
                            'user_email' => $userEmail,
                            'file_type' => $this->formatFileType($type),
                            'file_type_key' => $type,
                            'file_path' => $path,
                            'size' => $size,
                            'exists' => $exists,
                            'files_downloaded' => $filesDownloaded,
                            'verification_status' => $verificationStatus,
                            'preview_url' => $exists ? route('admin.file-manager.preview', ['path' => $path]) : null,
                        ];
                    }
                }
                
                if ($verification->user->verificationAddress && $verification->user->verificationAddress->image_paths) {
                    $addressImages = $verification->user->verificationAddress->image_paths;
                    foreach ($addressImages as $index => $imagePath) {
                        if ($imagePath) {
                            $exists = false;
                            $size = null;
                            
                            try {
                                $exists = Storage::disk('hetzner')->exists($imagePath);
                                if ($exists) {
                                    $size = $this->formatBytes(Storage::disk('hetzner')->size($imagePath));
                                }
                            } catch (\Exception $e) {
                                Log::warning('Failed to check address image: ' . $imagePath, ['error' => $e->getMessage()]);
                            }
                            
                            $documents[] = [
                                'id' => $verification->id . '_address_' . ($index + 1),
                                'user_id' => $userId,
                                'display_user_id' => $displayUserId,
                                'user_name' => $userName,
                                'user_email' => $userEmail,
                                'file_type' => 'Address Image ' . ($index + 1),
                                'file_type_key' => 'address_image_' . ($index + 1),
                                'file_path' => $imagePath,
                                'size' => $size,
                                'exists' => $exists,
                                'files_downloaded' => $filesDownloaded,
                                'verification_status' => $verificationStatus,
                                'preview_url' => $exists ? route('admin.file-manager.preview', ['path' => $imagePath]) : null,
                            ];
                        }
                    }
                }
            }
            
            usort($documents, function ($a, $b) {
                return $a['user_id'] <=> $b['user_id'];
            });

            return response()->json([
                'success' => true,
                'data' => $documents,
                'total' => count($documents),
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to get user documents: ' . $e->getMessage(), [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to load documents: ' . $e->getMessage()
            ], 500);
        }
    }

    public function bulkDelete(Request $request): JsonResponse
    {
        $this->ensureAdminAccess();

        try {
            $request->validate([
                'paths' => 'required|array|min:1',
                'paths.*' => 'required|string'
            ]);

            $paths = $request->input('paths');
            $deleted = [];
            $failed = [];

            foreach ($paths as $path) {
                try {
                    $sanitizedPath = $this->sanitizePath($path);
                    
                    if (empty($sanitizedPath)) {
                        $failed[] = ['path' => $path, 'reason' => 'Invalid path'];
                        continue;
                    }

                    if (!Storage::disk('hetzner')->exists($sanitizedPath)) {
                        $failed[] = ['path' => $path, 'reason' => 'File not found'];
                        continue;
                    }

                    $result = Storage::disk('hetzner')->delete($sanitizedPath);
                    
                    if ($result) {
                        $deleted[] = $path;
                    } else {
                        $failed[] = ['path' => $path, 'reason' => 'Delete failed'];
                    }
                } catch (\Exception $e) {
                    Log::warning('Failed to delete file: ' . $path, ['error' => $e->getMessage()]);
                    $failed[] = ['path' => $path, 'reason' => $e->getMessage()];
                }
            }

            Log::info('Bulk delete completed', [
                'admin_user' => Auth::user()->email,
                'deleted_count' => count($deleted),
                'failed_count' => count($failed),
            ]);

            return response()->json([
                'success' => true,
                'message' => count($deleted) . ' file(s) deleted successfully',
                'deleted' => $deleted,
                'failed' => $failed,
            ]);

        } catch (\Exception $e) {
            Log::error('Bulk delete error: ' . $e->getMessage(), [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete files: ' . $e->getMessage()
            ], 500);
        }
    }

    private function formatFileType(string $type): string
    {
        return match ($type) {
            'id_front' => 'ID Front',
            'id_back' => 'ID Back',
            'selfie' => 'Selfie',
            'selfie_video' => 'Selfie Video',
            default => ucfirst(str_replace('_', ' ', $type)),
        };
    }

    private function formatBytes(int $bytes): string
    {
        if ($bytes === 0) {
            return '0 B';
        }

        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $factor = floor(log($bytes, 1024));

        return round($bytes / pow(1024, $factor), 2) . ' ' . $units[$factor];
    }

    private function sanitizePath(?string $path): string
    {
        if (empty($path)) {
            return '';
        }

        $path = str_replace(chr(0), '', $path);
        $path = str_replace('\\', '/', $path);
        $path = trim($path, '/');

        if (str_contains($path, '..')) {
            Log::warning('Directory traversal attempt detected', ['path' => $path]);
            return '';
        }

        return $path;
    }

    private function ensureAdminAccess(): void
    {
        if (!Auth::check()) {
            abort(401, 'Unauthorized access');
        }

        $user = Auth::user();

        if (!in_array($user->email, [
            'skhammari@safepocket.eu',
            'admin@safepocket.eu',
            'support@safepocket.eu'
        ])) {
            Log::warning('Unauthorized access attempt to user documents', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'ip' => request()->ip(),
            ]);
            abort(403, 'Access denied. Admin privileges required.');
        }
    }
}

