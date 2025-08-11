<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Goal;
use App\Models\GameTeam;

class Game extends Model
{
    //
    protected $fillable = [
        'date_game',
        'status',
    ];

    public function goals(): HasMany
    {
        return $this->hasMany(Goal::class);
    }
    public function gameTeams(): HasMany
    {
        return $this->hasMany(GameTeam::class);
    }

    public function homeTeam()
    {
        return $this->gameTeams()->where('position', 'home')->first()?->team;
    }

    public function awayTeam()
    {
        return $this->gameTeams()->where('position', 'away')->first()?->team;
    }

    public function homeScore()
    {
        return $this->gameTeams()->where('position', 'home')->first()?->score ?? 0;
    }

    public function awayScore()
    {
        return $this->gameTeams()->where('position', 'away')->first()?->score ?? 0;
    }
}
