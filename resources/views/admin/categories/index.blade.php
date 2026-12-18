
@extends('admin.layouts.app')

@section('title', 'Gestion des catégories')
@section('page-heading', 'Gestion des catégories')

@section('content')

<div class="categories-container">

    <div class="categories-header">
        <div>
            <h2>Liste des catégories</h2>
            <p>Gérez les différentes catégories d'arnaques sur ScamAlert.</p>
        </div>

        <a href="{{ route('admin.categories.create') }}" class="btn-add">
            <i class="fas fa-plus"></i>
            Ajouter une catégorie
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert-error">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="categories-stats">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-layer-group"></i>
            </div>
            <div>
                <span>Total des catégories</span>
                <h3>{{ $totalCategories }}</h3>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon reports-icon">
                <i class="fas fa-flag"></i>
            </div>
            <div>
                <span>Catégories affichées</span>
                <h3>{{ $categories->count() }}</h3>
            </div>
        </div>
    </div>

    <div class="categories-card">

        <form method="GET"
              action="{{ route('admin.categories.index') }}"
              class="search-form">

            <div class="search-input">
                <i class="fas fa-search"></i>

                <input
                    type="text"
                    name="search"
                    placeholder="Rechercher une catégorie..."
                    value="{{ request('search') }}"
                >
            </div>

            <button type="submit" class="btn-search">
                Rechercher
            </button>

            @if(request('search'))
                <a href="{{ route('admin.categories.index') }}"
                   class="btn-reset">
                    Réinitialiser
                </a>
            @endif
        </form>

        <div class="table-responsive">
            <table class="categories-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Catégorie</th>
                        <th>Description</th>
                        <th>Signalements</th>
                        <th>Date de création</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>{{ $category->id }}</td>

                            <td>
                                <div class="category-info">
                                    <div class="category-icon">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>

                                    <span>{{ $category->name }}</span>
                                </div>
                            </td>

                            <td class="description-cell">
                                {{ $category->description ?: 'Aucune description' }}
                            </td>

                            <td>
                                <span class="reports-count">
                                    {{ $category->reports_count }}
                                </span>
                            </td>

                            <td>
                                {{ $category->created_at->format('d/m/Y') }}
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <a href="{{ route('admin.categories.edit', $category) }}"
                                       class="btn-edit"
                                       title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('admin.categories.destroy', $category) }}"
                                          method="POST"
                                          onsubmit="return confirm('Voulez-vous vraiment supprimer cette catégorie ?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn-delete"
                                                title="Supprimer">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                <i class="fas fa-folder-open"></i>
                                <h3>Aucune catégorie trouvée</h3>
                                <p>Commencez par ajouter votre première catégorie.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-container">
            {{ $categories->links() }}
        </div>

    </div>
</div>

@endsection

@push('styles')
<style>
.categories-container {
    color: #e5e7eb;
}

.categories-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 25px;
}

.categories-header h2 {
    color: #fff;
    font-size: 21px;
    margin-bottom: 7px;
}

.categories-header p {
    color: #9ca3af;
    font-size: 14px;
    margin: 0;
}

.btn-add {
    background: #6366f1;
    color: #fff;
    padding: 12px 17px;
    border-radius: 9px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 9px;
    font-size: 13px;
    white-space: nowrap;
}

.btn-add:hover {
    background: #4f46e5;
    color: #fff;
}

.categories-stats {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 22px;
}

.stat-card {
    background: #171b2e;
    border: 1px solid rgba(255,255,255,.07);
    border-radius: 13px;
    padding: 20px;
    display: flex;
    align-items: center;
    gap: 15px;
}

.stat-icon {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    background: rgba(99,102,241,.15);
    color: #a5b4fc;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
}

.reports-icon {
    background: rgba(34,211,238,.12);
    color: #67e8f9;
}

.stat-card span {
    color: #9ca3af;
    font-size: 12px;
}

.stat-card h3 {
    color: #fff;
    margin: 5px 0 0;
    font-size: 23px;
}

.categories-card {
    background: #171b2e;
    border: 1px solid rgba(255,255,255,.07);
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
    background: #6366f1;
    color: #fff;
    border: none;
}

.btn-reset {
    background: #30364d;
    color: #d1d5db;
}

.categories-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 850px;
}

.categories-table th {
    text-align: left;
    padding: 15px 12px;
    color: #9ca3af;
    font-size: 11px;
    text-transform: uppercase;
    border-bottom: 1px solid #343a52;
}

.categories-table td {
    padding: 16px 12px;
    border-bottom: 1px solid rgba(255,255,255,.06);
    color: #d1d5db;
    font-size: 13px;
}

.category-info {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #fff;
    font-weight: 500;
}

.category-icon {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    background: rgba(99,102,241,.15);
    color: #a5b4fc;
    display: flex;
    align-items: center;
    justify-content: center;
}

.description-cell {
    max-width: 230px;
    line-height: 1.5;
}

.reports-count {
    background: rgba(34,211,238,.12);
    color: #67e8f9;
    padding: 5px 10px;
    border-radius: 7px;
}

.action-buttons {
    display: flex;
    align-items: center;
    gap: 9px;
}

.action-buttons form {
    margin: 0;
}

.btn-edit, .btn-delete {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    border: none;
    cursor: pointer;
}

.btn-edit {
    background: rgba(99,102,241,.15);
    color: #a5b4fc;
}

.btn-delete {
    background: rgba(239,68,68,.12);
    color: #f87171;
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

.alert-success, .alert-error {
    padding: 13px 16px;
    border-radius: 9px;
    margin-bottom: 18px;
    font-size: 13px;
}

.alert-success {
    background: rgba(34,197,94,.12);
    color: #86efac;
}

.alert-error {
    background: rgba(239,68,68,.12);
    color: #fca5a5;
}

.pagination-container {
    margin-top: 22px;
}

@media(max-width: 768px) {
    .categories-header {
        flex-direction: column;
        align-items: flex-start;
    }

    .categories-stats {
        grid-template-columns: 1fr;
    }

    .categories-card {
        padding: 14px;
    }

    .search-form {
        flex-direction: column;
    }
}
</style>
@endpush
