<x-dash-layout>

    <div class="container mt-4">

        <div class="card shadow border-0 col-md-8 mx-auto">

            <div class="card-header bg-warning">
                <h4>Modifier un trajet</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('trajets.update',$trajet->id) }}" method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label>Départ</label>
                        <input type="text"
                               name="depart"
                               class="form-control"
                               value="{{ $trajet->depart }}">
                    </div>

                    <div class="mb-3">
                        <label>Destination</label>
                        <input type="text"
                               name="destination"
                               class="form-control"
                               value="{{ $trajet->destination }}">
                    </div>

                    <div class="mb-3">
                        <label>Date</label>
                        <input type="date"
                               name="date_depart"
                               class="form-control"
                               value="{{ $trajet->date_depart }}">
                    </div>

                    <div class="mb-3">
                        <label>Heure</label>
                        <input type="time"
                               name="heure_depart"
                               class="form-control"
                               value="{{ $trajet->heure_depart }}">
                    </div>

                    <div class="mb-3">
                        <label>Prix</label>
                        <input type="number"
                               name="prix"
                               class="form-control"
                               value="{{ $trajet->prix }}">
                    </div>

                    <button class="btn btn-primary">
                        Modifier
                    </button>

                    <a href="{{ route('trajets.index') }}"
                       class="btn btn-secondary">
                        Retour
                    </a>

                </form>

            </div>

        </div>

    </div>
</x-dash-layout>


