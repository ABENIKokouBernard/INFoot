<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Player;
use App\Models\GameTeam;

class Goal extends Model
{
    protected $fillable = [
        'player_id',
        'game_team_id',
        'minutes',
        'secondes',
    ];

    public function matcheTeam(): BelongsTo
    {
        return $this->belongsTo(GameTeam::class);
    }

    public function player(): BelongsTo
    {
        return $this->belongsTo(Player::class);
    }

    public function team()
    {
        return $this->matcheTeam->team();
    }

    public function matche()
    {
        return $this->matcheTeam->matche();
    }
}
