<x-dash-layout>

    <div class="container-box">

        <div class="card p-4">

            <div class="d-flex justify-content-between align-items-center">

                <h2>Liste des trajets</h2>

                <a href="{{ route('trajets.create') }}" class="btn btn-primary">
                    + Nouveau trajet
                </a>

            </div>

            <table class="table table-bordered table-hover text-center">

                <thead>

                <tr>

                    <th>ID</th>
                    <th>Départ</th>
                    <th>Destination</th>
                    <th>Date</th>
                    <th>Heure</th>
                    <th>Prix</th>
                    <th>Actions</th>

                </tr>

                </thead>

                <tbody>

                @forelse($trajets as $trajet)

                    <tr>

                        <td>{{ $trajet->id }}</td>

                        <td>{{ $trajet->depart }}</td>

                        <td>{{ $trajet->destination }}</td>

                        <td>{{ $trajet->date_depart }}</td>

                        <td>{{ $trajet->heure_depart }}</td>

                        <td>{{ $trajet->prix }} Ar</td>

                        <td>

                            <a href="{{ route('trajets.edit',$trajet->id) }}"
                               class="btn btn-warning btn-sm">
                                Modifier
                            </a>

                            <form action="{{ route('trajets.destroy',$trajet->id) }}"
                                  method="POST"
                                  style="display:inline;">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm">
                                    Supprimer
                                </button>

                            </form>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7">
                            Aucun trajet disponible.
                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>
</x-dash-layout>




