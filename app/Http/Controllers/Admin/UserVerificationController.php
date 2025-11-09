<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use ZipArchive;
use Illuminate\Support\Facades\File;

class UserVerificationController extends Controller
{
    /**
     * Download all user verification files as a zip
     */
    public function downloadAllFiles(Request $request)
    {
        try {
            // Get all user verifications with their users
            $verifications = UserVerification::with(['user', 'user.verificationAddress'])->get();
            
            // Create a temporary directory for the zip
            $tempDir = storage_path('app/temp/verification_files_' . time());
            if (!File::exists($tempDir)) {
                File::makeDirectory($tempDir, 0755, true);
            }
            
            $zip = new ZipArchive();
            $zipPath = $tempDir . '/user_verifications.zip';
            
            if ($zip->open($zipPath, ZipArchive::CREATE) !== TRUE) {
                throw new \Exception('Could not create zip file');
            }
            
            $processedUsers = [];
            $usersWithFiles = [];
            
            foreach ($verifications as $verification) {
                $userId = $verification->user_id + 5000;
                $userName = $verification->user->name ?? 'Unknown';
                
                // Create user folder name (sanitized)
                $userFolderName = 'user_' . $userId . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', $userName);
                
                // Check if user has any files in S3
                $hasFiles = false;
                if ($verification->id_front_path && Storage::disk('hetzner')->exists($verification->id_front_path)) {
                    $hasFiles = true;
                }
                if ($verification->id_back_path && Storage::disk('hetzner')->exists($verification->id_back_path)) {
                    $hasFiles = true;
                }
                if ($verification->selfie_path && Storage::disk('hetzner')->exists($verification->selfie_path)) {
                    $hasFiles = true;
                }
                if ($verification->selfie_video_path && Storage::disk('hetzner')->exists($verification->selfie_video_path)) {
                    $hasFiles = true;
                }
                if ($verification->user->verificationAddress && $verification->user->verificationAddress->image_paths) {
                    foreach ($verification->user->verificationAddress->image_paths as $imagePath) {
                        if ($imagePath && Storage::disk('hetzner')->exists($imagePath)) {
                            $hasFiles = true;
                            break;
                        }
                    }
                }
                
                // If user has files, mark them for update
                if ($hasFiles) {
                    $usersWithFiles[] = $verification->id;
                }
                
                // Add user info file
                $userInfo = [
                    'User ID' => $userId,
                    'Name' => $userName,
                    'Email' => $verification->user->email ?? 'N/A',
                    'Phone' => $verification->phone_number ?? 'N/A',
                    'ID Type' => $verification->id_type ?? 'N/A',
                    'Verification Status' => $verification->verification_status ?? 'N/A',
                    'Phone Verified' => $verification->phone_verified ? 'Yes' : 'No',
                    'Stage' => $verification->stage ?? 'N/A',
                    'Max Transactions' => $verification->max_transactions ?? 'N/A',
                    'Admin Comment' => $verification->admin_comment ?? 'N/A',
                    'Created At' => $verification->created_at?->format('Y-m-d H:i:s') ?? 'N/A',
                    'Updated At' => $verification->updated_at?->format('Y-m-d H:i:s') ?? 'N/A',
                ];
                
                // Add address verification info if exists
                if ($verification->user->verificationAddress) {
                    $addr = $verification->user->verificationAddress;
                    $userInfo['Address Status'] = $addr->status ?? 'N/A';
                    $userInfo['Address'] = $addr->full_address ?? 'N/A';
                    $userInfo['Address Images Count'] = count($addr->image_paths ?? []);
                }
                
                $userInfoContent = '';
                foreach ($userInfo as $key => $value) {
                    $userInfoContent .= "{$key}: {$value}\n";
                }
                
                $zip->addFromString($userFolderName . '/user_info.txt', $userInfoContent);
                
                // Add verification files from S3
                $this->addS3FileToZip($zip, $verification->id_front_path, $userFolderName . '/id_front');
                $this->addS3FileToZip($zip, $verification->id_back_path, $userFolderName . '/id_back');
                $this->addS3FileToZip($zip, $verification->selfie_path, $userFolderName . '/selfie');
                $this->addS3FileToZip($zip, $verification->selfie_video_path, $userFolderName . '/selfie_video');
                
                // Add address verification images if they exist
                if ($verification->user->verificationAddress && $verification->user->verificationAddress->image_paths) {
                    $addressImages = $verification->user->verificationAddress->image_paths;
                    foreach ($addressImages as $index => $imagePath) {
                        $this->addS3FileToZip($zip, $imagePath, $userFolderName . '/address_image_' . ($index + 1));
                    }
                }
                
                $processedUsers[] = $userId;
            }
            
            // Mark files_downloaded as true for all users who have files in S3
            if (!empty($usersWithFiles)) {
                UserVerification::whereIn('id', $usersWithFiles)->update(['files_downloaded' => true]);
            }
            
            $zip->close();
            
            // Create summary file
            $summaryContent = "User Verification Files Export\n";
            $summaryContent .= "Generated: " . now()->format('Y-m-d H:i:s') . "\n";
            $summaryContent .= "Total Users: " . count($processedUsers) . "\n";
            $summaryContent .= "User IDs: " . implode(', ', $processedUsers) . "\n\n";
            $summaryContent .= "File Structure:\n";
            $summaryContent .= "- Each user has their own folder named 'user_[ID]_[Name]'\n";
            $summaryContent .= "- user_info.txt contains all verification details\n";
            $summaryContent .= "- Verification files are stored with descriptive names\n";
            $summaryContent .= "- Address verification images are numbered sequentially\n";
            $summaryContent .= "- All files are sourced from S3 storage\n";
            
            $zip->open($zipPath, ZipArchive::CREATE);
            $zip->addFromString('README.txt', $summaryContent);
            $zip->close();
            
            // Return the zip file for download
            return response()->download($zipPath, 'user_verifications_' . now()->format('Y-m-d_H-i-s') . '.zip')
                ->deleteFileAfterSend(true);
                
        } catch (\Exception $e) {
            // Clean up temp directory if it exists
            if (isset($tempDir) && File::exists($tempDir)) {
                File::deleteDirectory($tempDir);
            }
            
            return response()->json([
                'error' => 'Failed to create zip file: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Add a file from S3 to the zip if it exists
     */
    private function addS3FileToZip($zip, $filePath, $zipPath)
    {
        if (!$filePath) {
            return;
        }
        
        try {
            // Check if file exists on S3
            if (Storage::disk('hetzner')->exists($filePath)) {
                // Get file extension
                $extension = pathinfo($filePath, PATHINFO_EXTENSION);
                if ($extension) {
                    $zipPath .= '.' . $extension;
                }
                
                // Get file content from S3
                $fileContent = Storage::disk('hetzner')->get($filePath);
                
                // Add file content to zip
                $zip->addFromString($zipPath, $fileContent);
            }
        } catch (\Exception $e) {
            // Log error but continue with other files
            Log::warning('Failed to add S3 file to zip: ' . $e->getMessage(), [
                'filePath' => $filePath,
                'zipPath' => $zipPath
            ]);
        }
    }
    
    /**
     * Legacy method for local files (kept for backward compatibility)
     * @deprecated Use addS3FileToZip instead
     */
    private function addFileToZip($zip, $filePath, $zipPath)
    {
        if (!$filePath) {
            return;
        }
        
        $fullPath = storage_path('app/private/' . $filePath);
        
        if (File::exists($fullPath)) {
            // Get file extension
            $extension = pathinfo($fullPath, PATHINFO_EXTENSION);
            if ($extension) {
                $zipPath .= '.' . $extension;
            }
            
            $zip->addFile($fullPath, $zipPath);
        }
    }
}
