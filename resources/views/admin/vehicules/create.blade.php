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

    .photo-preview {
        width: 130px;
        height: 100px;
        border-radius: 12px;
        border: 2px dashed #cbd5e1;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        font-size: 35px;
        overflow: hidden;
    }

    .photo-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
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

    .btn-save {
        border: none;
        padding: 11px 22px;
        border-radius: 10px;
        background: #2563eb;
        color: white;
        font-weight: 600;
    }

    .btn-save:hover {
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
        .btn-save {
            text-align: center;
            width: 100%;
        }
    }
</style>


<div class="container-fluid form-page">

    <div class="page-header">

        <h2>
            <i class="fas fa-plus-circle"></i>
            Ajouter un véhicule
        </h2>

        <p>
            Ajoutez un nouveau véhicule à votre flotte.
        </p>

    </div>


    <div class="form-card">

        <form
            action="{{ route('admin.vehicules.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >

            @csrf


            <div class="row">

                <div class="col-md-6 mb-3">

                    <label class="form-label">
                        Marque
                    </label>

                    <input
                        type="text"
                        name="marque"
                        class="form-control @error('marque') is-invalid @enderror"
                        value="{{ old('marque') }}"
                        placeholder="Ex: Mercedes-Benz"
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
                        value="{{ old('modele') }}"
                        placeholder="Ex: Sprinter"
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
                        value="{{ old('immatriculation') }}"
                        placeholder="Ex: 1234 TAA"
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
                        value="{{ old('nombre_places') }}"
                        placeholder="Ex: 18"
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
                        value="{{ old('couleur') }}"
                        placeholder="Ex: Blanc"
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

                        <option value="disponible" {{ old('statut') === 'disponible' ? 'selected' : '' }}>
                            Disponible
                        </option>

                        <option value="en_service" {{ old('statut') === 'en_service' ? 'selected' : '' }}>
                            En service
                        </option>

                        <option value="maintenance" {{ old('statut') === 'maintenance' ? 'selected' : '' }}>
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
                        Photo du véhicule
                    </label>

                    <input
                        type="file"
                        name="photo"
                        class="form-control @error('photo') is-invalid @enderror"
                        accept="image/*"
                    >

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
                    class="btn-save"
                >
                    <i class="fas fa-save"></i>
                    Enregistrer le véhicule
                </button>

            </div>

        </form>

    </div>

</div>

</x-dash-layout>
