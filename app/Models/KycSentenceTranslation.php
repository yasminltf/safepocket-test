<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KycSentenceTranslation extends Model
{
    protected $fillable = [
        'kyc_sentence_id',
        'language_id',
        'sentence'
    ];

    public function kycSentence()
    {
        return $this->belongsTo(KycSentence::class);
    }

    public function language()
    {
        return $this->belongsTo(Language::class);
    }
}

