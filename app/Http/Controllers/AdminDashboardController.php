<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Trajet;
use App\Models\User;
use App\Models\Vehicule;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalReservations = Reservation::count();

        $totalTrajets = Trajet::count();

        $totalVehicules = Vehicule::count();

        $totalClients = User::where('role', 'USER')->count();

        $derniersTrajets = Trajet::latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'totalReservations' => $totalReservations,
            'totalTrajets' => $totalTrajets,
            'totalClients' => $totalClients,
            'derniersTrajets' => $derniersTrajets,
            'totalVehicules' => $totalVehicules,
        ]);
    }
}
