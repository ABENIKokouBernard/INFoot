@extends('layouts.base')

<link rel="stylesheet" href="{{ asset('css/goalcreate.css') }}">

@section('content')
  <h2>Ajouter un but</h2>
        @if ($errors->any())
            <div class="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
<form action="{{ route('goals.store') }}" method="POST">
    @csrf

<label for="game_team_id">Équipe dans le match</label> <br />
<select name="game_team_id" id="game_team_id">
    @foreach ($gameTeams as $gameTeam)
        @if ($gameTeam->game && $gameTeam->team)
            <option value="{{ $gameTeam->id }}">
                Game N* {{ $gameTeam->game->id }}: - Équipe: {{ $gameTeam->team->name }} ({{ $gameTeam->position }})
            </option>
        @endif
    @endforeach
</select> <br />

    <label for="player_id">Joueur</label> <br />
    <select name="player_id" id="player_id">
        @foreach ($players as $player)
            <option value="{{ $player->id }}">{{ $player->name }}</option>
        @endforeach
    </select>

    <input type="number" name="minutes" placeholder="Minutes" required>
    <input type="number" name="secondes" placeholder="Secondes" required> <br />

    <button class="button" type="submit">Enregistrer</button>
</form>


@endsection
