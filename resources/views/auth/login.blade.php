@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
    <div class="page-wrap" style="max-width:560px;margin:0 auto">
        <header class="page-intro">
            <div>
                <p class="eyebrow">ESPACE ÉQUIPE</p>
                <h1>Connexion</h1>
                <p class="page-subtitle">Connectez-vous avec votre compte Planex.</p>
            </div>
        </header>

        <section class="panel" aria-labelledby="login-heading">
            <div class="panel-heading">
                <div><h2 id="login-heading">Accéder à votre espace</h2><p>Entrez votre adresse e-mail et votre mot de passe.</p></div>
            </div>
            <form method="POST" action="{{ route('login.store') }}" class="form-grid">
                @csrf
                <div class="field field-wide">
                    <label for="email">Adresse e-mail</label>
                    <input class="input" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                    @error('email')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                </div>
                <div class="field field-wide">
                    <label for="password">Mot de passe</label>
                    <input class="input" id="password" name="password" type="password" autocomplete="current-password" required>
                    @error('password')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                </div>
                <div class="form-actions field-wide">
                    <button class="button button-primary" type="submit">Se connecter</button>
                </div>
            </form>
        </section>
    </div>
@endsection
