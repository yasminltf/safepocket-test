<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DisputeMessageTranslation extends Model
{
    protected $fillable = [
        'dispute_message_id',
        'language_id',
        'title',
        'content'
    ];

    public function disputeMessage()
    {
        return $this->belongsTo(DisputeMessage::class);
    }

    public function language()
    {
        return $this->belongsTo(Language::class);
    }
}

