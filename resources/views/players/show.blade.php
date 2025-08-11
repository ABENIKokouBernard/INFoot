@extends('layouts.base')

<link rel="stylesheet" href="{{ asset('css/playershow.css') }}">

@section('content')
    <h1>Détails d'un joueur</h1>

    <div class="player-details">
        @if ($player->photo)
            <img src="{{ asset('storage/' . $player->photo) }}" alt="Photo de profil" style="width: 100px; height: 100px; ">
        @else
            <img src="{{ asset('images/default-avatar.png') }}" alt="Photo de profil par défaut" style="">
        @endif

        <p><strong>Nom :</strong> {{ $player->name }}</p>
        <p><strong>Âge :</strong> {{ $player->age }}</p>
        <p><strong>Vitesse :</strong> {{ $player->speed }}</p>
        <p><strong>Équipe :</strong> {{ $player->team?->name ?? 'Aucune équipe' }}</p>
        <div>
    </div>

    <a href="{{ route('players.index') }}">Liste des joueurs</a>
@endsection
