<x-app-layout>

<style>
    .notifications-page {
        min-height: 100vh;
        background: #111;
        color: #fff;
        padding: 40px 20px;
    }

    .notifications-container {
        max-width: 800px;
        margin: auto;
    }

    .notifications-header {
        margin-bottom: 25px;
    }

    .notifications-header h2 {
        margin: 0 0 8px;
        font-size: 28px;
        font-weight: 700;
    }

    .notifications-header p {
        margin: 0;
        color: #888;
    }

    .notification-card {
        display: flex;
        gap: 15px;
        padding: 20px;
        margin-bottom: 12px;
        background: #181818;
        border: 1px solid #2b2b2b;
        border-radius: 15px;
    }

    .notification-icon {
        width: 45px;
        height: 45px;
        flex-shrink: 0;
        border-radius: 50%;
        background: rgba(255, 193, 7, .15);
        color: #ffc107;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .notification-content {
        flex: 1;
    }

    .notification-title {
        font-weight: 700;
        margin-bottom: 5px;
    }

    .notification-message {
        color: #aaa;
        font-size: 14px;
        line-height: 1.5;
    }

    .notification-date {
        margin-top: 8px;
        color: #666;
        font-size: 12px;
    }

    .notification-unread {
        border-color: #ffc107;
    }

    .empty-notifications {
        background: #181818;
        border: 1px solid #2b2b2b;
        border-radius: 15px;
        padding: 40px 20px;
        text-align: center;
        color: #888;
    }

    .empty-notifications .icon {
        font-size: 40px;
        margin-bottom: 10px;
    }

    @media (max-width: 576px) {
        .notifications-page {
            padding: 25px 15px;
        }

        .notification-card {
            padding: 15px;
        }
    }
</style>


<div class="notifications-page">

    <div class="notifications-container">

        {{-- HEADER --}}
        <div class="notifications-header">

            <h2>
                🔔 Notifications
            </h2>

            <p>
                Retrouvez ici toutes vos notifications.
            </p>

        </div>


        {{-- NOTIFICATIONS --}}
        @forelse($notifications as $notification)

            <a href="{{ route('notifications.read', $notification->id) }}"
   style="text-decoration: none; color: inherit; display: block;">

    <div class="notification-card
        {{ is_null($notification->read_at) ? 'notification-unread' : '' }}">

        <div class="notification-icon">
            🔔
        </div>

        <div class="notification-content">

            <div class="notification-title">
                {{ $notification->data['title'] ?? 'Notification' }}
            </div>

            <div class="notification-message">
                {{ $notification->data['message'] ?? '' }}
            </div>

            <div class="notification-date">
                {{ $notification->created_at->format('d/m/Y à H:i') }}
            </div>

        </div>

    </div>

</a>

        @empty

            <div class="empty-notifications">

                <div class="icon">
                    🔔
                </div>

                <div>
                    Aucune notification pour le moment.
                </div>

            </div>

        @endforelse

    </div>

</div>

</x-app-layout>
