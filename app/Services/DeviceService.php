<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserDevice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Jenssegers\Agent\Agent;

class DeviceService
{
    protected Agent $agent;

    public function __construct()
    {
        $this->agent = new Agent();
    }

    /**
     * Track user device when they log in
     */
    public function trackUserDevice(User $user, Request $request): UserDevice
    {
        $sessionId = Session::getId();
        
        // Use database transaction to prevent race conditions
        return \DB::transaction(function () use ($user, $request, $sessionId) {
            // First, mark all other devices as not current
            UserDevice::where('user_id', $user->id)
                ->update(['is_current_device' => false]);

            // Check if this device already exists by session_id
            $existingDevice = UserDevice::where('user_id', $user->id)
                ->where('session_id', $sessionId)
                ->first();

            if ($existingDevice) {
                // Update existing device
                $existingDevice->update([
                    'is_current_device' => true,
                    'last_activity' => now(),
                    'is_active' => true,
                    'ip_address' => $request->ip(),
                ]);
                return $existingDevice;
            }

            // Check if there's a device with the same user agent and IP (same device, different session)
            $sameDevice = UserDevice::where('user_id', $user->id)
                ->where('user_agent', $request->userAgent())
                ->where('ip_address', $request->ip())
                ->where('is_active', true)
                ->first();

            if ($sameDevice) {
                // Update the existing device with new session ID
                $sameDevice->update([
                    'session_id' => $sessionId,
                    'is_current_device' => true,
                    'last_activity' => now(),
                    'is_active' => true,
                    'ip_address' => $request->ip(),
                ]);
                return $sameDevice;
            }

            // Create new device record
            return UserDevice::create([
                'user_id' => $user->id,
                'session_id' => $sessionId,
                'device_name' => $this->getDeviceName($request),
                'device_type' => $this->getDeviceType(),
                'operating_system' => $this->getOperatingSystem(),
                'browser' => $this->getBrowser(),
                'ip_address' => $request->ip(),
                'location' => $this->getLocation($request->ip()),
                'user_agent' => $request->userAgent(),
                'is_current_device' => true,
                'last_activity' => now(),
                'is_active' => true,
            ]);
        });
    }

    /**
     * Update device activity
     */
    public function updateActivity(User $user): void
    {
        $sessionId = Session::getId();
        
        UserDevice::where('user_id', $user->id)
            ->where('session_id', $sessionId)
            ->where('is_active', true)
            ->update(['last_activity' => now()]);
    }

    /**
     * Handle session regeneration by updating the session ID for the current device
     */
    public function handleSessionRegeneration(User $user, string $oldSessionId, string $newSessionId): void
    {
        UserDevice::where('user_id', $user->id)
            ->where('session_id', $oldSessionId)
            ->where('is_active', true)
            ->update(['session_id' => $newSessionId]);
    }

    /**
     * Get user's devices for display
     */
    public function getUserDevices(User $user): array
    {
        // First, clean up any duplicate devices
        $this->cleanupDuplicateDevices($user);
        
        $devices = UserDevice::where('user_id', $user->id)
            ->active()
            ->orderBy('is_current_device', 'desc')
            ->orderBy('last_activity', 'desc')
            ->get();

        return $devices->map(function ($device) {
            return [
                'id' => $device->id,
                'name' => $device->device_name,
                'type' => $device->device_type,
                'date' => $device->formatted_date,
                'location' => $device->location ?: 'Unknown Location',
                'isCurrentDevice' => $device->is_current_device,
                'details' => [
                    'os' => $device->operating_system,
                    'location' => $device->location ?: 'Unknown Location',
                    'lastActive' => $device->formatted_last_activity,
                    'browser' => $device->browser,
                    'ipAddress' => $device->ip_address,
                ]
            ];
        })->toArray();
    }

    /**
     * Terminate device session
     */
    public function terminateDevice(User $user, int $deviceId): bool
    {
        $device = UserDevice::where('user_id', $user->id)
            ->where('id', $deviceId)
            ->first();

        if (!$device) {
            return false;
        }

        // Don't allow terminating current device
        if ($device->is_current_device) {
            return false;
        }

        $device->terminate();
        return true;
    }

    /**
     * Clean up old inactive devices
     */
    public function cleanupOldDevices(User $user, int $daysOld = 30): void
    {
        UserDevice::where('user_id', $user->id)
            ->inactive()
            ->where('updated_at', '<', now()->subDays($daysOld))
            ->delete();
    }

    /**
     * Clean up duplicate devices for a user
     */
    public function cleanupDuplicateDevices(User $user): void
    {
        // Get all active devices for the user
        $devices = UserDevice::where('user_id', $user->id)
            ->active()
            ->get();

        // Group devices by user agent and IP address
        $deviceGroups = $devices->groupBy(function ($device) {
            return $device->user_agent . '|' . $device->ip_address;
        });

        foreach ($deviceGroups as $groupKey => $groupDevices) {
            if ($groupDevices->count() > 1) {
                // Keep the most recent device and mark others as inactive
                $latestDevice = $groupDevices->sortByDesc('last_activity')->first();
                $duplicates = $groupDevices->where('id', '!=', $latestDevice->id);
                
                foreach ($duplicates as $duplicate) {
                    $duplicate->update(['is_active' => false]);
                }
            }
        }

        // Also clean up devices with duplicate session IDs (shouldn't happen with unique constraint, but just in case)
        $sessionGroups = $devices->groupBy('session_id');
        foreach ($sessionGroups as $sessionId => $sessionDevices) {
            if ($sessionDevices->count() > 1) {
                // Keep the most recent device and mark others as inactive
                $latestDevice = $sessionDevices->sortByDesc('last_activity')->first();
                $duplicates = $sessionDevices->where('id', '!=', $latestDevice->id);
                
                foreach ($duplicates as $duplicate) {
                    $duplicate->update(['is_active' => false]);
                }
            }
        }
    }

    /**
     * Get device name based on user agent
     */
    protected function getDeviceName(Request $request): string
    {
        $userAgent = $request->userAgent();
        
        // Try to extract device name from user agent
        if ($this->agent->isMobile()) {
            // Mobile device patterns
            $patterns = [
                '/iPhone/' => 'iPhone',
                '/iPad/' => 'iPad',
                '/Samsung/' => 'Samsung',
                '/Huawei/' => 'Huawei',
                '/Xiaomi/' => 'Xiaomi',
                '/OnePlus/' => 'OnePlus',
                '/Android/' => 'Android Device',
            ];
            
            foreach ($patterns as $pattern => $name) {
                if (preg_match($pattern, $userAgent)) {
                    return $name;
                }
            }
            return 'Mobile Device';
        } elseif ($this->agent->isTablet()) {
            return 'Tablet';
        } else {
            // Desktop patterns
            if (preg_match('/Windows/', $userAgent)) {
                return 'Windows PC';
            } elseif (preg_match('/Macintosh/', $userAgent)) {
                return 'Mac';
            } elseif (preg_match('/Linux/', $userAgent)) {
                return 'Linux PC';
            }
            return 'Desktop Computer';
        }
    }

    /**
     * Get device type
     */
    protected function getDeviceType(): string
    {
        if ($this->agent->isMobile()) {
            return 'mobile';
        } elseif ($this->agent->isTablet()) {
            return 'tablet';
        } else {
            return 'desktop';
        }
    }

    /**
     * Get operating system
     */
    protected function getOperatingSystem(): string
    {
        $platform = $this->agent->platform();
        $version = $this->agent->version($platform);
        
        if ($version) {
            return $platform . ' ' . $version;
        }
        
        return $platform ?: 'Unknown OS';
    }

    /**
     * Get browser name and version
     */
    protected function getBrowser(): string
    {
        $browser = $this->agent->browser();
        $version = $this->agent->version($browser);
        
        if ($version) {
            return $browser . ' ' . $version;
        }
        
        return $browser ?: 'Unknown Browser';
    }

    /**
     * Get location from IP address (placeholder implementation)
     */
    protected function getLocation(string $ipAddress): ?string
    {
        // For local development
        if ($ipAddress === '127.0.0.1' || $ipAddress === '::1') {
            return 'Local Development';
        }

        // In production, you would use a real geolocation service
        // For now, return a placeholder
        return 'Unknown Location';
        
        // Example implementation with a geolocation service:
        /*
        try {
            $response = Http::get("http://ip-api.com/json/{$ipAddress}");
            $data = $response->json();
            
            if ($data['status'] === 'success') {
                return $data['city'] . ', ' . $data['country'];
            }
        } catch (\Exception $e) {
            \Log::warning('Failed to get location for IP: ' . $ipAddress);
        }
        
        return null;
        */
    }
} 