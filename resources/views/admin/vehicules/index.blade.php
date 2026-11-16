<x-dash-layout>
<style>
    .vehicule-page {
        padding: 10px 0;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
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

    .btn-add {
        background: #2563eb;
        color: white;
        padding: 11px 18px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        white-space: nowrap;
        transition: .3s;
    }

    .btn-add:hover {
        background: #1d4ed8;
        color: white;
    }

    .vehicule-card {
        background: white;
        border-radius: 18px;
        box-shadow: 0 5px 20px rgba(0,0,0,.08);
        overflow: hidden;
    }

    .vehicule-card .card-header {
        background: white;
        padding: 20px 25px;
        border-bottom: 1px solid #eee;
    }

    .vehicule-card .card-header h5 {
        margin: 0;
        font-weight: 700;
        color: #172554;
    }

    .table {
        margin-bottom: 0;
    }

    .table thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 13px;
        text-transform: uppercase;
        white-space: nowrap;
        padding: 16px;
    }

    .table tbody td {
        padding: 15px 16px;
        vertical-align: middle;
    }

    .table tbody tr:hover {
        background: #f8fafc;
    }

    .vehicule-photo {
        width: 55px;
        height: 55px;
        border-radius: 10px;
        object-fit: cover;
    }

    .vehicule-avatar {
        width: 55px;
        height: 55px;
        border-radius: 10px;
        background: #dbeafe;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }

    .vehicule-name {
        font-weight: 700;
        color: #172554;
    }

    .immatriculation {
        font-weight: 600;
        color: #475569;
    }

    .status-badge {
        display: inline-block;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status-disponible {
        background: #d1e7dd;
        color: #0f5132;
    }

    .status-service {
        background: #fff3cd;
        color: #856404;
    }

    .status-maintenance {
        background: #f8d7da;
        color: #842029;
    }

    .action-buttons {
        display: flex;
        gap: 7px;
    }

    .btn-action {
        border: none;
        padding: 8px 10px;
        border-radius: 8px;
        text-decoration: none;
        cursor: pointer;
        transition: .2s;
    }

    .btn-show {
        background: #dbeafe;
        color: #2563eb;
    }

    .btn-edit {
        background: #fef3c7;
        color: #b45309;
    }

    .btn-delete {
        background: #fee2e2;
        color: #dc2626;
    }

    .btn-action:hover {
        transform: translateY(-2px);
    }

    .empty-box {
        padding: 60px 20px;
        text-align: center;
        color: #64748b;
    }

    .empty-box i {
        font-size: 45px;
        margin-bottom: 15px;
        color: #2563eb;
    }

    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .vehicule-card {
            border-radius: 12px;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        table {
            min-width: 900px;
        }
    }

    @media (max-width: 576px) {
        .vehicule-page {
            padding: 0;
        }
    }
</style>


<div class="container-fluid vehicule-page">

    <div class="page-header">

        <div>
            <h2>Gestion des véhicules</h2>

            <p>
                Consultez et gérez tous les véhicules.
            </p>
        </div>

        <a
            href="{{ route('admin.vehicules.create') }}"
            class="btn-add"
        >
            <i class="fas fa-plus"></i>
            Ajouter un véhicule
        </a>

    </div>


    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button
                type="button"
                class="btn-close"
                data-bs-dismiss="alert"
            ></button>
        </div>

    @endif


    @if($vehicules->count() > 0)

        <div class="vehicule-card">

            <div class="card-header">
                <h5>
                    Liste des véhicules
                    ({{ $vehicules->count() }})
                </h5>
            </div>


            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>
                            <th>Photo</th>
                            <th>Véhicule</th>
                            <th>Immatriculation</th>
                            <th>Places</th>
                            <th>Couleur</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>

                    </thead>


                    <tbody>

                        @foreach($vehicules as $vehicule)

                            <tr>

                                <td>

                                    @if($vehicule->photo)

                                        <img
                                            src="{{ asset('storage/' . $vehicule->photo) }}"
                                            alt="{{ $vehicule->marque }}"
                                            class="vehicule-photo"
                                        >

                                    @else

                                        <div class="vehicule-avatar">
                                            <i class="fas fa-car"></i>
                                        </div>

                                    @endif

                                </td>


                                <td>

                                    <div class="vehicule-name">
                                        {{ $vehicule->marque }}
                                        {{ $vehicule->modele }}
                                    </div>

                                </td>


                                <td>
                                    <span class="immatriculation">
                                        {{ $vehicule->immatriculation }}
                                    </span>
                                </td>


                                <td>
                                    {{ $vehicule->nombre_places }}
                                </td>


                                <td>
                                    {{ $vehicule->couleur ?? '-' }}
                                </td>


                                <td>

                                    @if($vehicule->statut === 'disponible')

                                        <span class="status-badge status-disponible">
                                            Disponible
                                        </span>

                                    @elseif($vehicule->statut === 'en_service')

                                        <span class="status-badge status-service">
                                            En service
                                        </span>

                                    @else

                                        <span class="status-badge status-maintenance">
                                            Maintenance
                                        </span>

                                    @endif

                                </td>


                                <td>

                                    <div class="action-buttons">

                                        <a
                                            href="{{ route('admin.vehicules.show', $vehicule->id) }}"
                                            class="btn-action btn-show"
                                            title="Voir détails"
                                        >
                                            <i class="fas fa-eye"></i>
                                        </a>


                                        <a
                                            href="{{ route('admin.vehicules.edit', $vehicule->id) }}"
                                            class="btn-action btn-edit"
                                            title="Modifier"
                                        >
                                            <i class="fas fa-pen"></i>
                                        </a>


                                        <form
                                            action="{{ route('admin.vehicules.destroy', $vehicule->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Voulez-vous vraiment supprimer ce véhicule ?')"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn-action btn-delete"
                                                title="Supprimer"
                                            >
                                                <i class="fas fa-trash"></i>
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    @else

        <div class="vehicule-card">

            <div class="empty-box">

                <i class="fas fa-car"></i>

                <h5>
                    Aucun véhicule
                </h5>

                <p>
                    Aucun véhicule n'a encore été ajouté.
                </p>

            </div>

        </div>

    @endif

</div>

</x-dash-layout>
