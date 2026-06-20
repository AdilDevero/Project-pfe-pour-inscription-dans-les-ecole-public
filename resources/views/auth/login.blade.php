@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<div class="container auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <h2>Espace Connexion</h2>
            <p>Accédez à votre compte pour suivre ou gérer les inscriptions</p>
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

        <form action="{{ route('login') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="email">Adresse Email</label>
                <input type="email" name="email" id="email" class="input-control" value="{{ old('email') }}" required placeholder="exemple@mail.com">
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" name="password" id="password" class="input-control" required placeholder="••••••••">
            </div>

            <div class="form-group" style="display: flex; align-items: center; gap: 8px;">
                <input type="checkbox" name="remember" id="remember" style="width: 16px; height: 16px;">
                <label for="remember" style="margin-bottom: 0; text-transform: none; font-weight: 500; cursor: pointer;">Se souvenir de moi</label>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Se Connecter</button>
        </form>

        <div style="text-align: center; margin-top: 20px; font-size: 0.9rem;">
            <span style="color: var(--text-muted);">Nouveau candidat ?</span>
            <a href="{{ route('register') }}" style="font-weight: 600;">Créer un compte de préinscription</a>
        </div>
    </div>
</div>
@endsection
