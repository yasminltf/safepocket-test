<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LandingPageSetting extends Model
{
    use HasFactory;

    // Allow mass assignment for the seeder
    protected $guarded = [];

    protected $casts = [
        'hero_section' => 'array',
        'transaction_section' => 'array',
        'payment_section' => 'array',
        'features_section' => 'array',
        'faq_section' => 'array',
        'contact_section' => 'array',
        'footer_section' => 'array',
        'report_issue_settings' => 'array'
    ];
}
