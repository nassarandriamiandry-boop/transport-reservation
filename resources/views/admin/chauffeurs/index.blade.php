<x-dash-layout>
<style>

    .chauffeur-page {
        padding: 10px 0;
        width: 100%;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        gap: 15px;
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
        transition: .2s;
    }

    .btn-add:hover {
        background: #1d4ed8;
        color: white;
    }

    .chauffeur-card {
        background: white;
        border-radius: 18px;
        box-shadow: 0 5px 20px rgba(0,0,0,.08);
        overflow: hidden;
    }

    .card-header-custom {
        padding: 20px 25px;
        border-bottom: 1px solid #e5e7eb;
    }

    .card-header-custom h5 {
        margin: 0;
        color: #172554;
        font-weight: 700;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .table {
        margin-bottom: 0;
        white-space: nowrap;
    }

    .table thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 13px;
        text-transform: uppercase;
        padding: 16px;
    }

    .table tbody td {
        padding: 15px 16px;
        vertical-align: middle;
    }

    .chauffeur-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .chauffeur-photo {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        object-fit: cover;
    }

    .chauffeur-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: #dbeafe;
        color: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 18px;
    }

    .chauffeur-name {
        font-weight: 700;
        color: #172554;
    }

    .chauffeur-phone {
        font-size: 13px;
        color: #64748b;
    }

    .status-badge {
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-disponible {
        background: #d1e7dd;
        color: #0f5132;
    }

    .status-course {
        background: #fff3cd;
        color: #856404;
    }

    .status-indisponible {
        background: #f8d7da;
        color: #842029;
    }

    .action-buttons {
        display: flex;
        gap: 7px;
    }

    .btn-action {
        width: 35px;
        height: 35px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        border: none;
        cursor: pointer;
    }

    .btn-show {
        background: #dbeafe;
        color: #2563eb;
    }

    .btn-edit {
        background: #fff3cd;
        color: #d97706;
    }

    .btn-delete {
        background: #fee2e2;
        color: #dc2626;
    }

    .empty-box {
        text-align: center;
        padding: 50px 20px;
        color: #64748b;
    }

    .empty-box i {
        font-size: 50px;
        margin-bottom: 15px;
        color: #94a3b8;
    }

    @media (max-width: 768px) {

        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .container-fluid chauffeur-page {
            overflow: hidden;
        }

        .btn-add {
            width: 100%;
            text-align: center;
        }

        .chauffeur-card {
            border-radius: 12px;
        }

        .table {
            min-width: 950px;
        }

    }

    @media (max-width: 576px) {

        .page-header h2 {
            font-size: 21px;
        }

        .page-header p {
            font-size: 13px;
        }

        .container-fluid chauffeur-page {
            text-overflow: 12rem;
        }

    }

</style>


<div class="container-fluid chauffeur-page">


    <div class="page-header">

        <div>

            <h2>
                Gestion des chauffeurs
            </h2>

            <p>
                Consultez et gérez les chauffeurs.
            </p>

        </div>


        <a
            href="{{ route('admin.chauffeurs.create') }}"
            class="btn-add"
        >

            <i class="fas fa-plus"></i>
            Ajouter un chauffeur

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


    @if($chauffeurs->count() > 0)


        <div class="chauffeur-card">


            <div class="card-header-custom">

                <h5>

                    Liste des chauffeurs

                    <span class="text-muted">

                        ({{ $chauffeurs->count() }})

                    </span>

                </h5>

            </div>


            <div class="table-responsive">


                <table class="table table-hover align-middle">


                    <thead>

                        <tr>

                            <th>Chauffeur</th>

                            <th>Téléphone</th>

                            <th>Email</th>

                            <th>N° Permis</th>

                            <th>Statut</th>

                            <th>Actions</th>

                        </tr>

                    </thead>


                    <tbody>


                        @foreach($chauffeurs as $chauffeur)


                            <tr>


                                <td>


                                    <div class="chauffeur-info">


                                        @if($chauffeur->photo)


                                            <img
                                                src="{{ asset('storage/' . $chauffeur->photo) }}"
                                                class="chauffeur-photo"
                                                alt="{{ $chauffeur->nom }}"
                                            >


                                        @else


                                            <div class="chauffeur-avatar">

                                                {{ strtoupper(substr($chauffeur->nom, 0, 1)) }}

                                            </div>


                                        @endif


                                        <div>


                                            <div class="chauffeur-name">

                                                {{ $chauffeur->nom }}

                                                {{ $chauffeur->prenom }}

                                            </div>


                                        </div>


                                    </div>


                                </td>


                                <td>

                                    {{ $chauffeur->telephone }}

                                </td>


                                <td>

                                    {{ $chauffeur->email ?? '-' }}

                                </td>


                                <td>

                                    {{ $chauffeur->numero_permis }}

                                </td>


                                <td>


                                    @if($chauffeur->statut === 'disponible')


                                        <span class="status-badge status-disponible">

                                            Disponible

                                        </span>


                                    @elseif($chauffeur->statut === 'en_course')


                                        <span class="status-badge status-course">

                                            En course

                                        </span>


                                    @else


                                        <span class="status-badge status-indisponible">

                                            Indisponible

                                        </span>


                                    @endif


                                </td>


                                <td>


                                    <div class="action-buttons">


                                        <a
                                            href="{{ route('admin.chauffeurs.show', $chauffeur->id) }}"
                                            class="btn-action btn-show"
                                            title="Voir"
                                        >

                                            <i class="fas fa-eye"></i>

                                        </a>


                                        <a
                                            href="{{ route('admin.chauffeurs.edit', $chauffeur->id) }}"
                                            class="btn-action btn-edit"
                                            title="Modifier"
                                        >

                                            <i class="fas fa-pen"></i>

                                        </a>


                                        <form
                                            action="{{ route('admin.chauffeurs.destroy', $chauffeur->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Voulez-vous vraiment supprimer ce chauffeur ?')"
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


        <div class="chauffeur-card">


            <div class="empty-box">


                <i class="fas fa-user-tie"></i>


                <h5>
                    Aucun chauffeur
                </h5>


                <p>
                    Aucun chauffeur n'a encore été ajouté.
                </p>


                <a
                    href="{{ route('admin.chauffeurs.create') }}"
                    class="btn-add d-inline-block"
                >

                    <i class="fas fa-plus"></i>
                    Ajouter un chauffeur

                </a>


            </div>


        </div>


    @endif


</div>

</x-dash-layout>
