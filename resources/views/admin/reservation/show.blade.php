<x-dash-layout>

    <div class="container-fluid py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h2 class="fw-bold mb-1">
                    Détail de la réservation
                </h2>

                <p class="text-muted mb-0">
                    Réservation #{{ $reservation->id }}
                </p>
            </div>

            <a href="{{ route('admin.reservations.index') }}"
               class="btn btn-outline-primary">
                ← Retour aux réservations
            </a>

        </div>


        <div class="row g-4">

            <div class="col-lg-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h5 class="fw-bold mb-0">
                            👤 Informations client
                        </h5>
                    </div>

                    <div class="card-body px-4">

                        <div class="mb-3">
                            <small class="text-muted">
                                Nom
                            </small>

                            <div class="fw-semibold">
                                {{ $reservation->user->name ?? 'Non renseigné' }}
                            </div>
                        </div>


                        <div class="mb-3">
                            <small class="text-muted">
                                Email
                            </small>

                            <div class="fw-semibold">
                                {{ $reservation->user->email ?? 'Non renseigné' }}
                            </div>
                        </div>


                        <div class="mb-3">
                            <small class="text-muted">
                                Téléphone
                            </small>

                            <div class="fw-semibold">
                                {{ $reservation->telephone ?? 'Non renseigné' }}
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            <div class="col-lg-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h5 class="fw-bold mb-0">
                            🚌 Informations trajet
                        </h5>
                    </div>

                    <div class="card-body px-4">

                        <div class="mb-3">
                            <small class="text-muted">
                                Départ
                            </small>

                            <div class="fw-semibold">
                                {{ $reservation->trajet->depart ?? '-' }}
                            </div>
                        </div>


                        <div class="mb-3">
                            <small class="text-muted">
                                Destination
                            </small>

                            <div class="fw-semibold">
                                {{ $reservation->trajet->destination ?? '-' }}
                            </div>
                        </div>


                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <small class="text-muted">
                                    Date de départ
                                </small>

                                <div class="fw-semibold">
                                    {{ $reservation->trajet->date_depart ?? '-' }}
                                </div>

                            </div>


                            <div class="col-md-6 mb-3">

                                <small class="text-muted">
                                    Heure de départ
                                </small>

                                <div class="fw-semibold">
                                    {{ $reservation->trajet->heure_depart ?? '-' }}
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <div class="col-lg-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h5 class="fw-bold mb-0">
                            🎫 Informations réservation
                        </h5>
                    </div>

                    <div class="card-body px-4">

                        <div class="mb-3">
                            <small class="text-muted">
                                Nombre de places
                            </small>

                            <div class="fw-semibold">
                                {{ $reservation->nombre_places ?? '-' }}
                            </div>
                        </div>


                        <div class="mb-3">
                            <small class="text-muted">
                                Places choisies
                            </small>

                            <div class="fw-semibold">
                                {{ $reservation->places ?? '-' }}
                            </div>
                        </div>


                        <div class="mb-3">
                            <small class="text-muted">
                                Assurance
                            </small>

                            <div>

                                @if($reservation->assurance)
                                    <span class="badge bg-success">
                                        Oui
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        Non
                                    </span>
                                @endif

                            </div>

                        </div>


                        <div class="mb-3">
                            <small class="text-muted">
                                Bagage
                            </small>

                            <div>

                                @if($reservation->bagage)
                                    <span class="badge bg-success">
                                        Oui
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        Non
                                    </span>
                                @endif

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <div class="col-lg-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h5 class="fw-bold mb-0">
                            💰 Paiement et statut
                        </h5>
                    </div>

                    <div class="card-body px-4">

                        <div class="mb-4">

                            <small class="text-muted">
                                Montant total
                            </small>

                            <div class="fs-3 fw-bold text-primary">
                                {{ number_format($reservation->montant_total ?? 0, 0, ',', ' ') }}
                                Ar
                            </div>

                        </div>


                        <div class="mb-3">

                            <small class="text-muted">
                                Statut
                            </small>

                            <div class="mt-1">

                                @if($reservation->status === 'confirmee')

                                    <span class="badge bg-success fs-6">
                                        Confirmée
                                    </span>

                                @elseif($reservation->status === 'annulee')

                                    <span class="badge bg-danger fs-6">
                                        Annulée
                                    </span>

                                @else

                                    <span class="badge bg-warning text-dark fs-6">
                                        En attente
                                    </span>

                                @endif

                            </div>

                        </div>


                        <div class="mb-3">

                            <small class="text-muted">
                                Réservation créée le
                            </small>

                            <div class="fw-semibold">
                                {{ $reservation->created_at?->format('d/m/Y à H:i') }}
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


<div class="card border-0 shadow-sm mt-4">

    <div class="card-body p-4">

        <h5 class="fw-bold mb-3">
            Actions
        </h5>

        <div class="mb-3">
            <strong>Statut actuel :</strong>

            <span class="badge bg-warning text-dark">
                {{ $reservation->status }}
            </span>
        </div>

        <div style="display: flex">

                    <form action="{{ route('admin.reservations.confirm', $reservation->id) }}"
                          method="POST"
                          style="display:inline-block;">

                        @csrf
                        @method('PATCH')

                        <button type="submit"
                                class="btn btn-success px-4"
                                style="display:inline-block !important; visibility:visible !important;">

                            ✓ Confirmer la réservation

                        </button>

                    </form>

                    <form action="{{ route('admin.reservations.cancel', $reservation->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                class="btn btn-danger px-4"
                                style="display:inline-block !important; visibility:visible !important;">

                            ✕ Annuler la réservation

                        </button>
                    </form>



                    <a href="{{ route('admin.reservations.index') }}"
                       class="btn btn-secondary px-4">

                        ← Retour

                    </a>

        </div>

    </div>

</div>

    </div>

</x-dash-layout>
