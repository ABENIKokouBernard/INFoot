@extends('layouts.base')

<link rel="stylesheet" href="{{ asset('css/gamecreate.css') }}">


@section('content')
<h2>Créer un nouveau match</h2>
<div class="container">
    @if($errors->any())
        <div style="color: red;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('games.store') }}">
        @csrf

        <div>
            <label for="home_team_id">Équipe à domicile</label>
            <select name="home_team_id" required>
                <option value="">-- Sélectionner --</option>
                @foreach($teams as $team)
                    <option value="{{ $team->id }}">{{ $team->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="away_team_id">Équipe à l'extérieur</label>
            <select name="away_team_id" required>
                <option value="">-- Sélectionner --</option>
                @foreach($teams as $team)
                    <option value="{{ $team->id }}">{{ $team->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="date_game">Date du game</label>
            <input type="datetime-local" name="date_game" required>
        </div>

        <div>
            <label for="status">Statut du match</label>
            <select name="status" required>
                <option value="à venir">À venir</option>
                <option value="en cours">En cours</option>
                <option value="terminé">Terminé</option>
                <option value="reporté">Reporté</option>
            </select>
        </div>

        <button class="button" type="submit">Créer le match</button>
    </form>
</div>
@endsection
