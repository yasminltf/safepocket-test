<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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
            
            foreach ($verifications as $verification) {
                $userId = $verification->user_id;
                $userName = $verification->user->name ?? 'Unknown';
                
                // Create user folder name (sanitized)
                $userFolderName = 'user_' . $userId . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', $userName);
                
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
                
                // Add verification files
                $this->addFileToZip($zip, $verification->id_front_path, $userFolderName . '/id_front');
                $this->addFileToZip($zip, $verification->id_back_path, $userFolderName . '/id_back');
                $this->addFileToZip($zip, $verification->selfie_path, $userFolderName . '/selfie');
                $this->addFileToZip($zip, $verification->selfie_video_path, $userFolderName . '/selfie_video');
                
                // Add address verification images if they exist
                if ($verification->user->verificationAddress && $verification->user->verificationAddress->image_paths) {
                    $addressImages = $verification->user->verificationAddress->image_paths;
                    foreach ($addressImages as $index => $imagePath) {
                        $this->addFileToZip($zip, $imagePath, $userFolderName . '/address_image_' . ($index + 1));
                    }
                }
                
                $processedUsers[] = $userId;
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
     * Add a file to the zip if it exists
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
