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

    .ann-form-page {
        padding-bottom: 40px;
    }

    .ann-form-hero {
        border: 0;
        border-radius: 24px;
        overflow: hidden;
        background:
            radial-gradient(circle at top right, rgba(255, 255, 255, 0.16), transparent 28%),
            linear-gradient(135deg, #0f2c4c 0%, #215F9C 60%, #2e78bf 100%);
        box-shadow: 0 20px 48px rgba(33, 95, 156, 0.18);
        margin-bottom: 24px;
    }

    .ann-form-hero .card-body {
        padding: 26px 30px;
    }

    .ann-breadcrumb-link {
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

    .ann-breadcrumb-link:hover {
        background: rgba(255, 255, 255, 0.24);
        color: #ffffff;
    }

    .ann-hero-title {
        color: #ffffff;
        font-size: 1.65rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin: 12px 0 6px;
    }

    .ann-hero-copy {
        color: rgba(255, 255, 255, 0.84);
        font-size: 13.5px;
        margin-bottom: 0;
        max-width: 640px;
    }

    .btn-hero-glass {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 16px;
        border-radius: 12px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
        transition: background 0.18s ease;
    }

    .btn-hero-glass:hover {
        background: rgba(255, 255, 255, 0.24);
        color: #ffffff;
    }

    .ann-section-card {
        border: 1px solid var(--fl-border);
        border-radius: 20px;
        background: var(--fl-surface);
        box-shadow: var(--fl-shadow);
        margin-bottom: 20px;
        overflow: hidden;
    }

    .ann-section-header {
        padding: 18px 24px;
        border-bottom: 1px solid var(--fl-border);
        background: linear-gradient(180deg, #ffffff 0%, #f9fbfd 100%);
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .ann-section-icon {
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

    .ann-section-title {
        font-size: 15.5px;
        font-weight: 800;
        color: var(--fl-ink);
        margin-bottom: 2px;
    }

    .ann-section-subtitle {
        font-size: 12.5px;
        color: var(--fl-ink-soft);
        margin-bottom: 0;
    }

    .ann-section-body {
        padding: 24px;
    }

    .fl-label {
        font-size: 13px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .fl-control,
    .fl-select {
        border-radius: 12px;
        border: 1px solid #dbe3ee;
        padding: 10px 14px;
        font-size: 13.5px;
        color: var(--fl-ink);
        background-color: #ffffff;
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .fl-control:focus,
    .fl-select:focus {
        border-color: var(--fl-brand);
        box-shadow: 0 0 0 3px rgba(33, 95, 156, 0.14);
        outline: none;
    }

    .fl-help {
        font-size: 12px;
        color: var(--fl-ink-soft);
        margin-top: 5px;
    }

    .type-selector-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 10px;
    }

    .type-option-input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .type-option-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 12px 10px;
        border-radius: 14px;
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        cursor: pointer;
        text-align: center;
        font-size: 12.5px;
        font-weight: 700;
        color: #475569;
        transition: all 0.18s ease;
    }

    .type-option-card i {
        font-size: 16px;
    }

    .type-option-input[value="info"]:checked + .type-option-card {
        background: #eef5fb;
        border-color: #215F9C;
        color: #215F9C;
        box-shadow: 0 6px 16px rgba(33, 95, 156, 0.14);
    }

    .type-option-input[value="success"]:checked + .type-option-card {
        background: #ecfdf5;
        border-color: #16a34a;
        color: #15803d;
        box-shadow: 0 6px 16px rgba(22, 163, 74, 0.14);
    }

    .type-option-input[value="warning"]:checked + .type-option-card {
        background: #fffbeb;
        border-color: #d97706;
        color: #b45309;
        box-shadow: 0 6px 16px rgba(217, 119, 6, 0.14);
    }

    .type-option-input[value="critical"]:checked + .type-option-card {
        background: #fef2f2;
        border-color: #dc2626;
        color: #b91c1c;
        box-shadow: 0 6px 16px rgba(220, 38, 38, 0.14);
    }

    .fl-switch-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 14px 16px;
        border-radius: 14px;
        border: 1px solid var(--fl-border);
        background: var(--fl-bg-soft);
    }

    .fl-switch-card .form-check-input {
        width: 44px;
        height: 24px;
        cursor: pointer;
    }

    .fl-switch-card .form-check-input:checked {
        background-color: var(--fl-brand);
        border-color: var(--fl-brand);
    }

    .btn-fl-primary {
        background: linear-gradient(135deg, #215F9C 0%, #164470 100%);
        border: 0;
        color: #ffffff;
        border-radius: 13px;
        padding: 11px 22px;
        font-weight: 700;
        font-size: 13.5px;
        box-shadow: 0 10px 24px rgba(33, 95, 156, 0.22);
        transition: transform 0.15s ease, box-shadow 0.18s ease;
    }

    .btn-fl-primary:hover {
        color: #ffffff;
        transform: translateY(-1px);
        box-shadow: 0 14px 28px rgba(33, 95, 156, 0.28);
    }

    .btn-fl-secondary {
        background: #ffffff;
        border: 1px solid #dbe3ee;
        color: #334155;
        border-radius: 13px;
        padding: 11px 20px;
        font-weight: 700;
        font-size: 13.5px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .btn-fl-secondary:hover {
        background: #f1f5f9;
        color: var(--fl-ink);
    }

    /* Current Status Display Card */
    .fl-status-card {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 12px 16px;
        border-radius: 14px;
        border: 1px solid var(--fl-border);
        background: var(--fl-bg-soft);
        min-width: 260px;
    }

    .fl-status-icon {
        width: 38px;
        height: 38px;
        border-radius: 11px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex-shrink: 0;
    }

    .fl-status-icon.is-published { background: rgba(22, 163, 74, 0.12); color: #16a34a; }
    .fl-status-icon.is-paused { background: rgba(217, 119, 6, 0.14); color: #d97706; }
    .fl-status-icon.is-archived { background: rgba(100, 116, 139, 0.14); color: #475569; }
    .fl-status-icon.is-draft { background: var(--fl-brand-tint); color: var(--fl-brand); }

    .fl-status-kicker {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--fl-ink-soft);
        line-height: 1.2;
        margin-bottom: 4px;
    }

    .fl-status-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.2;
    }

    .fl-status-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        display: inline-block;
    }

    .fl-status-pill.is-published { background: #ecfdf5; color: #15803d; border: 1px solid rgba(22, 163, 74, 0.22); }
    .fl-status-pill.is-published .fl-status-dot { background: #16a34a; box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.18); }

    .fl-status-pill.is-paused { background: #fffbeb; color: #b45309; border: 1px solid rgba(217, 119, 6, 0.24); }
    .fl-status-pill.is-paused .fl-status-dot { background: #d97706; }

    .fl-status-pill.is-archived { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }
    .fl-status-pill.is-archived .fl-status-dot { background: #64748b; }

    .fl-status-pill.is-draft { background: var(--fl-brand-soft); color: var(--fl-brand); border: 1px solid rgba(33, 95, 156, 0.22); }
    .fl-status-pill.is-draft .fl-status-dot { background: var(--fl-brand); }

    .fl-status-note {
        font-size: 11.5px;
        color: var(--fl-ink-soft);
        margin-top: 4px;
    }

    /* Sticky Live Mobile Preview */
    .preview-sticky-wrap {
        position: sticky;
        top: 96px;
    }

    .preview-panel {
        border: 1px solid var(--fl-border);
        border-radius: 22px;
        background: var(--fl-surface);
        box-shadow: var(--fl-shadow);
        overflow: hidden;
    }

    .preview-panel-head {
        padding: 16px 20px;
        border-bottom: 1px solid var(--fl-border);
        background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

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
        transition: all 0.15s ease;
    }

    .preview-mode-btn.active {
        background: #ffffff;
        color: var(--fl-brand);
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
    }

    .phone-stage {
        padding: 22px 18px;
        background: radial-gradient(circle at top, #eef5fb 0%, #f8fafc 70%);
        display: flex;
        justify-content: center;
    }

    .mobile-device-frame {
        width: 100%;
        max-width: 318px;
        border-radius: 36px;
        padding: 10px;
        background: linear-gradient(145deg, #1e293b 0%, #0f172a 100%);
        box-shadow: 0 24px 50px rgba(15, 23, 42, 0.24);
    }

    .mobile-screen {
        border-radius: 28px;
        background: #f8fafc;
        overflow: hidden;
        min-height: 455px;
        display: flex;
        flex-direction: column;
    }

    .mobile-status-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 18px 6px;
        font-size: 11px;
        font-weight: 700;
        color: #0f172a;
        background: #ffffff;
    }

    .mobile-notch {
        width: 72px;
        height: 16px;
        border-radius: 999px;
        background: #0f172a;
    }

    .mobile-app-header {
        padding: 10px 16px 14px;
        background: #ffffff;
        border-bottom: 1px solid #eef2f7;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .mobile-app-brand {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .mobile-app-logo {
        width: 28px;
        height: 28px;
        border-radius: 9px;
        background: var(--fl-brand);
        color: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 800;
    }

    .mobile-screen-body {
        padding: 14px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        flex: 1;
    }

    .live-ann-banner {
        border-radius: 16px;
        padding: 13px 14px;
        border: 1px solid rgba(33, 95, 156, 0.22);
        background: #eef5fb;
        color: #0f2c4c;
        position: relative;
        transition: all 0.2s ease;
    }

    .live-ann-banner.theme-info { background: #eef5fb; border-color: rgba(33, 95, 156, 0.28); color: #0f2c4c; }
    .live-ann-banner.theme-success { background: #ecfdf5; border-color: rgba(22, 163, 74, 0.28); color: #14532d; }
    .live-ann-banner.theme-warning { background: #fffbeb; border-color: rgba(217, 119, 6, 0.30); color: #78350f; }
    .live-ann-banner.theme-critical { background: #fef2f2; border-color: rgba(220, 38, 38, 0.30); color: #7f1d1d; }

    .live-ann-top {
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .live-ann-icon {
        width: 30px;
        height: 30px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        flex-shrink: 0;
        color: #ffffff;
        background: var(--fl-brand);
    }

    .theme-info .live-ann-icon { background: #215F9C; }
    .theme-success .live-ann-icon { background: #16a34a; }
    .theme-warning .live-ann-icon { background: #d97706; }
    .theme-critical .live-ann-icon { background: #dc2626; }

    .live-ann-title {
        font-size: 12.5px;
        font-weight: 800;
        line-height: 1.3;
        margin-bottom: 3px;
        word-break: break-word;
    }

    .live-ann-msg {
        font-size: 11.5px;
        line-height: 1.45;
        opacity: 0.9;
        margin-bottom: 0;
        word-break: break-word;
    }

    .live-ann-dismiss {
        border: 0;
        background: rgba(15, 23, 42, 0.08);
        color: inherit;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        flex-shrink: 0;
        margin-left: auto;
    }

    .live-ann-cta {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-top: 10px;
        padding: 5px 11px;
        border-radius: 999px;
        background: #215F9C;
        color: #ffffff;
        font-size: 11px;
        font-weight: 700;
    }

    .theme-success .live-ann-cta { background: #16a34a; }
    .theme-warning .live-ann-cta { background: #d97706; }
    .theme-critical .live-ann-cta { background: #dc2626; }

    .live-marquee-box {
        border-radius: 12px;
        padding: 9px 12px;
        background: #215F9C;
        color: #ffffff;
        display: flex;
        align-items: center;
        gap: 8px;
        overflow: hidden;
        font-size: 11.5px;
        font-weight: 600;
    }

    .live-marquee-box.theme-success { background: #15803d; }
    .live-marquee-box.theme-warning { background: #b45309; }
    .live-marquee-box.theme-critical { background: #b91c1c; }

    .live-marquee-track-wrap {
        flex: 1;
        overflow: hidden;
        white-space: nowrap;
        position: relative;
    }

    .live-marquee-track {
        display: inline-block;
        padding-left: 100%;
        animation: flovideMarquee 11s linear infinite;
    }

    @keyframes flovideMarquee {
        0% { transform: translateX(0); }
        100% { transform: translateX(-100%); }
    }

    .mobile-wallet-mock {
        border-radius: 18px;
        padding: 16px;
        background: linear-gradient(135deg, #0f2c4c 0%, #215F9C 100%);
        color: #ffffff;
    }

    .mobile-wallet-actions {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
        margin-top: 14px;
    }

    .mobile-wallet-btn {
        background: rgba(255, 255, 255, 0.14);
        border-radius: 10px;
        padding: 8px 4px;
        text-align: center;
        font-size: 10px;
        font-weight: 700;
    }

    .mobile-skeleton-list {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 12px;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .mobile-skeleton-row {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .mobile-skeleton-dot {
        width: 30px;
        height: 30px;
        border-radius: 10px;
        background: #eef2f7;
    }

    .mobile-skeleton-line {
        height: 9px;
        border-radius: 999px;
        background: #eef2f7;
    }

    .preview-meta-footer {
        padding: 14px 20px;
        border-top: 1px solid var(--fl-border);
        background: #ffffff;
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .preview-meta-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 999px;
        background: #f1f5f9;
        color: #334155;
        font-size: 11.5px;
        font-weight: 700;
    }

    @media (max-width: 991.98px) {
        .preview-sticky-wrap {
            position: static;
        }
    }

    @media (max-width: 575.98px) {
        .type-selector-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .ann-section-body {
            padding: 18px;
        }
    }
</style>

<body>
    <div class="app-container app-theme-white body-tabs-shadow fixed-header fixed-sidebar">
        @include('admin.header')
        @include('admin.ui-setting')

        <div class="app-main MainAnimation-appear">
            @include('admin.sidebar')

            <div class="app-main__outer">
                <div class="app-main__inner ann-form-page">

                    <div id="toast-container"></div>

                    @php
                        $fallbackCountries = [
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
                            $dbCountries = \App\Models\Countries::query()
                                ->whereNotNull('code')
                                ->orderBy('name')
                                ->get(['name', 'code'])
                                ->filter(fn ($c) => strlen(trim((string) $c->code)) === 2)
                                ->mapWithKeys(fn ($c) => [strtoupper(trim($c->code)) => $c->name])
                                ->toArray();
                        } catch (\Throwable $e) {
                            $dbCountries = [];
                        }

                        $countryOptions = $dbCountries + $fallbackCountries;
                        asort($countryOptions);

                        $selectedType = old('type', $announcement->type ?? 'info');
                        $selectedAudience = old('target_audience', $announcement->target_audience ?? 'all');
                        $selectedCountry = strtoupper((string) old('target_country', $announcement->target_country ?? ''));
                        $selectedStatus = old('status', $announcement->status === 'archived' ? 'draft' : ($announcement->status ?? 'draft'));
                        $isDismissibleChecked = old('_token')
                            ? (bool) old('is_dismissible')
                            : (bool) $announcement->is_dismissible;

                        $startsAtVal = old('starts_at', optional($announcement->starts_at)->format('Y-m-d\TH:i'));
                        $endsAtVal = old('ends_at', optional($announcement->ends_at)->format('Y-m-d\TH:i'));
                    @endphp

                    {{-- Hero Header --}}
                    <section class="ann-form-hero card">
                        <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                            <div>
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <a href="{{ route('announcements.index') }}" class="ann-breadcrumb-link">
                                        <i class="fa-solid fa-arrow-left"></i>
                                        <span>Back to Announcements</span>
                                    </a>
                                    <span class="ann-breadcrumb-link" style="background: rgba(255,255,255,0.09);">
                                        <i class="fa-solid fa-hashtag"></i>
                                        <span>ID {{ $announcement->id }}</span>
                                    </span>
                                </div>
                                <h1 class="ann-hero-title">Edit Announcement</h1>
                                <p class="ann-hero-copy">
                                    Update content, adjust targeting or schedule dates, and verify live rendering in the mobile preview.
                                </p>
                            </div>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <a href="{{ route('announcements.show', $announcement) }}" class="btn-hero-glass">
                                    <i class="fa-solid fa-eye"></i>
                                    <span>View Details</span>
                                </a>
                            </div>
                        </div>
                    </section>

                    {{-- Validation Errors --}}
                    @if ($errors->any())
                        <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4" role="alert">
                            <div class="fw-bold mb-1">
                                <i class="fa-solid fa-triangle-exclamation me-1"></i>
                                Please fix the following fields before saving:
                            </div>
                            <ul class="mb-0 ps-3 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if($announcement->status === 'archived')
                        <div class="alert alert-info rounded-4 border-0 shadow-sm mb-4" role="alert">
                            <i class="fa-solid fa-box-archive me-2"></i>
                            This announcement is currently <strong>Archived</strong>. Saving changes below will move its status to Draft, Published, or Paused.
                        </div>
                    @endif

                    <form action="{{ route('announcements.update', $announcement) }}" method="POST" id="announcementForm">
                        @csrf
                        @method('PUT')

                        <div class="row g-4">
                            {{-- Form Column --}}
                            <div class="col-lg-7 col-xl-8">

                                {{-- Section 1: Content & Severity --}}
                                <div class="ann-section-card">
                                    <div class="ann-section-header">
                                        <span class="ann-section-icon">
                                            <i class="fa-solid fa-pen-nib"></i>
                                        </span>
                                        <div>
                                            <h2 class="ann-section-title">1. Announcement Content</h2>
                                            <p class="ann-section-subtitle">Edit the headline, message copy, and alert severity.</p>
                                        </div>
                                    </div>
                                    <div class="ann-section-body">
                                        <div class="mb-3">
                                            <label for="title" class="fl-label">
                                                <span>Headline / Title <span class="text-danger">*</span></span>
                                                <small class="text-muted fw-normal">Max 255 characters</small>
                                            </label>
                                            <input
                                                type="text"
                                                name="title"
                                                id="title"
                                                maxlength="255"
                                                class="form-control fl-control @error('title') is-invalid @enderror"
                                                value="{{ old('title', $announcement->title) }}"
                                                placeholder="Enter announcement title"
                                                required
                                            >
                                            @error('title')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-4">
                                            <label for="message" class="fl-label">
                                                <span>Message Body <span class="text-danger">*</span></span>
                                                <span id="messageCounter" class="small fw-bold text-muted">0 / 500</span>
                                            </label>
                                            <textarea
                                                name="message"
                                                id="message"
                                                rows="4"
                                                maxlength="500"
                                                class="form-control fl-control @error('message') is-invalid @enderror"
                                                placeholder="Write the message users will see..."
                                                required
                                            >{{ old('message', $announcement->message) }}</textarea>
                                            @error('message')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <div class="fl-help">Keep copy scannable on small screens (500 characters maximum).</div>
                                        </div>

                                        <div>
                                            <label class="fl-label">
                                                <span>Announcement Type <span class="text-danger">*</span></span>
                                            </label>
                                            <div class="type-selector-grid">
                                                <div>
                                                    <input class="type-option-input" type="radio" name="type" id="type_info" value="info" {{ $selectedType === 'info' ? 'checked' : '' }}>
                                                    <label class="type-option-card" for="type_info">
                                                        <i class="fa-solid fa-circle-info"></i>
                                                        <span>Info</span>
                                                    </label>
                                                </div>
                                                <div>
                                                    <input class="type-option-input" type="radio" name="type" id="type_success" value="success" {{ $selectedType === 'success' ? 'checked' : '' }}>
                                                    <label class="type-option-card" for="type_success">
                                                        <i class="fa-solid fa-circle-check"></i>
                                                        <span>Success</span>
                                                    </label>
                                                </div>
                                                <div>
                                                    <input class="type-option-input" type="radio" name="type" id="type_warning" value="warning" {{ $selectedType === 'warning' ? 'checked' : '' }}>
                                                    <label class="type-option-card" for="type_warning">
                                                        <i class="fa-solid fa-triangle-exclamation"></i>
                                                        <span>Warning</span>
                                                    </label>
                                                </div>
                                                <div>
                                                    <input class="type-option-input" type="radio" name="type" id="type_critical" value="critical" {{ $selectedType === 'critical' ? 'checked' : '' }}>
                                                    <label class="type-option-card" for="type_critical">
                                                        <i class="fa-solid fa-circle-exclamation"></i>
                                                        <span>Critical</span>
                                                    </label>
                                                </div>
                                            </div>
                                            @error('type')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                {{-- Section 2: Audience Targeting & Behavior --}}
                                <div class="ann-section-card">
                                    <div class="ann-section-header">
                                        <span class="ann-section-icon">
                                            <i class="fa-solid fa-users-viewfinder"></i>
                                        </span>
                                        <div>
                                            <h2 class="ann-section-title">2. Audience Targeting &amp; Priority</h2>
                                            <p class="ann-section-subtitle">Control account eligibility, country scope, and display order.</p>
                                        </div>
                                    </div>
                                    <div class="ann-section-body">
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label for="target_audience" class="fl-label">
                                                    <span>Target Audience <span class="text-danger">*</span></span>
                                                </label>
                                                <select name="target_audience" id="target_audience" class="form-select fl-select @error('target_audience') is-invalid @enderror" required>
                                                    <option value="all" {{ $selectedAudience === 'all' ? 'selected' : '' }}>All Users</option>
                                                    <option value="personal" {{ $selectedAudience === 'personal' ? 'selected' : '' }}>Personal Accounts</option>
                                                    <option value="business" {{ $selectedAudience === 'business' ? 'selected' : '' }}>Business Accounts</option>
                                                </select>
                                                @error('target_audience')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-5">
                                                <label for="target_country" class="fl-label">
                                                    <span>Target Country</span>
                                                    <small class="text-muted fw-normal">Optional</small>
                                                </label>
                                                <select name="target_country" id="target_country" class="form-select fl-select @error('target_country') is-invalid @enderror">
                                                    <option value="" {{ $selectedCountry === '' ? 'selected' : '' }}>Global (All Countries)</option>
                                                    @if($selectedCountry !== '' && !array_key_exists($selectedCountry, $countryOptions))
                                                        <option value="{{ $selectedCountry }}" selected>{{ $selectedCountry }}</option>
                                                    @endif
                                                    @foreach($countryOptions as $code => $name)
                                                        <option value="{{ $code }}" {{ $selectedCountry === $code ? 'selected' : '' }}>
                                                            {{ $name }} ({{ $code }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('target_country')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-3">
                                                <label for="priority" class="fl-label">
                                                    <span>Priority <span class="text-danger">*</span></span>
                                                </label>
                                                <input
                                                    type="number"
                                                    name="priority"
                                                    id="priority"
                                                    min="0"
                                                    step="1"
                                                    class="form-control fl-control @error('priority') is-invalid @enderror"
                                                    value="{{ old('priority', $announcement->priority) }}"
                                                    required
                                                >
                                                @error('priority')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div class="fl-help">Higher number shows first.</div>
                                            </div>
                                        </div>

                                        <div class="mt-3">
                                            <div class="fl-switch-card">
                                                <div>
                                                    <div class="fw-bold text-dark" style="font-size: 13.5px;">Allow users to dismiss announcement</div>
                                                    <div class="text-muted" style="font-size: 12px;">When disabled, the announcement remains pinned in the user's app until expired or paused.</div>
                                                </div>
                                                <div class="form-check form-switch mb-0">
                                                    <input
                                                        class="form-check-input"
                                                        type="checkbox"
                                                        role="switch"
                                                        name="is_dismissible"
                                                        id="is_dismissible"
                                                        value="1"
                                                        {{ $isDismissibleChecked ? 'checked' : '' }}
                                                    >
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Section 3: Scheduling & Call to Action --}}
                                <div class="ann-section-card">
                                    <div class="ann-section-header">
                                        <span class="ann-section-icon">
                                            <i class="fa-solid fa-calendar-clock"></i>
                                        </span>
                                        <div>
                                            <h2 class="ann-section-title">3. Scheduling &amp; Call-to-Action</h2>
                                            <p class="ann-section-subtitle">Adjust the active schedule window and action link.</p>
                                        </div>
                                    </div>
                                    <div class="ann-section-body">
                                        <div class="row g-3 mb-3">
                                            <div class="col-md-6">
                                                <label for="starts_at" class="fl-label">
                                                    <span>Start Date &amp; Time</span>
                                                    <small class="text-muted fw-normal">Optional</small>
                                                </label>
                                                <input
                                                    type="datetime-local"
                                                    name="starts_at"
                                                    id="starts_at"
                                                    class="form-control fl-control @error('starts_at') is-invalid @enderror"
                                                    value="{{ $startsAtVal }}"
                                                >
                                                @error('starts_at')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div class="fl-help">Leave blank to start immediately once published.</div>
                                            </div>

                                            <div class="col-md-6">
                                                <label for="ends_at" class="fl-label">
                                                    <span>End Date &amp; Time</span>
                                                    <small class="text-muted fw-normal">Optional</small>
                                                </label>
                                                <input
                                                    type="datetime-local"
                                                    name="ends_at"
                                                    id="ends_at"
                                                    class="form-control fl-control @error('ends_at') is-invalid @enderror"
                                                    value="{{ $endsAtVal }}"
                                                >
                                                @error('ends_at')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div class="fl-help" id="scheduleValidationHint">If set, must be after Start Date &amp; Time.</div>
                                            </div>
                                        </div>

                                        {{-- <div class="row g-3">
                                            <div class="col-md-5">
                                                <label for="action_label" class="fl-label">
                                                    <span>Action Button Label</span>
                                                    <small class="text-muted fw-normal">Max 100 chars</small>
                                                </label>
                                                <input
                                                    type="text"
                                                    name="action_label"
                                                    id="action_label"
                                                    maxlength="100"
                                                    class="form-control fl-control @error('action_label') is-invalid @enderror"
                                                    value="{{ old('action_label', $announcement->action_label) }}"
                                                    placeholder="e.g. Learn More"
                                                >
                                                @error('action_label')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-7">
                                                <label for="action_url" class="fl-label">
                                                    <span>Action URL</span>
                                                    <small class="text-muted fw-normal">Optional</small>
                                                </label>
                                                <input
                                                    type="url"
                                                    name="action_url"
                                                    id="action_url"
                                                    maxlength="2048"
                                                    class="form-control fl-control @error('action_url') is-invalid @enderror"
                                                    value="{{ old('action_url', $announcement->action_url) }}"
                                                    placeholder="https://flovide.com/updates"
                                                >
                                                @error('action_url')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div> --}}
                                    </div>
                                </div>

                                {{-- Section 4: Status & Submit --}}
                                <div class="ann-section-card mb-0">
                                    <div class="ann-section-header">
                                        <span class="ann-section-icon">
                                            <i class="fa-solid fa-sliders"></i>
                                        </span>
                                        <div>
                                            <h2 class="ann-section-title">4. Status &amp; Save Changes</h2>
                                            <p class="ann-section-subtitle">Choose whether this announcement is Draft, Published, or Paused.</p>
                                        </div>
                                    </div>
                                    <div class="ann-section-body d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                                        {{-- <div style="min-width: 240px;">
                                            <label for="status" class="fl-label">
                                                <span>Status <span class="text-danger">*</span></span>
                                            </label>
                                            <select name="status" id="status" class="form-select fl-select @error('status') is-invalid @enderror" required>
                                                <option value="draft" {{ $selectedStatus === 'draft' ? 'selected' : '' }}>Draft</option>
                                                <option value="published" {{ $selectedStatus === 'published' ? 'selected' : '' }}>Published</option>
                                                <option value="paused" {{ $selectedStatus === 'paused' ? 'selected' : '' }}>Paused</option>
                                            </select>
                                            @error('status')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div> --}}

                                        @php
                                            $statusConfig = match ($announcement->status) {
                                                'published' => [
                                                    'class' => 'is-published',
                                                    'icon' => 'fa-tower-broadcast',
                                                    'label' => 'Published',
                                                    'note' => $announcement->published_at
                                                        ? 'Published ' . $announcement->published_at->format('M d, Y')
                                                        : 'Active per schedule window',
                                                ],
                                                'paused' => [
                                                    'class' => 'is-paused',
                                                    'icon' => 'fa-circle-pause',
                                                    'label' => 'Paused',
                                                    'note' => 'Temporarily hidden from users',
                                                ],
                                                'archived' => [
                                                    'class' => 'is-archived',
                                                    'icon' => 'fa-box-archive',
                                                    'label' => 'Archived',
                                                    'note' => 'Removed from active rotation',
                                                ],
                                                default => [
                                                    'class' => 'is-draft',
                                                    'icon' => 'fa-file-pen',
                                                    'label' => 'Draft',
                                                    'note' => 'Saved internally, not broadcast',
                                                ],
                                            };
                                        @endphp
                                        <div class="fl-status-card">
                                            <span class="fl-status-icon {{ $statusConfig['class'] }}">
                                                <i class="fa-solid {{ $statusConfig['icon'] }}"></i>
                                            </span>
                                            <div>
                                                <div class="fl-status-kicker">Current Status</div>
                                                <div class="d-flex align-items-center flex-wrap gap-2">
                                                    <span class="fl-status-pill {{ $statusConfig['class'] }}">
                                                        <span class="fl-status-dot"></span>
                                                        {{ $statusConfig['label'] }}
                                                    </span>
                                                </div>
                                                <div class="fl-status-note">{{ $statusConfig['note'] }}</div>
                                            </div>
                                        </div>

                                        <div class="d-flex flex-wrap align-items-center gap-2 ms-md-auto pt-md-3">
                                            <a href="{{ route('announcements.index') }}" class="btn-fl-secondary">
                                                <i class="fa-solid fa-xmark"></i> Cancel
                                            </a>
                                            <button type="submit" id="submitAnnouncementBtn" class="btn btn-fl-primary" data-loading-text="Updating...">
                                                <i class="fa-solid fa-check me-1"></i> Update Announcement
                                            </button>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            {{-- Live Mobile Preview Column --}}
                            <div class="col-lg-5 col-xl-4">
                                <div class="preview-sticky-wrap">
                                    <div class="preview-panel">
                                        <div class="preview-panel-head">
                                            <div>
                                                <div class="fw-bold text-dark" style="font-size: 14px;">
                                                    <i class="fa-solid fa-mobile-screen-button text-primary me-1" style="color: #215F9C !important;"></i>
                                                    Live Mobile Preview
                                                </div>
                                                <small class="text-muted" style="font-size: 11.5px;">Updates in real time</small>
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
                                                        <div class="mobile-app-brand">
                                                            <span class="mobile-app-logo">F</span>
                                                            <div>
                                                                <div class="fw-bold text-dark" style="font-size: 12px; line-height: 1.1;">Flovide</div>
                                                                <div class="text-muted" style="font-size: 10px;">Mobile App</div>
                                                            </div>
                                                        </div>
                                                        <span class="text-muted" style="font-size: 13px;">
                                                            <i class="fa-regular fa-bell"></i>
                                                        </span>
                                                    </div>

                                                    <div class="mobile-screen-body">
                                                        {{-- Banner Mode --}}
                                                        <div id="previewBannerWrap" class="live-ann-banner theme-{{ $selectedType }}">
                                                            <div class="live-ann-top">
                                                                <span class="live-ann-icon" id="previewTypeIconWrap">
                                                                    <i class="fa-solid fa-circle-info" id="previewTypeIcon"></i>
                                                                </span>
                                                                <div class="min-w-0 flex-grow-1">
                                                                    <div class="live-ann-title" id="previewTitle">{{ $announcement->title }}</div>
                                                                    <p class="live-ann-msg" id="previewMessage">{{ $announcement->message }}</p>
                                                                    <span class="live-ann-cta {{ $announcement->action_label ? '' : 'd-none' }}" id="previewCtaBadge">
                                                                        <span id="previewCtaText">{{ $announcement->action_label }}</span>
                                                                        <i class="fa-solid fa-arrow-right" style="font-size: 9px;"></i>
                                                                    </span>
                                                                </div>
                                                                <button type="button" class="live-ann-dismiss" id="previewDismissBtn" aria-label="Dismiss preview">
                                                                    <i class="fa-solid fa-xmark"></i>
                                                                </button>
                                                            </div>
                                                        </div>

                                                        {{-- Marquee Mode --}}
                                                        <div id="previewMarqueeWrap" class="live-marquee-box theme-{{ $selectedType }} d-none">
                                                            <i class="fa-solid fa-bullhorn flex-shrink-0" id="previewMarqueeIcon"></i>
                                                            <div class="live-marquee-track-wrap">
                                                                <span class="live-marquee-track" id="previewMarqueeText">
                                                                    {{ $announcement->title }} — {{ $announcement->message }}
                                                                </span>
                                                            </div>
                                                        </div>

                                                        {{-- Simulated Wallet UI --}}
                                                        <div class="mobile-wallet-mock">
                                                            <div style="font-size: 10px; opacity: 0.78; font-weight: 600;">Total Wallet Balance</div>
                                                            <div style="font-size: 18px; font-weight: 800; margin-top: 2px;">$14,820.00</div>
                                                            <div class="mobile-wallet-actions">
                                                                <div class="mobile-wallet-btn">Send</div>
                                                                <div class="mobile-wallet-btn">Add Money</div>
                                                                <div class="mobile-wallet-btn">Cards</div>
                                                            </div>
                                                        </div>

                                                        <div class="mobile-skeleton-list">
                                                            <div class="mobile-skeleton-row">
                                                                <span class="mobile-skeleton-dot"></span>
                                                                <div class="flex-grow-1">
                                                                    <div class="mobile-skeleton-line mb-2" style="width: 65%;"></div>
                                                                    <div class="mobile-skeleton-line" style="width: 40%;"></div>
                                                                </div>
                                                            </div>
                                                            <div class="mobile-skeleton-row">
                                                                <span class="mobile-skeleton-dot"></span>
                                                                <div class="flex-grow-1">
                                                                    <div class="mobile-skeleton-line mb-2" style="width: 72%;"></div>
                                                                    <div class="mobile-skeleton-line" style="width: 48%;"></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="preview-meta-footer">
                                            <span class="preview-meta-chip" id="metaAudienceChip">
                                                <i class="fa-solid fa-users text-muted"></i>
                                                <span>All Users</span>
                                            </span>
                                            <span class="preview-meta-chip" id="metaCountryChip">
                                                <i class="fa-solid fa-globe text-muted"></i>
                                                <span>Global</span>
                                            </span>
                                            <span class="preview-meta-chip" id="metaPriorityChip">
                                                <i class="fa-solid fa-arrow-up-short-wide text-muted"></i>
                                                <span>Priority {{ $announcement->priority }}</span>
                                            </span>
                                            <span class="preview-meta-chip" id="metaStatusChip">
                                                <i class="fa-solid fa-circle-dot text-muted"></i>
                                                <span>{{ ucfirst($selectedStatus) }}</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

@include('admin.footer')

<script>
document.addEventListener('DOMContentLoaded', function () {
    const titleInput = document.getElementById('title');
    const messageInput = document.getElementById('message');
    const messageCounter = document.getElementById('messageCounter');
    const typeRadios = document.querySelectorAll('input[name="type"]');
    const audienceSelect = document.getElementById('target_audience');
    const countrySelect = document.getElementById('target_country');
    const priorityInput = document.getElementById('priority');
    const dismissibleToggle = document.getElementById('is_dismissible');
    const actionLabelInput = document.getElementById('action_label');
    const statusSelect = document.getElementById('status');
    const startsAtInput = document.getElementById('starts_at');
    const endsAtInput = document.getElementById('ends_at');
    const scheduleHint = document.getElementById('scheduleValidationHint');

    const previewBannerWrap = document.getElementById('previewBannerWrap');
    const previewMarqueeWrap = document.getElementById('previewMarqueeWrap');
    const previewTypeIcon = document.getElementById('previewTypeIcon');
    const previewMarqueeIcon = document.getElementById('previewMarqueeIcon');
    const previewTitle = document.getElementById('previewTitle');
    const previewMessage = document.getElementById('previewMessage');
    const previewMarqueeText = document.getElementById('previewMarqueeText');
    const previewCtaBadge = document.getElementById('previewCtaBadge');
    const previewCtaText = document.getElementById('previewCtaText');
    const previewDismissBtn = document.getElementById('previewDismissBtn');

    const metaAudienceChip = document.querySelector('#metaAudienceChip span');
    const metaCountryChip = document.querySelector('#metaCountryChip span');
    const metaPriorityChip = document.querySelector('#metaPriorityChip span');
    const metaStatusChip = document.querySelector('#metaStatusChip span');

    const typeIconMap = {
        info: 'fa-circle-info',
        success: 'fa-circle-check',
        warning: 'fa-triangle-exclamation',
        critical: 'fa-circle-exclamation'
    };

    const audienceTextMap = {
        all: 'All Users',
        personal: 'Personal',
        business: 'Business'
    };

    function updateCounter() {
        const len = (messageInput.value || '').length;
        messageCounter.textContent = len + ' / 500';
        messageCounter.className = 'small fw-bold ' + (len >= 460 ? 'text-danger' : (len >= 380 ? 'text-warning' : 'text-muted'));
    }

    function updatePreview() {
        const titleVal = (titleInput.value || '').trim() || 'Announcement Headline';
        const msgVal = (messageInput.value || '').trim() || 'Your announcement message will appear here as you type.';
        const selectedTypeEl = document.querySelector('input[name="type"]:checked');
        const typeVal = selectedTypeEl ? selectedTypeEl.value : 'info';
        const ctaVal = actionLabelInput ? (actionLabelInput.value || '').trim() : '';
        const isDismissible = dismissibleToggle.checked;

        previewTitle.textContent = titleVal;
        previewMessage.textContent = msgVal;
        previewMarqueeText.textContent = titleVal + ' — ' + msgVal + (ctaVal ? ' [' + ctaVal + ']' : '');

        previewBannerWrap.className = 'live-ann-banner theme-' + typeVal;
        previewMarqueeWrap.className = 'live-marquee-box theme-' + typeVal + (previewMarqueeWrap.classList.contains('d-none') ? ' d-none' : '');

        const iconCls = typeIconMap[typeVal] || 'fa-circle-info';
        previewTypeIcon.className = 'fa-solid ' + iconCls;
        previewMarqueeIcon.className = 'fa-solid ' + iconCls + ' flex-shrink-0';

        if (ctaVal) {
            previewCtaText.textContent = ctaVal;
            previewCtaBadge.classList.remove('d-none');
        } else {
            previewCtaBadge.classList.add('d-none');
        }

        previewDismissBtn.style.display = isDismissible ? 'inline-flex' : 'none';

        metaAudienceChip.textContent = audienceTextMap[audienceSelect.value] || 'All Users';
        metaCountryChip.textContent = countrySelect.value ? countrySelect.value : 'Global';
        metaPriorityChip.textContent = 'Priority ' + (priorityInput.value || '0');
        if (statusSelect && metaStatusChip) {
            metaStatusChip.textContent = statusSelect.value ? statusSelect.value.charAt(0).toUpperCase() + statusSelect.value.slice(1) : 'Draft';
        }

        updateCounter();
    }

    function validateScheduleHint() {
        if (!startsAtInput || !endsAtInput || !scheduleHint) return;
        const startVal = startsAtInput.value;
        const endVal = endsAtInput.value;

        if (endVal && !startVal) {
            scheduleHint.textContent = 'Note: Set a Start Date & Time when specifying an End Date & Time.';
            scheduleHint.className = 'fl-help text-warning fw-semibold';
        } else if (startVal && endVal && new Date(endVal) <= new Date(startVal)) {
            scheduleHint.textContent = 'End Date & Time must be later than Start Date & Time.';
            scheduleHint.className = 'fl-help text-danger fw-semibold';
        } else {
            scheduleHint.textContent = 'If set, must be after Start Date & Time.';
            scheduleHint.className = 'fl-help';
        }
    }

    document.querySelectorAll('.preview-mode-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.preview-mode-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const mode = this.dataset.mode;
            if (mode === 'marquee') {
                previewBannerWrap.classList.add('d-none');
                previewMarqueeWrap.classList.remove('d-none');
            } else {
                previewMarqueeWrap.classList.add('d-none');
                previewBannerWrap.classList.remove('d-none');
            }
        });
    });

    [titleInput, messageInput, audienceSelect, countrySelect, priorityInput, dismissibleToggle, actionLabelInput, statusSelect].forEach(function (el) {
        if (!el) return;
        el.addEventListener('input', updatePreview);
        el.addEventListener('change', updatePreview);
    });

    typeRadios.forEach(function (radio) {
        radio.addEventListener('change', updatePreview);
    });

    [startsAtInput, endsAtInput].forEach(function (el) {
        if (!el) return;
        el.addEventListener('change', validateScheduleHint);
    });

    updatePreview();
    validateScheduleHint();

    // Prevent duplicate form submissions
    const form = document.getElementById('announcementForm');
    const submitBtn = document.getElementById('submitAnnouncementBtn');

    if (form && submitBtn) {
        const originalBtnHtml = submitBtn.innerHTML;
        const loadingText = submitBtn.dataset.loadingText || 'Updating...';
        let isSubmitting = false;

        function lockSubmitButton() {
            isSubmitting = true;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> ' + loadingText;
        }

        function resetSubmitButton() {
            isSubmitting = false;
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnHtml;
        }

        form.addEventListener('invalid', function () {
            resetSubmitButton();
        }, true);

        submitBtn.addEventListener('click', function (e) {
            if (isSubmitting) {
                e.preventDefault();
                return;
            }

            if (!form.checkValidity()) {
                resetSubmitButton();
                return;
            }

            e.preventDefault();
            lockSubmitButton();
            form.submit();
        });

        form.addEventListener('submit', function (e) {
            if (isSubmitting) {
                e.preventDefault();
                return;
            }

            if (!form.checkValidity()) {
                e.preventDefault();
                form.reportValidity();
                resetSubmitButton();
                return;
            }

            lockSubmitButton();
        });

        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                resetSubmitButton();
            }
        });
    }
});
</script>
