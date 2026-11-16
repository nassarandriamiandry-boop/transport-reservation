<x-dash-layout>
    <style>
        .user-page {
            padding: 30px 0;
        }

        .user-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .user-header h2 {
            margin: 0;
            font-weight: 700;
            color: #172554
        }

        .user-header p {
            margin: 50px 00;
            color: #64748b
        }

        .users-card {
            background: white;
            border-radius: 18px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0, .08);
            overflow-x: auto;
        }

        .users-table {
            width: 100%;
            border-collapse: collapse;
        }

        .users-table th {
            background: #f1f5f9;
            color: #475569;
            text-align: left;
            padding: 15px;
            font-size: 14px;
        }

        .users-table td {
            padding: 15px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
        }

        .users-table tr:hover {
            background: #f8fafc;
        }

        .user-name {
           font-weight: 600;
           color: #172554;
        }

        .role {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .role-admin {
            background: #fee2e2;
            color: #dc2626;
        }

        .role-user {
            background: #dcfce7;
            color: #16a34a;
        }

        .empty-users {
            text-align: center;
            padding: 40px;
            color: #64748b
        }
    </style>

    <div class="users-page">
        <div class="users-header">
            <div>
                <h2>Utilisateur</h2>
                <p>Liste de tous les utilisateur de la platforme</p>
            </div>
        </div>

        <div class="users-card">
            <table class="users-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prenom</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Date d'inscription</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)

                    <tr>
                        <td>
                            {{ $user->id }}
                        </td>

                        <td class="user-name">
                            {{ $user->name }}
                        </td>

                        <td>
                            {{ $user->firstname ?? '-' }}
                        </td>

                        <td>
                            {{ $user->email }}
                        </td>

                        <td>
                            @if ($user->role === 'ADMIN')

                            <span class="role role-admin">Admin</span>

                            @else

                            <span class="role role-user">Utilisateur</span>

                            @endif
                        </td>

                        <td>
                            {{ $user->created_at->format('d/m/y H;i') }}
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="6" class="empty-users">Aucun utilisateur trouvé</td>
                    </tr>

                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-dash-layout>
