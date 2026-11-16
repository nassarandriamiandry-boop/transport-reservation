<x-dash-layout>
<style>
    .form-page {
        max-width: 900px;
        margin: 10px auto;
    }

    .page-header {
        margin-bottom: 25px;
    }

    .page-header h2 {
        color: #172554;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .page-header p {
        color: #64748b;
        margin: 0;
    }

    .form-card {
        background: white;
        border-radius: 18px;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(0,0,0,.08);
    }

    .form-label {
        font-weight: 600;
        color: #334155;
        margin-bottom: 8px;
    }

    .form-control,
    .form-select {
        border-radius: 10px;
        padding: 12px 14px;
        border: 1px solid #dbe1ea;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 .2rem rgba(37,99,235,.15);
    }

    .current-photo {
        margin-bottom: 15px;
    }

    .current-photo img {
        width: 180px;
        height: 130px;
        object-fit: cover;
        border-radius: 12px;
    }

    .form-actions {
        margin-top: 30px;
        display: flex;
        gap: 12px;
        justify-content: flex-end;
    }

    .btn-cancel {
        padding: 11px 20px;
        border-radius: 10px;
        text-decoration: none;
        color: #475569;
        background: #f1f5f9;
        font-weight: 600;
    }

    .btn-update {
        border: none;
        padding: 11px 22px;
        border-radius: 10px;
        background: #2563eb;
        color: white;
        font-weight: 600;
    }

    .btn-update:hover {
        background: #1d4ed8;
    }

    @media (max-width: 576px) {
        .form-card {
            padding: 20px;
        }

        .form-actions {
            flex-direction: column-reverse;
        }

        .btn-cancel,
        .btn-update {
            width: 100%;
            text-align: center;
        }
    }
</style>


<div class="container-fluid form-page">

    <div class="page-header">

        <h2>
            <i class="fas fa-pen"></i>
            Modifier le véhicule
        </h2>

        <p>
            Modifiez les informations du véhicule.
        </p>

    </div>


    <div class="form-card">

        <form
            action="{{ route('admin.vehicules.update', $vehicule->id) }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf
            @method('PUT')


            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Marque
                    </label>

                    <input
                        type="text"
                        name="marque"
                        class="form-control @error('marque') is-invalid @enderror"
                        value="{{ old('marque', $vehicule->marque) }}"
                    >

                    @error('marque')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Modèle
                    </label>

                    <input
                        type="text"
                        name="modele"
                        class="form-control @error('modele') is-invalid @enderror"
                        value="{{ old('modele', $vehicule->modele) }}"
                    >

                    @error('modele')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Immatriculation
                    </label>

                    <input
                        type="text"
                        name="immatriculation"
                        class="form-control @error('immatriculation') is-invalid @enderror"
                        value="{{ old('immatriculation', $vehicule->immatriculation) }}"
                    >

                    @error('immatriculation')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Nombre de places
                    </label>

                    <input
                        type="number"
                        name="nombre_places"
                        min="1"
                        class="form-control @error('nombre_places') is-invalid @enderror"
                        value="{{ old('nombre_places', $vehicule->nombre_places) }}"
                    >

                    @error('nombre_places')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Couleur
                    </label>

                    <input
                        type="text"
                        name="couleur"
                        class="form-control @error('couleur') is-invalid @enderror"
                        value="{{ old('couleur', $vehicule->couleur) }}"
                    >

                    @error('couleur')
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

                        <option value="disponible" {{ old('statut', $vehicule->statut) === 'disponible' ? 'selected' : '' }}>
                            Disponible
                        </option>

                        <option value="en_service" {{ old('statut', $vehicule->statut) === 'en_service' ? 'selected' : '' }}>
                            En service
                        </option>

                        <option value="maintenance" {{ old('statut', $vehicule->statut) === 'maintenance' ? 'selected' : '' }}>
                            Maintenance
                        </option>

                    </select>

                    @error('statut')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="col-12 mb-3">

                    <label class="form-label">
                        Photo actuelle
                    </label>

                    @if($vehicule->photo)

                        <div class="current-photo">
                            <img
                                src="{{ asset('storage/' . $vehicule->photo) }}"
                                alt="{{ $vehicule->marque }}"
                            >
                        </div>

                    @else

                        <p class="text-muted">
                            Aucune photo enregistrée.
                        </p>

                    @endif

                </div>


                <div class="col-12 mb-3">

                    <label class="form-label">
                        Nouvelle photo
                    </label>

                    <input
                        type="file"
                        name="photo"
                        class="form-control @error('photo') is-invalid @enderror"
                        accept="image/*"
                    >

                    <small class="text-muted">
                        Laissez vide pour conserver la photo actuelle.
                    </small>

                    @error('photo')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

            </div>


            <div class="form-actions">

                <a
                    href="{{ route('admin.vehicules.index') }}"
                    class="btn-cancel"
                >
                    <i class="fas fa-arrow-left"></i>
                    Annuler
                </a>


                <button
                    type="submit"
                    class="btn-update"
                >
                    <i class="fas fa-save"></i>
                    Enregistrer les modifications
                </button>

            </div>

        </form>

    </div>

</div>

</x-dash-layout>
