<x-dash-layout>

    <div class="container mt-4">

        <div class="card shadow border-0 col-md-8 mx-auto">

            <div class="card-header bg-primary text-white">
                <h4>Ajouter un trajet</h4>
            </div>

            <div class="card-body">

                <form action="{{ route('trajets.store') }}" method="POST">

                    @csrf
                    @method('POST')

                    <div class="mb-3">
                        <label>Départ</label>
                        <input type="text" name="depart" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Destination</label>
                        <input type="text" name="destination" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Date</label>
                        <input type="date" name="date_depart" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Heure</label>
                        <input type="time" name="heure_depart" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label>Prix</label>
                        <input type="number" name="prix" class="form-control">
                    </div>

                    <button class="btn btn-success">
                        Enregistrer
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



