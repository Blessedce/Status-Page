@extends('layouts.app')

@section('title', 'Activity Logs - Monitoring System')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap');

    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        --danger-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        --warning-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        --info-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        --surface-elevated: rgba(255, 255, 255, 0.95);
        --surface-border: rgba(255, 255, 255, 0.18);
        --text-primary: #1a202c;
        --text-secondary: #4a5568;
        --text-muted: #718096;
        --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1);
        --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.07);
        --shadow-lg: 0 10px 15px rgba(0, 0, 0, 0.1);
        --shadow-xl: 0 20px 25px rgba(0, 0, 0, 0.1);
        --border-radius: 20px;
        --border-radius-lg: 24px;
    }

    * {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    body {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        min-height: 100vh;
        font-feature-settings: "liga" 1, "kern" 1;
        text-rendering: optimizeLegibility;
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    .container {
        max-width: 1400px;
    }

    /* Activity Card */
    .activity-card {
        border: none;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow-md);
        overflow: hidden;
        background: var(--surface-elevated);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.8);
    }

    .activity-card .card-header {
        background: linear-gradient(135deg, rgba(248, 250, 252, 0.95) 0%, rgba(226, 232, 240, 0.95) 100%);
        border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        padding: 2rem 2.5rem;
        backdrop-filter: blur(5px);
    }

    .activity-card .card-header h5 {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
        letter-spacing: -0.01em;
    }

    .activity-card .card-body {
        padding: 0;
    }

    .activity-card .card-footer {
        background: linear-gradient(135deg, rgba(248, 250, 252, 0.95) 0%, rgba(226, 232, 240, 0.95) 100%);
        border-top: 1px solid rgba(226, 232, 240, 0.8);
        padding: 1.5rem 2.5rem;
    }

    /* Table */
    .table {
        --bs-table-bg: transparent;
        margin-bottom: 0;
    }

    .table thead th {
        background: linear-gradient(135deg, rgba(248, 250, 252, 0.95) 0%, rgba(226, 232, 240, 0.95) 100%);
        border-bottom: 2px solid rgba(226, 232, 240, 0.8);
        color: var(--text-primary);
        font-weight: 600;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 1.25rem 1.5rem;
    }

    .table tbody td {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid rgba(226, 232, 240, 0.3);
        vertical-align: middle;
    }

    .table-hover tbody tr:hover {
        background: linear-gradient(135deg, rgba(102, 126, 234, 0.03) 0%, rgba(118, 75, 162, 0.03) 100%);
    }

    .table tbody tr:last-child td {
        border-bottom: none;
    }

    /*  Status Badges */
    .status-badge {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.5rem 1rem;
        border-radius: 30px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        box-shadow: var(--shadow-sm);
    }

    .status-up {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
    }

    .status-down {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: white;
    }

    .response-time {
        font-family: 'SF Mono', 'Monaco', 'Inconsolata', 'Roboto Mono', monospace;
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--text-secondary);
        background: rgba(102, 126, 234, 0.1);
        padding: 0.375rem 0.75rem;
        border-radius: 8px;
        display: inline-block;
    }

    /* Section Titles */
    .section-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 2rem;
        position: relative;
        padding-left: 1.5rem;
        letter-spacing: -0.02em;
        line-height: 1.2;
    }

    .section-title::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 5px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 3px;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: var(--text-muted);
        background: var(--surface-elevated);
        border-radius: var(--border-radius);
        border: 1px solid rgba(255, 255, 255, 0.8);
        box-shadow: var(--shadow-sm);
    }

    .empty-state i {
        font-size: 3.5rem;
        margin-bottom: 1.5rem;
        opacity: 0.6;
        color: var(--text-secondary);
    }

    .empty-state h4 {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 0.75rem;
        letter-spacing: -0.01em;
    }

    .empty-state p {
        font-size: 1rem;
        line-height: 1.5;
        margin: 0;
    }

    /*  Buttons */
    .btn-outline-primary {
        border: 2px solid #667eea;
        color: #667eea;
        background: transparent;
        font-weight: 600;
        border-radius: 12px;
        padding: 0.75rem 1.5rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .btn-outline-primary:hover {
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-color: #667eea;
        color: white;
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
    }

    /*  Link Styling */
    .text-decoration-none {
        color: var(--text-primary);
        transition: color 0.2s ease;
    }

    .text-decoration-none:hover {
        color: #667eea;
    }

    /*  Small Text */
    .small {
        font-size: 0.825rem;
        font-weight: 500;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .activity-card .card-header {
            padding: 1.5rem;
        }

        .table thead th,
        .table tbody td {
            padding: 1rem;
        }

        .section-title {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .empty-state {
            padding: 3rem 1.5rem;
        }
    }

    @media (max-width: 576px) {
        .container {
            padding-left: 1rem;
            padding-right: 1rem;
        }
    }
</style>

<div class="container">
    <h3 class="section-title">Activity Logs</h3>
    <div class="row">
        <div class="col-12" data-aos="fade-up">
            <div class="card activity-card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-history me-2"></i>
                            Recent Activity
                        </h5>
                        <small class="text-muted fw-medium">Last 24 hours</small>
                    </div>
                </div>
                <div class="card-body">
                    @if($recentLogs->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th class="border-0">Resource</th>
                                        <th class="border-0">Status</th>
                                        <th class="border-0">Response Time</th>
                                        <th class="border-0">Location</th>
                                        <th class="border-0">Last Check</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentLogs as $log)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="resource-type-icon me-3" style="width: 48px; height: 48px; font-size: 1.125rem;">
                                                    <i class="fas fa-{{ ($log->resource->type->name ?? 'question-circle') }}"></i>
                                                </div>
                                                <div>
                                                    <a href="{{ route('resources.index', $log->resource) }}" class="text-decoration-none fw-semibold">
                                                        {{ $log->resource->name }}
                                                    </a>
                                                    <div class="small text-muted">{{ $log->resource->type->name ?? '' }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="status-badge status-{{ $log->status }}">
                                                <i class="fas fa-{{ $log->status == 'up' ? 'check' : 'times' }}"></i>
                                                {{ ucfirst($log->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="response-time">
                                                {{ $log->response_time ? $log->response_time . 'ms' : 'N/A' }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-map-marker-alt text-muted me-2"></i>
                                                <span class="fw-medium">
                                                    {{ $log->location_data['city'] ?? 'Unknown' }},
                                                    {{ $log->location_data['country'] ?? 'Unknown' }}
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-clock text-muted me-2"></i>
                                                <span class="fw-medium">{{ $log->checked_at->diffForHumans() }}</span>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($recentLogs->count() >= 10)
                        <div class="card-footer text-center">
                            <a href="{{ route('activity_logs') }}" class="btn btn-outline-primary">
                                <i class="fas fa-list me-2"></i>
                                View All Activity
                            </a>
                        </div>
                        @endif
                    @else
                        <div class="empty-state">
                            <i class="fas fa-chart-line"></i>
                            <h4>No Recent Activity</h4>
                            <p>Monitoring data will appear here once resources are being checked.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
