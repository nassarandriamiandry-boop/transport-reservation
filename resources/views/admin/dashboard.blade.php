<x-dash-layout>

    <!-- Cards -->

    <div class="row mt-4">

    <div class="col-lg-3 col-md-6 mb-4">

    <div class="stat-card">

    <div class="icon blue">
    🚍
    </div>

    <p>Total Trajets</p>

    <h2>125</h2>

    </div>

    </div>

    <div class="col-lg-3 col-md-6 mb-4">

    <div class="stat-card">

    <div class="icon green">
    🎫
    </div>

    <p>Réservations</p>

    <h2>85</h2>

    </div>

    </div>

    <div class="col-lg-3 col-md-6 mb-4">

    <div class="stat-card">

    <div class="icon orange">
    👥
    </div>

    <p>Clients</p>

    <h2>56</h2>

    </div>

    </div>

    <div class="col-lg-3 col-md-6 mb-4">

    <div class="stat-card">

    <div class="icon red">
    🚐
    </div>

    <p>Véhicules</p>

    <h2>18</h2>

    </div>

    </div>

    </div>

    <!-- Actions -->

    <div class="row quick">

    <div class="col-lg-3 col-md-6 mb-4">

    <a href="#">
    ➕<br><br>
    Ajouter un trajet
    </a>

    </div>

    <div class="col-lg-3 col-md-6 mb-4">

    <a href="{{ route('trajets.index') }}">
    📋<br><br>
    Liste Trajets
    </a>

    </div>

    <div class="col-lg-3 col-md-6 mb-4">

    <a href="#">
    🚐<br><br>
    Véhicules
    </a>

    </div>

    <div class="col-lg-3 col-md-6 mb-4">

    <a href="#">
    👨<br><br>
    Chauffeurs
    </a>

    </div>

    </div>

    <!-- Tableau -->

    <div class="table-card">

    <h4 class="mb-4">
    Derniers trajets
    </h4>

    <table class="table table-hover">

    <thead class="table-dark">

    <tr>

    <th>Départ</th>

    <th>Destination</th>

    <th>Date</th>

    <th>Heure</th>

    <th>Prix</th>

    </tr>

    </thead>

    <tbody>

    <tr>

    <td>Antananarivo</td>

    <td>Mahajanga</td>

    <td>30/07/2026</td>

    <td>08:00</td>

    <td>80 000 Ar</td>

    </tr>

    <tr>

    <td>Fianarantsoa</td>

    <td>Tuléar</td>

    <td>31/07/2026</td>

    <td>06:00</td>

    <td>65 000 Ar</td>

    </tr>

    <tr>

    <td>Antananarivo</td>

    <td>Tamatave</td>

    <td>01/08/2026</td>

    <td>09:30</td>

    <td>50 000 Ar</td>

    </tr>

    </tbody>

    </table>

    </div>

    </div>
</x-dash-layout>



