@include('admin.head')

<style>
    :root {
        --fl-brand: #215F9C;
        --fl-brand-dark: #164470;
        --fl-brand-deep: #0f2c4c;
        --fl-brand-soft: #eef5fb;
        --fl-brand-tint: rgba(33, 95, 156, 0.12);
        --fl-ink: #0f172a;
        --fl-ink-soft: #64748b;
        --fl-border: #e2e8f0;
        --fl-surface: #ffffff;
        --fl-bg-soft: #f8fafc;
        --fl-shadow: 0 16px 40px rgba(15, 23, 42, 0.06);
    }

    .ann-show-page {
        padding-bottom: 40px;
    }

    /* Hero Banner */
    .ann-show-hero {
        border: 0;
        border-radius: 26px;
        overflow: hidden;
        background:
            radial-gradient(circle at top right, rgba(255, 255, 255, 0.16), transparent 26%),
            radial-gradient(circle at bottom left, rgba(56, 189, 248, 0.14), transparent 32%),
            linear-gradient(135deg, #0f2c4c 0%, #215F9C 58%, #2e78bf 100%);
        box-shadow: 0 22px 52px rgba(33, 95, 156, 0.20);
        margin-bottom: 24px;
    }

    .ann-show-hero .card-body {
        padding: 30px 32px;
    }

    .ann-hero-nav {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 13px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.14);
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: background 0.18s ease;
    }

    .ann-hero-nav:hover {
        background: rgba(255, 255, 255, 0.24);
        color: #ffffff;
    }

    .ann-hero-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.18);
        color: #ffffff;
        font-size: 11.5px;
        font-weight: 700;
    }

    .ann-show-title {
        color: #ffffff;
        font-size: 1.75rem;
        font-weight: 800;
        letter-spacing: -0.025em;
        margin: 14px 0 8px;
        word-break: break-word;
    }

    .ann-show-subtitle {
        color: rgba(255, 255, 255, 0.84);
        font-size: 13.5px;
        margin-bottom: 0;
    }

    .btn-hero-action {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 700;
        border: 0;
        text-decoration: none;
        cursor: pointer;
        transition: transform 0.15s ease, opacity 0.15s ease;
    }

    .btn-hero-action:hover {
        transform: translateY(-1px);
    }

    .btn-hero-white { background: #ffffff; color: var(--fl-brand-deep); }
    .btn-hero-white:hover { color: var(--fl-brand); }
    .btn-hero-publish { background: #16a34a; color: #ffffff; }
    .btn-hero-publish:hover { color: #ffffff; }
    .btn-hero-pause { background: #f59e0b; color: #0f172a; }
    .btn-hero-archive { background: rgba(255, 255, 255, 0.16); color: #ffffff; border: 1px solid rgba(255, 255, 255, 0.24); }
    .btn-hero-archive:hover { color: #ffffff; background: rgba(255, 255, 255, 0.24); }

    /* Cards */
    .ann-detail-card {
        border: 1px solid var(--fl-border);
        border-radius: 22px;
        background: var(--fl-surface);
        box-shadow: var(--fl-shadow);
        margin-bottom: 20px;
        overflow: hidden;
    }

    .ann-detail-header {
        padding: 18px 24px;
        border-bottom: 1px solid var(--fl-border);
        background: linear-gradient(180deg, #ffffff 0%, #f9fbfd 100%);
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .ann-detail-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: var(--fl-brand-soft);
        color: var(--fl-brand);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .ann-detail-title {
        font-size: 15.5px;
        font-weight: 800;
        color: var(--fl-ink);
        margin-bottom: 2px;
    }

    .ann-detail-subtitle {
        font-size: 12.5px;
        color: var(--fl-ink-soft);
        margin-bottom: 0;
    }

    .ann-detail-body {
        padding: 24px;
    }

    /* Message Showcase */
    .ann-message-box {
        padding: 18px 20px;
        border-radius: 16px;
        background: var(--fl-bg-soft);
        border: 1px solid var(--fl-border);
        color: #1e293b;
        font-size: 14.5px;
        line-height: 1.65;
        white-space: pre-line;
        word-break: break-word;
    }

    /* Key-Value Table */
    .ann-kv-table {
        width: 100%;
        border-collapse: collapse;
    }

    .ann-kv-table tr:not(:last-child) {
        border-bottom: 1px solid #f1f5f9;
    }

    .ann-kv-table th,
    .ann-kv-table td {
        padding: 13px 0;
        font-size: 13.5px;
        vertical-align: top;
    }

    .ann-kv-table th {
        width: 195px;
        color: var(--fl-ink-soft);
        font-weight: 700;
        padding-right: 14px;
    }

    .ann-kv-table td {
        color: var(--fl-ink);
        font-weight: 600;
    }

    /* Badges */
    .ann-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }

    .ann-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        display: inline-block;
    }

    .badge-type-info { background: var(--fl-brand-soft); color: var(--fl-brand); }
    .badge-type-success { background: #ecfdf5; color: #15803d; }
    .badge-type-warning { background: #fffbeb; color: #b45309; }
    .badge-type-critical { background: #fef2f2; color: #b91c1c; }

    .badge-status-live { background: #ecfdf5; color: #15803d; }
    .badge-status-live .ann-dot { background: #16a34a; }
    .badge-status-scheduled { background: var(--fl-brand-soft); color: var(--fl-brand); }
    .badge-status-scheduled .ann-dot { background: var(--fl-brand); }
    .badge-status-expired { background: #f1f5f9; color: #475569; }
    .badge-status-expired .ann-dot { background: #94a3b8; }
    .badge-status-draft { background: #f1f5f9; color: #475569; }
    .badge-status-draft .ann-dot { background: #64748b; }
    .badge-status-paused { background: #fffbeb; color: #b45309; }
    .badge-status-paused .ann-dot { background: #d97706; }
    .badge-status-archived { background: #f8fafc; color: #64748b; border: 1px solid #e2e8f0; }
    .badge-status-archived .ann-dot { background: #94a3b8; }

    /* Delivery Readiness Callout */
    .delivery-callout {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 16px;
        border-radius: 14px;
        margin-bottom: 18px;
        font-size: 13px;
        line-height: 1.5;
    }

    .delivery-callout.is-live { background: #ecfdf5; border: 1px solid rgba(22, 163, 74, 0.25); color: #14532d; }
    .delivery-callout.is-scheduled { background: #eef5fb; border: 1px solid rgba(33, 95, 156, 0.25); color: #0f2c4c; }
    .delivery-callout.is-inactive { background: #f8fafc; border: 1px solid #e2e8f0; color: #475569; }

    /* Mobile Preview */
    .preview-mode-pills {
        display: inline-flex;
        padding: 3px;
        border-radius: 10px;
        background: #eef2f6;
        gap: 3px;
    }

    .preview-mode-btn {
        border: 0;
        background: transparent;
        color: #64748b;
        font-size: 11.5px;
        font-weight: 700;
        padding: 5px 10px;
        border-radius: 8px;
        cursor: pointer;
    }

    .preview-mode-btn.active {
        background: #ffffff;
        color: var(--fl-brand);
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
    }

    .phone-stage {
        padding: 20px 16px;
        background: radial-gradient(circle at top, #eef5fb 0%, #f8fafc 70%);
        display: flex;
        justify-content: center;
    }

    .mobile-device-frame {
        width: 100%;
        max-width: 306px;
        border-radius: 34px;
        padding: 10px;
        background: linear-gradient(145deg, #1e293b 0%, #0f172a 100%);
        box-shadow: 0 22px 46px rgba(15, 23, 42, 0.22);
    }

    .mobile-screen {
        border-radius: 26px;
        background: #f8fafc;
        overflow: hidden;
        min-height: 360px;
        display: flex;
        flex-direction: column;
    }

    .mobile-status-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 9px 16px 6px;
        font-size: 11px;
        font-weight: 700;
        color: #0f172a;
        background: #ffffff;
    }

    .mobile-notch {
        width: 68px;
        height: 15px;
        border-radius: 999px;
        background: #0f172a;
    }

    .mobile-app-header {
        padding: 9px 14px 12px;
        background: #ffffff;
        border-bottom: 1px solid #eef2f7;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .mobile-app-logo {
        width: 26px;
        height: 26px;
        border-radius: 8px;
        background: var(--fl-brand);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 800;
    }

    .mobile-screen-body {
        padding: 13px;
        display: flex;
        flex-direction: column;
        gap: 11px;
        flex: 1;
    }

    .live-ann-banner {
        border-radius: 15px;
        padding: 12px 13px;
        border: 1px solid rgba(33, 95, 156, 0.22);
        background: #eef5fb;
        color: #0f2c4c;
    }

    .live-ann-banner.theme-info { background: #eef5fb; border-color: rgba(33, 95, 156, 0.28); color: #0f2c4c; }
    .live-ann-banner.theme-success { background: #ecfdf5; border-color: rgba(22, 163, 74, 0.28); color: #14532d; }
    .live-ann-banner.theme-warning { background: #fffbeb; border-color: rgba(217, 119, 6, 0.30); color: #78350f; }
    .live-ann-banner.theme-critical { background: #fef2f2; border-color: rgba(220, 38, 38, 0.30); color: #7f1d1d; }

    .live-ann-icon {
        width: 28px;
        height: 28px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        flex-shrink: 0;
        color: #ffffff;
        background: #215F9C;
    }

    .theme-success .live-ann-icon { background: #16a34a; }
    .theme-warning .live-ann-icon { background: #d97706; }
    .theme-critical .live-ann-icon { background: #dc2626; }

    .live-ann-cta {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-top: 9px;
        padding: 4px 10px;
        border-radius: 999px;
        background: #215F9C;
        color: #ffffff;
        font-size: 10.5px;
        font-weight: 700;
    }

    .theme-success .live-ann-cta { background: #16a34a; }
    .theme-warning .live-ann-cta { background: #d97706; }
    .theme-critical .live-ann-cta { background: #dc2626; }

    .live-marquee-box {
        border-radius: 12px;
        padding: 8px 11px;
        background: #215F9C;
        color: #ffffff;
        display: flex;
        align-items: center;
        gap: 8px;
        overflow: hidden;
        font-size: 11px;
        font-weight: 600;
    }

    .live-marquee-box.theme-success { background: #15803d; }
    .live-marquee-box.theme-warning { background: #b45309; }
    .live-marquee-box.theme-critical { background: #b91c1c; }

    .live-marquee-track-wrap {
        flex: 1;
        overflow: hidden;
        white-space: nowrap;
    }

    .live-marquee-track {
        display: inline-block;
        padding-left: 100%;
        animation: flovideMarqueeShow 11s linear infinite;
    }

    @keyframes flovideMarqueeShow {
        0% { transform: translateX(0); }
        100% { transform: translateX(-100%); }
    }

    .mobile-wallet-mock {
        border-radius: 16px;
        padding: 15px;
        background: linear-gradient(135deg, #0f2c4c 0%, #215F9C 100%);
        color: #ffffff;
    }

    /* Audit Item */
    .audit-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 12px 0;
    }

    .audit-item:not(:last-child) {
        border-bottom: 1px solid #f1f5f9;
    }

    .audit-avatar {
        width: 36px;
        height: 36px;
        border-radius: 11px;
        background: var(--fl-brand-soft);
        color: var(--fl-brand);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }

    .ann-modal .modal-content {
        border: 0;
        border-radius: 22px;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.22);
        overflow: hidden;
    }

    @media (max-width: 767.98px) {
        .ann-show-hero .card-body { padding: 22px 20px; }
        .ann-show-title { font-size: 1.4rem; }
        .ann-kv-table th { width: 130px; }
    }
</style>

<body>
    <div class="app-container app-theme-white body-tabs-shadow fixed-header fixed-sidebar">
        @include('admin.header')
        @include('admin.ui-setting')

        <div class="app-main MainAnimation-appear">
            @include('admin.sidebar')

            <div class="app-main__outer">
                <div class="app-main__inner ann-show-page">

                    <div id="toast-container"></div>

                    @php
                        $now = now();
                        $isPublished = $announcement->status === 'published';
                        $isScheduled = $isPublished && $announcement->starts_at && $announcement->starts_at->isFuture();
                        $isExpired = $isPublished && $announcement->ends_at && $announcement->ends_at->lte($now);
                        $isLive = $isPublished && !$isScheduled && !$isExpired;

                        $runtimeState = match (true) {
                            $isLive => 'live',
                            $isScheduled => 'scheduled',
                            $isExpired => 'expired',
                            default => $announcement->status,
                        };

                        $typeIcons = [
                            'info' => 'fa-circle-info',
                            'success' => 'fa-circle-check',
                            'warning' => 'fa-triangle-exclamation',
                            'critical' => 'fa-circle-exclamation',
                        ];
                        $typeIcon = $typeIcons[$announcement->type] ?? 'fa-bullhorn';

                        $audienceLabels = [
                            'all' => 'All Users (Personal & Business)',
                            'personal' => 'Personal Accounts Only',
                            'business' => 'Business Accounts Only',
                        ];

                        $countryName = null;
                        if ($announcement->target_country) {
                            $fallbackCountryNames = [
                                'NG' => 'Nigeria',
                                'UG' => 'Uganda',
                                'CA' => 'Canada',
                                'KE' => 'Kenya',
                                'CI' => "Côte d'Ivoire",
                                'GH' => 'Ghana',
                                'GB' => 'United Kingdom',
                                'US' => 'United States',
                                'ZA' => 'South Africa',
                            ];

                            try {
                                $countryRecord = \App\Models\Countries::where('code', strtoupper($announcement->target_country))->first(['name']);
                                $countryName = $countryRecord->name ?? ($fallbackCountryNames[strtoupper($announcement->target_country)] ?? null);
                            } catch (\Throwable $e) {
                                $countryName = $fallbackCountryNames[strtoupper($announcement->target_country)] ?? null;
                            }
                        }

                        $adminIds = array_filter([
                            $announcement->created_by,
                            $announcement->updated_by,
                        ]);

                        $adminsById = collect();
                        if (!empty($adminIds)) {
                            try {
                                $adminsById = \App\Models\Admin::whereIn('id', $adminIds)->get(['id', 'name', 'email', 'role'])->keyBy('id');
                            } catch (\Throwable $e) {
                                $adminsById = collect();
                            }
                        }

                        $creator = $announcement->created_by ? $adminsById->get($announcement->created_by) : null;
                        $updater = $announcement->updated_by ? $adminsById->get($announcement->updated_by) : null;
                    @endphp

                    {{-- Hero Banner --}}
                    <section class="ann-show-hero card">
                        <div class="card-body">
                            <div class="d-flex flex-column flex-lg-row align-items-lg-start justify-content-between gap-4">
                                <div class="min-w-0">
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <a href="{{ route('announcements.index') }}" class="ann-hero-nav">
                                            <i class="fa-solid fa-arrow-left"></i>
                                            <span>All Announcements</span>
                                        </a>
                                        <span class="ann-hero-pill">
                                            <i class="fa-solid {{ $typeIcon }}"></i>
                                            {{ ucfirst($announcement->type) }}
                                        </span>
                                        <span class="ann-hero-pill">
                                            <i class="fa-solid fa-circle-dot"></i>
                                            @if($runtimeState === 'live')
                                                Live Now
                                            @elseif($runtimeState === 'scheduled')
                                                Scheduled
                                            @elseif($runtimeState === 'expired')
                                                Expired
                                            @else
                                                {{ ucfirst($announcement->status) }}
                                            @endif
                                        </span>
                                    </div>

                                    <h1 class="ann-show-title">{{ $announcement->title }}</h1>
                                    <p class="ann-show-subtitle">
                                        Announcement #{{ $announcement->id }} &middot; Created {{ optional($announcement->created_at)->format('M d, Y \a\t h:i A') ?? '—' }}
                                    </p>
                                </div>

                                <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                                    <a href="{{ route('announcements.edit', $announcement) }}" class="btn-hero-action btn-hero-white">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        <span>Edit</span>
                                    </a>

                                    @if($announcement->status !== 'published')
                                        <button type="button"
                                                class="btn-hero-action btn-hero-publish js-lifecycle-trigger"
                                                data-action-url="{{ route('announcements.publish', $announcement) }}"
                                                data-action-type="publish"
                                                data-title="{{ $announcement->title }}">
                                            <i class="fa-solid fa-paper-plane"></i>
                                            <span>Publish</span>
                                        </button>
                                    @endif

                                    @if($announcement->status === 'published')
                                        <button type="button"
                                                class="btn-hero-action btn-hero-pause js-lifecycle-trigger"
                                                data-action-url="{{ route('announcements.pause', $announcement) }}"
                                                data-action-type="pause"
                                                data-title="{{ $announcement->title }}">
                                            <i class="fa-solid fa-pause"></i>
                                            <span>Pause</span>
                                        </button>
                                    @endif

                                    @if($announcement->status !== 'archived')
                                        <button type="button"
                                                class="btn-hero-action btn-hero-archive js-lifecycle-trigger"
                                                data-action-url="{{ route('announcements.archive', $announcement) }}"
                                                data-action-type="archive"
                                                data-title="{{ $announcement->title }}">
                                            <i class="fa-solid fa-box-archive"></i>
                                            <span>Archive</span>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </section>

                    {{-- Inline Session Alerts --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
                            <i class="fa-solid fa-circle-check me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
                            <i class="fa-solid fa-circle-exclamation me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="row g-4">
                        {{-- Left Column: Announcement Information, Scheduling & Targeting --}}
                        <div class="col-lg-7 col-xl-8">

                            {{-- Announcement Content Card --}}
                            <div class="ann-detail-card">
                                <div class="ann-detail-header">
                                    <span class="ann-detail-icon">
                                        <i class="fa-solid fa-bullhorn"></i>
                                    </span>
                                    <div>
                                        <h2 class="ann-detail-title">Announcement Information</h2>
                                        <p class="ann-detail-subtitle">Content, classification, and optional user action link.</p>
                                    </div>
                                </div>
                                <div class="ann-detail-body">
                                    <div class="mb-4">
                                        <div class="text-uppercase text-muted fw-bold mb-2" style="font-size: 11px; letter-spacing: 0.05em;">
                                            Message Body
                                        </div>
                                        <div class="ann-message-box">{{ $announcement->message }}</div>
                                    </div>

                                    <table class="ann-kv-table">
                                        <tr>
                                            <th>Headline</th>
                                            <td>{{ $announcement->title }}</td>
                                        </tr>
                                        <tr>
                                            <th>Classification Type</th>
                                            <td>
                                                <span class="ann-badge badge-type-{{ $announcement->type }}">
                                                    <i class="fa-solid {{ $typeIcon }}"></i>
                                                    {{ ucfirst($announcement->type) }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Stored Status</th>
                                            <td>
                                                @if($runtimeState === 'live')
                                                    <span class="ann-badge badge-status-live"><span class="ann-dot"></span> Published (Live Now)</span>
                                                @elseif($runtimeState === 'scheduled')
                                                    <span class="ann-badge badge-status-scheduled"><span class="ann-dot"></span> Published (Scheduled)</span>
                                                @elseif($runtimeState === 'expired')
                                                    <span class="ann-badge badge-status-expired"><span class="ann-dot"></span> Published (Expired)</span>
                                                @elseif($announcement->status === 'paused')
                                                    <span class="ann-badge badge-status-paused"><span class="ann-dot"></span> Paused</span>
                                                @elseif($announcement->status === 'archived')
                                                    <span class="ann-badge badge-status-archived"><span class="ann-dot"></span> Archived</span>
                                                @else
                                                    <span class="ann-badge badge-status-draft"><span class="ann-dot"></span> Draft</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Action Button Label</th>
                                            <td>
                                                @if($announcement->action_label)
                                                    <span class="badge rounded-pill px-3 py-2" style="background: var(--fl-brand-soft); color: var(--fl-brand);">
                                                        {{ $announcement->action_label }}
                                                    </span>
                                                @else
                                                    <span class="text-muted fw-normal">None configured</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Action URL</th>
                                            <td>
                                                @if($announcement->action_url)
                                                    <a href="{{ $announcement->action_url }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none fw-bold" style="color: var(--fl-brand); word-break: break-all;">
                                                        {{ $announcement->action_url }}
                                                        <i class="fa-solid fa-arrow-up-right-from-square ms-1 small"></i>
                                                    </a>
                                                @else
                                                    <span class="text-muted fw-normal">None configured</span>
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            {{-- Scheduling & Delivery Card --}}
                            <div class="ann-detail-card">
                                <div class="ann-detail-header">
                                    <span class="ann-detail-icon">
                                        <i class="fa-solid fa-calendar-days"></i>
                                    </span>
                                    <div>
                                        <h2 class="ann-detail-title">Scheduling &amp; Delivery Window</h2>
                                        <p class="ann-detail-subtitle">Publication timestamp and active visibility window.</p>
                                    </div>
                                </div>
                                <div class="ann-detail-body">
                                    @if($isLive)
                                        <div class="delivery-callout is-live">
                                            <i class="fa-solid fa-tower-broadcast mt-1"></i>
                                            <div>
                                                <strong>Currently Visible to Users</strong>
                                                <div class="small mt-1">This announcement is published and within its active schedule window.</div>
                                            </div>
                                        </div>
                                    @elseif($isScheduled)
                                        <div class="delivery-callout is-scheduled">
                                            <i class="fa-solid fa-clock mt-1"></i>
                                            <div>
                                                <strong>Scheduled for Future Delivery</strong>
                                                <div class="small mt-1">
                                                    Published and queued to go live {{ $announcement->starts_at->diffForHumans() }} ({{ $announcement->starts_at->format('M d, Y h:i A') }}).
                                                </div>
                                            </div>
                                        </div>
                                    @elseif($isExpired)
                                        <div class="delivery-callout is-inactive">
                                            <i class="fa-solid fa-hourglass-end mt-1"></i>
                                            <div>
                                                <strong>Schedule Window Ended</strong>
                                                <div class="small mt-1">
                                                    This announcement expired {{ $announcement->ends_at->diffForHumans() }} and is no longer served to users.
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="delivery-callout is-inactive">
                                            <i class="fa-solid fa-eye-slash mt-1"></i>
                                            <div>
                                                <strong>Not Currently Broadcast</strong>
                                                <div class="small mt-1">
                                                    Status is currently <strong>{{ ucfirst($announcement->status) }}</strong>; publish it when ready to deliver.
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <table class="ann-kv-table">
                                        <tr>
                                            <th>Published At</th>
                                            <td>
                                                @if($announcement->published_at)
                                                    {{ $announcement->published_at->format('M d, Y · h:i A') }}
                                                    <span class="text-muted fw-normal ms-1">({{ $announcement->published_at->diffForHumans() }})</span>
                                                @else
                                                    <span class="text-muted fw-normal">Not yet published</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Starts At</th>
                                            <td>
                                                @if($announcement->starts_at)
                                                    {{ $announcement->starts_at->format('M d, Y · h:i A') }}
                                                    <span class="text-muted fw-normal ms-1">({{ $announcement->starts_at->diffForHumans() }})</span>
                                                @else
                                                    <span class="text-muted fw-normal">Immediate (no start restriction)</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Ends At</th>
                                            <td>
                                                @if($announcement->ends_at)
                                                    {{ $announcement->ends_at->format('M d, Y · h:i A') }}
                                                    <span class="text-muted fw-normal ms-1">({{ $announcement->ends_at->diffForHumans() }})</span>
                                                @else
                                                    <span class="text-muted fw-normal">No expiration date</span>
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            {{-- Targeting & Display Settings Card --}}
                            <div class="ann-detail-card mb-0">
                                <div class="ann-detail-header">
                                    <span class="ann-detail-icon">
                                        <i class="fa-solid fa-bullseye"></i>
                                    </span>
                                    <div>
                                        <h2 class="ann-detail-title">Targeting &amp; Display Settings</h2>
                                        <p class="ann-detail-subtitle">Audience segmentation, country filter, priority, and dismissal rules.</p>
                                    </div>
                                </div>
                                <div class="ann-detail-body">
                                    <table class="ann-kv-table">
                                        <tr>
                                            <th>Target Audience</th>
                                            <td>
                                                <span class="badge bg-light text-dark border px-3 py-2 rounded-3 fw-bold">
                                                    <i class="fa-solid {{ $announcement->target_audience === 'business' ? 'fa-building' : ($announcement->target_audience === 'personal' ? 'fa-user' : 'fa-users') }} me-1 text-muted"></i>
                                                    {{ $audienceLabels[$announcement->target_audience] ?? ucfirst($announcement->target_audience) }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Target Country</th>
                                            <td>
                                                @if($announcement->target_country)
                                                    <span class="badge bg-light text-dark border px-3 py-2 rounded-3 fw-bold">
                                                        <i class="fa-solid fa-globe me-1 text-muted"></i>
                                                        {{ $countryName ? $countryName . ' (' . strtoupper($announcement->target_country) . ')' : strtoupper($announcement->target_country) }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-light text-dark border px-3 py-2 rounded-3 fw-bold">
                                                        <i class="fa-solid fa-earth-americas me-1 text-muted"></i>
                                                        Global (All Countries)
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Display Priority</th>
                                            <td>
                                                <span class="badge rounded-3 px-3 py-2 fw-bold" style="background: var(--fl-brand-soft); color: var(--fl-brand-deep);">
                                                    Priority {{ $announcement->priority }}
                                                </span>
                                                <small class="text-muted fw-normal ms-2">Higher numbers appear first</small>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Dismissible</th>
                                            <td>
                                                @if($announcement->is_dismissible)
                                                    <span class="text-success fw-bold">
                                                        <i class="fa-solid fa-circle-check me-1"></i> Yes — Users can dismiss this notice
                                                    </span>
                                                @else
                                                    <span class="text-dark fw-bold">
                                                        <i class="fa-solid fa-thumbtack me-1 text-warning"></i> No — Pinned until expired or paused
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                        </div>

                        {{-- Right Column: Mobile Preview & Administrative Trail --}}
                        <div class="col-lg-5 col-xl-4">

                            {{-- Mobile Preview Card --}}
                            <div class="ann-detail-card">
                                <div class="ann-detail-header justify-content-between">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="ann-detail-icon">
                                            <i class="fa-solid fa-mobile-screen-button"></i>
                                        </span>
                                        <div>
                                            <h2 class="ann-detail-title">In-App Preview</h2>
                                            <p class="ann-detail-subtitle">Mobile rendering</p>
                                        </div>
                                    </div>
                                    <div class="preview-mode-pills">
                                        <button type="button" class="preview-mode-btn active" data-mode="banner">Banner</button>
                                        <button type="button" class="preview-mode-btn" data-mode="marquee">Marquee</button>
                                    </div>
                                </div>

                                <div class="phone-stage">
                                    <div class="mobile-device-frame">
                                        <div class="mobile-screen">
                                            <div class="mobile-status-bar">
                                                <span>9:41</span>
                                                <span class="mobile-notch"></span>
                                                <span><i class="fa-solid fa-wifi me-1"></i><i class="fa-solid fa-battery-full"></i></span>
                                            </div>
                                            <div class="mobile-app-header">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="mobile-app-logo">F</span>
                                                    <div>
                                                        <div class="fw-bold text-dark" style="font-size: 12px; line-height: 1.1;">Flovide</div>
                                                        <div class="text-muted" style="font-size: 10px;">Mobile App</div>
                                                    </div>
                                                </div>
                                                <i class="fa-regular fa-bell text-muted" style="font-size: 13px;"></i>
                                            </div>
                                            <div class="mobile-screen-body">
                                                <div id="showPreviewBanner" class="live-ann-banner theme-{{ $announcement->type }}">
                                                    <div class="d-flex align-items-start gap-2">
                                                        <span class="live-ann-icon">
                                                            <i class="fa-solid {{ $typeIcon }}"></i>
                                                        </span>
                                                        <div class="min-w-0 flex-grow-1">
                                                            <div class="fw-bold" style="font-size: 12.5px; line-height: 1.3; margin-bottom: 3px;">{{ $announcement->title }}</div>
                                                            <p class="mb-0" style="font-size: 11.5px; line-height: 1.45; opacity: 0.9;">{{ $announcement->message }}</p>
                                                            @if($announcement->action_label)
                                                                <span class="live-ann-cta">
                                                                    {{ $announcement->action_label }}
                                                                    <i class="fa-solid fa-arrow-right" style="font-size: 9px;"></i>
                                                                </span>
                                                            @endif
                                                        </div>
                                                        @if($announcement->is_dismissible)
                                                            <span class="ms-auto text-muted" style="font-size: 11px;">
                                                                <i class="fa-solid fa-xmark"></i>
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div id="showPreviewMarquee" class="live-marquee-box theme-{{ $announcement->type }} d-none">
                                                    <i class="fa-solid {{ $typeIcon }} flex-shrink-0"></i>
                                                    <div class="live-marquee-track-wrap">
                                                        <span class="live-marquee-track">
                                                            {{ $announcement->title }} — {{ $announcement->message }}@if($announcement->action_label) [{{ $announcement->action_label }}]@endif
                                                        </span>
                                                    </div>
                                                </div>

                                                <div class="mobile-wallet-mock">
                                                    <div style="font-size: 10px; opacity: 0.78; font-weight: 600;">Total Wallet Balance</div>
                                                    <div style="font-size: 17px; font-weight: 800; margin-top: 2px;">$14,820.00</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Administrative & Audit Details Card --}}
                            <div class="ann-detail-card mb-0">
                                <div class="ann-detail-header">
                                    <span class="ann-detail-icon">
                                        <i class="fa-solid fa-shield-halved"></i>
                                    </span>
                                    <div>
                                        <h2 class="ann-detail-title">Administrative Details</h2>
                                        <p class="ann-detail-subtitle">Audit trail and record metadata.</p>
                                    </div>
                                </div>
                                <div class="ann-detail-body py-2 px-4">
                                    <div class="audit-item">
                                        <span class="audit-avatar">
                                            <i class="fa-solid fa-user-plus"></i>
                                        </span>
                                        <div class="min-w-0">
                                            <div class="text-muted small fw-semibold">Created By</div>
                                            <div class="fw-bold text-dark">
                                                @if($creator)
                                                    {{ $creator->name }}
                                                    @if($creator->role)
                                                        <span class="text-muted fw-normal small">({{ $creator->role }})</span>
                                                    @endif
                                                @elseif($announcement->created_by)
                                                    Admin #{{ $announcement->created_by }}
                                                @else
                                                    System
                                                @endif
                                            </div>
                                            <div class="text-muted" style="font-size: 12px;">
                                                {{ optional($announcement->created_at)->format('M d, Y · h:i A') ?? '—' }}
                                                @if($announcement->created_at)
                                                    &middot; {{ $announcement->created_at->diffForHumans() }}
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="audit-item">
                                        <span class="audit-avatar">
                                            <i class="fa-solid fa-user-pen"></i>
                                        </span>
                                        <div class="min-w-0">
                                            <div class="text-muted small fw-semibold">Last Updated By</div>
                                            <div class="fw-bold text-dark">
                                                @if($updater)
                                                    {{ $updater->name }}
                                                    @if($updater->role)
                                                        <span class="text-muted fw-normal small">({{ $updater->role }})</span>
                                                    @endif
                                                @elseif($announcement->updated_by)
                                                    Admin #{{ $announcement->updated_by }}
                                                @else
                                                    —
                                                @endif
                                            </div>
                                            <div class="text-muted" style="font-size: 12px;">
                                                {{ optional($announcement->updated_at)->format('M d, Y · h:i A') ?? '—' }}
                                                @if($announcement->updated_at)
                                                    &middot; {{ $announcement->updated_at->diffForHumans() }}
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="audit-item">
                                        <span class="audit-avatar">
                                            <i class="fa-solid fa-fingerprint"></i>
                                        </span>
                                        <div>
                                            <div class="text-muted small fw-semibold">Record Identifier</div>
                                            <div class="fw-bold text-dark">Announcement #{{ $announcement->id }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- Lifecycle Confirmation Modal --}}
    <div class="modal fade ann-modal" id="lifecycleConfirmModal" tabindex="-1" aria-labelledby="lifecycleModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light border-bottom">
                    <h5 class="modal-title fw-bold text-dark" id="lifecycleModalTitle">Confirm Action</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" id="lifecycleActionForm" action="">
                    @csrf
                    <div class="modal-body p-4">
                        <p class="mb-2 text-secondary" id="lifecycleModalDescription"></p>
                        <div class="p-3 rounded-3 bg-light border">
                            <small class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 11px;">Announcement</small>
                            <strong class="text-dark" id="lifecycleModalAnnouncementTitle"></strong>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-top">
                        <button type="button" class="btn btn-outline-secondary rounded-3 fw-bold" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary rounded-3 fw-bold" id="lifecycleModalSubmitBtn">Confirm</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@include('admin.footer')

<script>
document.addEventListener('DOMContentLoaded', function () {
    const bannerWrap = document.getElementById('showPreviewBanner');
    const marqueeWrap = document.getElementById('showPreviewMarquee');

    document.querySelectorAll('.preview-mode-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.preview-mode-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            if (this.dataset.mode === 'marquee') {
                bannerWrap.classList.add('d-none');
                marqueeWrap.classList.remove('d-none');
            } else {
                marqueeWrap.classList.add('d-none');
                bannerWrap.classList.remove('d-none');
            }
        });
    });

    const modalEl = document.getElementById('lifecycleConfirmModal');
    const actionForm = document.getElementById('lifecycleActionForm');
    const modalTitle = document.getElementById('lifecycleModalTitle');
    const modalDesc = document.getElementById('lifecycleModalDescription');
    const modalAnnTitle = document.getElementById('lifecycleModalAnnouncementTitle');
    const modalSubmit = document.getElementById('lifecycleModalSubmitBtn');

    const actionConfig = {
        publish: {
            title: 'Publish Announcement',
            desc: 'Publishing will make this announcement eligible for live delivery to the targeted audience.',
            btnText: 'Publish Now',
            btnClass: 'btn btn-success rounded-3 fw-bold px-3'
        },
        pause: {
            title: 'Pause Announcement',
            desc: 'Pausing immediately hides this announcement from users without deleting or archiving it.',
            btnText: 'Pause Announcement',
            btnClass: 'btn btn-warning text-dark rounded-3 fw-bold px-3'
        },
        archive: {
            title: 'Archive Announcement',
            desc: 'Archiving removes this announcement from active rotation while preserving its audit history.',
            btnText: 'Archive Announcement',
            btnClass: 'btn btn-secondary rounded-3 fw-bold px-3'
        }
    };

    document.querySelectorAll('.js-lifecycle-trigger').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const cfg = actionConfig[this.dataset.actionType] || actionConfig.publish;
            actionForm.action = this.dataset.actionUrl;
            modalTitle.textContent = cfg.title;
            modalDesc.textContent = cfg.desc;
            modalAnnTitle.textContent = this.dataset.title;
            modalSubmit.textContent = cfg.btnText;
            modalSubmit.className = cfg.btnClass;

            if (window.bootstrap && window.bootstrap.Modal) {
                window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
            } else {
                actionForm.submit();
            }
        });
    });
});
</script>
