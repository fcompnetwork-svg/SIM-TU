<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LetterClassification extends Model
{
    protected $fillable = [
        'kode',
        'nama',
        'keterangan',
    ];

    public function incomingLetters(): HasMany
    {
        return $this->hasMany(IncomingLetter::class, 'classification_id');
    }

    public function outgoingLetters(): HasMany
    {
        return $this->hasMany(OutgoingLetter::class, 'classification_id');
    }

    public function generalLetters(): HasMany
    {
        return $this->hasMany(GeneralLetter::class, 'classification_id');
    }
}

