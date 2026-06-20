@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
    <!-- Hero Section -->
    <section class="hero">
        <div class="container hero-content">
            <h1>Portail de Préinscription en Ligne</h1>
            <p>Bienvenue sur le portail officiel de préinscription du Lycée Qualifiant Mohamed El Kaghat de Fès. Remplissez votre dossier en ligne pour préparer votre rentrée scolaire.</p>
            <div class="hero-btns">
                @auth
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-gold">Accéder à l'administration</a>
                    @else
                        <a href="{{ route('student.dashboard') }}" class="btn btn-gold">Suivre mon inscription</a>
                    @endif
                @else
                    <a href="{{ route('register') }}" class="btn btn-gold">Faire ma Préinscription</a>
                    <a href="{{ route('login') }}" class="btn btn-outline-white">Se Connecter</a>
                @endauth
            </div>
        </div>
    </section>

    <!-- Statistics Counter Bar -->
    <section class="stats-bar container">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">{{ number_format($totalStudents) }}</div>
                <div class="stat-label">Élèves Inscrits</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">45</div>
                <div class="stat-label">Professeurs</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">8</div>
                <div class="stat-label">Labos & Salles Spéc.</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">98%</div>
                <div class="stat-label">Taux de Réussite</div>
            </div>
        </div>
    </section>

    <!-- Main Content Grid -->
    <section class="section-padding container">
        <div class="grid-2-1">
            <!-- Left Side: Message & Actualités -->
            <div>
                <h2 class="section-title">Mot du Directeur</h2>
                <div class="doyen-card" style="margin-bottom: 50px;">
                    <img class="doyen-img" src="https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=600&auto=format&fit=crop" alt="Le Directeur">
                    <div class="doyen-text">
                        <span class="doyen-name">M. Ahmed Alami</span>
                        <span class="doyen-title">Directeur du Lycée Mohamed El Kaghat</span>
                        <p class="doyen-quote">"Chers élèves, le Lycée Qualifiant Mohamed El Kaghat est heureux de vous accueillir pour cette nouvelle année scolaire. Notre mission est de vous accompagner vers la réussite et de vous préparer activement aux examens régionaux et nationaux du Baccalauréat. Ce portail de préinscription numérique s'inscrit dans notre volonté de simplifier les démarches administratives pour vous et vos familles. Nous vous souhaitons une excellente année scolaire."</p>
                    </div>
                </div>

                <h2 class="section-title">Actualités & Avis</h2>
                <p class="section-subtitle">Retrouvez les dernières informations de notre établissement.</p>

                <div class="news-grid">
                    @foreach($announcements as $news)
                        <div class="news-card">
                            <div class="news-body">
                                <div class="news-meta">
                                    <span class="news-category">{{ $news['category'] }}</span>
                                    <span>{{ $news['date'] }}</span>
                                </div>
                                <h3 class="news-title">{{ $news['title'] }}</h3>
                                <p class="news-excerpt">{{ $news['excerpt'] }}</p>
                                <a href="{{ $news['link'] }}" class="news-link">
                                    Lire plus <i data-lucide="arrow-right" style="width:14px;height:14px;"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Right Side: Services en ligne shortcuts -->
            <div>
                <h2 class="section-title">Services en ligne</h2>
                <p class="section-subtitle">Accès rapide aux applications scolaires.</p>

                <div class="services-card">
                    <ul class="services-list">
                        <li class="service-item">
                            <a href="#" class="service-link">
                                <div class="service-icon"><i data-lucide="graduation-cap"></i></div>
                                <div class="service-info">
                                    <span class="service-name">Préinscription Obligatoire</span>
                                    <span class="service-desc">Accès au formulaire de préinscription pour le lycée.</span>
                                </div>
                            </a>
                        </li>
                        <li class="service-item">
                            <a href="https://massarservice.men.gov.ma/moutamadris/Account
                            " target="_blank" class="service-link">
                                <div class="service-icon"><i data-lucide="computer"></i></div>
                                <div class="service-info">
                                    <span class="service-name">Espace Moutamadris (Massar)</span>
                                    <span class="service-desc">Suivi des notes, absences et bulletins scolaires.</span>
                                </div>
                            </a>
                        </li>
                        <li class="service-item">
                            <a href="https://massarservice.men.gov.ma/waliye/Account" target="_blank" class="service-link">
                                <div class="service-icon"><i data-lucide="users"></i></div>
                                <div class="service-info">
                                    <span class="service-name">Espace Parents (Massar)</span>
                                    <span class="service-desc">Consultation des résultats et scolarité par les tuteurs.</span>
                                </div>
                            </a>
                        </li>
                        <li class="service-item">
                            <a href="http://www.tawjih.ma" target="_blank" class="service-link">
                                <div class="service-icon"><i data-lucide="book-open"></i></div>
                                <div class="service-info">
                                    <span class="service-name">Portail Tawjih</span>
                                    <span class="service-desc">Plateforme d'orientation scolaire post-bac.</span>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endsection
