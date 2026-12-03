<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodDropPlayerCharacter extends Model
{
    protected $table = 'food_drop_player_characters';

    protected $fillable = [
        'player_id',
        'character_id',
        'purchase_price',
        'unlocked_at',
    ];

    protected $casts = [
        'purchase_price' => 'integer',
        'unlocked_at' => 'datetime',
    ];

    public function player()
    {
        return $this->belongsTo(
            FoodDropPlayer::class,
            'player_id'
        );
    }

    public function character()
    {
        return $this->belongsTo(
            FoodDropCharacter::class,
            'character_id'
        );
    }
}
