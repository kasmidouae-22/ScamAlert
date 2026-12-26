@extends('layouts.app')

@section('title', 'My Reports — ScamAlert')

@section('content')

    <div class="scam-dashboard">

        {{-- HERO SECTION --}}
        <section class="dashboard-hero">
            <div class="hero-glow hero-glow-one"></div>
            <div class="hero-glow hero-glow-two"></div>

            <div class="hero-content">
                <div class="hero-label">
                    <span class="live-dot"></span>
                    SCAMALERT INTELLIGENCE CENTER
                </div>

                <h1>
                    Your reports.<br>
                    <span>Your digital protection.</span>
                </h1>

                <p>
                    Monitor suspicious activities, follow your reports
                    and help build a safer digital world.
                </p>

                <a href="{{ route('reports.create') }}" class="hero-create-btn">
                    <i class="fa-solid fa-plus"></i>
                    Submit a new report
                    <i class="fa-solid fa-arrow-right arrow-icon"></i>
                </a>
            </div>

            <div class="hero-visual">
                <div class="orbit orbit-one"></div>
                <div class="orbit orbit-two"></div>
                <div class="orbit orbit-three"></div>

                <div class="shield-core">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>

                <span class="orbit-point point-one"></span>
                <span class="orbit-point point-two"></span>
                <span class="orbit-point point-three"></span>

                <div class="visual-caption">
                    <span class="visual-caption-dot"></span>
                    PROTECTION ACTIVE
                </div>
            </div>

            <div class="hero-bottom-line"></div>
        </section>

        {{-- WELCOME / SECTION TITLE --}}
        <div class="dashboard-intro">
            <div>
                <span class="section-kicker">OVERVIEW</span>
                <h2>Your activity dashboard</h2>
                <p>Everything you need to track your submitted reports.</p>
            </div>

            <div class="dashboard-actions">
                <a href="{{ route('home') }}" class="dashboard-home-btn">
                    <i class="fa-solid fa-house"></i>
                    Accueil
                </a>

                <div class="dashboard-date">
                    <i class="fa-regular fa-calendar"></i>
                    {{ now()->format('d M Y') }}
                </div>
            </div>
        </div>

        {{-- STATISTICS --}}
        <section class="dashboard-stats">

            <article class="stat-card stat-total">
                <div class="stat-top">
                    <div class="stat-icon">
                        <i class="fa-solid fa-file-shield"></i>
                    </div>
                    <span class="stat-tag">ALL TIME</span>
                </div>

                <div class="stat-number">{{ $reports->total() }}</div>
                <div class="stat-title">Total reports</div>
                <div class="stat-description">Matching reports submitted by you</div>

                <div class="stat-decoration decoration-cyan"></div>
            </article>

            <article class="stat-card stat-current">
                <div class="stat-top">
                    <div class="stat-icon">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <span class="stat-tag">THIS PAGE</span>
                </div>

                <div class="stat-number">{{ $reports->count() }}</div>
                <div class="stat-title">Displayed reports</div>
                <div class="stat-description">Reports currently displayed</div>

                <div class="stat-decoration decoration-violet"></div>
            </article>

            <article class="stat-card stat-security">
                <div class="stat-top">
                    <div class="stat-icon">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>
                    <span class="stat-tag">SECURITY</span>
                </div>

                <div class="stat-number">24/7</div>
                <div class="stat-title">Stay protected</div>
                <div class="stat-description">Help identify online threats</div>

                <div class="stat-decoration decoration-blue"></div>
            </article>

        </section>

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div class="dashboard-alert">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        {{-- REPORTS SECTION --}}
        <section class="activity-section">

            <div class="activity-heading">
                <div>
                    <span class="section-kicker">YOUR SUBMISSIONS</span>
                    <h2>Recent reports</h2>
                    <p>Review the details and current status of your reports.</p>
                </div>

                <div class="activity-count">
                    <span class="count-pulse"></span>
                    {{ $reports->total() }} TOTAL
                </div>
            </div>

            {{-- RECHERCHE ET FILTRAGE --}}
            <form action="{{ route('reports.index') }}" method="GET" class="reports-filter-bar">

                <div class="report-search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>

                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Search by title, description, URL, phone or email...">
                </div>

                <div class="report-status-filter">
                    <i class="fa-solid fa-filter"></i>

                    <select name="status">
                        <option value="">All statuses</option>

                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>
                            Pending
                        </option>

                        <option value="under_review" {{ request('status') === 'under_review' ? 'selected' : '' }}>
                            Under review
                        </option>

                        <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>
                            Confirmed
                        </option>

                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>
                            Rejected
                        </option>
                    </select>
                </div>

                <button type="submit" class="report-filter-btn">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    Search
                </button>

                @if(request()->filled('search') || request()->filled('status'))
                    <a href="{{ route('reports.index') }}" class="report-reset-btn">
                        <i class="fa-solid fa-rotate-left"></i>
                        Reset
                    </a>
                @endif

            </form>

            <div class="reports-grid">

                @forelse($reports as $report)

                    @php
                        $status = strtolower($report->status ?? 'pending');
                        $riskLevel = strtolower($report->risk_level ?? 'unknown');

                        $statusLabels = [
                            'pending' => 'Pending',
                            'under_review' => 'Under review',
                            'confirmed' => 'Confirmed',
                            'rejected' => 'Rejected',
                        ];

                        $riskLabels = [
                            'low' => 'Low risk',
                            'medium' => 'Medium risk',
                            'high' => 'High risk',
                        ];

                        $riskColors = [
                            'low' => '#34d399',
                            'medium' => '#fbbf24',
                            'high' => '#fb7185',
                        ];

                        $riskScore = min(100, max(0, (int) ($report->risk_score ?? 0)));
                    @endphp

                    <article class="modern-report-card">

                        <div class="card-top-line"></div>

                        {{-- CARD HEADER --}}
                        <div class="modern-card-header">

                            <div class="report-id">
                                <div class="report-id-icon">
                                    <i class="fa-solid fa-fingerprint"></i>
                                </div>

                                <div>
                                    <span>REPORT REFERENCE</span>
                                    <strong>#{{ str_pad($report->id, 4, '0', STR_PAD_LEFT) }}</strong>
                                </div>
                            </div>

                            <span class="modern-status status-{{ $status }}">
                                <span class="status-indicator"></span>
                                {{ $statusLabels[$status] ?? ucfirst(str_replace('_', ' ', $status)) }}
                            </span>

                        </div>

                        {{-- REPORT CONTENT --}}
                        <div class="modern-card-content">

                            <h3>{{ $report->title }}</h3>

                            <p class="modern-description">
                                {{ Str::limit($report->description, 125) }}
                            </p>

                        </div>

                        {{-- RISK ANALYSIS --}}
                        <div class="modern-risk-box">

                            <div class="risk-box-header">
                                <div class="risk-heading">
                                    <i class="fa-solid fa-chart-line"></i>
                                    Risk assessment
                                </div>

                                <span class="risk-label risk-label-{{ $riskLevel }}">
                                    {{ $riskLabels[$riskLevel] ?? ucfirst($riskLevel) }}
                                </span>
                            </div>

                            <div class="risk-progress-info">
                                <span>Risk score</span>
                                <strong>{{ $riskScore }}<small>/100</small></strong>
                            </div>

                            <div class="risk-progress-track">
                                <div class="risk-progress-fill"
                                    style="width: {{ $riskScore }}%; background: {{ $riskColors[$riskLevel] ?? '#94a3b8' }};">
                                </div>
                            </div>

                        </div>

                        {{-- METADATA --}}
                        <div class="modern-metadata">

                            @if($report->category)
                                <div class="metadata-item">
                                    <i class="fa-solid fa-folder-open"></i>
                                    <span>{{ $report->category->name }}</span>
                                </div>
                            @endif

                            <div class="metadata-item">
                                <i class="fa-regular fa-calendar"></i>
                                <span>{{ $report->created_at->format('d M Y') }}</span>
                            </div>

                        </div>

                        {{-- CARD FOOTER --}}
                        <div class="modern-card-footer">

                            <span class="footer-reference">
                                <i class="fa-solid fa-shield-halved"></i>
                                SCAMALERT
                            </span>

                            <a href="{{ route('reports.show', $report->id) }}" class="modern-details-btn">
                                View report
                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                            </a>

                        </div>

                    </article>

                @empty

                    <div class="modern-empty-state">

                        <div class="empty-visual">
                            <div class="empty-circle empty-circle-one"></div>
                            <div class="empty-circle empty-circle-two"></div>
                            <div class="empty-shield">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>
                        </div>

                        <span class="section-kicker">YOUR SECURITY JOURNEY</span>

                        @if(request()->filled('search') || request()->filled('status'))

                            <h3>No matching reports found</h3>

                            <p>
                                No reports match your search or selected status.
                                Try changing your search criteria or reset the filters.
                            </p>

                            <a href="{{ route('reports.index') }}" class="hero-create-btn">
                                <i class="fa-solid fa-rotate-left"></i>
                                Reset filters
                            </a>

                        @else

                            <h3>No reports submitted yet</h3>

                            <p>
                                Your report history is currently empty.
                                If you encounter a suspicious activity online,
                                you can report it here and help protect others.
                            </p>

                            <a href="{{ route('reports.create') }}" class="hero-create-btn">
                                <i class="fa-solid fa-plus"></i>
                                Create your first report
                                <i class="fa-solid fa-arrow-right arrow-icon"></i>
                            </a>

                        @endif

                    </div>

                @endforelse

            </div>

            {{-- PAGINATION --}}
            @if($reports->hasPages())
                <div class="modern-pagination">
                    {{ $reports->links() }}
                </div>
            @endif

        </section>

        {{-- FOOTER MESSAGE --}}
        <div class="dashboard-footer-note">
            <i class="fa-solid fa-lock"></i>
            <span>Your reports are private and visible only to you and authorized administrators.</span>
            <span class="footer-secure">SECURE CONNECTION</span>
        </div>

    </div>

@endsection

@push('styles')
    <style>
        /* =========================================
                       CYBERSHIELD DASHBOARD
                    ========================================= */

        .scam-dashboard {
            --cyan: #22d3ee;
            --violet: #8b5cf6;
            --blue: #3b82f6;
            --main-bg: #080d19;
            --card-bg: #101a2c;
            --muted: #91a2ba;

            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 15px 0 45px;
            color: #edf4ff;
            font-family: 'Inter', sans-serif;
        }

        .scam-dashboard * {
            box-sizing: border-box;
        }

        /* HERO */
        .dashboard-hero {
            position: relative;
            min-height: 340px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            overflow: hidden;
            padding: 45px 50px;
            margin-bottom: 42px;
            border-radius: 25px;
            border: 1px solid rgba(34, 211, 238, .2);
            background: linear-gradient(110deg, rgba(10, 24, 44, .98) 0%, rgba(12, 22, 42, .94) 55%, rgba(30, 23, 63, .92) 100%);
            box-shadow: 0 25px 70px rgba(0, 0, 0, .22);
        }

        .dashboard-hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(34, 211, 238, .035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(34, 211, 238, .035) 1px, transparent 1px);
            background-size: 35px 35px;
            mask-image: linear-gradient(to right, black, transparent 90%);
            pointer-events: none;
        }

        .hero-glow {
            position: absolute;
            border-radius: 50%;
            filter: blur(75px);
            pointer-events: none;
        }

        .hero-glow-one {
            width: 230px;
            height: 230px;
            background: rgba(34, 211, 238, .13);
            top: -100px;
            left: 25%;
        }

        .hero-glow-two {
            width: 240px;
            height: 240px;
            background: rgba(139, 92, 246, .17);
            right: 5%;
            bottom: -130px;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 570px;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #67e8f9;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 24px;
        }

        .live-dot,
        .visual-caption-dot,
        .count-pulse {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #34d399;
            box-shadow: 0 0 12px rgba(52, 211, 153, .8);
        }

        .live-dot {
            animation: livePulse 2s infinite;
        }

        .hero-content h1 {
            color: #f8fafc;
            font-size: clamp(32px, 4vw, 47px);
            font-weight: 800;
            line-height: 1.16;
            letter-spacing: -1.8px;
            margin-bottom: 17px;
        }

        .hero-content h1 span {
            background: linear-gradient(90deg, #22d3ee, #a78bfa);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero-content p {
            max-width: 440px;
            color: #a4b3c8;
            font-size: 14px;
            line-height: 1.9;
            margin-bottom: 25px;
        }

        .hero-create-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 13px 19px;
            border-radius: 11px;
            color: #071421 !important;
            background: linear-gradient(110deg, #22d3ee, #67e8f9);
            box-shadow: 0 7px 25px rgba(34, 211, 238, .19);
            font-size: 12px;
            font-weight: 800;
            text-decoration: none;
            transition: .3s ease;
        }

        .hero-create-btn:hover {
            color: #071421 !important;
            transform: translateY(-3px);
            box-shadow: 0 12px 32px rgba(34, 211, 238, .32);
        }

        .arrow-icon {
            transition: transform .3s;
        }

        .hero-create-btn:hover .arrow-icon {
            transform: translateX(4px);
        }

        .hero-bottom-line {
            position: absolute;
            left: 0;
            bottom: 0;
            height: 2px;
            width: 100%;
            background: linear-gradient(90deg, transparent, #22d3ee, #8b5cf6, transparent);
            opacity: .7;
        }

        /* HERO VISUAL */
        .hero-visual {
            position: relative;
            z-index: 1;
            width: 250px;
            height: 250px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 30px;
        }

        .shield-core {
            width: 105px;
            height: 105px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 32px;
            color: #67e8f9;
            font-size: 47px;
            background: linear-gradient(145deg, rgba(34, 211, 238, .19), rgba(139, 92, 246, .16));
            border: 1px solid rgba(103, 232, 249, .4);
            box-shadow: 0 0 35px rgba(34, 211, 238, .15), inset 0 0 25px rgba(34, 211, 238, .08);
            transform: rotate(-8deg);
            animation: shieldFloat 5s ease-in-out infinite;
        }

        .orbit {
            position: absolute;
            border: 1px solid rgba(34, 211, 238, .19);
            border-radius: 50%;
        }

        .orbit-one {
            width: 155px;
            height: 155px;
            transform: rotate(35deg);
        }

        .orbit-two {
            width: 205px;
            height: 205px;
            border-color: rgba(139, 92, 246, .25);
        }

        .orbit-three {
            width: 245px;
            height: 245px;
            border-style: dashed;
            border-color: rgba(34, 211, 238, .17);
            animation: orbitRotate 35s linear infinite;
        }

        .orbit-point {
            position: absolute;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #22d3ee;
            box-shadow: 0 0 15px #22d3ee;
        }

        .point-one {
            top: 20px;
            left: 80px;
        }

        .point-two {
            right: 13px;
            top: 110px;
            background: #a78bfa;
            box-shadow: 0 0 15px #8b5cf6;
        }

        .point-three {
            bottom: 30px;
            left: 35px;
        }

        .visual-caption {
            position: absolute;
            bottom: -10px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            color: #9caec4;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.3px;
            background: rgba(8, 13, 25, .8);
            border: 1px solid rgba(52, 211, 153, .2);
            border-radius: 30px;
            white-space: nowrap;
        }

        /* INTRO */
        .dashboard-intro {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 21px;
        }

        .section-kicker {
            display: block;
            color: #22d3ee;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 2px;
            margin-bottom: 9px;
        }

        .dashboard-intro h2,
        .activity-heading h2 {
            color: #f1f5f9;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -.5px;
            margin: 0 0 6px;
        }

        .dashboard-intro p,
        .activity-heading p {
            color: #8fa1ba;
            font-size: 12px;
            margin: 0;
        }

        .dashboard-date {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: #a8bad0;
            background: rgba(17, 28, 48, .8);
            border: 1px solid rgba(148, 163, 184, .13);
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 11px;
            white-space: nowrap;
        }

        .dashboard-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            flex-wrap: wrap;
        }

        .dashboard-home-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 10px 15px;
            border-radius: 10px;
            color: #67e8f9;
            background: rgba(34, 211, 238, .08);
            border: 1px solid rgba(34, 211, 238, .25);
            font-size: 11px;
            font-weight: 800;
            text-decoration: none;
            white-space: nowrap;
            transition: all .3s ease;
        }

        .dashboard-home-btn:hover {
            color: #071421;
            background: #22d3ee;
            border-color: #22d3ee;
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(34, 211, 238, .2);
        }

        /* STATISTICS */
        .dashboard-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 17px;
            margin-bottom: 43px;
        }

        .stat-card {
            position: relative;
            overflow: hidden;
            min-height: 180px;
            padding: 22px;
            border-radius: 17px;
            background: linear-gradient(145deg, #121f34, #0d1728);
            border: 1px solid rgba(148, 163, 184, .13);
            transition: transform .3s, border-color .3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-color: rgba(34, 211, 238, .35);
        }

        .stat-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            font-size: 17px;
        }

        .stat-total .stat-icon {
            color: #22d3ee;
            background: rgba(34, 211, 238, .11);
        }

        .stat-current .stat-icon {
            color: #a78bfa;
            background: rgba(139, 92, 246, .13);
        }

        .stat-security .stat-icon {
            color: #60a5fa;
            background: rgba(59, 130, 246, .13);
        }

        .stat-tag {
            color: #71839d;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1.3px;
        }

        .stat-number {
            color: #f8fafc;
            font-size: 31px;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 6px;
        }

        .stat-title {
            color: #dce8f8;
            font-size: 12px;
            font-weight: 700;
        }

        .stat-description {
            color: #7588a2;
            font-size: 10px;
            margin-top: 4px;
        }

        .stat-decoration {
            position: absolute;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            filter: blur(40px);
            right: -35px;
            bottom: -50px;
            opacity: .17;
        }

        .decoration-cyan {
            background: #22d3ee;
        }

        .decoration-violet {
            background: #8b5cf6;
        }

        .decoration-blue {
            background: #3b82f6;
        }

        /* ALERT */
        .dashboard-alert {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 14px 17px;
            margin-bottom: 25px;
            border-radius: 12px;
            color: #6ee7b7;
            background: rgba(52, 211, 153, .07);
            border: 1px solid rgba(52, 211, 153, .2);
            font-size: 12px;
        }

        /* ACTIVITY SECTION */
        .activity-section {
            margin-bottom: 35px;
        }

        .activity-heading {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 22px;
        }

        .activity-count {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 9px 13px;
            color: #a5b5ca;
            background: rgba(17, 28, 48, .8);
            border: 1px solid rgba(148, 163, 184, .13);
            border-radius: 30px;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 1px;
            white-space: nowrap;
        }

        /* SEARCH AND FILTER */
        .reports-filter-bar {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            padding: 17px;
            margin-bottom: 22px;
            border-radius: 15px;
            background: linear-gradient(145deg, #111d30, #0c1525);
            border: 1px solid rgba(148, 163, 184, .14);
        }

        .report-search-box {
            position: relative;
            flex: 1;
            min-width: 220px;
        }

        .report-search-box>i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #22d3ee;
            font-size: 13px;
        }

        .report-search-box input,
        .report-status-filter select {
            width: 100%;
            height: 44px;
            padding: 0 14px;
            border-radius: 10px;
            outline: none;
            color: #e2eaf5;
            background: #0a1425;
            border: 1px solid rgba(148, 163, 184, .18);
            font-size: 11px;
            transition: .3s ease;
        }

        .report-search-box input {
            padding-left: 40px;
        }

        .report-search-box input::placeholder {
            color: #71839c;
        }

        .report-search-box input:focus,
        .report-status-filter select:focus {
            border-color: #22d3ee;
            box-shadow: 0 0 0 3px rgba(34, 211, 238, .08);
        }

        .report-status-filter {
            position: relative;
            width: 180px;
        }

        .report-status-filter>i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 1;
            color: #22d3ee;
            font-size: 11px;
            pointer-events: none;
        }

        .report-status-filter select {
            padding-left: 34px;
            cursor: pointer;
        }

        .report-status-filter select option {
            color: #e2eaf5;
            background: #101a2c;
        }

        .report-filter-btn,
        .report-reset-btn {
            height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 0 17px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: 800;
            text-decoration: none;
            white-space: nowrap;
            transition: .3s ease;
        }

        .report-filter-btn {
            color: #071421;
            background: linear-gradient(110deg, #22d3ee, #67e8f9);
            border: none;
            cursor: pointer;
        }

        .report-filter-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(34, 211, 238, .2);
        }

        .report-reset-btn {
            color: #a5b5ca;
            background: rgba(148, 163, 184, .07);
            border: 1px solid rgba(148, 163, 184, .17);
        }

        .report-reset-btn:hover {
            color: #67e8f9;
            border-color: rgba(34, 211, 238, .4);
        }

        /* REPORT CARDS */
        .reports-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .modern-report-card {
            position: relative;
            overflow: hidden;
            min-width: 0;
            padding: 21px;
            border-radius: 17px;
            background: linear-gradient(145deg, #111d30, #0c1525);
            border: 1px solid rgba(148, 163, 184, .14);
            transition: transform .3s, border-color .3s, box-shadow .3s;
        }

        .modern-report-card:hover {
            transform: translateY(-5px);
            border-color: rgba(34, 211, 238, .37);
            box-shadow: 0 17px 35px rgba(0, 0, 0, .25);
        }

        .card-top-line {
            position: absolute;
            top: 0;
            left: 20px;
            right: 20px;
            height: 2px;
            background: linear-gradient(90deg, transparent, #22d3ee, #8b5cf6, transparent);
            opacity: .65;
        }

        .modern-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }

        .report-id {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .report-id-icon {
            width: 37px;
            height: 37px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            color: #22d3ee;
            background: rgba(34, 211, 238, .09);
            font-size: 14px;
        }

        .report-id div:last-child {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .report-id span {
            color: #7589a3;
            font-size: 8px;
            font-weight: 800;
            letter-spacing: 1.2px;
        }

        .report-id strong {
            color: #c8d6e8;
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
        }

        .modern-status {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 10px;
            border-radius: 30px;
            font-size: 9px;
            font-weight: 800;
            white-space: nowrap;
        }

        .status-indicator {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        .status-pending {
            color: #fbbf24;
            background: rgba(251, 191, 36, .09);
        }

        .status-under_review {
            color: #60a5fa;
            background: rgba(59, 130, 246, .12);
        }

        .status-confirmed {
            color: #34d399;
            background: rgba(52, 211, 153, .1);
        }

        .status-rejected {
            color: #fb7185;
            background: rgba(251, 113, 133, .1);
        }

        .modern-card-content h3 {
            color: #edf4ff;
            font-size: 16px;
            font-weight: 800;
            line-height: 1.5;
            margin: 0 0 9px;
            overflow-wrap: anywhere;
        }

        .modern-description {
            color: #8fa1b9;
            font-size: 11px;
            line-height: 1.8;
            min-height: 40px;
            margin: 0 0 19px;
            overflow-wrap: anywhere;
        }

        /* RISK BOX */
        .modern-risk-box {
            padding: 14px;
            border-radius: 12px;
            background: rgba(6, 13, 25, .56);
            border: 1px solid rgba(148, 163, 184, .09);
        }

        .risk-box-header,
        .risk-progress-info {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .risk-box-header {
            margin-bottom: 15px;
        }

        .risk-heading {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #aabbd0;
            font-size: 10px;
            font-weight: 700;
        }

        .risk-heading i {
            color: #22d3ee;
        }

        .risk-label {
            font-size: 9px;
            font-weight: 800;
        }

        .risk-label-low {
            color: #34d399;
        }

        .risk-label-medium {
            color: #fbbf24;
        }

        .risk-label-high {
            color: #fb7185;
        }

        .risk-progress-info {
            color: #778ba5;
            font-size: 9px;
            margin-bottom: 8px;
        }

        .risk-progress-info strong {
            color: #e5edf8;
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
        }

        .risk-progress-info small {
            color: #6e8099;
            font-size: 9px;
        }

        .risk-progress-track {
            height: 5px;
            overflow: hidden;
            border-radius: 20px;
            background: #202d40;
        }

        .risk-progress-fill {
            height: 100%;
            border-radius: 20px;
            box-shadow: 0 0 12px currentColor;
            transition: width .7s ease;
        }

        /* METADATA */
        .modern-metadata {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 17px;
            padding: 17px 0;
        }

        .metadata-item {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #8799b1;
            font-size: 9px;
        }

        .metadata-item i {
            color: #22d3ee;
            font-size: 10px;
        }

        /* CARD FOOTER */
        .modern-card-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding-top: 14px;
            border-top: 1px solid rgba(148, 163, 184, .1);
        }

        .footer-reference {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #60738d;
            font-size: 8px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .footer-reference i {
            color: #22d3ee;
        }

        .modern-details-btn {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: #67e8f9 !important;
            font-size: 10px;
            font-weight: 800;
            text-decoration: none;
            transition: .25s;
        }

        .modern-details-btn:hover {
            color: white !important;
            gap: 13px;
        }

        /* EMPTY STATE */
        .modern-empty-state {
            grid-column: 1 / -1;
            position: relative;
            overflow: hidden;
            text-align: center;
            padding: 55px 25px;
            border-radius: 20px;
            background: radial-gradient(ellipse at center, rgba(34, 211, 238, .08), transparent 65%), #101a2c;
            border: 1px dashed rgba(34, 211, 238, .24);
        }

        .empty-visual {
            position: relative;
            width: 120px;
            height: 120px;
            margin: 0 auto 23px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .empty-circle {
            position: absolute;
            border: 1px solid rgba(34, 211, 238, .2);
            border-radius: 50%;
        }

        .empty-circle-one {
            width: 90px;
            height: 90px;
        }

        .empty-circle-two {
            width: 120px;
            height: 120px;
            border-style: dashed;
        }

        .empty-shield {
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #67e8f9;
            background: rgba(34, 211, 238, .12);
            border-radius: 18px;
            font-size: 25px;
        }

        .modern-empty-state h3 {
            color: #f1f5f9;
            font-size: 21px;
            font-weight: 800;
            margin: 8px 0 10px;
        }

        .modern-empty-state p {
            max-width: 440px;
            margin: 0 auto 23px;
            color: #8fa1b9;
            font-size: 12px;
            line-height: 1.9;
        }

        /* PAGINATION */
        .modern-pagination {
            display: flex;
            justify-content: center;
            margin-top: 28px;
            overflow-x: auto;
        }

        .modern-pagination nav {
            max-width: 100%;
        }

        .modern-pagination nav div:first-child {
            color: #8fa1b9;
            font-size: 11px;
        }

        .modern-pagination a,
        .modern-pagination span[aria-current="page"] span,
        .modern-pagination nav button {
            background: #111d30 !important;
            color: #b9c9dc !important;
            border-color: rgba(148, 163, 184, .15) !important;
        }

        .modern-pagination span[aria-current="page"] span {
            background: #22d3ee !important;
            color: #071421 !important;
            border-color: #22d3ee !important;
        }

        /* FOOTER NOTE */
        .dashboard-footer-note {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 15px 18px;
            border-top: 1px solid rgba(148, 163, 184, .12);
            color: #71839c;
            font-size: 10px;
        }

        .dashboard-footer-note>i {
            color: #34d399;
        }

        .footer-secure {
            margin-left: auto;
            color: #34d399;
            font-size: 8px;
            font-weight: 800;
            letter-spacing: 1px;
            white-space: nowrap;
        }


        /* ANIMATIONS */
        @keyframes shieldFloat {

            0%,
            100% {
                transform: translateY(0) rotate(-8deg);
            }

            50% {
                transform: translateY(-10px) rotate(-4deg);
            }
        }

        @keyframes orbitRotate {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        @keyframes livePulse {

            0%,
            100% {
                opacity: 1;
                box-shadow: 0 0 12px rgba(52, 211, 153, .8);
            }

            50% {
                opacity: .4;
                box-shadow: 0 0 3px rgba(52, 211, 153, .3);
            }
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .dashboard-hero {
                padding: 35px;
            }

            .hero-visual {
                transform: scale(.8);
                margin-right: 0;
            }

            .hero-content {
                max-width: 470px;
            }
        }

        @media (max-width: 700px) {
            .scam-dashboard {
                padding-top: 5px;
            }

            .dashboard-hero {
                min-height: auto;
                padding: 35px 25px;
            }

            .hero-visual {
                display: none;
            }

            .hero-content h1 {
                font-size: 35px;
            }

            .dashboard-stats {
                grid-template-columns: 1fr;
                gap: 12px;
                margin-bottom: 33px;
            }

            .stat-card {
                min-height: 150px;
            }

            .reports-grid {
                grid-template-columns: 1fr;
            }

            .dashboard-intro,
            .activity-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .dashboard-actions {
                width: 100%;
                justify-content: space-between;
            }

            .dashboard-date {
                align-self: flex-start;
            }

            .dashboard-footer-note {
                flex-wrap: wrap;
            }
        }

        @media (max-width: 600px) {
            .reports-filter-bar {
                flex-direction: column;
                align-items: stretch;
            }

            .report-search-box,
            .report-status-filter {
                width: 100%;
                min-width: 0;
            }

            .report-filter-btn,
            .report-reset-btn {
                width: 100%;
            }
        }

        @media (max-width: 420px) {
            .dashboard-hero {
                padding: 29px 19px;
                border-radius: 18px;
            }

            .hero-content h1 {
                font-size: 30px;
            }

            .hero-content p {
                font-size: 12px;
            }

            .hero-create-btn {
                width: 100%;
                justify-content: center;
            }

            .modern-report-card {
                padding: 16px;
            }

            .modern-card-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .footer-secure {
                margin-left: 0;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .scam-dashboard *,
            .scam-dashboard *::before,
            .scam-dashboard *::after {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
@endpush