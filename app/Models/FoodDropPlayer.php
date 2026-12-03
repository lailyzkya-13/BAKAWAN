<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodDropPlayer extends Model
{
    protected $table = 'food_drop_players';

    protected $fillable = [
        'siswa_id',
        'sekolah_id',
        'player_code',
        'pin_hash',
        'coins',
        'best_score',
        'completed_missions',
        'selected_character',
        'tutorial_seen',
    ];

    protected $hidden = [
        'pin_hash',
    ];

    protected $casts = [
        'coins' => 'integer',
        'best_score' => 'integer',
        'completed_missions' => 'integer',
        'tutorial_seen' => 'boolean',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function characters()
    {
        return $this->belongsToMany(
            FoodDropCharacter::class,
            'food_drop_player_characters',
            'player_id',
            'character_id'
        )->withPivot([
            'purchase_price',
            'unlocked_at',
        ])->withTimestamps();
    }

    public function results()
    {
        return $this->hasMany(
            FoodDropResult::class,
            'player_id'
        );
    }

    public function transactions()
    {
        return $this->hasMany(
            CoinTransaction::class,
            'player_id'
        );
    }
}