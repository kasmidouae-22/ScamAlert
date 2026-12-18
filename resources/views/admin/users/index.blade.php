
@extends('admin.layouts.app')

@section('title', 'Gestion des utilisateurs')
@section('page-heading', 'Gestion des utilisateurs')

@section('content')

<div class="users-container">

    <div class="users-header">
        <div>
            <h2>Liste des utilisateurs</h2>
            <p>Consultez et recherchez les utilisateurs inscrits sur ScamAlert.</p>
        </div>

        <div class="users-total">
            <i class="fas fa-users"></i>
            <span>{{ $totalUsers }} utilisateurs</span>
        </div>
    </div>

    <div class="users-card">

        <form method="GET" action="{{ route('admin.users.index') }}" class="search-form">
            <div class="search-input">
                <i class="fas fa-search"></i>
                <input
                    type="text"
                    name="search"
                    placeholder="Rechercher par nom ou email..."
                    value="{{ request('search') }}"
                >
            </div>

            <button type="submit" class="btn-search">
                Rechercher
            </button>

            @if(request('search'))
                <a href="{{ route('admin.users.index') }}" class="btn-reset">
                    Réinitialiser
                </a>
            @endif
        </form>

        <div class="table-responsive">
            <table class="users-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Utilisateur</th>
                        <th>Adresse e-mail</th>
                        <th>Signalements</th>
                        <th>Date d'inscription</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>

                            <td>
                                <div class="user-info">
                                    <div class="user-avatar">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <span>{{ $user->name }}</span>
                                </div>
                            </td>

                            <td>{{ $user->email }}</td>

                            <td>
                                <span class="reports-count">
                                    {{ $user->reports_count }}
                                </span>
                            </td>

                            <td>
                                {{ $user->created_at->format('d/m/Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">
                                <i class="fas fa-users"></i>
                                <h3>Aucun utilisateur trouvé</h3>
                                <p>Les utilisateurs apparaîtront ici après leur inscription.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-container">
            {{ $users->links() }}
        </div>

    </div>
</div>

@endsection

@push('styles')
<style>
.users-container {
    color: #e5e7eb;
}

.users-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}

.users-header h2 {
    font-size: 21px;
    margin-bottom: 7px;
    color: #fff;
}

.users-header p {
    color: #9ca3af;
    margin: 0;
    font-size: 14px;
}

.users-total {
    background: rgba(99, 102, 241, 0.15);
    color: #a5b4fc;
    border: 1px solid rgba(99, 102, 241, 0.25);
    padding: 12px 17px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
    white-space: nowrap;
}

.users-card {
    background: #171b2e;
    border: 1px solid rgba(255,255,255,0.07);
    border-radius: 14px;
    padding: 22px;
}

.search-form {
    display: flex;
    gap: 12px;
    margin-bottom: 22px;
    flex-wrap: wrap;
}

.search-input {
    position: relative;
    flex: 1;
    min-width: 220px;
}

.search-input i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #8b91a8;
}

.search-input input {
    width: 100%;
    height: 43px;
    padding: 0 14px 0 40px;
    background: #20253b;
    border: 1px solid #343a52;
    border-radius: 8px;
    color: #fff;
    outline: none;
}

.search-input input:focus {
    border-color: #818cf8;
}

.btn-search, .btn-reset {
    height: 43px;
    padding: 0 18px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    cursor: pointer;
    font-size: 13px;
}

.btn-search {
    border: none;
    background: #6366f1;
    color: white;
}

.btn-search:hover {
    background: #4f46e5;
}

.btn-reset {
    background: #30364d;
    color: #d1d5db;
}

.users-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 700px;
}

.users-table th {
    text-align: left;
    padding: 15px 12px;
    color: #9ca3af;
    font-size: 12px;
    text-transform: uppercase;
    border-bottom: 1px solid #343a52;
}

.users-table td {
    padding: 16px 12px;
    border-bottom: 1px solid rgba(255,255,255,0.06);
    color: #d1d5db;
    font-size: 13px;
}

.users-table tbody tr:hover {
    background: rgba(255,255,255,0.025);
}

.user-info {
    display: flex;
    align-items: center;
    gap: 11px;
    color: #fff;
    font-weight: 500;
}

.user-avatar {
    width: 35px;
    height: 35px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    color: white;
    font-weight: bold;
}

.reports-count {
    background: rgba(34, 211, 238, 0.12);
    color: #67e8f9;
    padding: 5px 10px;
    border-radius: 7px;
}

.empty-state {
    text-align: center;
    padding: 55px 15px !important;
}

.empty-state i {
    font-size: 35px;
    color: #6366f1;
    margin-bottom: 15px;
}

.empty-state h3 {
    color: #fff;
    font-size: 17px;
}

.empty-state p {
    color: #9ca3af;
}

.pagination-container {
    margin-top: 22px;
}

@media (max-width: 768px) {
    .users-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .users-card {
        padding: 14px;
    }

    .search-form {
        flex-direction: column;
    }

    .search-input {
        width: 100%;
    }
}
</style>
@endpush
