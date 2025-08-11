@extends('layouts.base')

<link rel="stylesheet" href="{{ asset('css/login.css') }}">

@section('content')

<div class="form-container">
    <h1>Se connecter</h1>

     @if ($errors->any())
            <div class="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

    <form action="{{ route('login') }}" method="post">
        @csrf

        <label for="email">E-mail</label> <br />
        <input type="text" name="email" id="email" value="{{ old('email') }}" placeholder="Saisir l'e-mail"> <br />
        @error('email')
            <div class="error-message">{{ $message }}</div>
        @enderror

        <label for="password">Mot de passe</label> <br />
        <input type="password" name="password" id="password" placeholder="Saisir le mot de passe"> <br />
        @error('password')
            <div class="error-message">{{ $message }}</div>
        @enderror
        <div class="a">
            <a href="{{ route('password.request') }}">Mot de passe oublié</a> <br />
        </div>

        <button type="submit">Se connecter</button>
    </form>
</div>

@endsection
