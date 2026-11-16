<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Liste des notifications
     */
    public function index()
    {
        $notifications = Auth::user()
            ->notifications()
            ->latest()
            ->get();

        return view('notifications.index', [
            'notifications' => $notifications
        ]);
    }

    public function read($id)
{
    $notification = Auth::user()
        ->notifications()
        ->findOrFail($id);

    $notification->markAsRead();

    $reservationId = $notification->data['reservation_id'] ?? null;

    if ($reservationId) {
        return redirect()
            ->route('reservations.show', $reservationId);
    }

    return redirect()
        ->route('notifications.index');
}
}
