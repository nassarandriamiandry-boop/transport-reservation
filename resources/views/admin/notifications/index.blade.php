<x-dash-layout>

    <div style="padding:30px;">

        <div style="
            background:white;
            border-radius:18px;
            padding:25px;
            box-shadow:0 5px 20px rgba(0,0,0,.08);
        ">

            <div style="
                display:flex;
                justify-content:space-between;
                align-items:center;
                margin-bottom:25px;
            ">

                <div>
                    <h2 style="margin:0;">
                        🔔 Notifications
                    </h2>

                    <small style="color:#6b7280;">
                        Notifications reçues par l'administration
                    </small>
                </div>

                <span style="
                    background:#dbeafe;
                    color:#2563eb;
                    padding:8px 14px;
                    border-radius:20px;
                    font-weight:bold;
                ">
                    {{ $notifications->count() }}
                </span>

            </div>


            @forelse($notifications as $notification)

                <div style="
                    padding:18px;
                    margin-bottom:12px;
                    border:1px solid #e5e7eb;
                    border-radius:12px;
                    background:
                        {{ $notification->read_at ? '#fff' : '#eff6ff' }};
                ">

                    <div style="
                        display:flex;
                        justify-content:space-between;
                        gap:20px;
                    ">

                        <div>

                            <h5 style="
                                margin:0 0 7px;
                                color:#172554;
                            ">
                                🔔 {{ $notification->data['title'] ?? 'Notification' }}
                            </h5>

                            <p style="
                                margin:0;
                                color:#4b5563;
                            ">
                                {{ $notification->data['message'] ?? '' }}
                            </p>

                            @if(isset($notification->data['montant']))

                                <strong style="
                                    display:block;
                                    margin-top:8px;
                                    color:#16a34a;
                                ">
                                    Montant :
                                    {{ number_format($notification->data['montant'], 0, ',', ' ') }}
                                    Ar
                                </strong>

                            @endif

                        </div>


                        <small style="
                            color:#9ca3af;
                            white-space:nowrap;
                        ">
                            {{ $notification->created_at->format('d/m/Y H:i') }}
                        </small>

                    </div>

                </div>

            @empty

                <div style="
                    text-align:center;
                    padding:50px 20px;
                    color:#6b7280;
                ">

                    <div style="font-size:45px;">
                        🔔
                    </div>

                    <h4>
                        Aucune notification
                    </h4>

                    <p>
                        Les nouvelles notifications apparaîtront ici.
                    </p>

                </div>

            @endforelse

        </div>

    </div>

</x-dash-layout>

