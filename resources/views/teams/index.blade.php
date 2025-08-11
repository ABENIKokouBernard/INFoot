@extends('layouts.base')

<link rel="stylesheet" href="{{ asset('css/index.css') }}">

@section('content')
    <h1>Parcourir toutes <br /> les équipes</h1>
    <h6>
        Parcourez la liste de toutes les équipes du championnat de<br>
        <strong>Champions Leagues de l'UEFA</strong>
    </h6>

@if ($teams->isEmpty())
    <p class="text-center">Aucune équipe n'est enregistrée pour le moment.</p>
@else
    <div class="equipes">
        @foreach ($teams as $team)
            <div class="carte-equipe">
                    {{-- Logo équipe --}}
                    @if ($team->photo)
                        <img src="{{ asset('storage/' . $team->photo) }}"
                            alt="{{ $team->name }}">
                    @else
                        <img src="{{ asset('images/default-avatar.png') }}"
                            alt="Photo par défaut">
                    @endif

                    {{-- Infos --}}
                        <h3>{{ $team->name }}</h3>
                        <div class="year">Année de création : {{ $team->year_creation }}</div>
                        <p>Nombre de joueurs : {{ $team->players_count }}</p>
                        <a href="{{ route('teams.show', $team) }}">
                            <button>
                                Détails de l'équipe
                            </button>
                        </a>
                </div>
        @endforeach
    </div>
@endif

{{-- Bouton créer en bas ou en haut --}}
{{-- <div class="text-center mt-5">
    <a href="{{ route('teams.create') }}" class="btn btn-success">
        ➕ Ajouter une nouvelle équipe
    </a>
</div> --}}
@endsection
