<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BankAccount extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'account_name',
        'bank_name',
        'iban',
        'swift_code',
        'country_code',
        'additional_info',
    ];

    /**
     * Get the user that owns the bank account.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the formatted IBAN with spaces for better readability.
     */
    public function getFormattedIbanAttribute(): string
    {
        return chunk_split($this->iban, 4, ' ');
    }

    /**
     * Get the bank logo URL (can be extended later).
     */
    public function getLogoAttribute(): ?string
    {
        // For now, return null - can be extended to map bank names to logo URLs
        return null;
    }
}
