@extends('layouts.app')

@section('title', 'Inscription')

@section('content')
<div class="container auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <h2>Créer un Compte</h2>
            <p>Créez votre compte candidat pour commencer votre préinscription</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul style="list-style: none;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Nom Complet (Français)</label>
                <input type="text" name="name" id="name" class="input-control" value="{{ old('name') }}" required placeholder="Ex: Yassine Belkacem">
            </div>

            <div class="form-group">
                <label for="email">Adresse Email</label>
                <input type="email" name="email" id="email" class="input-control" value="{{ old('email') }}" required placeholder="candidat@exemple.com">
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" name="password" id="password" class="input-control" required placeholder="Minimum 8 caractères">
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="input-control" required placeholder="Confirmez votre mot de passe">
            </div>

            <button type="submit" class="btn btn-primary btn-block">S'enregistrer & Continuer</button>
        </form>

        <div style="text-align: center; margin-top: 20px; font-size: 0.9rem;">
            <span style="color: var(--text-muted);">Vous avez déjà un compte ?</span>
            <a href="{{ route('login') }}" style="font-weight: 600;">Se connecter</a>
        </div>
    </div>
</div>
@endsection
