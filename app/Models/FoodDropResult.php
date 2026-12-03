<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FoodDropResult extends Model
{
    protected $table = 'food_drop_results';

    protected $fillable = [
        'attempt_id',
        'player_id',
        'character',
        'mission',
        'score',
        'coins_earned',
        'food_caught',
        'quiz_correct',
        'quiz_answered',
        'remaining_lives',
        'stars',
        'medal',
        'status',
    ];

    protected $casts = [
        'mission' => 'integer',
        'score' => 'integer',
        'coins_earned' => 'integer',
        'food_caught' => 'integer',
        'quiz_correct' => 'integer',
        'quiz_answered' => 'integer',
        'remaining_lives' => 'integer',
        'stars' => 'integer',
    ];

    public function player()
    {
        return $this->belongsTo(
            FoodDropPlayer::class,
            'player_id'
        );
    }
}
