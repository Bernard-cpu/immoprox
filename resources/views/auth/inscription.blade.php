@extends('layouts.app')

@section('titre', 'Inscription')

@section('contenu')
<form method="POST" action="/inscription">
    @csrf

    <label for="nom">Nom</label>
    <input type="text" name="nom" id="nom" value="{{ old('nom') }}">
    @error('nom') <p>{{ $message }}</p> @enderror

    <label for="prenom">Prénoms</label>
    <input type="text" name="prenom" id="prenom" value="{{ old('prenom') }}">
    @error('prenom') <p>{{ $message }}</p> @enderror

    <label for="tel">Tel</label>
    <input type="tel" name="tel" id="tel" value="{{ old('tel') }}">
    @error('tel') <p>{{ $message }}</p> @enderror

    <label for="email">Email</label>
    <input type="email" name="email" id="email" value="{{ old('email') }}">
    @error('email') <p>{{ $message }}</p> @enderror

    <label for="password">Mot de passe</label>
    <input type="password" name="password" id="password">
    @error('password') <p>{{ $message }}</p> @enderror

    <label for="password_confirmation">Confirmer le mot de passe</label>
    <input type="password" name="password_confirmation" id="password_confirmation">

    <select name="role">
        <option value="locataire" @selected(old('role') === 'locataire')>Je cherche un bien</option>
        <option value="bailleur" @selected(old('role') === 'bailleur')>Je propose un bien</option>
    </select>
    @error('role') <p>{{ $message }}</p> @enderror

    <button type="submit">S'inscrire</button>
</form>
@endsection