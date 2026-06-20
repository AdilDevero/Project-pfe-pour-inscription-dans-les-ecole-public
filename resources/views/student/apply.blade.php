@extends('layouts.app')

@section('title', $profile ? 'Modifier ma préinscription' : 'Nouvelle préinscription')

@section('content')
<div class="container section-padding">
    <div style="max-width: 900px; margin: 0 auto;">
        
        <div style="text-align: center; margin-bottom: 40px;">
            <h1 style="font-size: 2.2rem; color: var(--primary);">Formulaire de Préinscription</h1>
            <p style="color: var(--text-muted);">Veuillez renseigner soigneusement toutes les informations demandées et joindre les documents requis.</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Attention !</strong> Veuillez corriger les erreurs suivantes dans le formulaire :
                <ul style="margin-top: 8px; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Steps Progress Bar -->
        <div class="form-steps">
            <div class="step-indicator active" id="step-ind-1">
                <div class="step-circle">1</div>
                <span class="step-label">Personnel</span>
            </div>
            <div class="step-indicator" id="step-ind-2">
                <div class="step-circle">2</div>
                <span class="step-label">Parents</span>
            </div>
            <div class="step-indicator" id="step-ind-3">
                <div class="step-circle">3</div>
                <span class="step-label">Scolarité</span>
            </div>
            <div class="step-indicator" id="step-ind-4">
                <div class="step-circle">4</div>
                <span class="step-label">Documents</span>
            </div>
        </div>

        <form action="{{ route('student.apply.submit') }}" method="POST" enctype="multipart/form-data" id="enrollment-form">
            @csrf
            
            <!-- STEP 1: Personal Information -->
            <div class="form-step-content active" id="step-content-1">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Informations Personnelles de l'Étudiant</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="first_name">Prénom (En Français)</label>
                                <input type="text" name="first_name" id="first_name" class="input-control" value="{{ old('first_name', $profile->first_name ?? '') }}" required>
                            </div>
                            <div class="form-group">
                                <label for="last_name">Nom (En Français)</label>
                                <input type="text" name="last_name" id="last_name" class="input-control" value="{{ old('last_name', $profile->last_name ?? '') }}" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="first_name_ar" class="label-ar">الاسم الشخصي (بالعربية)</label>
                                <input type="text" name="first_name_ar" id="first_name_ar" class="input-control rtl" value="{{ old('first_name_ar', $profile->first_name_ar ?? '') }}" placeholder="مثال: ياسين">
                            </div>
                            <div class="form-group">
                                <label for="last_name_ar" class="label-ar">الاسم العائلي (بالعربية)</label>
                                <input type="text" name="last_name_ar" id="last_name_ar" class="input-control rtl" value="{{ old('last_name_ar', $profile->last_name_ar ?? '') }}" placeholder="مثال: بلكاسم">
                            </div>
                        </div>

                        <div class="form-row-3">
                            <div class="form-group">
                                <label for="cin">N&deg; CIN (Étudiant)</label>
                                <input type="text" name="cin" id="cin" class="input-control" value="{{ old('cin', $profile->cin ?? '') }}" placeholder="Optionnel si mineur">
                            </div>
                            <div class="form-group">
                                <label for="birth_date">Date de Naissance</label>
                                <input type="date" name="birth_date" id="birth_date" class="input-control" value="{{ old('birth_date', $profile->birth_date ?? '') }}" required>
                            </div>
                            <div class="form-group">
                                <label for="birth_place">Lieu de Naissance</label>
                                <input type="text" name="birth_place" id="birth_place" class="input-control" value="{{ old('birth_place', $profile->birth_place ?? '') }}" placeholder="Ex: Casablanca" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone">N&deg; Téléphone</label>
                                <input type="tel" name="phone" id="phone" class="input-control" value="{{ old('phone', $profile->phone ?? '') }}" placeholder="Ex: 0612345678" required>
                            </div>
                            <div class="form-group">
                                <label for="city">Ville de Résidence</label>
                                <input type="text" name="city" id="city" class="input-control" value="{{ old('city', $profile->city ?? '') }}" placeholder="Ex: Casablanca" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="address">Adresse Résidentielle Complète</label>
                            <textarea name="address" id="address" class="input-control" rows="3" style="resize:vertical;" required>{{ old('address', $profile->address ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
                
                <div style="display: flex; justify-content: flex-end;">
                    <button type="button" class="btn btn-primary" onclick="nextStep(2)">
                        Suivant <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
                    </button>
                </div>
            </div>

            <!-- STEP 2: Parent / Guardian Information -->
            <div class="form-step-content" id="step-content-2">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Informations du Parent ou Tuteur Légal</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="guardian_name">Nom Complet du Tuteur</label>
                                <input type="text" name="guardian_name" id="guardian_name" class="input-control" value="{{ old('guardian_name', $profile->guardian_name ?? '') }}" placeholder="Nom et prénom du tuteur" required>
                            </div>
                            <div class="form-group">
                                <label for="guardian_relation">Lien de Parenté</label>
                                <select name="guardian_relation" id="guardian_relation" class="input-control" required>
                                    <option value="">Sélectionnez...</option>
                                    <option value="Père" {{ old('guardian_relation', $profile->guardian_relation ?? '') === 'Père' ? 'selected' : '' }}>Père</option>
                                    <option value="Mère" {{ old('guardian_relation', $profile->guardian_relation ?? '') === 'Mère' ? 'selected' : '' }}>Mère</option>
                                    <option value="Tuteur" {{ old('guardian_relation', $profile->guardian_relation ?? '') === 'Tuteur' ? 'selected' : '' }}>Tuteur légal</option>
                                    <option value="Autre" {{ old('guardian_relation', $profile->guardian_relation ?? '') === 'Autre' ? 'selected' : '' }}>Autre</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="guardian_cin">N&deg; CIN du Tuteur</label>
                                <input type="text" name="guardian_cin" id="guardian_cin" class="input-control" value="{{ old('guardian_cin', $profile->guardian_cin ?? '') }}" placeholder="Ex: BK123456" required>
                            </div>
                            <div class="form-group">
                                <label for="guardian_phone">N&deg; Téléphone du Tuteur</label>
                                <input type="tel" name="guardian_phone" id="guardian_phone" class="input-control" value="{{ old('guardian_phone', $profile->guardian_phone ?? '') }}" placeholder="Ex: 0698765432" required>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div style="display: flex; justify-content: space-between;">
                    <button type="button" class="btn btn-secondary" onclick="prevStep(1)">
                        <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Précédent
                    </button>
                    <button type="button" class="btn btn-primary" onclick="nextStep(3)">
                        Suivant <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
                    </button>
                </div>
            </div>

            <!-- STEP 3: Academic Information -->
            <div class="form-step-content" id="step-content-3">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Cursus Scolaire & Filiation Demandée</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="massar_code">Code Massar (CNE)</label>
                                <input type="text" name="massar_code" id="massar_code" class="input-control" value="{{ old('massar_code', $profile->massar_code ?? '') }}" placeholder="Ex: K132489506" required>
                            </div>
                            <div class="form-group">
                                <label for="chosen_track">Filière Demandée</label>
                                <select name="chosen_track" id="chosen_track" class="input-control" required>
                                    <option value="">Sélectionnez une filière...</option>
                                    @foreach($tracks as $track)
                                        <option value="{{ $track }}" {{ old('chosen_track', $profile->chosen_track ?? '') === $track ? 'selected' : '' }}>{{ $track }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-row-3">
                            <div class="form-group">
                                <label for="previous_school">Établissement d'Origine</label>
                                <input type="text" name="previous_school" id="previous_school" class="input-control" value="{{ old('previous_school', $profile->previous_school ?? '') }}" placeholder="Nom de votre lycée" required>
                            </div>
                            <div class="form-group">
                                <label for="bac_year">Année du section précedente</label>
                                <input type="number" name="bac_year" id="bac_year" class="input-control" value="{{ old('bac_year', $profile->bac_year ?? date('Y')) }}" required>
                            </div>
                            <div class="form-group">
                                <label for="bac_grade">Moyenne Générale du l'année precedente</label>
                                <input type="number" step="0.01" name="bac_grade" id="bac_grade" class="input-control" value="{{ old('bac_grade', $profile->bac_grade ?? '') }}" placeholder="Ex: 14.50" required>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div style="display: flex; justify-content: space-between;">
                    <button type="button" class="btn btn-secondary" onclick="prevStep(2)">
                        <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Précédent
                    </button>
                    <button type="button" class="btn btn-primary" onclick="nextStep(4)">
                        Suivant <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
                    </button>
                </div>
            </div>

            <!-- STEP 4: Document Uploads -->
            <div class="form-step-content" id="step-content-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Pièces Jointes Obligatoires (Format Image ou PDF - Max 2Mo)</h3>
                    </div>
                    <div class="card-body">
                        
                        @if($profile)
                            <div class="alert alert-warning" style="margin-bottom: 20px;">
                                <i data-lucide="info" style="width:18px;height:18px;vertical-align:middle;margin-right:5px;"></i> Vous avez déjà téléchargé des documents. Si vous ne souhaitez pas les remplacer, laissez ces champs vides.
                            </div>
                        @endif

                        <!-- Photo -->
                        <div class="form-group" style="margin-bottom: 24px;">
                            <label>1. Photo d'identité (Récente)</label>
                            <div class="file-upload-wrapper">
                                <input type="file" name="photo" class="file-upload-input" onchange="fileSelected(this)">
                                <div class="file-upload-icon"><i data-lucide="image"></i></div>
                                <span class="file-upload-text">Glissez-déposez ou cliquez pour choisir l'image</span>
                                <span class="file-upload-hint">Formats autorisés: PNG, JPG, JPEG (Max 2Mo)</span>
                            </div>
                            <div class="file-selected-name" style="margin-top:5px; font-weight:600; color:var(--primary); font-size:0.85rem;"></div>
                        </div>

                        <!-- Birth Certificate -->
                        <div class="form-group" style="margin-bottom: 24px;">
                            <label>2. Extrait d'Acte de Naissance</label>
                            <div class="file-upload-wrapper">
                                <input type="file" name="birth_certificate" class="file-upload-input" onchange="fileSelected(this)">
                                <div class="file-upload-icon"><i data-lucide="file-text"></i></div>
                                <span class="file-upload-text">Glissez-déposez ou cliquez pour choisir le fichier</span>
                                <span class="file-upload-hint">Formats autorisés: PDF, PNG, JPG (Max 2Mo)</span>
                            </div>
                            <div class="file-selected-name" style="margin-top:5px; font-weight:600; color:var(--primary); font-size:0.85rem;"></div>
                        </div>

                        <!-- CIN copy -->
                        <div class="form-group" style="margin-bottom: 24px;">
                            <label>3. Photocopie de la CIN (Étudiant ou Tuteur)</label>
                            <div class="file-upload-wrapper">
                                <input type="file" name="cin_copy" class="file-upload-input" onchange="fileSelected(this)">
                                <div class="file-upload-icon"><i data-lucide="credit-card"></i></div>
                                <span class="file-upload-text">Glissez-déposez ou cliquez pour choisir le fichier</span>
                                <span class="file-upload-hint">Formats autorisés: PDF, PNG, JPG (Max 2Mo)</span>
                            </div>
                            <div class="file-selected-name" style="margin-top:5px; font-weight:600; color:var(--primary); font-size:0.85rem;"></div>
                        </div>

                        <!-- Academic transcript -->
                        <div class="form-group" style="margin-bottom: 24px;">
                            <label>4. Relevé de Notes du l'anneé precedente / Attestation de réussite</label>
                            <div class="file-upload-wrapper">
                                <input type="file" name="academic_transcript" class="file-upload-input" onchange="fileSelected(this)">
                                <div class="file-upload-icon"><i data-lucide="award"></i></div>
                                <span class="file-upload-text">Glissez-déposez ou cliquez pour choisir le fichier</span>
                                <span class="file-upload-hint">Formats autorisés: PDF, PNG, JPG (Max 2Mo)</span>
                            </div>
                            <div class="file-selected-name" style="margin-top:5px; font-weight:600; color:var(--primary); font-size:0.85rem;"></div>
                        </div>
                    </div>
                </div>
                
                <div style="display: flex; justify-content: space-between;">
                    <button type="button" class="btn btn-secondary" onclick="prevStep(3)">
                        <i data-lucide="arrow-left" style="width:16px;height:16px;"></i> Précédent
                    </button>
                    <button type="submit" class="btn btn-primary" style="background-color: var(--success);">
                        <i data-lucide="send"></i> Soumettre mon dossier
                    </button>
                </div>
            </div>

        </form>

    </div>
</div>

<script>
    function nextStep(stepNum) {
        // Simple HTML5 Validation for active fields before transitioning
        const activeContainer = document.querySelector('.form-step-content.active');
        const inputs = activeContainer.querySelectorAll('input[required], select[required], textarea[required]');
        
        let isValid = true;
        inputs.forEach(input => {
            if(!input.checkValidity()) {
                input.reportValidity();
                isValid = false;
            }
        });

        if(!isValid) return;

        // Transition content tabs
        document.querySelectorAll('.form-step-content').forEach(el => el.classList.remove('active'));
        document.getElementById('step-content-' + stepNum).classList.add('active');

        // Update step navigation UI indicator classes
        for(let i = 1; i <= 4; i++) {
            const ind = document.getElementById('step-ind-' + i);
            if(i < stepNum) {
                ind.classList.remove('active');
                ind.classList.add('completed');
            } else if(i === stepNum) {
                ind.classList.add('active');
                ind.classList.remove('completed');
            } else {
                ind.classList.remove('active');
                ind.classList.remove('completed');
            }
        }
    }

    function prevStep(stepNum) {
        // Transition content tabs back
        document.querySelectorAll('.form-step-content').forEach(el => el.classList.remove('active'));
        document.getElementById('step-content-' + stepNum).classList.add('active');

        // Update step navigation UI indicators
        for(let i = 1; i <= 4; i++) {
            const ind = document.getElementById('step-ind-' + i);
            if(i < stepNum) {
                ind.classList.remove('active');
                ind.classList.add('completed');
            } else if(i === stepNum) {
                ind.classList.add('active');
                ind.classList.remove('completed');
            } else {
                ind.classList.remove('active');
                ind.classList.remove('completed');
            }
        }
    }

    function fileSelected(inputEl) {
        const wrapper = inputEl.closest('.form-group');
        const textLabel = wrapper.querySelector('.file-selected-name');
        if (inputEl.files && inputEl.files[0]) {
            textLabel.innerText = "Fichier sélectionné : " + inputEl.files[0].name;
            wrapper.querySelector('.file-upload-wrapper').style.borderColor = 'var(--success)';
        } else {
            textLabel.innerText = "";
            wrapper.querySelector('.file-upload-wrapper').style.borderColor = 'var(--border)';
        }
    }
</script>
@endsection
