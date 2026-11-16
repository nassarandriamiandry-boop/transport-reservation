<x-dash-layout>

<style>

    .chauffeur-form-page {
        padding: 10px 0;
        max-width: 1000px;
    }

    .page-header {
        margin-bottom: 25px;
    }

    .page-header h2 {
        font-weight: 700;
        margin-bottom: 5px;
        color: #172554;
    }

    .page-header p {
        margin: 0;
        color: #6b7280;
    }

    .form-card {
        background: white;
        border-radius: 18px;
        box-shadow: 0 5px 20px rgba(0,0,0,.08);
        padding: 30px;
    }

    .form-section {
        margin-bottom: 30px;
    }

    .form-section h5 {
        color: #172554;
        font-weight: 700;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 1px solid #e5e7eb;
    }

    .form-label {
        font-weight: 600;
        color: #334155;
        margin-bottom: 8px;
    }

    .form-control,
    .form-select {
        border: 1px solid #d1d5db;
        border-radius: 10px;
        padding: 12px 14px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37,99,235,.12);
    }

    .photo-preview {
        width: 120px;
        height: 120px;
        border-radius: 15px;
        object-fit: cover;
        display: none;
        margin-top: 15px;
        border: 3px solid #e5e7eb;
    }

    .btn-save {
        background: #2563eb;
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 10px;
        font-weight: 600;
        transition: .2s;
    }

    .btn-save:hover {
        background: #1d4ed8;
        color: white;
    }

    .btn-cancel {
        background: #f1f5f9;
        color: #475569;
        text-decoration: none;
        padding: 12px 25px;
        border-radius: 10px;
        font-weight: 600;
        transition: .2s;
    }

    .btn-cancel:hover {
        background: #e2e8f0;
        color: #172554;
    }

    .invalid-feedback {
        display: block;
    }

    @media (max-width: 576px) {

        .form-card {
            padding: 20px;
            border-radius: 12px;
        }

        .form-actions {
            display: flex;
            flex-direction: column-reverse;
            gap: 10px;
        }

        .btn-save,
        .btn-cancel {
            width: 100%;
            text-align: center;
        }

    }

</style>


<div class="container-fluid chauffeur-form-page">

    <div class="page-header">

        <h2>
            Ajouter un chauffeur
        </h2>

        <p>
            Remplissez les informations du nouveau chauffeur.
        </p>

    </div>


    <div class="form-card">

        <form
            action="{{ route('admin.chauffeurs.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf


            <div class="form-section">

                <h5>
                    <i class="fas fa-user"></i>
                    Informations personnelles
                </h5>


                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Nom
                        </label>

                        <input
                            type="text"
                            name="nom"
                            value="{{ old('nom') }}"
                            class="form-control @error('nom') is-invalid @enderror"
                            placeholder="Entrez le nom"
                        >

                        @error('nom')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Prénom
                        </label>

                        <input
                            type="text"
                            name="prenom"
                            value="{{ old('prenom') }}"
                            class="form-control @error('prenom') is-invalid @enderror"
                            placeholder="Entrez le prénom"
                        >

                        @error('prenom')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Téléphone
                        </label>

                        <input
                            type="text"
                            name="telephone"
                            value="{{ old('telephone') }}"
                            class="form-control @error('telephone') is-invalid @enderror"
                            placeholder="Ex: 034 00 000 00"
                        >

                        @error('telephone')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Email
                        </label>

                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="exemple@email.com"
                        >

                        @error('email')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Date de naissance
                        </label>

                        <input
                            type="date"
                            name="date_naissance"
                            value="{{ old('date_naissance') }}"
                            class="form-control @error('date_naissance') is-invalid @enderror"
                        >

                        @error('date_naissance')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Statut
                        </label>

                        <select
                            name="statut"
                            class="form-select @error('statut') is-invalid @enderror"
                        >

                            <option value="">
                                Sélectionnez un statut
                            </option>

                            <option
                                value="disponible"
                                {{ old('statut') == 'disponible' ? 'selected' : '' }}
                            >
                                Disponible
                            </option>

                            <option
                                value="en_course"
                                {{ old('statut') == 'en_course' ? 'selected' : '' }}
                            >
                                En course
                            </option>

                            <option
                                value="indisponible"
                                {{ old('statut') == 'indisponible' ? 'selected' : '' }}
                            >
                                Indisponible
                            </option>

                        </select>

                        @error('statut')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                </div>

            </div>


            <div class="form-section">

                <h5>
                    <i class="fas fa-id-card"></i>
                    Informations du permis
                </h5>


                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Numéro de permis
                        </label>

                        <input
                            type="text"
                            name="numero_permis"
                            value="{{ old('numero_permis') }}"
                            class="form-control @error('numero_permis') is-invalid @enderror"
                            placeholder="Entrez le numéro du permis"
                        >

                        @error('numero_permis')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                </div>

            </div>


            <div class="form-section">

                <h5>
                    <i class="fas fa-map-marker-alt"></i>
                    Adresse
                </h5>


                <div class="row">

                    <div class="col-12 mb-3">

                        <label class="form-label">
                            Adresse
                        </label>

                        <textarea
                            name="adresse"
                            rows="3"
                            class="form-control @error('adresse') is-invalid @enderror"
                            placeholder="Entrez l'adresse du chauffeur"
                        >{{ old('adresse') }}</textarea>

                        @error('adresse')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                </div>

            </div>


            <div class="form-section">

                <h5>
                    <i class="fas fa-camera"></i>
                    Photo
                </h5>


                <div class="mb-3">

                    <label class="form-label">
                        Photo du chauffeur
                    </label>

                    <input
                        type="file"
                        name="photo"
                        id="photo"
                        accept="image/*"
                        class="form-control @error('photo') is-invalid @enderror"
                    >

                    @error('photo')

                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>

                    @enderror


                    <img
                        id="preview"
                        class="photo-preview"
                        alt="Aperçu"
                    >

                </div>

            </div>


            <div class="form-actions d-flex gap-2">

                <a
                    href="{{ route('admin.chauffeurs.index') }}"
                    class="btn-cancel"
                >

                    <i class="fas fa-arrow-left"></i>
                    Annuler

                </a>


                <button
                    type="submit"
                    class="btn-save"
                >

                    <i class="fas fa-save"></i>
                    Enregistrer le chauffeur

                </button>

            </div>

        </form>

    </div>

</div>


<script>

    document
        .getElementById('photo')
        .addEventListener('change', function(event) {

            const preview =
                document.getElementById('preview');

            const file =
                event.target.files[0];

            if (file) {

                preview.src =
                    URL.createObjectURL(file);

                preview.style.display =
                    'block';

            }

        });

</script>

</x-dash-layout>
