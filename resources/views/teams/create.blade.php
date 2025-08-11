@extends('layouts.base')

<link rel="stylesheet" href="{{ asset('css/teamcreate.css') }}">

@section('content')

<h1>
    Créer une équipe
</h1>

   @if ($errors->any())
            <div class="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
<form action="{{ route('teams.store') }}" method="post" enctype="multipart/form-data">
    @csrf

    <div>
        <label for="name">Nom equipe</label>
        <input type="text" name="name" id="name" placeholder="le nom de l'equipe">
    </div>

    <div>
        <label for="year_creation">Annee de creation</label>
        <input type="text" name="year_creation" id="year_creation" placeholder="la date de creation ">
    </div>
    <div>
        <label for="description">Description</label>
        <input type="text" name="description" id="description" placeholder="la description de l'equipe">
    </div>
    <div>
        <label for="photo">Photo</label>
        <input type="file" name="photo" id="photo">
    </div>
<div class="button">
    <button type="submit">Enrégistrer</button>
</div>
</form>
@endsection
