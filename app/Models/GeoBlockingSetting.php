<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GeoBlockingSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'geo_blocking_enabled',
        'allowed_countries',
        'allowed_ips',
        'blocked_message',
    ];



    protected $casts = [
        'geo_blocking_enabled' => 'boolean',
        'allowed_countries' => 'array',
        'allowed_ips' => 'array',
    ];



    /**
     * Get the default settings
     */
    public static function getSettings(): self
    {
        $settings = static::first();
        
        if (!$settings) {
            $settings = static::create([
                'geo_blocking_enabled' => false,
                'allowed_countries' => [],
                'allowed_ips' => [],
                'blocked_message' => 'Access to this application is not available in your region.',
            ]);
        }
        
        return $settings;
    }

    /**
     * Check if geo-blocking is enabled
     */
    public function isEnabled(): bool
    {
        return $this->geo_blocking_enabled;
    }

    /**
     * Check if a country is allowed
     */
    public function isCountryAllowed(string $countryCode): bool
    {
        if (!$this->isEnabled()) {
            return true;
        }

        $allowedCountries = $this->allowed_countries ?? [];
        if (!is_array($allowedCountries)) {
            return true; // Fail safe - allow access if data is corrupted
        }

        return in_array(strtoupper($countryCode), array_map('strtoupper', $allowedCountries));
    }

    /**
     * Check if an IP is allowed
     */
    public function isIpAllowed(string $ip): bool
    {
        if (!$this->isEnabled()) {
            return true;
        }

        $allowedIps = $this->allowed_ips ?? [];
        if (!is_array($allowedIps)) {
            return true; // Fail safe - allow access if data is corrupted
        }
        
        foreach ($allowedIps as $allowedIp) {
            if ($this->ipMatches($ip, $allowedIp)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if an IP matches a pattern (supports wildcards and CIDR)
     */
    private function ipMatches(string $ip, string $pattern): bool
    {
        // Exact match
        if ($ip === $pattern) {
            return true;
        }

        // Wildcard match (e.g., 192.168.*.*)
        if (str_contains($pattern, '*')) {
            $pattern = str_replace('*', '.*', $pattern);
            return preg_match('/^' . $pattern . '$/', $ip);
        }

        // CIDR match (e.g., 192.168.1.0/24)
        if (str_contains($pattern, '/')) {
            return $this->ipInCidr($ip, $pattern);
        }

        return false;
    }

    /**
     * Check if IP is in CIDR range
     */
    private function ipInCidr(string $ip, string $cidr): bool
    {
        list($subnet, $mask) = explode('/', $cidr);
        
        $ipBinary = ip2long($ip);
        $subnetBinary = ip2long($subnet);
        $maskBinary = ~((1 << (32 - $mask)) - 1);
        
        return ($ipBinary & $maskBinary) === ($subnetBinary & $maskBinary);
    }

    /**
     * Get the blocked message
     */
    public function getBlockedMessage(): string
    {
        return $this->blocked_message ?? 'Access to this application is not available in your region.';
    }
}
