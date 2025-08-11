@extends('layouts.base')

<link rel="stylesheet" href="{{ asset('css/gamedit.css') }}">

@section('content')

<div class="container">
    <h2>Modifier un game</h2>

    @if($errors->any())
        <div class="alert" style="color: red;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('games.update', $game->id) }}">
        @csrf

        @method('PUT')
            <label for="home_team_id">Équipe à domicile</label> <br />
            <select name="home_team_id" >
                <option value="">-- Sélectionner --</option>
                @foreach($teams as $team)
                    <option value="{{ $team->id }}">{{ $team->name }}</option>
                @endforeach
            </select>

            <label for="away_team_id">Équipe adverse</label> <br />
            <select name="away_team_id" >
                <option value="">-- Sélectionner --</option>
                @foreach($teams as $team)
                    <option value="{{ $team->id }}">{{ $team->name }}</option>
                @endforeach
            </select>

            <label for="date_game">Date du game</label> <br />
            <input type="datetime-local" name="date_game" >

            <label for="status">Statut du game</label> <br />
            <select name="status" >
                <option value="à venir">À venir</option>
                <option value="en cours">En cours</option>
                <option value="terminé">Terminé</option>
                <option value="reporté">Reporté</option>
            </select>

            <button type="submit">Créer un game</button>
    </form>
</div>
@endsection
