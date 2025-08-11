@extends('layouts.base')

<link rel="stylesheet" href="{{ asset('css/gameshow.css') }}">

@section('content')
    <h1>Détails du game N*{{ $game->id }}</h1>
    <p>Date : {{ $game->date_game }}</p>
    <p>Status : {{ $game->status }}</p>

    <h2>Score</h2>
    <div class="ul">
        @foreach ($game->gameTeams as $gameTeam)
            <li>
                {{ $gameTeam->team->name }} : {{ $gameTeam->score }} buts
            </li>
        @endforeach
    </ul>

    <h2>Buts</h2>
    <ul class="ul">
        @foreach ($game->gameTeams as $gameTeam)
            @foreach ($gameTeam->goals as $goal)
                <li>
                    ⚽ {{ $goal->player->name }} ({{ $gameTeam->team->name }}) — {{ $goal->minutes }}:{{ str_pad($goal->secondes, 2, '0', STR_PAD_LEFT) }}
                </li>
            @endforeach
        @endforeach
    </ul>
    <div class="a">
        <a href="{{ route('games.index') }}">La liste des matchs</a>
    </div>
@endsection
