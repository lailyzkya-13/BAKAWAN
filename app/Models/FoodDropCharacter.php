<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodDropCharacter extends Model
{
    protected $table = 'food_drop_characters';

    protected $fillable = [
        'code',
        'name',
        'price',
        'image',
        'eating_image',
        'description',
        'habitat',
        'role',
        'foods',
        'hazards',
        'active',
    ];

    protected $casts = [
        'price' => 'integer',
        'foods' => 'array',
        'hazards' => 'array',
        'active' => 'boolean',
    ];

    public function players()
    {
        return $this->belongsToMany(
            FoodDropPlayer::class,
            'food_drop_player_characters',
            'character_id',
            'player_id'
        )->withPivot([
            'purchase_price',
            'unlocked_at',
        ])->withTimestamps();
    }
}