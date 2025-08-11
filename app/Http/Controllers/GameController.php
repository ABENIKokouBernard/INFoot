<?php

namespace App\Http\Controllers;

use App\Http\Requests\GameRequest;
use App\Models\Game;
use App\Models\GameTeam;
use App\Models\Team;
use Illuminate\Http\Request;

class GameController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $games = Game::with('gameTeams.team')->get();
        return view('games.index', compact('games'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $teams = Team::all();
        return view('games.create', compact('teams'));
    }

    public function store(GameRequest $request)
    {
        $game = Game::create([
            'date_game' => $request->date_game,
            'status' => $request->status,
        ]);

        GameTeam::create([
            'team_id' => $request->home_team_id,
            'game_id' => $game->id,
            'position' => 'home',
            'score' => 0

        ]);

        GameTeam::create([
            'team_id' => $request->away_team_id,
            'game_id' => $game->id,
            'position' => 'away',
            'score' => 0
        ]);

        return redirect()->route('games.index');
    }

    public function updateScore(Request $request, Game $game)
    {
        $request->validate([
            'home_score' => 'required|integer|min:0',
            'away_score' => 'required|integer|min:0',
        ]);

        // Met à jour le score des deux équipes
        $game->gameTeams()->where('position', 'home')->update([
            'score' => $request->home_score
        ]);

        $game->gameTeams()->where('position', 'away')->update([
            'score' => $request->away_score
        ]);

        return back()->with('success', 'Scores mis à jour avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Game $game)
    {
        $game->load([
            'gameTeams.team',
            'gameTeams.goals.player',
        ]);

        return view('games.show', compact('game'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(String $id)
    {
        //

        $teams = Team::all();
        $game = Game::find($id);

        return view('games.edit', [
            'teams' => $teams,
            'game' => $game
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(GameRequest $request, String $id)
    {

        $match = Game::create([
            'date_game' => $request->date_game,
            'status' => $request->status,
        ]);

        GameTeam::find($id)->update([

            'team_id' => $request->home_team_id,
            'game_id' => $match->id,
            'position' => 'home',
            'score' => 0

        ]);

        GameTeam::find($id)->update([
            'team_id' => $request->away_team_id,
            'game_id' => $match->id,
            'position' => 'away',
            'score' => 0
        ]);

        return redirect()->route('games.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(String $id)
    {
        Game::find($id)->delete();
        return redirect()->route('games.index');
    }
}
