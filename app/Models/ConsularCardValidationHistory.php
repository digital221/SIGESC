<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsularCardValidationHistory extends Model
{
    protected $fillable = [
        'consular_card_id',
        'user_id',
        'action',
        'comment'
    ];

    public function consularCard()
    {
        return $this->belongsTo(ConsularCard::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
