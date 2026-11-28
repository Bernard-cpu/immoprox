@extends('layouts.app')

@section('titre', 'Connexion')

@section('contenu')
<form method="POST" action="{{ route('login')}}">
    @csrf

    <label for="email">Email</label>
    <input type="email" name="email" id="email" value="{{ old('email') }}">
    @error('email') <p>{{ $message }}</p> @enderror

    <label for="password">Mot de passe</label>
    <input type="password" name="password" id="password">
    @error('password') <p>{{ $message }}</p> @enderror

    <button type="submit">Se connecter</button>
</form>
@endsection