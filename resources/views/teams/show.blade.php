@extends('layouts.base')

<link rel="stylesheet" href="{{asset('css/show.css')}}">

@section('content')
<div class="">

  {{-- HEADER ÉQUIPE --}}
    <div class="equipes">
        <div class="">
            @if ($team->photo)
                <img src="{{ asset('storage/'.$team->photo) }}" alt="{{ $team->name }}">
            @else
                <img src="{{ asset('images/') }}" alt="Logo par défaut">
            @endif
        </div>

        <div class="">
            <h1 class="">{{ $team->name }}</h1>
            <div class="">
            Année de création : <strong>{{ $team->year_creation ?? '—' }}</strong> ·
            Nombre de joueurs : <strong>{{ $team->players->count() }}</strong>
        </div>

        <p>
            {{ $team->description ?? 'Aucune description disponible.' }}
        </p>

      {{-- Actions (Edit/Delete) visibles seulement si connecté --}}
       {{--  @auth --}}
            <div class="card">
                <a class="update" href="{{ route('teams.edit', $team) }}"><button>Modifier l'équipe</button></a>

                <form class="delete" action="{{ route('teams.destroy', $team) }}" method="POST"
                    onsubmit="return confirm('Voulez-vous vraiment supprimer cette équipe ?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="">Supprimer l'équipe</button>
                </form>
            </div>
        {{-- @endauth --}}
    </div>
    </div>

  {{-- LISTE DES JOUEURS --}}
    <div class="player">
        <h2 class=""> Les Joueurs</h2>

    {{-- Bouton créer joueur (seulement si connecté) --}}
    {{-- @auth --}}
        <a href="{{ route('players.create', ['team_id' => $team->id]) }}" class="ajout">
            + Ajouter un joueur
        </a>
    {{-- @endauth --}}
    </div>

    @if ($team->players->isEmpty())
        <p class="statut">Aucun joueur enregistré.</p>
    @else
    <div class="">
        @foreach ($team->players as $player)
        <div class="player-info">
            <div class="">
            {{-- Photo joueur --}}
            @if ($player->photo)
                <img src="{{ asset('storage/'.$player->photo) }}" alt="{{ $player->name }}"class="">
            @else
                <img src="{{ asset('images/') }}" alt="Photo"class="" style="">
            @endif

            <div class="">
                {{-- Nom et âge du joueur --}}
                <div class="">{{ $player->name }}</div>
                <div class="">
                    {{ $player->age ? $player->age.' ans' : 'Âge N/A' }}
                </div>

                <a class="" href="{{ route('players.show', $player) }}">
                    Détails du joueur
                </a>

                {{-- Boutons admin visibles si connecté --}}
                @auth
                <div class="">
                    <a href="{{ route('players.edit', $player) }}" class="">Modifier</a>
                    <form action="{{ route('players.destroy', $player) }}" method="POST"
                        onsubmit="return confirm('Voulez-vous vraiment supprimer ce joueur ?');">
                        @csrf @method('DELETE')
                        <button type="submit" class="">Supprimer</button>
                    </form>
                </div>
            @endauth
            </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    {{-- <div class="">
        <a href="{{ route('teams.index') }}" class="">La liste des équipes</a>
    </div> --}}

</div>
@endsection
