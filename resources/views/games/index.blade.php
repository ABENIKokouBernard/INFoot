@extends('layouts.base')

<link rel="stylesheet" href="{{ asset('css/gameindex.css') }}">

@section('title', 'Liste des matchs')

@section('content')
    <h2>Liste de tous les matchs</h2>

    @foreach ($games as $game)
        <div class="match-list">
            <div class="match-card">
            <p class="match-title">
                <div class="match-info">
                <strong>
                    <div class="team">
                        @if ($game->homeTeam()?->photo)
                            <img src="{{ asset('storage/' . $game->homeTeam()->photo) }}" alt="Photo de profil">
                        @else
                            <img src="{{ asset('images/') }}" alt="Photo de profil par défaut"
                                style="">
                        @endif
                    <span>
                        {{ $game->homeTeam()?->name ?? 'Équipe inconnue' }}
                        {{ $game->homeScore() }}
                        -

                        {{ $game->awayScore() }}
                        {{ $game->awayTeam()?->name ?? 'Équipe inconnue' }}
                    </span>
                        @if ($game->awayTeam()?->photo)
                            <img src="{{ asset('storage/' . $game->awayTeam()->photo) }}" alt="Photo de profil">
                        @else
                            <img src="{{ asset('images/') }}" alt="Photo de profil par défaut"
                                style="">
                        @endif
                    </div>
                </strong><br>
                <div class="date">{{ $game->date_game }} | Statut : {{ $game->status }}</div>
            </p>
            <div>
                    <a style="text-decoration: none" href="{{ route('games.show', $game->id) }}">Détails</a> |
                    <a style="text-decoration: none" href="{{ route('games.edit', $game->id) }}">Modifier</a>
                    <form action="{{ route('games.destroy', $game->id) }}" method="post" onsubmit="return confirm('Voulez-vous vraiment supprimer ce match');">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Supprimer</button>
                    </form>
                </div>
            </div>
                <small></small><br>



            </p>
        </div>
         <!-- Lien vers les détails -->


    @endforeach
    <div class="voir-plus">
        <a href="{{ route('teams.create') }}">
            ➕ Ajouter une nouvelle équipe
        </a>

        <a href="{{ route('games.create') }}">
            ➕ Ajouter un nouveau game
        </a>
    </div>
@endsection
