@extends('layouts.app')

@section('title', 'My Reports — ScamAlert')

@section('content')

<div class="wrap">

    <div class="page-head">
        <div class="row-between">
            <div>
                <span class="eyebrow">Threat intelligence</span>
                <h1>My Reports</h1>
                <p>Manage and track your submitted scam reports.</p>
            </div>

            <a href="{{ route('reports.create') }}"
               class="btn btn-primary">
                <i class="fa-solid fa-plus"></i>
                Create a report
            </a>
        </div>
    </div>

    <div class="toolbar">
        <input type="search"
               class="input"
               placeholder="Search reports...">

        <select class="input">
            <option value="">All statuses</option>
            <option value="pending">Pending</option>
            <option value="verified">Verified</option>
            <option value="rejected">Rejected</option>
        </select>
    </div>

    @if(session('success'))
        <div class="alert-sa ok">
            <i class="fa-solid fa-circle-check"></i>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-2">

        @forelse($reports as $report)

            <div class="card-sa hoverable">

                <div class="report-top">
                    <span class="badge-sa badge-brand">
                        Report #{{ $report->id }}
                    </span>

                    <span class="badge-sa badge-neutral">
                        {{ $report->status ?? 'Pending' }}
                    </span>
                </div>

                <h3>{{ $report->title }}</h3>

                <p class="report-card desc">
                    {{ Str::limit($report->description, 130) }}
                </p>

                <div class="report-foot">
                    <span>
                        <i class="fa-regular fa-calendar"></i>
                        {{ $report->created_at->format('d/m/Y') }}
                    </span>

                    <a href="{{ route('reports.show', $report->id) }}"
                       class="link-arrow">
                        View details
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

            </div>

        @empty

            <div class="empty" style="grid-column:1/-1">
                <i class="fa-solid fa-shield-halved"></i>

                <h3>No reports yet</h3>

                <p>You haven't submitted any scam reports.</p>

                <a href="{{ route('reports.create') }}"
                   class="btn btn-primary">
                    Create your first report
                </a>
            </div>

        @endforelse

    </div>

    <div style="margin-top:25px">
        {{ $reports->links() }}
    </div>

</div>

@endsection
