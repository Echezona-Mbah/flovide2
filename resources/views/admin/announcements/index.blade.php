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
        --fl-green: #16a34a;
        --fl-amber: #d97706;
        --fl-red: #dc2626;
        --fl-shadow: 0 16px 40px rgba(15, 23, 42, 0.06);
    }

    .announcements-page {
        padding-bottom: 36px;
    }

    /* Hero Banner */
    .ann-hero {
        border: 0;
        border-radius: 26px;
        overflow: hidden;
        background:
            radial-gradient(circle at top right, rgba(255, 255, 255, 0.16), transparent 28%),
            radial-gradient(circle at bottom left, rgba(56, 189, 248, 0.14), transparent 32%),
            linear-gradient(135deg, #0f2c4c 0%, #215F9C 58%, #2e78bf 100%);
        box-shadow: 0 22px 52px rgba(33, 95, 156, 0.20);
        margin-bottom: 24px;
    }

    .ann-hero .card-body {
        padding: 30px 32px;
    }

    .ann-hero-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 14px;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.16);
        color: #ffffff;
        font-size: 11.5px;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .ann-hero-title {
        color: #ffffff;
        font-size: 1.85rem;
        font-weight: 800;
        letter-spacing: -0.025em;
        margin: 12px 0 8px;
    }

    .ann-hero-copy {
        color: rgba(255, 255, 255, 0.85);
        font-size: 14px;
        line-height: 1.65;
        max-width: 680px;
        margin-bottom: 0;
    }

    .btn-hero-create {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        padding: 12px 20px;
        border-radius: 14px;
        background: #ffffff;
        color: var(--fl-brand-deep);
        font-size: 13.5px;
        font-weight: 800;
        text-decoration: none;
        border: 0;
        box-shadow: 0 12px 26px rgba(15, 23, 42, 0.16);
        transition: transform 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
        white-space: nowrap;
    }

    .btn-hero-create:hover {
        background: #f8fbff;
        color: var(--fl-brand);
        transform: translateY(-1px);
        box-shadow: 0 16px 32px rgba(15, 23, 42, 0.22);
    }

    /* Statistics Cards */
    .ann-stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(215px, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .ann-stat-card {
        background: var(--fl-surface);
        border: 1px solid var(--fl-border);
        border-radius: 20px;
        padding: 20px 22px;
        box-shadow: var(--fl-shadow);
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }

    .ann-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 20px 44px rgba(15, 23, 42, 0.09);
    }

    .ann-stat-label {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: var(--fl-ink-soft);
        margin-bottom: 6px;
    }

    .ann-stat-value {
        font-size: 28px;
        font-weight: 800;
        color: var(--fl-ink);
        line-height: 1.1;
        letter-spacing: -0.02em;
    }

    .ann-stat-meta {
        font-size: 12px;
        color: var(--fl-ink-soft);
        margin-top: 8px;
        font-weight: 600;
    }

    .ann-stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 15px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
    }

    .ann-icon-brand { background: var(--fl-brand-tint); color: var(--fl-brand); }
    .ann-icon-green { background: rgba(22, 163, 74, 0.12); color: var(--fl-green); }
    .ann-icon-amber { background: rgba(217, 119, 6, 0.12); color: var(--fl-amber); }
    .ann-icon-slate { background: rgba(100, 116, 139, 0.12); color: #475569; }

    /* Directory Card */
    .ann-directory-card {
        border: 1px solid var(--fl-border);
        border-radius: 22px;
        background: var(--fl-surface);
        box-shadow: var(--fl-shadow);
        overflow: hidden;
    }

    .ann-directory-head {
        padding: 22px 24px;
        border-bottom: 1px solid var(--fl-border);
        background: linear-gradient(180deg, #ffffff 0%, #f9fbfd 100%);
    }

    .ann-directory-title {
        font-size: 18px;
        font-weight: 800;
        color: var(--fl-ink);
        margin-bottom: 3px;
    }

    .ann-directory-subtitle {
        font-size: 13px;
        color: var(--fl-ink-soft);
        margin-bottom: 0;
    }

    /* Filter Toolbar */
    .ann-filter-toolbar {
        padding: 18px 24px;
        border-bottom: 1px solid var(--fl-border);
        background: var(--fl-bg-soft);
    }

    .ann-search-box {
        position: relative;
    }

    .ann-search-box .ann-search-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--fl-ink-soft);
        font-size: 13px;
        pointer-events: none;
    }

    .ann-search-input {
        height: 42px;
        padding-left: 38px;
        padding-right: 14px;
        border-radius: 12px;
        border: 1px solid #dbe3ee;
        background: #ffffff;
        font-size: 13.5px;
        color: var(--fl-ink);
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }

    .ann-search-input:focus,
    .ann-filter-select:focus {
        border-color: var(--fl-brand);
        box-shadow: 0 0 0 3px rgba(33, 95, 156, 0.14);
        outline: none;
    }

    .ann-filter-select {
        height: 42px;
        border-radius: 12px;
        border: 1px solid #dbe3ee;
        background-color: #ffffff;
        font-size: 13px;
        font-weight: 600;
        color: var(--fl-ink);
    }

    .btn-fl-primary {
        background: var(--fl-brand);
        border-color: var(--fl-brand);
        color: #ffffff;
        border-radius: 12px;
        font-weight: 700;
        font-size: 13px;
        padding: 9px 16px;
        transition: background 0.18s ease, transform 0.15s ease;
    }

    .btn-fl-primary:hover {
        background: var(--fl-brand-dark);
        border-color: var(--fl-brand-dark);
        color: #ffffff;
    }

    .btn-fl-soft {
        background: #ffffff;
        border: 1px solid #dbe3ee;
        color: #334155;
        border-radius: 12px;
        font-weight: 700;
        font-size: 13px;
        padding: 9px 14px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-fl-soft:hover {
        background: var(--fl-brand-soft);
        border-color: rgba(33, 95, 156, 0.25);
        color: var(--fl-brand);
    }

    /* Table */
    .ann-table {
        margin-bottom: 0;
    }

    .ann-table thead th {
        background: #f8fafc;
        color: var(--fl-ink-soft);
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        padding: 14px 18px;
        border-bottom: 1px solid var(--fl-border);
        border-top: 0;
        white-space: nowrap;
    }

    .ann-table tbody td {
        padding: 16px 18px;
        vertical-align: middle;
        border-top: 1px solid #f1f5f9;
        color: #334155;
        font-size: 13.5px;
    }

    .ann-table tbody tr {
        transition: background-color 0.15s ease;
    }

    .ann-table tbody tr:hover {
        background-color: #f8fbff;
    }

    .ann-title-wrap {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        min-width: 240px;
        max-width: 360px;
    }

    .ann-type-avatar {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .ann-type-avatar.type-info { background: var(--fl-brand-tint); color: var(--fl-brand); }
    .ann-type-avatar.type-success { background: rgba(22, 163, 74, 0.12); color: #16a34a; }
    .ann-type-avatar.type-warning { background: rgba(217, 119, 6, 0.14); color: #d97706; }
    .ann-type-avatar.type-critical { background: rgba(220, 38, 38, 0.12); color: #dc2626; }

    .ann-item-title {
        display: block;
        font-weight: 700;
        font-size: 14px;
        color: var(--fl-ink);
        text-decoration: none;
        line-height: 1.35;
        margin-bottom: 3px;
    }

    .ann-item-title:hover {
        color: var(--fl-brand);
    }

    .ann-item-message {
        font-size: 12.5px;
        color: var(--fl-ink-soft);
        line-height: 1.45;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin-bottom: 0;
    }

    .ann-cta-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-top: 6px;
        padding: 3px 9px;
        border-radius: 8px;
        background: var(--fl-brand-soft);
        color: var(--fl-brand);
        font-size: 11px;
        font-weight: 700;
    }

    /* Badges & Chips */
    .ann-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 11px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
    }

    .ann-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        display: inline-block;
        flex-shrink: 0;
    }

    .badge-type-info { background: var(--fl-brand-soft); color: var(--fl-brand); border: 1px solid rgba(33, 95, 156, 0.18); }
    .badge-type-success { background: #ecfdf5; color: #15803d; border: 1px solid rgba(22, 163, 74, 0.2); }
    .badge-type-warning { background: #fffbeb; color: #b45309; border: 1px solid rgba(217, 119, 6, 0.22); }
    .badge-type-critical { background: #fef2f2; color: #b91c1c; border: 1px solid rgba(220, 38, 38, 0.22); }

    .badge-status-live { background: #ecfdf5; color: #15803d; }
    .badge-status-live .ann-dot { background: #16a34a; box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.2); }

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

    .ann-audience-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 10px;
        background: #f1f5f9;
        color: #1e293b;
        font-size: 12px;
        font-weight: 700;
    }

    .ann-country-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 9px;
        border-radius: 10px;
        background: #ffffff;
        border: 1px solid var(--fl-border);
        color: #475569;
        font-size: 11.5px;
        font-weight: 700;
    }

    .ann-priority-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 10px;
        background: var(--fl-brand-soft);
        color: var(--fl-brand-deep);
        font-size: 12px;
        font-weight: 800;
    }

    .ann-schedule-text {
        font-size: 12px;
        color: #334155;
        line-height: 1.5;
        white-space: nowrap;
    }

    .ann-schedule-label {
        color: var(--fl-ink-soft);
        font-weight: 600;
        display: inline-block;
        width: 44px;
    }

    /* Action Buttons */
    .ann-actions {
        display: inline-flex;
        align-items: center;
        justify-content: flex-end;
        gap: 6px;
        flex-wrap: nowrap;
    }

    .btn-ann-action {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        border: 1px solid transparent;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.16s ease;
    }

    .btn-ann-view { background: var(--fl-brand-soft); color: var(--fl-brand); }
    .btn-ann-view:hover { background: var(--fl-brand); color: #ffffff; }

    .btn-ann-edit { background: #f1f5f9; color: #334155; }
    .btn-ann-edit:hover { background: #0f172a; color: #ffffff; }

    .btn-ann-publish { background: rgba(22, 163, 74, 0.12); color: #15803d; }
    .btn-ann-publish:hover { background: #16a34a; color: #ffffff; }

    .btn-ann-pause { background: rgba(217, 119, 6, 0.14); color: #b45309; }
    .btn-ann-pause:hover { background: #d97706; color: #ffffff; }

    .btn-ann-archive { background: rgba(100, 116, 139, 0.12); color: #475569; }
    .btn-ann-archive:hover { background: #475569; color: #ffffff; }

    /* Empty & Footer States */
    .ann-empty-state {
        padding: 56px 24px;
        text-align: center;
    }

    .ann-empty-icon {
        width: 64px;
        height: 64px;
        border-radius: 20px;
        background: var(--fl-brand-soft);
        color: var(--fl-brand);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        margin-bottom: 14px;
    }

    .ann-table-footer {
        padding: 16px 24px;
        border-top: 1px solid var(--fl-border);
        background: #fbfcfe;
    }

    /* Pagination Styling with Brand Color */
    .ann-table-footer .pagination {
        margin-bottom: 0;
        gap: 4px;
    }

    .ann-table-footer .page-link {
        border-radius: 10px;
        border-color: var(--fl-border);
        color: #334155;
        font-weight: 600;
        font-size: 13px;
        padding: 6px 12px;
    }

    .ann-table-footer .page-item.active .page-link {
        background-color: var(--fl-brand);
        border-color: var(--fl-brand);
        color: #ffffff;
    }

    /* Lifecycle Modal */
    .ann-modal .modal-content {
        border: 0;
        border-radius: 22px;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.22);
        overflow: hidden;
    }

    .ann-modal .modal-header {
        border-bottom: 1px solid var(--fl-border);
        padding: 20px 24px;
        background: #f8fafc;
    }

    .ann-modal .modal-body {
        padding: 24px;
    }

    .ann-modal .modal-footer {
        border-top: 1px solid var(--fl-border);
        padding: 16px 24px;
        background: #fbfcfe;
    }

    @media (max-width: 767.98px) {
        .ann-hero .card-body {
            padding: 22px 20px;
        }
        .ann-hero-title {
            font-size: 1.45rem;
        }
        .ann-directory-head,
        .ann-filter-toolbar,
        .ann-table-footer {
            padding-left: 16px;
            padding-right: 16px;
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
                <div class="app-main__inner announcements-page">

                    <div id="toast-container"></div>

                    @php
                        $statusCounts = \App\Models\Announcement::query()
                            ->selectRaw('status, COUNT(*) as aggregate')
                            ->groupBy('status')
                            ->pluck('aggregate', 'status');

                        $totalCount = (int) $statusCounts->sum();
                        $publishedCount = (int) ($statusCounts['published'] ?? 0);
                        $draftCount = (int) ($statusCounts['draft'] ?? 0);
                        $pausedCount = (int) ($statusCounts['paused'] ?? 0);
                        $archivedCount = (int) ($statusCounts['archived'] ?? 0);
                        $liveActiveCount = \App\Models\Announcement::query()->active()->count();

                        $initialSearch = request('search', '');
                        $initialStatus = request('status', '');
                        $initialType = request('type', '');
                        $initialAudience = request('target_audience', '');
                    @endphp

                    {{-- Hero Banner --}}
                    <section class="ann-hero card">
                        <div class="card-body d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4">
                            <div>
                                <span class="ann-hero-pill">
                                    <i class="fa-solid fa-bullhorn"></i>
                                    Communications &amp; Broadcasts
                                </span>
                                <h1 class="ann-hero-title">Announcement Management</h1>
                                <p class="ann-hero-copy">
                                    Create, schedule, and manage live in-app marquee announcements and system alerts across Personal and Business Flovide accounts.
                                </p>
                            </div>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <a href="{{ route('announcements.create') }}" class="btn-hero-create">
                                    <i class="fa-solid fa-plus"></i>
                                    <span>New Announcement</span>
                                </a>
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

                    {{-- Real-Time Statistics Cards --}}
                    <section class="ann-stats-grid">
                        <div class="ann-stat-card">
                            <div>
                                <div class="ann-stat-label">Total Announcements</div>
                                <div class="ann-stat-value">{{ number_format($totalCount) }}</div>
                                <div class="ann-stat-meta">All created records</div>
                            </div>
                            <div class="ann-stat-icon ann-icon-brand">
                                <i class="fa-solid fa-layer-group"></i>
                            </div>
                        </div>

                        <div class="ann-stat-card">
                            <div>
                                <div class="ann-stat-label">Live Now</div>
                                <div class="ann-stat-value">{{ number_format($liveActiveCount) }}</div>
                                <div class="ann-stat-meta">Currently active in schedule</div>
                            </div>
                            <div class="ann-stat-icon ann-icon-green">
                                <i class="fa-solid fa-tower-broadcast"></i>
                            </div>
                        </div>

                        <div class="ann-stat-card">
                            <div>
                                <div class="ann-stat-label">Published</div>
                                <div class="ann-stat-value">{{ number_format($publishedCount) }}</div>
                                <div class="ann-stat-meta">Includes scheduled &amp; live</div>
                            </div>
                            <div class="ann-stat-icon ann-icon-brand">
                                <i class="fa-solid fa-paper-plane"></i>
                            </div>
                        </div>

                        <div class="ann-stat-card">
                            <div>
                                <div class="ann-stat-label">Draft / Paused / Archived</div>
                                <div class="ann-stat-value">{{ number_format($draftCount + $pausedCount + $archivedCount) }}</div>
                                <div class="ann-stat-meta">
                                    {{ number_format($draftCount) }} draft &middot; {{ number_format($pausedCount) }} paused &middot; {{ number_format($archivedCount) }} archived
                                </div>
                            </div>
                            <div class="ann-stat-icon ann-icon-amber">
                                <i class="fa-solid fa-box-archive"></i>
                            </div>
                        </div>
                    </section>

                    {{-- Directory & Filters --}}
                    <section class="ann-directory-card card">
                        <div class="ann-directory-head d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                            <div>
                                <h2 class="ann-directory-title">All Announcements</h2>
                                <p class="ann-directory-subtitle">
                                    Showing <span id="visibleAnnouncementCount">{{ $announcements->count() }}</span> of {{ $announcements->total() }} total announcements
                                    @if($announcements->hasPages())
                                        (Page {{ $announcements->currentPage() }} of {{ $announcements->lastPage() }})
                                    @endif
                                </p>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <a href="{{ route('announcements.create') }}" class="btn btn-fl-primary">
                                    <i class="fa-solid fa-plus me-1"></i> Create Announcement
                                </a>
                            </div>
                        </div>

                        {{-- Search & Filter Bar --}}
                        <div class="ann-filter-toolbar">
                            <form method="GET" action="{{ route('announcements.index') }}" id="announcementFilterForm" class="row g-2 align-items-center">
                                <div class="col-12 col-lg-4">
                                    <div class="ann-search-box">
                                        <i class="fa-solid fa-magnifying-glass ann-search-icon"></i>
                                        <input
                                            type="text"
                                            name="search"
                                            id="filterSearch"
                                            class="form-control ann-search-input"
                                            placeholder="Search title, message, CTA, or country..."
                                            value="{{ $initialSearch }}"
                                            autocomplete="off"
                                        >
                                    </div>
                                </div>

                                <div class="col-6 col-md-4 col-lg-2">
                                    <select name="status" id="filterStatus" class="form-select ann-filter-select" aria-label="Filter by status">
                                        <option value="">All Statuses</option>
                                        <option value="live" {{ $initialStatus === 'live' ? 'selected' : '' }}>Live Now</option>
                                        <option value="published" {{ $initialStatus === 'published' ? 'selected' : '' }}>Published</option>
                                        <option value="scheduled" {{ $initialStatus === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
                                        <option value="draft" {{ $initialStatus === 'draft' ? 'selected' : '' }}>Draft</option>
                                        <option value="paused" {{ $initialStatus === 'paused' ? 'selected' : '' }}>Paused</option>
                                        <option value="archived" {{ $initialStatus === 'archived' ? 'selected' : '' }}>Archived</option>
                                    </select>
                                </div>

                                <div class="col-6 col-md-4 col-lg-2">
                                    <select name="type" id="filterType" class="form-select ann-filter-select" aria-label="Filter by type">
                                        <option value="">All Types</option>
                                        <option value="info" {{ $initialType === 'info' ? 'selected' : '' }}>Info</option>
                                        <option value="success" {{ $initialType === 'success' ? 'selected' : '' }}>Success</option>
                                        <option value="warning" {{ $initialType === 'warning' ? 'selected' : '' }}>Warning</option>
                                        <option value="critical" {{ $initialType === 'critical' ? 'selected' : '' }}>Critical</option>
                                    </select>
                                </div>

                                <div class="col-6 col-md-4 col-lg-2">
                                    <select name="target_audience" id="filterAudience" class="form-select ann-filter-select" aria-label="Filter by audience">
                                        <option value="">All Audiences</option>
                                        <option value="all" {{ $initialAudience === 'all' ? 'selected' : '' }}>All Users</option>
                                        <option value="personal" {{ $initialAudience === 'personal' ? 'selected' : '' }}>Personal</option>
                                        <option value="business" {{ $initialAudience === 'business' ? 'selected' : '' }}>Business</option>
                                    </select>
                                </div>

                                <div class="col-6 col-md-12 col-lg-2 d-flex gap-2 justify-content-lg-end">
                                    <button type="submit" class="btn btn-fl-primary flex-grow-1 flex-lg-grow-0">
                                        <i class="fa-solid fa-filter me-1"></i> Apply
                                    </button>
                                    <a href="{{ route('announcements.index') }}" id="resetFiltersBtn" class="btn-fl-soft" title="Reset filters">
                                        <i class="fa-solid fa-rotate-left"></i>
                                    </a>
                                </div>
                            </form>
                        </div>

                        {{-- Table --}}
                        <div class="table-responsive">
                            <table class="table ann-table align-middle" id="announcementsTable">
                                <thead>
                                    <tr>
                                        <th>Announcement</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Targeting</th>
                                        <th>Priority</th>
                                        <th>Schedule Window</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($announcements as $announcement)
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
                                                'all' => 'All Users',
                                                'personal' => 'Personal',
                                                'business' => 'Business',
                                            ];
                                            $audienceLabel = $audienceLabels[$announcement->target_audience] ?? ucfirst($announcement->target_audience);

                                            $searchHaystack = strtolower(implode(' ', [
                                                $announcement->title,
                                                $announcement->message,
                                                $announcement->action_label ?? '',
                                                $announcement->target_country ?? 'global',
                                                $announcement->type,
                                                $announcement->status,
                                            ]));
                                        @endphp
                                        <tr
                                            class="announcement-row"
                                            data-search="{{ $searchHaystack }}"
                                            data-status="{{ $announcement->status }}"
                                            data-runtime="{{ $runtimeState }}"
                                            data-type="{{ $announcement->type }}"
                                            data-audience="{{ $announcement->target_audience }}"
                                        >
                                            <td>
                                                <div class="ann-title-wrap">
                                                    <span class="ann-type-avatar type-{{ $announcement->type }}">
                                                        <i class="fa-solid {{ $typeIcon }}"></i>
                                                    </span>
                                                    <div class="min-w-0">
                                                        <a href="{{ route('announcements.show', $announcement) }}" class="ann-item-title">
                                                            {{ $announcement->title }}
                                                        </a>
                                                        <p class="ann-item-message">{{ $announcement->message }}</p>
                                                        @if($announcement->action_label)
                                                            <span class="ann-cta-chip">
                                                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                                                {{ $announcement->action_label }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <span class="ann-badge badge-type-{{ $announcement->type }}">
                                                    <i class="fa-solid {{ $typeIcon }}"></i>
                                                    {{ ucfirst($announcement->type) }}
                                                </span>
                                            </td>

                                            <td>
                                                @if($runtimeState === 'live')
                                                    <span class="ann-badge badge-status-live">
                                                        <span class="ann-dot"></span> Live Now
                                                    </span>
                                                @elseif($runtimeState === 'scheduled')
                                                    <span class="ann-badge badge-status-scheduled">
                                                        <span class="ann-dot"></span> Scheduled
                                                    </span>
                                                @elseif($runtimeState === 'expired')
                                                    <span class="ann-badge badge-status-expired">
                                                        <span class="ann-dot"></span> Expired
                                                    </span>
                                                @elseif($announcement->status === 'paused')
                                                    <span class="ann-badge badge-status-paused">
                                                        <span class="ann-dot"></span> Paused
                                                    </span>
                                                @elseif($announcement->status === 'archived')
                                                    <span class="ann-badge badge-status-archived">
                                                        <span class="ann-dot"></span> Archived
                                                    </span>
                                                @else
                                                    <span class="ann-badge badge-status-draft">
                                                        <span class="ann-dot"></span> Draft
                                                    </span>
                                                @endif
                                            </td>

                                            <td>
                                                <div class="d-flex flex-column gap-1 align-items-start">
                                                    <span class="ann-audience-chip">
                                                        <i class="fa-solid {{ $announcement->target_audience === 'business' ? 'fa-building' : ($announcement->target_audience === 'personal' ? 'fa-user' : 'fa-users') }} text-muted"></i>
                                                        {{ $audienceLabel }}
                                                    </span>
                                                    <span class="ann-country-chip">
                                                        <i class="fa-solid fa-globe text-muted"></i>
                                                        {{ $announcement->target_country ? strtoupper($announcement->target_country) : 'Global' }}
                                                    </span>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex flex-column gap-1 align-items-start">
                                                    <span class="ann-priority-pill">
                                                        <i class="fa-solid fa-arrow-up-short-wide"></i>
                                                        P{{ $announcement->priority }}
                                                    </span>
                                                    <small class="text-muted fw-semibold" style="font-size: 11px;">
                                                        @if($announcement->is_dismissible)
                                                            <i class="fa-regular fa-circle-xmark me-1"></i>Dismissible
                                                        @else
                                                            <i class="fa-solid fa-thumbtack me-1"></i>Pinned
                                                        @endif
                                                    </small>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="ann-schedule-text">
                                                    <div>
                                                        <span class="ann-schedule-label">Start:</span>
                                                        {{ $announcement->starts_at ? $announcement->starts_at->format('M d, Y H:i') : 'Immediate' }}
                                                    </div>
                                                    <div>
                                                        <span class="ann-schedule-label">End:</span>
                                                        {{ $announcement->ends_at ? $announcement->ends_at->format('M d, Y H:i') : 'No expiry' }}
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="text-end">
                                                <div class="ann-actions">
                                                    <a href="{{ route('announcements.show', $announcement) }}"
                                                       class="btn-ann-action btn-ann-view"
                                                       title="View details">
                                                        <i class="fa-solid fa-eye"></i>
                                                    </a>

                                                    <a href="{{ route('announcements.edit', $announcement) }}"
                                                       class="btn-ann-action btn-ann-edit"
                                                       title="Edit announcement">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </a>

                                                    @if($announcement->status !== 'published')
                                                        <button type="button"
                                                                class="btn-ann-action btn-ann-publish js-lifecycle-trigger"
                                                                title="Publish announcement"
                                                                data-action-url="{{ route('announcements.publish', $announcement) }}"
                                                                data-action-type="publish"
                                                                data-title="{{ $announcement->title }}">
                                                            <i class="fa-solid fa-paper-plane"></i>
                                                        </button>
                                                    @endif

                                                    @if($announcement->status === 'published')
                                                        <button type="button"
                                                                class="btn-ann-action btn-ann-pause js-lifecycle-trigger"
                                                                title="Pause announcement"
                                                                data-action-url="{{ route('announcements.pause', $announcement) }}"
                                                                data-action-type="pause"
                                                                data-title="{{ $announcement->title }}">
                                                            <i class="fa-solid fa-pause"></i>
                                                        </button>
                                                    @endif

                                                    @if($announcement->status !== 'archived')
                                                        <button type="button"
                                                                class="btn-ann-action btn-ann-archive js-lifecycle-trigger"
                                                                title="Archive announcement"
                                                                data-action-url="{{ route('announcements.archive', $announcement) }}"
                                                                data-action-type="archive"
                                                                data-title="{{ $announcement->title }}">
                                                            <i class="fa-solid fa-box-archive"></i>
                                                        </button>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr id="dbEmptyRow">
                                            <td colspan="7">
                                                <div class="ann-empty-state">
                                                    <div class="ann-empty-icon">
                                                        <i class="fa-solid fa-bullhorn"></i>
                                                    </div>
                                                    <h5 class="fw-bold text-dark mb-1">No announcements created yet</h5>
                                                    <p class="text-muted mb-3">
                                                        Publish your first marquee announcement or scheduled operational notice to keep Flovide users informed.
                                                    </p>
                                                    <a href="{{ route('announcements.create') }}" class="btn btn-fl-primary">
                                                        <i class="fa-solid fa-plus me-1"></i> Create First Announcement
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse

                                    @if($announcements->count() > 0)
                                        <tr id="filterEmptyRow" style="display: none;">
                                            <td colspan="7">
                                                <div class="ann-empty-state">
                                                    <div class="ann-empty-icon">
                                                        <i class="fa-solid fa-filter-circle-xmark"></i>
                                                    </div>
                                                    <h5 class="fw-bold text-dark mb-1">No matching announcements</h5>
                                                    <p class="text-muted mb-3">
                                                        No announcements on this page match your current search or filter criteria.
                                                    </p>
                                                    <button type="button" class="btn btn-fl-soft" id="clearClientFiltersBtn">
                                                        <i class="fa-solid fa-rotate-left"></i> Clear Filters
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>

                        {{-- Pagination Footer --}}
                        @if($announcements->hasPages())
                            <div class="ann-table-footer d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                                <small class="text-muted fw-semibold">
                                    Showing {{ $announcements->firstItem() }}–{{ $announcements->lastItem() }} of {{ $announcements->total() }} announcements
                                </small>
                                <div>
                                    {{ $announcements->withQueryString()->links('pagination::bootstrap-5') }}
                                </div>
                            </div>
                        @endif
                    </section>

                </div>
            </div>
        </div>
    </div>

    {{-- Lifecycle Confirmation Modal --}}
    <div class="modal fade ann-modal" id="lifecycleConfirmModal" tabindex="-1" aria-labelledby="lifecycleModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered shadow-none">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-dark" id="lifecycleModalTitle">Confirm Action</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" id="lifecycleActionForm" action="">
                    @csrf
                    <div class="modal-body">
                        <p class="mb-2 text-secondary" id="lifecycleModalDescription"></p>
                        <div class="p-3 rounded-3 bg-light border">
                            <small class="text-uppercase text-muted fw-bold d-block mb-1" style="font-size: 11px;">Announcement</small>
                            <strong class="text-dark" id="lifecycleModalAnnouncementTitle"></strong>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-fl-soft" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-fl-primary" id="lifecycleModalSubmitBtn">Confirm</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@include('admin.footer')

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('filterSearch');
    const statusSelect = document.getElementById('filterStatus');
    const typeSelect = document.getElementById('filterType');
    const audienceSelect = document.getElementById('filterAudience');
    const rows = Array.from(document.querySelectorAll('#announcementsTable tbody tr.announcement-row'));
    const visibleCountEl = document.getElementById('visibleAnnouncementCount');
    const filterEmptyRow = document.getElementById('filterEmptyRow');
    const clearClientFiltersBtn = document.getElementById('clearClientFiltersBtn');

    function applyClientFilters() {
        if (!rows.length) return;

        const q = (searchInput?.value || '').trim().toLowerCase();
        const statusVal = statusSelect?.value || '';
        const typeVal = typeSelect?.value || '';
        const audienceVal = audienceSelect?.value || '';

        let visible = 0;

        rows.forEach(function (row) {
            const haystack = row.dataset.search || '';
            const rowStatus = row.dataset.status || '';
            const rowRuntime = row.dataset.runtime || '';
            const rowType = row.dataset.type || '';
            const rowAudience = row.dataset.audience || '';

            const matchesSearch = !q || haystack.includes(q);
            const matchesStatus = !statusVal
                || (statusVal === 'live' && rowRuntime === 'live')
                || (statusVal === 'scheduled' && rowRuntime === 'scheduled')
                || (statusVal !== 'live' && statusVal !== 'scheduled' && rowStatus === statusVal);
            const matchesType = !typeVal || rowType === typeVal;
            const matchesAudience = !audienceVal || rowAudience === audienceVal;

            const show = matchesSearch && matchesStatus && matchesType && matchesAudience;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        if (visibleCountEl) {
            visibleCountEl.textContent = visible;
        }
        if (filterEmptyRow) {
            filterEmptyRow.style.display = visible === 0 ? '' : 'none';
        }
    }

    [searchInput, statusSelect, typeSelect, audienceSelect].forEach(function (el) {
        if (!el) return;
        el.addEventListener('input', applyClientFilters);
        el.addEventListener('change', applyClientFilters);
    });

    if (clearClientFiltersBtn) {
        clearClientFiltersBtn.addEventListener('click', function () {
            if (searchInput) searchInput.value = '';
            if (statusSelect) statusSelect.value = '';
            if (typeSelect) typeSelect.value = '';
            if (audienceSelect) audienceSelect.value = '';
            applyClientFilters();
        });
    }

    // Apply initial query-string filters immediately if present
    applyClientFilters();

    // Lifecycle confirmation modal
    const modalEl = document.getElementById('lifecycleConfirmModal');
    const actionForm = document.getElementById('lifecycleActionForm');
    const modalTitle = document.getElementById('lifecycleModalTitle');
    const modalDesc = document.getElementById('lifecycleModalDescription');
    const modalAnnTitle = document.getElementById('lifecycleModalAnnouncementTitle');
    const modalSubmit = document.getElementById('lifecycleModalSubmitBtn');

    const actionConfig = {
        publish: {
            title: 'Publish Announcement',
            desc: 'Publishing will make this announcement eligible for live delivery to the selected audience based on its schedule window.',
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
            desc: 'Archiving removes this announcement from active rotation while preserving its history and audit details.',
            btnText: 'Archive Announcement',
            btnClass: 'btn btn-secondary rounded-3 fw-bold px-3'
        }
    };

    document.querySelectorAll('.js-lifecycle-trigger').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const url = this.dataset.actionUrl;
            const type = this.dataset.actionType;
            const title = this.dataset.title;
            const cfg = actionConfig[type] || actionConfig.publish;

            actionForm.action = url;
            modalTitle.textContent = cfg.title;
            modalDesc.textContent = cfg.desc;
            modalAnnTitle.textContent = title;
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
