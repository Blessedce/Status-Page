@extends('layouts.app')

@section('title', 'Dashboard - Monitoring System')

@section('content')
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --danger-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            --warning-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --info-gradient: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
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
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            font-feature-settings: "liga" 1, "kern" 1;
            text-rendering: optimizeLegibility;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            padding: 0;
        }

        .dashboard-container {
            width: 100%;
            margin: 0;
            padding: 0 20px;
        }

        .dashboard-header {
            margin-bottom: 2rem;
        }

        .dashboard-header h1 {
            font-size: 2rem;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            letter-spacing: -0.02em;
        }

        .grid {
            display: grid;
            gap: 1.5rem;
            margin-bottom: 2rem;
            width: 100%;
        }

        .grid-5 {
           grid-template-columns: repeat(5, 1fr);
        }

        .grid-2 {
            grid-template-columns: 2fr 1fr;
        }

        /* NEW - Changed from grid-3 to grid-2 for better mobile responsiveness */
        .grid-3 {
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        }

        .card {
            background: var(--surface-elevated);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-lg);
            border: 1px solid rgba(255, 255, 255, 0.2);
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            width: 100%;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-xl);
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.05) 100%);
            pointer-events: none;
        }

        .metric-card {
            color: white;
            text-align: center;
            padding: 1.5rem;
            position: relative;
            z-index: 1;
        }

        .metric-card.primary { background: var(--primary-gradient); }
        .metric-card.success { background: var(--success-gradient); }
        .metric-card.danger { background: var(--danger-gradient); }
        .metric-card.warning { background: var(--warning-gradient); }
        .metric-card.info { background: var(--info-gradient); }

        .metric-value {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .metric-label {
            font-size: 0.75rem;
            font-weight: 600;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .metric-icon {
            position: absolute;
            top: 1rem;
            right: 1rem;
            opacity: 0.3;
            font-size: 1.5rem;
        }

        .chart-container {
            padding: 2rem;
            height: 400px;
            position: relative;
            width: 100%;
        }

        .chart-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .table-container {
            padding: 2rem;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            font-size: 0.875rem;
        }

        .table th {
            font-weight: 600;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table td {
            color: var(--text-primary);
            font-weight: 500;
        }

        .status-badge {
            padding: 0.25rem 0.5rem;
            border-radius: 8px;
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-up, .status-online, .status-healthy {
            background: rgba(16, 185, 129, 0.1);
            color: #10b981;
        }

        .status-down, .status-offline, .status-critical, .status-timeout, .status-error {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }

        .status-pending, .status-warning {
            background: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
        }

        .status-maintenance {
            background: rgba(156, 163, 175, 0.1);
            color: #6b7280;
        }

        .progress-bar {
            width: 100%;
            height: 6px;
            background: rgba(0, 0, 0, 0.1);
            border-radius: 3px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #13f845, #04eb2a);
            border-radius: 3px;
            transition: width 0.3s ease;
        }

        .section-title {
            font-size: 1.125rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 1.5rem;
            padding-left: 1rem;
            border-left: 4px solid #667eea;
        }

        .summary-card {
            padding: 1.5rem;
            text-align: center;
        }

        .summary-value {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .summary-label {
            font-size: 0.75rem;
            color: var(--text-muted);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .bar-chart-container {
            position: relative;
            height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
        }

        .uptime-indicator {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .uptime-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #10b981;
            box-shadow: 0 0 0 2px rgba(16, 185, 129, 0.3);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
                transform: scale(1);
            }
            50% {
                opacity: 0.8;
                transform: scale(1.1);
            }
        }

        .resource-type-icon {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
        }

        .resource-type-icon::before {
            content: '';
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
        }

        .resource-type-icon.url::before { background: #3b82f6; }
        .resource-type-icon.server::before { background: #10b981; }
        .resource-type-icon.domain::before { background: #f59e0b; }
        .resource-type-icon.subdomain::before { background: #ef4444; }
        .resource-type-icon.ip::before { background: #8b5cf6; }

        .resource-link {
            color: var(--text-primary);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .resource-link:hover {
            color: #667eea;
        }

        .table-container-flex {
            display: flex;
            flex-direction: column;
        }

        .table-container-flex .table-wrapper {
            flex-grow: 1;

        }

        .table-container-flex .table-wrapper-small {
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .table-container-flex .table-wrapper-small .table {
            flex-grow: 1;
        }

        @media (max-width: 768px) {
            .grid-2, .grid-3, .grid-5 {
                grid-template-columns: 1fr;
                width: 100%;
            }

            .dashboard-container {
                padding: 0 10px;
            }

            .dashboard-header {
                padding: 0;
            }

            .chart-container {
                height: 300px;
                padding: 1.5rem;
                width: 100%;
            }

            .metric-card {
                padding: 1.25rem;
            }

            .metric-value {
                font-size: 1.75rem;
            }

            .bar-chart-container {
                height: 250px;
                width: 100%;
            }
        }
    </style>

    <div class="dashboard-container">
        <div class="dashboard-header">
            <h1><i class="fas fa-tachometer-alt"></i>  Dashboard</h1>
        </div>

        <div class="grid grid-5">
            <div class="card metric-card primary">
                <div class="metric-icon"><i class="fas fa-server"></i></div>
                <div class="metric-value" id="total-resources">{{ $totalResources ?? 0 }}</div>
                <div class="metric-label">Total Resources</div>
            </div>
            <div class="card metric-card success">
                <div class="metric-icon"><i class="fas fa-check-circle"></i></div>
                <div class="metric-value" id="online-resources">{{ $upResources ?? 0 }}</div>
                <div class="metric-label">Online</div>
            </div>
            <div class="card metric-card danger">
                <div class="metric-icon"><i class="fas fa-exclamation-triangle"></i></div>
                <div class="metric-value" id="offline-resources">{{ $downResources ?? 0 }}</div>
                <div class="metric-label">Offline</div>
            </div>
            <div class="card metric-card info">
                <div class="metric-icon"><i class="fas fa-chart-line"></i></div>
                <div class="metric-value">
                    <span class="uptime-indicator">
                        <span class="uptime-dot"></span>
                        <span id="uptime-percentage">{{ $totalResources > 0 ? number_format(($upResources / $totalResources) * 100, 1) : 0 }}%</span>
                    </span>
                </div>
                <div class="metric-label">System Uptime</div>
            </div>
            <div class="card metric-card primary">
                <div class="metric-icon"><i class="fas fa-stopwatch"></i></div>
                <div class="metric-value" id="avg-response">{{ $avgResponseTime ?? 0 }}ms</div>
                <div class="metric-label">Avg Response</div>
            </div>
        </div>

        <div class="grid grid-2">
            <div class="card">
                <div class="chart-container">
                    <div class="chart-title">
                        <i class="fas fa-chart-bar"></i>
                        Resources by Type
                    </div>
                    <div class="bar-chart-container">
                        <canvas id="resourceTypesChart"></canvas>
                    </div>
                </div>
            </div>

            <div>
                <div class="card summary-card" style="margin-bottom: 1.5rem;">
                    <div class="section-title">Resource Summary</div>
                    <div class="summary-value" id="success-rate">{{ $totalResources > 0 ? number_format(($upResources / $totalResources) * 100, 1) : 0 }}%</div>
                    <div class="summary-label">Success Rate</div>
                    <div style="margin-top: 1rem;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                            <span style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Availability</span>
                            <span style="font-size: 0.75rem; font-weight: 600;" id="availability">{{ $totalResources > 0 ? number_format(($upResources / $totalResources) * 100, 1) : 0 }}%</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" id="availability-progress" style="width: {{ $totalResources > 0 ? ($upResources / $totalResources) * 100 : 0 }}%;"></div>
                        </div>
                    </div>
                </div>

                <div class="card summary-card">
                    <div class="section-title">System Health</div>
                    @php
                        $healthScore = $totalResources > 0 ? ($upResources / $totalResources) * 10 : 0;
                        $healthStatus = $healthScore >= 9 ? 'Excellent' : ($healthScore >= 7 ? 'Good' : ($healthScore >= 5 ? 'Fair' : 'Poor'));
                        $healthColor = $healthScore >= 9 ? '#10b981' : ($healthScore >= 7 ? '#3b82f6' : ($healthScore >= 5 ? '#f59e0b' : '#ef4444'));
                    @endphp
                    <div class="summary-value" style="color: {{ $healthColor }};" id="health-status">{{ $healthStatus }}</div>
                    <div class="summary-label">Overall Status</div>
                    <div style="margin-top: 1rem;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                            <span style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase;">Health Score</span>
                            <span style="font-size: 0.75rem; font-weight: 600;" id="health-score">{{ number_format($healthScore, 1) }}/10</span>
                        </div>
                        <div class="progress-bar">
                            <div class="progress-fill" id="health-progress" style="width: {{ $healthScore * 10 }}%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-2">
            <div class="card table-container-flex">
                <div class="table-container table-wrapper-small">
                    <div class="section-title">
                        <i class="fas fa-list"></i>
                        Resource Status by Type
                    </div>
                    <table class="table" id="resource-types-table">
                        <thead>
                            <tr>
                                <th>Resource Type</th>
                                <th>Online</th>
                                <th>Offline</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($resourceTypes as $type)
                                @php
                                    $online = $type->resources->where('current_status', 'up')->count();
                                    $offline = $type->resources->whereIn('current_status', ['down', 'timeout', 'error'])->count();
                                    $total = $type->resources->count();
                                    $percentage = $total > 0 ? ($online / $total) : 0;
                                    $status = $percentage >= 0.9 ? 'HEALTHY' : ($percentage >= 0.7 ? 'WARNING' : 'CRITICAL');
                                    $statusClass = $percentage >= 0.9 ? 'healthy' : ($percentage >= 0.7 ? 'warning' : 'critical');

                                    $iconMap = [
                                        'URL' => 'globe',
                                        'Server' => 'server',
                                        'Domain' => 'globe-americas',
                                        'Subdomain' => 'network-wired',
                                        'IP' => 'code'
                                    ];
                                    $icon = $iconMap[$type->name] ?? 'server';
                                @endphp
                                <tr data-type="{{ $type->name }}">
                                    <td>
                                        <div class="resource-type-icon {{ strtolower($type->name) }}">
                                            <i class="fas fa-{{ $icon }}"></i>
                                            {{ $type->name }}s
                                        </div>
                                    </td>
                                    <td class="online-count">{{ $online }}</td>
                                    <td class="offline-count">{{ $offline }}</td>
                                    <td>
                                        @if($total > 0)
                                            <span class="status-badge status-{{ $statusClass }}">{{ $status }}</span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="text-align: center; color: var(--text-muted);">No resource types found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card table-container-flex">
                <div class="table-container">
                    <div class="section-title">
                        <i class="fas fa-history"></i>
                        Recent Resource Events
                    </div>
                    <table class="table" id="recent-events-table">
                        <thead>
                            <tr>
                                <th>Resource</th>
                                <th>Type</th>
                                <th>Event</th>
                                <th>Status</th>
                                <th>Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentLogs as $log)
                                <tr>
                                    <td>
                                        <a href="{{ route('resources.show', ['resource' => $log->resource_id]) }}" class="resource-link">
                                            {{ Str::limit($log->resource->name ?? 'Unknown', 25) }}
                                        </a>
                                    </td>
                                    <td>{{ $log->resource->resourceType->name ?? 'Unknown' }}</td>
                                    <td>{{ $log->event ?? 'Health Check' }}</td>
                                    <td><span class="status-badge status-{{ $log->status ?? 'unknown' }}">{{ strtoupper($log->status ?? 'UNKNOWN') }}</span></td>
                                    <td>{{ $log->checked_at ? $log->checked_at->format('H:i:s') : 'Unknown' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="text-align: center; color: var(--text-muted);">No recent events found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card" style="margin-bottom: 2rem;">
            <div class="table-container">
                <div class="section-title">
                    <i class="fas fa-hourglass-half"></i>
                    Top 5 Slowest Resources
                </div>
                <table class="table" id="slowest-resources-table">
                    <thead>
                        <tr>
                            <th>Resource</th>
                            <th>Type</th>
                            <th>Response Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($slowestResources as $resource)
                            <tr>
                                <td>
                                    <a href="{{ route('resources.show', ['resource' => $resource->id]) }}" class="resource-link">
                                        {{ Str::limit($resource->name ?? 'Unknown', 25) }}
                                    </a>
                                </td>
                                <td>{{ $resource->resourceType->name ?? 'Unknown' }}</td>
                                <td>{{ number_format($resource->current_response_time ?? 0, 2) }}ms</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="text-align: center; color: var(--text-muted);">No slowest resources found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="grid grid-3">
            <div class="card summary-card">
                <div class="summary-value" style="color: #10b981;">
                    <i class="fas fa-check-circle"></i> Active
                </div>
                <div class="summary-label">Monitoring Status</div>
            </div>
            <div class="card summary-card">
                <div class="summary-value" style="color: #3b82f6;">
                    <i class="fas fa-shield-alt"></i> Secured
                </div>
                <div class="summary-label">SSL Verification</div>
            </div>
            <div class="card summary-card">
                <div class="summary-value" style="color: #8b5cf6;">
                    <i class="fas fa-sync-alt"></i> Synced
                </div>
                <div class="summary-label">Data Backup</div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>

    <script>
        window.dashboardData = {
            resourceTypes: @json($resourceTypes),
            totalResources: @json($totalResources),
            upResources: @json($upResources),
            downResources: @json($downResources),
            recentLogs: @json($recentLogs),
            avgResponseTime: @json($avgResponseTime),
            slowestResources: @json($slowestResources)
        };
    </script>

    <script>

        let resourceTypesChart = null;

        function processResourceTypesData(resourceTypes) {
            const labels = [];
            const data = [];
            const colors = ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6'];

            resourceTypes.forEach((type, index) => {
                labels.push(type.name + 's');
                data.push(type.resources_count || 0);
            });

            return { labels, data, colors: colors.slice(0, labels.length) };
        }

        function initializeCharts() {

            const resourceTypesData = window.dashboardData.resourceTypes;

            // --- Resource Types Bar Chart ---
            const { labels: typeLabels, data: typeData, colors } = processResourceTypesData(resourceTypesData);
            const barCtx = document.getElementById('resourceTypesChart');
            if (barCtx) {
                if (resourceTypesChart) resourceTypesChart.destroy();
                resourceTypesChart = new Chart(barCtx.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: typeLabels,
                        datasets: [{
                            label: 'Resource Count',
                            data: typeData,
                            backgroundColor: colors,
                            borderWidth: 0,
                            borderRadius: 8
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: { mode: 'index', intersect: false }
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: { color: '#718096' }
                            },
                            y: {
                                beginAtZero: true,
                                grid: { color: 'rgba(0, 0, 0, 0.05)' },
                                ticks: { color: '#718096', precision: 0 }
                            }
                        }
                    }
                });
            }
        }


        document.addEventListener('DOMContentLoaded', () => {
            initializeCharts();
        });
    </script>
@endsection
