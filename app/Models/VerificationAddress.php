<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class VerificationAddress extends Model
{
    protected $fillable = [
        'user_id',
        'street_line',
        'city',
        'state',
        'zip',
        'country_id',
        'image_paths',
        'status',
        'admin_comment',
        'verified_at',
        'verified_by',
    ];

    protected $casts = [
        'image_paths' => 'array',
        'verified_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Get full address formatted as string
     */
    public function getFullAddressAttribute(): string
    {
        return implode(', ', array_filter([
            $this->street_line,
            $this->city,
            $this->state,
            $this->zip,
            $this->country?->name
        ]));
    }

    /**
     * Get image URLs
     */
    public function getImageUrlsAttribute(): array
    {
        if (!$this->image_paths) {
            return [];
        }

        return array_map(function ($path) {
            // Check if file exists on S3 disk
            if (Storage::disk('hetzner')->exists($path)) {
                // For S3 files, we need to generate a temporary URL or use a custom route
                // For now, return the path that will be handled by the admin file serving route
                return route('admin.verification-files', ['filename' => $path]);
            }
            
            // Fallback to local storage URL
            return Storage::url($path);
        }, $this->image_paths);
    }

    /**
     * Check if address is approved
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Check if address is pending
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if address is rejected
     */
    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }
}
