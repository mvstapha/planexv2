@extends('layouts.app')

@section('title', 'Contact')

@section('content')
    <div class="page-wrap">
        <header class="page-intro">
            <div><p class="eyebrow">CONTACT</p><h1>Parlons de votre organisation.</h1><p class="page-subtitle">Une question sur Planex ou sur la mise en place pour votre cabinet ? Envoyez-nous quelques lignes.</p></div>
        </header>

        <div class="contact-grid">
            <section class="panel">
                <div class="panel-heading"><div><p class="eyebrow">VOTRE MESSAGE</p><h2>Comment pouvons-nous vous aider ?</h2></div></div>
                <form method="POST" action="{{ route('contact.send') }}">
                    @csrf
                    <div class="form-grid">
                        <div class="field"><label for="name">Nom <span class="required-mark">*</span></label><input class="input" id="name" name="name" value="{{ old('name') }}" autocomplete="name" maxlength="120" required></div>
                        <div class="field"><label for="email">E-mail <span class="required-mark">*</span></label><input class="input" id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" maxlength="255" required></div>
                        <div class="field field-wide"><label for="subject">Sujet <span class="required-mark">*</span></label><input class="input" id="subject" name="subject" value="{{ old('subject') }}" maxlength="150" required></div>
                        <div class="field field-wide"><label for="message">Message <span class="required-mark">*</span></label><textarea class="textarea" id="message" name="message" maxlength="5000" required>{{ old('message') }}</textarea><p class="field-help">Évitez d’inclure des informations médicales ou confidentielles.</p></div>
                    </div>
                    <div class="form-actions"><button class="button button-primary" type="submit">Envoyer le message</button></div>
                </form>
            </section>
            <aside class="contact-aside">
                <p class="eyebrow" style="color:#e3c77e">UNE ÉQUIPE, UN ÉCHANGE</p>
                <h2>Un premier échange, simplement.</h2>
                <p>Décrivez votre cabinet et ce que vous souhaitez organiser. L’équipe pourra vous répondre à l’adresse e-mail que vous indiquez.</p>
                <a class="button button-secondary" href="{{ route('pricing') }}">Consulter la tarification</a>
            </aside>
        </div>
    </div>
@endsection
