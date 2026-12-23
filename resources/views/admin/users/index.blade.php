
@extends('admin.layouts.app')

@section('title', 'Gestion des utilisateurs')
@section('page-heading', 'Gestion des utilisateurs')

@section('content')

<div class="users-container">

    {{-- En-tête de la page --}}
    <div class="users-header">
        <div>
            <h2>Liste des utilisateurs</h2>
            <p>Consultez, recherchez et gérez les utilisateurs inscrits sur ScamAlert.</p>
        </div>

        <div class="users-total">
            <i class="fas fa-users"></i>
            <span>{{ $totalUsers }} utilisateurs</span>
        </div>
    </div>

    {{-- Messages de confirmation et d'erreur --}}
    @if(session('success'))
        <div class="alert-message alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-message alert-error">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-message alert-error">
            <i class="fas fa-exclamation-circle"></i>
            {{ $errors->first() }}
        </div>
    @endif

    <div class="users-card">

        {{-- Formulaire de recherche --}}
        <form method="GET"
              action="{{ route('admin.users.index') }}"
              class="search-form">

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
                <i class="fas fa-search"></i>
                Rechercher
            </button>

            @if(request('search'))
                <a href="{{ route('admin.users.index') }}" class="btn-reset">
                    <i class="fas fa-redo"></i>
                    Réinitialiser
                </a>
            @endif

        </form>

        {{-- Tableau des utilisateurs --}}
        <div class="table-responsive">

            <table class="users-table">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Utilisateur</th>
                        <th>Adresse e-mail</th>
                        <th>Rôle</th>
                        <th>Statut</th>
                        <th>Signalements</th>
                        <th>Date d'inscription</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($users as $user)

                        <tr>

                            {{-- Identifiant --}}
                            <td>{{ $user->id }}</td>

                            {{-- Informations utilisateur --}}
                            <td>
                                <div class="user-info">

                                    <div class="user-avatar">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>

                                    <span>{{ $user->name }}</span>

                                </div>
                            </td>

                            {{-- Adresse e-mail --}}
                            <td>{{ $user->email }}</td>

                            {{-- Rôle --}}
                            <td>

                                @if($user->role === 'admin')

                                    <span class="role-badge role-admin">
                                        <i class="fas fa-shield-alt"></i>
                                        Administrateur
                                    </span>

                                @else

                                    <span class="role-badge role-user">
                                        <i class="fas fa-user"></i>
                                        Utilisateur
                                    </span>

                                @endif

                            </td>

                            {{-- Statut du compte --}}
                            <td>

                                @if($user->isActive())

                                    <span class="status-badge status-active">
                                        <i class="fas fa-check-circle"></i>
                                        Actif
                                    </span>

                                @else

                                    <span class="status-badge status-inactive">
                                        <i class="fas fa-ban"></i>
                                        Désactivé
                                    </span>

                                @endif

                            </td>

                            {{-- Nombre de signalements --}}
                            <td>
                                <span class="reports-count">
                                    {{ $user->reports_count }}
                                </span>
                            </td>

                            {{-- Date d'inscription --}}
                            <td>
                                {{ $user->created_at->format('d/m/Y') }}
                            </td>

                            {{-- Actions --}}
                            <td>

                                @if(auth()->id() === $user->id)

                                    <span class="current-user-label">
                                        <i class="fas fa-user-shield"></i>
                                        Votre compte
                                    </span>

                                @else

                                    <div class="actions-container">

                                        {{-- Modifier le rôle --}}
                                        <form
                                            action="{{ route('admin.users.update-role', $user) }}"
                                            method="POST"
                                            class="role-form"
                                            onsubmit="return confirm('Confirmer la modification du rôle de cet utilisateur ?');"
                                        >

                                            @csrf
                                            @method('PATCH')

                                            <select name="role" class="role-select">

                                                <option value="user"
                                                    {{ $user->role === 'user' ? 'selected' : '' }}>
                                                    Utilisateur
                                                </option>

                                                <option value="admin"
                                                    {{ $user->role === 'admin' ? 'selected' : '' }}>
                                                    Administrateur
                                                </option>

                                            </select>

                                            <button type="submit" class="btn-role"
                                                    title="Modifier le rôle">
                                                <i class="fas fa-save"></i>
                                            </button>

                                        </form>

                                        {{-- Activer ou désactiver le compte --}}
                                        <form
                                            action="{{ route('admin.users.toggle-status', $user) }}"
                                            method="POST"
                                            onsubmit="return confirm('{{ $user->isActive() ? 'Voulez-vous vraiment désactiver ce compte ?' : 'Voulez-vous vraiment activer ce compte ?' }}');"
                                        >

                                            @csrf
                                            @method('PATCH')

                                            @if($user->isActive())

                                                <button type="submit"
                                                        class="btn-status btn-disable"
                                                        title="Désactiver le compte">
                                                    <i class="fas fa-ban"></i>
                                                    Désactiver
                                                </button>

                                            @else

                                                <button type="submit"
                                                        class="btn-status btn-enable"
                                                        title="Activer le compte">
                                                    <i class="fas fa-check"></i>
                                                    Activer
                                                </button>

                                            @endif

                                        </form>

                                    </div>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="empty-state">

                                <i class="fas fa-users"></i>

                                <h3>Aucun utilisateur trouvé</h3>

                                <p>
                                    Les utilisateurs apparaîtront ici après leur inscription.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div class="pagination-container">
            {{ $users->links() }}
        </div>

    </div>

</div>

@endsection


@push('styles')

<style>

/* Conteneur principal */
.users-container {
    color: #e5e7eb;
}

/* En-tête */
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

/* Nombre total des utilisateurs */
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

/* Carte principale */
.users-card {
    background: #171b2e;
    border: 1px solid rgba(255,255,255,0.07);
    border-radius: 14px;
    padding: 22px;
}

/* Messages */
.alert-message {
    padding: 14px 17px;
    border-radius: 9px;
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
}

.alert-success {
    background: rgba(34, 197, 94, 0.12);
    color: #86efac;
    border: 1px solid rgba(34, 197, 94, 0.25);
}

.alert-error {
    background: rgba(239, 68, 68, 0.12);
    color: #fca5a5;
    border: 1px solid rgba(239, 68, 68, 0.25);
}

/* Recherche */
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
    box-sizing: border-box;
}

.search-input input:focus {
    border-color: #818cf8;
}

.btn-search,
.btn-reset {
    height: 43px;
    padding: 0 18px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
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

.btn-reset:hover {
    background: #3c4561;
}

/* Tableau */
.table-responsive {
    width: 100%;
    overflow-x: auto;
    border-radius: 8px;
}

.users-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1250px;
}

.users-table th {
    text-align: left;
    padding: 15px 12px;
    color: #9ca3af;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    border-bottom: 1px solid #343a52;
    white-space: nowrap;
}

.users-table td {
    padding: 16px 12px;
    border-bottom: 1px solid rgba(255,255,255,0.06);
    color: #d1d5db;
    font-size: 13px;
    white-space: nowrap;
}

.users-table tbody tr:hover {
    background: rgba(255,255,255,0.025);
}

/* Informations utilisateur */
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
    flex-shrink: 0;
}

/* Badges généraux */
.role-badge,
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 10px;
    border-radius: 7px;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}

/* Rôle administrateur */
.role-admin {
    background: rgba(139, 92, 246, 0.15);
    color: #c4b5fd;
    border: 1px solid rgba(139, 92, 246, 0.25);
}

/* Rôle utilisateur */
.role-user {
    background: rgba(59, 130, 246, 0.15);
    color: #93c5fd;
    border: 1px solid rgba(59, 130, 246, 0.25);
}

/* Statut actif */
.status-active {
    background: rgba(34, 197, 94, 0.12);
    color: #86efac;
    border: 1px solid rgba(34, 197, 94, 0.25);
}

/* Statut désactivé */
.status-inactive {
    background: rgba(239, 68, 68, 0.12);
    color: #fca5a5;
    border: 1px solid rgba(239, 68, 68, 0.25);
}

/* Nombre de signalements */
.reports-count {
    background: rgba(34, 211, 238, 0.12);
    color: #67e8f9;
    padding: 5px 10px;
    border-radius: 7px;
}

/* Actions */
.actions-container {
    display: flex;
    align-items: center;
    gap: 9px;
}

.role-form {
    display: flex;
    align-items: center;
    gap: 5px;
}

.role-select {
    height: 34px;
    min-width: 125px;
    padding: 0 8px;
    background: #20253b;
    color: #e5e7eb;
    border: 1px solid #343a52;
    border-radius: 7px;
    outline: none;
    font-size: 11px;
}

.role-select:focus {
    border-color: #818cf8;
}

.btn-role {
    width: 34px;
    height: 34px;
    border: none;
    border-radius: 7px;
    background: rgba(99, 102, 241, 0.18);
    color: #a5b4fc;
    cursor: pointer;
}

.btn-role:hover {
    background: #6366f1;
    color: white;
}

.btn-status {
    height: 34px;
    padding: 0 10px;
    border-radius: 7px;
    border: 1px solid transparent;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    white-space: nowrap;
}

.btn-disable {
    background: rgba(239, 68, 68, 0.12);
    color: #fca5a5;
    border-color: rgba(239, 68, 68, 0.25);
}

.btn-disable:hover {
    background: #dc2626;
    color: white;
}

.btn-enable {
    background: rgba(34, 197, 94, 0.12);
    color: #86efac;
    border-color: rgba(34, 197, 94, 0.25);
}

.btn-enable:hover {
    background: #16a34a;
    color: white;
}

/* Compte actuellement connecté */
.current-user-label {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #a5b4fc;
    background: rgba(99, 102, 241, 0.12);
    padding: 8px 10px;
    border-radius: 7px;
    font-size: 11px;
}

/* Aucun utilisateur */
.empty-state {
    text-align: center;
    padding: 55px 15px !important;
    white-space: normal !important;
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

/* Pagination */
.pagination-container {
    margin-top: 22px;
}

/* Responsive */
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
        min-width: 0;
    }

    .btn-search,
    .btn-reset {
        width: 100%;
    }

}

</style>

@endpush
