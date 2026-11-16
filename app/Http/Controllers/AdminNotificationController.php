<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class AdminNotificationController extends Controller
{
    public function index()
{
    $notifications = Auth::user()
        ->notifications()
        ->latest()
        ->get();

    Auth::user()
        ->unreadNotifications
        ->markAsRead();

    $unreadNotifications = Auth::user()
        ->unreadNotifications()
        ->count();

    return view('admin.notifications.index', [
        'notifications' => $notifications,
        'unreadNotifications' => $unreadNotifications,
    ]);
}
}
