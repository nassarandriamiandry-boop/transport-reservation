<x-dash-layout>

    <div class="container-box">

        <div class="card border-0 shadow-sm">

            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-center mb-4">

                    <div>
                        <h2 class="fw-bold mb-1">
                            <i class="fas fa-route me-2 text-primary"></i>
                            Liste des trajets
                        </h2>

                        <p class="text-muted mb-0">
                            Gestion des trajets disponibles
                        </p>
                    </div>

                    <a href="{{ route('trajets.create') }}"
                       class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>
                        Nouveau trajet
                    </a>

                </div>

                <div class="table-responsive">

                    <table class="table table-hover align-middle text-center">

                        <thead class="table-light">

                        <tr>

                            <th>#</th>
                            <th>
                                <i class="fas fa-location-dot me-1"></i>
                                Départ
                            </th>

                            <th>
                                <i class="fas fa-map-marker-alt me-1"></i>
                                Destination
                            </th>

                            <th>
                                <i class="fas fa-calendar me-1"></i>
                                Date
                            </th>

                            <th>
                                <i class="fas fa-clock me-1"></i>
                                Heure
                            </th>

                            <th>
                                <i class="fas fa-money-bill-wave me-1"></i>
                                Prix
                            </th>

                            <th>
                                Actions
                            </th>

                        </tr>

                        </thead>

                        <tbody>

                        @forelse($trajets as $trajet)

                            <tr>

                                <td class="fw-semibold">
                                    {{ $trajet->id }}
                                </td>

                                <td>
                                    <span class="badge bg-success-subtle text-success px-3 py-2">
                                        <i class="fas fa-location-dot me-1"></i>
                                        {{ $trajet->depart }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge bg-danger-subtle text-danger px-3 py-2">
                                        <i class="fas fa-location-dot me-1"></i>
                                        {{ $trajet->destination }}
                                    </span>
                                </td>

                                <td>
                                    <i class="fas fa-calendar-day text-primary me-1"></i>
                                    {{ $trajet->date_depart }}
                                </td>

                                <td>
                                    <i class="fas fa-clock text-warning me-1"></i>
                                    {{ $trajet->heure_depart }}
                                </td>

                                <td>
                                    <span class="fw-bold text-success">
                                        {{ number_format($trajet->prix, 0, ',', ' ') }} Ar
                                    </span>
                                </td>

                                <td>

                                    <div class="d-flex justify-content-center gap-2">

                                        <a href="{{ route('trajets.edit', $trajet->id) }}"
                                           class="btn btn-warning btn-sm"
                                           title="Modifier">

                                            <i class="fas fa-pen"></i>

                                        </a>

                                        <form action="{{ route('trajets.destroy', $trajet->id) }}"
                                              method="POST"
                                              class="delete-form">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm"
                                                    title="Supprimer">

                                                <i class="fas fa-trash"></i>

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="7" class="py-5">

                                    <div class="text-center text-muted">

                                        <i class="fas fa-route fa-3x mb-3"></i>

                                        <h5>Aucun trajet disponible</h5>

                                        <p class="mb-3">
                                            Aucun trajet n'a encore été enregistré.
                                        </p>

                                        <a href="{{ route('trajets.create') }}"
                                           class="btn btn-primary">

                                            <i class="fas fa-plus me-2"></i>
                                            Ajouter un trajet

                                        </a>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</x-dash-layout>
