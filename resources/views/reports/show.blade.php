@extends('layouts.app')

@section('title', 'Report Details - ScamAlert')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Report Details</h2>

        <a href="{{ route('reports.index') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Back
        </a>
    </div>

    <div class="card p-4 mb-4">

        <h4>{{ $report->title }}</h4>

        <hr>

        <p><strong>Category:</strong>
            {{ $report->category->name ?? 'N/A' }}
        </p>

        <p><strong>Description:</strong></p>
        <p>{{ $report->description }}</p>

        <p><strong>Suspicious URL:</strong>
            {{ $report->suspicious_url ?? 'N/A' }}
        </p>

        <p><strong>Suspicious Phone:</strong>
            {{ $report->suspicious_phone ?? 'N/A' }}
        </p>

        <p><strong>Suspicious Email:</strong>
            {{ $report->suspicious_email ?? 'N/A' }}
        </p>

        <hr>

        <h5>Risk Analysis</h5>

        <p>
            <strong>Risk Score:</strong>
            {{ $report->risk_score }}/100
        </p>

        <p>
            <strong>Risk Level:</strong>
            <span class="badge
                {{ $report->risk_level == 'High' ? 'bg-danger' :
                ($report->risk_level == 'Medium' ? 'bg-warning text-dark' : 'bg-success') }}">
                {{ ucfirst($report->risk_level) }}
            </span>
        </p>

        <p>
            <strong>Status:</strong>
            {{ ucfirst($report->status) }}
        </p>

        <p>
            <strong>Created:</strong>
            {{ $report->created_at->format('d/m/Y H:i') }}
        </p>

    </div>

    <div class="card p-4 mb-4">

        <h5>Risk Indicators</h5>

        @forelse($report->indicators as $indicator)

            <div class="alert alert-warning">
                {{ $indicator->indicator_name }}
                <strong>+{{ $indicator->points }} points</strong>
            </div>

        @empty

            <p>No risk indicators found.</p>

        @endforelse

    </div>

    <div class="card p-4 mb-4">

        <h5>Evidence Screenshots</h5>

        <div class="row">

            @forelse($report->screenshots as $screenshot)

                <div class="col-md-4 mb-3">
                    <a href="{{ asset('storage/' . $screenshot->image_path) }}" target="_blank">
                        <img
                            src="{{ asset('storage/' . $screenshot->image_path) }}"
                            class="img-fluid rounded"
                            alt="Report evidence">
                    </a>
                </div>

            @empty

                <p>No screenshots uploaded.</p>

            @endforelse

        </div>

    </div>

    <div class="d-flex gap-2">

        <a href="{{ route('reports.edit', $report) }}"
           class="btn btn-primary">
            <i class="fa-solid fa-pen"></i> Edit Report
        </a>

        <form action="{{ route('reports.destroy', $report) }}"
              method="POST"
              onsubmit="return confirm('Are you sure you want to delete this report?')">

            @csrf
            @method('DELETE')

            <button type="submit" class="btn btn-danger">
                <i class="fa-solid fa-trash"></i> Delete Report
            </button>

        </form>

    </div>

</div>

@endsection
