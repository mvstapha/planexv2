@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
    <div class="login-wrap">
        <section class="login-card">
            <p class="eyebrow">ESPACE ÉQUIPE · PLANEX</p>
            <h1>Reprendre le fil.</h1>
            <p class="page-subtitle">Connectez-vous avec l’adresse e-mail et le mot de passe de votre compte cabinet.</p>

            <form method="POST" action="{{ route('login.store') }}" style="margin-top:24px">
                @csrf
                <div class="form-grid">
                    <div class="field"><label for="email">Adresse e-mail</label><input class="input" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus></div>
                    <div class="field"><label for="password">Mot de passe</label><input class="input" id="password" type="password" name="password" autocomplete="current-password" required></div>
                </div>
                <div class="form-actions"><button class="button button-primary" type="submit">Se connecter</button></div>
            </form>
            <p class="field-help">Un compte est créé par l’administrateur de votre cabinet.</p>
        </section>
    </div>
@endsection
