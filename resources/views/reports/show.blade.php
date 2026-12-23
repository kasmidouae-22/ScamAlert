@extends('layouts.app')

@section('title', 'Report Details - ScamAlert')

@section('content')

    @php
        $riskLevel = strtolower($report->risk_level ?? 'low');
        $status = strtolower($report->status ?? 'pending');

        $riskClass = match ($riskLevel) {
            'high' => 'risk-high',
            'medium' => 'risk-medium',
            default => 'risk-low',
        };

        $statusClass = match ($status) {
            'confirmed' => 'status-confirmed',
            'rejected' => 'status-rejected',
            'under_review' => 'status-review',
            default => 'status-pending',
        };
    @endphp

    <div class="report-details-page">

        <div class="details-header">
            <div class="header-content">
                <span class="details-badge">
                    <i class="fa-solid fa-shield-halved"></i>
                    SCAMALERT / REPORT
                </span>

                <h1>Report Details</h1>
                <p>View the information and risk analysis of your report.</p>
            </div>

            <a href="{{ route('reports.index') }}" class="details-back-btn">
                <i class="fa-solid fa-arrow-left"></i>
                Back to Reports
            </a>
        </div>

        {{-- Informations principales --}}
        <div class="details-card main-details-card">

            <div class="report-title-area">
                <div class="report-title-icon">
                    <i class="fa-solid fa-file-shield"></i>
                </div>

                <div class="report-title-content">
                    <span class="section-eyebrow">REPORT INFORMATION</span>
                    <h2>{{ $report->title }}</h2>
                </div>
            </div>

            <div class="details-divider"></div>

            <div class="information-grid">

                <div class="information-item">
                    <span class="info-label">
                        <i class="fa-solid fa-folder"></i>
                        Category
                    </span>
                    <p>{{ $report->category->name ?? 'N/A' }}</p>
                </div>

                <div class="information-item">
                    <span class="info-label">
                        <i class="fa-solid fa-calendar-days"></i>
                        Created
                    </span>
                    <p>{{ $report->created_at->format('d/m/Y H:i') }}</p>
                </div>

                <div class="information-item">
                    <span class="info-label">
                        <i class="fa-solid fa-circle-info"></i>
                        Status
                    </span>

                    <span class="status-badge {{ $statusClass }}">
                        <span class="status-dot"></span>
                        {{ ucwords(str_replace('_', ' ', $status)) }}
                    </span>
                </div>

            </div>

            <div class="details-divider"></div>

            <div class="description-area">
                <span class="info-label">
                    <i class="fa-solid fa-align-left"></i>
                    Description
                </span>

                <p>{{ $report->description }}</p>
            </div>

            <div class="details-divider"></div>

            {{-- Informations suspectes --}}
            <div class="section-heading">
                <div class="section-icon warning-icon">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                </div>

                <div>
                    <h3>Suspicious Information</h3>
                    <p>Additional information related to this report.</p>
                </div>
            </div>

            <div class="suspicious-grid">

                <div class="suspicious-item">
                    <span class="info-label">
                        <i class="fa-solid fa-link"></i>
                        Suspicious URL
                    </span>

                    @if($report->suspicious_url)
                        <a href="{{ $report->suspicious_url }}" target="_blank" rel="noopener noreferrer">
                            {{ $report->suspicious_url }}
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </a>
                    @else
                        <p>N/A</p>
                    @endif
                </div>

                <div class="suspicious-item">
                    <span class="info-label">
                        <i class="fa-solid fa-phone"></i>
                        Suspicious Phone
                    </span>
                    <p>{{ $report->suspicious_phone ?? 'N/A' }}</p>
                </div>

                <div class="suspicious-item">
                    <span class="info-label">
                        <i class="fa-solid fa-envelope"></i>
                        Suspicious Email
                    </span>
                    <p>{{ $report->suspicious_email ?? 'N/A' }}</p>
                </div>

            </div>

        </div>

        {{-- Analyse du risque --}}
        <div class="details-card risk-analysis-card">

            <div class="section-heading">
                <div class="section-icon risk-icon">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>

                <div>
                    <h3>Risk Analysis</h3>
                    <p>Automated preliminary analysis of this report.</p>
                </div>
            </div>

            <div class="risk-result-grid">

                <div class="risk-score-box">
                    <span class="risk-result-label">Risk Score</span>

                    <div class="risk-score-value">
                        {{ $report->risk_score }}<span>/100</span>
                    </div>

                    <div class="risk-progress">
                        <div class="risk-progress-fill {{ $riskClass }}"
                            style="width: {{ min(100, max(0, (int) $report->risk_score)) }}%;">
                        </div>
                    </div>

                    <span class="score-caption">Calculated risk percentage</span>
                </div>

                <div class="risk-level-box">
                    <span class="risk-result-label">Risk Level</span>

                    <span class="risk-level-badge {{ $riskClass }}">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        {{ ucfirst($riskLevel) }}
                    </span>

                    <p>
                        @if($riskLevel === 'high')
                            High risk detected. This report requires particular attention.
                        @elseif($riskLevel === 'medium')
                            Moderate risk detected. Additional verification is recommended.
                        @else
                            Low risk detected based on the available information.
                        @endif
                    </p>
                </div>

            </div>

            <p class="risk-disclaimer">
                <i class="fa-solid fa-circle-info"></i>
                This score is an automated preliminary assessment and does not
                represent a definitive confirmation of fraud.
            </p>

        </div>

        {{-- Indicateurs de risque --}}
        <div class="details-card">

            <div class="section-heading">
                <div class="section-icon">
                    <i class="fa-solid fa-magnifying-glass-chart"></i>
                </div>

                <div>
                    <h3>Risk Indicators</h3>
                    <p>Elements detected during the risk analysis.</p>
                </div>
            </div>

            <div class="indicators-list">

                @forelse($report->indicators as $indicator)

                    <div class="indicator-item">
                        <div class="indicator-information">
                            <span class="indicator-icon">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                            </span>
                            <span>{{ $indicator->indicator_name }}</span>
                        </div>

                        <span class="indicator-points">
                            +{{ $indicator->points }} points
                        </span>
                    </div>

                @empty

                    <div class="details-empty">
                        <i class="fa-solid fa-shield"></i>
                        <p>No risk indicators found.</p>
                    </div>

                @endforelse

            </div>

        </div>

        {{-- Captures d'écran --}}
        <div class="details-card">

            <div class="section-heading">
                <div class="section-icon">
                    <i class="fa-solid fa-images"></i>
                </div>

                <div>
                    <h3>Evidence Screenshots</h3>
                    <p>Images attached to this report.</p>
                </div>
            </div>

            <div class="evidence-grid">

                @forelse($report->screenshots as $screenshot)

                    <a href="{{ asset('storage/' . $screenshot->image_path) }}" target="_blank" rel="noopener noreferrer"
                        class="evidence-item">

                        <img src="{{ asset('storage/' . $screenshot->image_path) }}" alt="Report evidence">

                        <span class="evidence-overlay">
                            <i class="fa-solid fa-expand"></i>
                            View Image
                        </span>

                    </a>

                @empty

                    <div class="details-empty">
                        <i class="fa-solid fa-image"></i>
                        <p>No screenshots uploaded.</p>
                    </div>

                @endforelse

            </div>

        </div>

        {{-- Actions --}}
        <div class="details-actions">

            <a href="{{ route('reports.edit', $report) }}" class="details-action-btn edit-btn">
                <i class="fa-solid fa-pen-to-square"></i>
                Edit Report
            </a>

            <form action="{{ route('reports.destroy', $report) }}" method="POST"
                onsubmit="return confirm('Are you sure you want to delete this report?')">

                @csrf
                @method('DELETE')

                <button type="submit" class="details-action-btn delete-btn">
                    <i class="fa-solid fa-trash"></i>
                    Delete Report
                </button>

            </form>

        </div>

    </div>

@endsection


@push('styles')
    <style>
        /* ==========================================
           REPORT DETAILS - SCAMALERT CYBERSHIELD
        ========================================== */

        body:has(.report-details-page) {
            background: #080d19 !important;
            color: #e5edf8;
        }

        body:has(.report-details-page) main.container {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 38px 24px 60px !important;
            background: transparent !important;
        }

        .report-details-page {
            width: 100%;
            max-width: 1080px;
            margin: 0 auto;
            padding-bottom: 25px;
            box-sizing: border-box;
        }

        /* Header */

        .details-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
            margin-bottom: 32px;
        }

        .details-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 13px;
            margin-bottom: 14px;
            color: #22d3ee;
            background: rgba(34, 211, 238, .08);
            border: 1px solid rgba(34, 211, 238, .2);
            border-radius: 30px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.2px;
        }

        .details-header h1 {
            margin: 0 0 8px;
            color: #f8fafc;
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -.8px;
        }

        .details-header p {
            margin: 0;
            color: #94a3b8;
            font-size: 13px;
        }

        .details-back-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 18px;
            color: #22d3ee;
            background: rgba(34, 211, 238, .07);
            border: 1px solid rgba(34, 211, 238, .23);
            border-radius: 10px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
            transition: all .25s ease;
        }

        .details-back-btn:hover {
            color: #07111e;
            background: #22d3ee;
            border-color: #22d3ee;
            transform: translateY(-2px);
            box-shadow: 0 7px 22px rgba(34, 211, 238, .17);
        }

        /* Cards */

        .details-card {
            position: relative;
            padding: 28px;
            margin-bottom: 22px;
            background: linear-gradient(145deg, rgba(17, 28, 48, .96), rgba(11, 19, 34, .98));
            border: 1px solid rgba(148, 163, 184, .13);
            border-radius: 17px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, .14);
            box-sizing: border-box;
            transition: border-color .25s ease, transform .25s ease;
        }

        .details-card:hover {
            border-color: rgba(34, 211, 238, .2);
        }

        .main-details-card {
            padding: 32px;
        }

        /* Report title */

        .report-title-area {
            display: flex;
            align-items: center;
            gap: 17px;
            min-width: 0;
        }

        .report-title-icon,
        .section-icon {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
            width: 46px;
            height: 46px;
            color: #22d3ee;
            background: rgba(34, 211, 238, .09);
            border: 1px solid rgba(34, 211, 238, .17);
            border-radius: 13px;
            font-size: 17px;
        }

        .report-title-icon {
            width: 54px;
            height: 54px;
            font-size: 21px;
            box-shadow: 0 0 24px rgba(34, 211, 238, .08);
        }

        .report-title-content {
            min-width: 0;
        }

        .section-eyebrow {
            color: #22d3ee;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.3px;
        }

        .report-title-area h2 {
            margin: 6px 0 0;
            color: #f1f5f9;
            font-size: 23px;
            font-weight: 750;
            overflow-wrap: anywhere;
        }

        /* Dividers */

        .details-divider {
            height: 1px;
            margin: 26px 0;
            background: linear-gradient(90deg, rgba(34, 211, 238, .18), rgba(148, 163, 184, .08), transparent);
        }

        /* General information */

        .information-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .information-item,
        .suspicious-item {
            min-width: 0;
        }

        .info-label {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 11px;
            color: #94a3b8;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .2px;
        }

        .info-label i {
            color: #22d3ee;
            font-size: 12px;
        }

        .information-item>p,
        .suspicious-item>p {
            margin: 0;
            color: #e2e8f0;
            font-size: 13px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .description-area>p {
            margin: 0;
            padding: 17px 19px;
            color: #cbd5e1;
            background: rgba(6, 13, 26, .65);
            border: 1px solid rgba(148, 163, 184, .12);
            border-radius: 11px;
            font-size: 13px;
            line-height: 1.9;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        /* Section headings */

        .section-heading {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 23px;
        }

        .section-heading h3 {
            margin: 0 0 6px;
            color: #f1f5f9;
            font-size: 17px;
            font-weight: 750;
        }

        .section-heading p {
            margin: 0;
            color: #8493a9;
            font-size: 11px;
        }

        .warning-icon {
            color: #fbbf24;
            background: rgba(251, 191, 36, .08);
            border-color: rgba(251, 191, 36, .17);
        }

        /* Suspicious information */

        .suspicious-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .suspicious-item {
            padding: 17px;
            background: rgba(6, 13, 26, .55);
            border: 1px solid rgba(148, 163, 184, .12);
            border-radius: 11px;
            transition: border-color .2s, background .2s;
        }

        .suspicious-item:hover {
            background: rgba(34, 211, 238, .035);
            border-color: rgba(34, 211, 238, .2);
        }

        .suspicious-item a {
            display: inline-block;
            color: #22d3ee;
            font-size: 12px;
            overflow-wrap: anywhere;
            text-decoration: none;
        }

        .suspicious-item a i {
            margin-left: 5px;
            font-size: 10px;
        }

        .suspicious-item a:hover {
            color: #67e8f9;
            text-decoration: underline;
        }

        /* Status */

        .status-badge,
        .risk-level-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            width: fit-content;
            padding: 7px 12px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 750;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            background: currentColor;
            border-radius: 50%;
            box-shadow: 0 0 9px currentColor;
        }

        .status-pending {
            color: #fbbf24;
            background: rgba(251, 191, 36, .09);
            border: 1px solid rgba(251, 191, 36, .2);
        }

        .status-review {
            color: #38bdf8;
            background: rgba(56, 189, 248, .09);
            border: 1px solid rgba(56, 189, 248, .2);
        }

        .status-confirmed {
            color: #4ade80;
            background: rgba(74, 222, 128, .09);
            border: 1px solid rgba(74, 222, 128, .2);
        }

        .status-rejected {
            color: #f87171;
            background: rgba(248, 113, 113, .09);
            border: 1px solid rgba(248, 113, 113, .2);
        }

        /* Risk analysis */

        .risk-icon {
            color: #a78bfa;
            background: rgba(139, 92, 246, .09);
            border-color: rgba(139, 92, 246, .2);
        }

        .risk-result-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .risk-score-box,
        .risk-level-box {
            min-width: 0;
            padding: 22px;
            background: rgba(6, 13, 26, .65);
            border: 1px solid rgba(148, 163, 184, .13);
            border-radius: 13px;
        }

        .risk-result-label {
            display: block;
            margin-bottom: 14px;
            color: #94a3b8;
            font-size: 11px;
            font-weight: 700;
        }

        .risk-score-value {
            color: #f8fafc;
            font-size: 39px;
            font-weight: 850;
            line-height: 1.2;
            letter-spacing: -1px;
        }

        .risk-score-value span {
            color: #64748b;
            font-size: 16px;
            font-weight: 500;
            letter-spacing: 0;
        }

        .risk-progress {
            width: 100%;
            height: 8px;
            margin-top: 17px;
            overflow: hidden;
            background: #263449;
            border-radius: 20px;
        }

        .risk-progress-fill {
            height: 100%;
            border-radius: 20px;
            transition: width .5s ease;
        }

        .risk-progress-fill.risk-high {
            background: linear-gradient(90deg, #ef4444, #fb7185);
            box-shadow: 0 0 13px rgba(248, 113, 113, .35);
        }

        .risk-progress-fill.risk-medium {
            background: linear-gradient(90deg, #d97706, #fbbf24);
            box-shadow: 0 0 13px rgba(251, 191, 36, .3);
        }

        .risk-progress-fill.risk-low {
            background: linear-gradient(90deg, #16a34a, #4ade80);
            box-shadow: 0 0 13px rgba(74, 222, 128, .3);
        }

        .score-caption {
            display: block;
            margin-top: 10px;
            color: #64748b;
            font-size: 10px;
        }

        .risk-level-badge {
            margin-bottom: 13px;
            padding: 9px 15px;
            font-size: 13px;
        }

        .risk-level-badge.risk-high {
            color: #f87171;
            background: rgba(248, 113, 113, .1);
            border: 1px solid rgba(248, 113, 113, .22);
        }

        .risk-level-badge.risk-medium {
            color: #fbbf24;
            background: rgba(251, 191, 36, .1);
            border: 1px solid rgba(251, 191, 36, .22);
        }

        .risk-level-badge.risk-low {
            color: #4ade80;
            background: rgba(74, 222, 128, .1);
            border: 1px solid rgba(74, 222, 128, .22);
        }

        .risk-level-box>p {
            margin: 0;
            color: #94a3b8;
            font-size: 11px;
            line-height: 1.8;
        }

        .risk-disclaimer {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin: 18px 0 0;
            padding: 14px 16px;
            color: #9caec2;
            background: rgba(34, 211, 238, .045);
            border: 1px solid rgba(34, 211, 238, .12);
            border-radius: 10px;
            font-size: 11px;
            line-height: 1.7;
        }

        .risk-disclaimer i {
            margin-top: 2px;
            color: #22d3ee;
        }

        /* Indicators */

        .indicators-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .indicator-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 14px 16px;
            background: rgba(6, 13, 26, .55);
            border: 1px solid rgba(148, 163, 184, .12);
            border-radius: 10px;
            transition: border-color .2s, transform .2s;
        }

        .indicator-item:hover {
            border-color: rgba(251, 191, 36, .2);
            transform: translateX(3px);
        }

        .indicator-information {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            color: #cbd5e1;
            font-size: 12px;
            overflow-wrap: anywhere;
        }

        .indicator-icon {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
            width: 30px;
            height: 30px;
            color: #fbbf24;
            background: rgba(251, 191, 36, .08);
            border-radius: 9px;
            font-size: 11px;
        }

        .indicator-points {
            flex-shrink: 0;
            padding: 6px 10px;
            color: #fbbf24;
            background: rgba(251, 191, 36, .08);
            border-radius: 7px;
            font-size: 10px;
            font-weight: 800;
        }

        /* Evidence screenshots */

        .evidence-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .evidence-item {
            position: relative;
            display: block;
            height: 190px;
            overflow: hidden;
            background: #080e1b;
            border: 1px solid rgba(148, 163, 184, .15);
            border-radius: 12px;
            text-decoration: none;
        }

        .evidence-item img {
            display: block;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .35s ease;
        }

        .evidence-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 9px;
            color: #fff;
            background: rgba(5, 12, 25, .76);
            font-size: 12px;
            font-weight: 700;
            opacity: 0;
            transition: opacity .25s ease;
        }

        .evidence-item:hover img {
            transform: scale(1.07);
        }

        .evidence-item:hover .evidence-overlay {
            opacity: 1;
        }

        /* Empty states */

        .details-empty {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            grid-column: 1 / -1;
            width: 100%;
            min-height: 140px;
            padding: 22px;
            color: #718096;
            background: rgba(6, 13, 26, .5);
            border: 1px dashed rgba(148, 163, 184, .25);
            border-radius: 11px;
            text-align: center;
            box-sizing: border-box;
        }

        .details-empty i {
            margin-bottom: 11px;
            color: #22d3ee;
            font-size: 24px;
        }

        .details-empty p {
            margin: 0;
            font-size: 12px;
        }

        /* Actions */

        .details-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 28px;
        }

        .details-actions form {
            margin: 0;
        }

        .details-action-btn {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 9px;
            min-height: 43px;
            padding: 11px 20px;
            border: 1px solid transparent;
            border-radius: 10px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 750;
            text-decoration: none;
            cursor: pointer;
            transition: all .25s ease;
        }

        .edit-btn {
            color: #07111e;
            background: linear-gradient(110deg, #22d3ee, #67e8f9);
            border-color: #22d3ee;
            box-shadow: 0 5px 18px rgba(34, 211, 238, .12);
        }

        .edit-btn:hover {
            color: #07111e;
            background: #a5f3fc;
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(34, 211, 238, .2);
        }

        .delete-btn {
            color: #f87171;
            background: rgba(248, 113, 113, .07);
            border-color: rgba(248, 113, 113, .25);
        }

        .delete-btn:hover {
            color: #fff;
            background: #dc2626;
            border-color: #dc2626;
            transform: translateY(-2px);
        }

        /* Responsive */

        @media (max-width: 768px) {
            body:has(.report-details-page) main.container {
                padding: 28px 17px 45px !important;
            }

            .details-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .information-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .evidence-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .report-title-area h2 {
                font-size: 20px;
            }
        }

        @media (max-width: 550px) {
            body:has(.report-details-page) main.container {
                padding: 22px 12px 35px !important;
            }

            .details-header h1 {
                font-size: 26px;
            }

            .details-card,
            .main-details-card {
                padding: 19px;
                border-radius: 14px;
            }

            .information-grid,
            .suspicious-grid,
            .risk-result-grid,
            .evidence-grid {
                grid-template-columns: 1fr;
            }

            .indicator-item {
                align-items: flex-start;
                flex-direction: column;
            }

            .details-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .details-actions form {
                width: 100%;
            }

            .details-action-btn {
                width: 100%;
                box-sizing: border-box;
            }

            .evidence-item {
                height: 210px;
            }

            .details-back-btn {
                width: fit-content;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .report-details-page *,
            .report-details-page *::before,
            .report-details-page *::after {
                transition-duration: .01ms !important;
            }
        }
    </style>
@endpush