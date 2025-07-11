<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupportTicket extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'support_category_id',
        'support_priority_id',
        'title',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(SupportCategory::class, 'support_category_id');
    }

    public function priority()
    {
        return $this->belongsTo(SupportPriority::class, 'support_priority_id');
    }

    public function messages()
    {
        return $this->hasMany(SupportMessage::class);
    }
} 