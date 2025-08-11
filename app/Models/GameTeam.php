<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Goal;
use App\Models\Game;
use App\Models\Team;

class GameTeam extends Model
{
    protected $fillable = [
        'team_id',
        'game_id',
        'position',
        'score',
    ];

    public function goals(): HasMany

    {
        return $this->hasMany(Goal::class);
    }

    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}
