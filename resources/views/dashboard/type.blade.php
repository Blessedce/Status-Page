@extends('layouts.app')

@section('title', $resourceType->name . ' Dashboard')

@section('content')
<div class="dashboard-container">
    <!-- Header Section -->
    <div class="header-section">
        <div class="header-content">
            <div class="header-left">
                <h1 class="dashboard-title">{{ $resourceType->name }} Dashboard</h1>
                <span class="total-badge">{{ $resources->total() }} total</span>
            </div>
            <div class="header-actions">
                <button class="btn btn-secondary" id="refreshAll">
                    <i class="fas fa-sync"></i> Refresh All
                </button>
                 <a href="{{ route('resources.create') }}?type={{ $resourceType->id }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add {{ $resourceType->name }}
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    @if($resources->count() > 0)
    <div class="stats-grid">
        <div class="stat-card stat-success">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-value">{{ $resources->where('current_status', 'up')->count() }}</h3>
                <p class="stat-label">Online</p>
            </div>
        </div>
        <div class="stat-card stat-danger">
            <div class="stat-icon">
                <i class="fas fa-times-circle"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-value">{{ $resources->where('current_status', '!=', 'up')->count() }}</h3>
                <p class="stat-label">Offline</p>
            </div>
        </div>
        <div class="stat-card stat-info">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-content">
                <h3 class="stat-value">{{ number_format($resources->avg('current_response_time'), 0) }}ms</h3>
                <p class="stat-label">Avg Response</p>
            </div>
        </div>
    </div>
    @endif

    <!-- Filters and Search -->
    @if($resources->count() > 0)
    <div class="filters-section">
        <div class="filters-grid">
            <div class="form-group">
                <label class="form-label">Search Resources</label>
                <input type="text" class="form-control" id="searchInput" placeholder="Search by name or address...">
            </div>
            <div class="form-group">
                <label class="form-label">Status Filter</label>
                <select class="form-control" id="statusFilter">
                    <option value="">All Status</option>
                    <option value="up">Online</option>
                    <option value="down">Offline</option>
                    <option value="unreachable">Unreachable</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Location</label>
                <select class="form-control" id="locationFilter">
                    <option value="">All Locations</option>
                    @foreach($resources->unique('location_data.country')->pluck('location_data.country')->filter() as $country)
                        <option value="{{ $country }}">{{ $country }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Sort By</label>
                <select class="form-control" id="sortBy">
                    <option value="name">Name</option>
                    <option value="status">Status</option>
                    <option value="response_time">Response Time</option>
                    <option value="last_checked">Last Checked</option>
                </select>
            </div>
            <div class="form-group">
                <button class="btn btn-outline" id="clearFilters">
                    <i class="fas fa-times"></i> Clear
                </button>
            </div>
        </div>
    </div>
    @endif

    <!-- Resources Table -->
    <div class="table-section">
        @if($resources->count() > 0)
            <div class="table-container">
                <div class="table-header">
                    <h2 class="table-title">{{ $resourceType->name }} Resources</h2>
                    <small class="last-updated">Last updated: <span id="lastUpdated">{{ now()->format('H:i:s') }}</span></small>
                </div>
                <div class="table-wrapper">
                    <table class="resources-table" id="resourcesTable">
                        <thead>
                            <tr>
                                <th class="sortable" data-sort="name">
                                    Name <i class="fas fa-sort"></i>
                                </th>
                                <th>Address</th>
                                <th class="sortable" data-sort="status">
                                    Status <i class="fas fa-sort"></i>
                                </th>
                                <th class="sortable" data-sort="response_time">
                                    Response Time <i class="fas fa-sort"></i>
                                </th>
                                <th>Location</th>
                                <th class="sortable" data-sort="last_checked">
                                    Last Checked <i class="fas fa-sort"></i>
                                </th>
                                <th class="actions-col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($resources as $resource)
                            <tr data-resource-id="{{ $resource->id }}" class="resource-row">
                                <td>
                                    <div class="resource-name-cell">
                                        <i class="fas fa-circle status-dot status-{{ $resource->current_status }}"></i>
                                        <a href="{{ route('resources.show', $resource) }}" class="resource-link">
                                            {{ $resource->name }}
                                        </a>
                                    </div>
                                </td>
                                <td>
                                    <code class="address-code">{{ Str::limit($resource->url_or_address, 40) }}</code>
                                </td>
                                <td>
                                    <span class="status-badge status-{{ $resource->current_status }}">
                                        <i class="fas fa-{{ $resource->current_status === 'up' ? 'check' : ($resource->current_status === 'down' || $resource->current_status === 'unreachable' ? 'times' : 'exclamation-triangle') }}"></i>
                                        {{ ucfirst($resource->current_status) }}
                                    </span>
                                </td>
                                <td class="response-time">
                                    @if($resource->current_response_time)
                                        <span class="response-badge response-{{ $resource->current_response_time < 500 ? 'fast' : ($resource->current_response_time < 1000 ? 'medium' : 'slow') }}">
                                            {{ $resource->current_response_time }}ms
                                        </span>
                                    @else
                                        <span class="no-data">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($resource->location_data)
                                        <div class="location-info">
                                            <i class="fas fa-map-marker-alt"></i>
                                            {{ $resource->location_data['city'] ?? 'Unknown' }},
                                            {{ $resource->location_data['country'] ?? 'Unknown' }}
                                        </div>
                                    @else
                                        <span class="no-data">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($resource->last_checked_at)
                                        <span class="last-checked" title="{{ $resource->last_checked_at->format('Y-m-d H:i:s') }}">
                                            {{ $resource->last_checked_at->diffForHumans() }}
                                        </span>
                                    @else
                                        <span class="never-checked">Never</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('resources.show', $resource) }}" class="btn-action btn-view" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('resources.edit', $resource) }}" class="btn-action btn-edit" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn-action btn-check check-now-btn" data-resource-id="{{ $resource->id }}" title="Check Now">
                                            <i class="fas fa-sync"></i>
                                        </button>
                                        <button type="button" class="btn-action btn-delete" data-resource-id="{{ $resource->id }}" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="table-footer">
                    {{ $resources->links() }}
                </div>
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-server"></i>
                </div>
                <h3 class="empty-title">No {{ $resourceType->name }} Resources</h3>
                <p class="empty-description">Get started by adding your first {{ strtolower($resourceType->name) }} resource to begin monitoring.</p>
            </div>
        @endif
    </div>
</div>

<!-- Loading Overlay -->
<div id="loadingOverlay" class="loading-overlay">
    <div class="loading-spinner">
        <div class="spinner"></div>
    </div>
</div>

@push('styles')
<style>
    * {
        box-sizing: border-box;
    }

    body {
        font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', system-ui, sans-serif;
        min-height: 100vh;
        margin: 0;
        padding: 0;
        color: #2d3748;
        line-height: 1.6;
    }

    .dashboard-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 2rem;
    }

    /* Header Section */
    .header-section {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 24px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .header-left {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .dashboard-title {
        font-size: 2rem;
        font-weight: 700;
        color: #1a202c;
        margin: 0;
    }

    .total-badge {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.875rem;
        font-weight: 600;
    }

    .header-actions {
        display: flex;
        gap: 1rem;
    }

    /* Buttons */
    .btn {
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
        font-size: 0.875rem;
        font-family: inherit;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
    }

    .btn-secondary {
        background: rgba(255, 255, 255, 0.8);
        color: #4a5568;
        border: 1px solid rgba(0, 0, 0, 0.1);
    }

    /* .btn-outline {
        background: rgba(255, 255, 255, 0.8);
        color: #4a5568;
        border: 1px solid rgba(0, 0, 0, 0.1);
    } */

    /* .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    } */

    .btn-lg {
        padding: 1rem 2rem;
        font-size: 1rem;
    }

    .btn-delete {
        color: #e53e3e;
        border-color: rgba(229, 62, 62, 0.2);
    }

    .btn-delete:hover {
        background: rgba(229, 62, 62, 0.1);
        color: #c53030;
    }

    /* Stats Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 2rem;
        display: flex;
        align-items: center;
        gap: 1.5rem;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: transform 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
    }

    .stat-icon {
        font-size: 2.5rem;
        opacity: 0.8;
    }

    .stat-content {
        flex: 1;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        margin: 0 0 0.25rem 0;
    }

    .stat-label {
        font-size: 0.875rem;
        color: #718096;
        margin: 0;
    }

    .stat-success .stat-icon,
    .stat-success .stat-value { color: #38a169; }
    .stat-danger .stat-icon,
    .stat-danger .stat-value { color: #e53e3e; }
    .stat-warning .stat-icon,
    .stat-warning .stat-value { color: #d69e2e; }
    .stat-info .stat-icon,
    .stat-info .stat-value { color: #3182ce; }

    /* Filters Section */
    .filters-section {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .filters-grid {
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1fr 1fr;
        gap: 1.5rem;
        align-items: end;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .form-label {
        font-weight: 600;
        color: #4a5568;
        font-size: 0.875rem;
    }

    .form-control {
        padding: 0.75rem 1rem;
        border: 2px solid rgba(0, 0, 0, 0.1);
        border-radius: 12px;
        font-size: 0.875rem;
        transition: all 0.3s ease;
        background: rgba(255, 255, 255, 0.8);
        font-family: inherit;
    }

    .form-control:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    /* Table Section */
    .table-section {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .table-header {
        padding: 1.5rem 2rem;
        background: rgba(0, 0, 0, 0.02);
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .table-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1a202c;
        margin: 0;
    }

    .last-updated {
        color: #718096;
        font-size: 0.875rem;
    }

    .table-wrapper {
        overflow-x: auto;
    }

    .resources-table {
        width: 100%;
        border-collapse: collapse;
    }

    .resources-table th {
        background: rgba(0, 0, 0, 0.02);
        padding: 1rem 1.5rem;
        text-align: left;
        font-weight: 600;
        color: #4a5568;
        font-size: 0.875rem;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }

    .resources-table td {
        padding: 1rem 1.5rem;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        vertical-align: middle;
    }

    .resource-row {
        transition: all 0.2s ease;
    }

    .resource-row:hover {
        background: rgba(102, 126, 234, 0.02);
    }

    .sortable {
        cursor: pointer;
        user-select: none;
    }

    .sortable:hover {
        background: rgba(0, 0, 0, 0.05);
    }

    .sortable i {
        color: #cbd5e0;
        margin-left: 0.5rem;
    }

    .resource-name-cell {
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .status-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .status-up { color: #38a169; }
    .status-down { color: #e53e3e; }
    .status-unreachable { color: #e53e3e; }
    .status-warning { color: #d69e2e; }

    .resource-link {
        font-weight: 600;
        color: #1a202c;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .resource-link:hover {
        color: #667eea;
    }

    .address-code {
        background: rgba(0, 0, 0, 0.05);
        padding: 0.5rem 0.75rem;
        border-radius: 8px;
        font-family: 'Monaco', 'Menlo', monospace;
        font-size: 0.8rem;
        color: #4a5568;
    }

    .status-badge {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        color: white;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .status-badge.status-up {
        background: linear-gradient(135deg, #38a169, #48bb78);
    }

    .status-badge.status-down {
        background: linear-gradient(135deg, #e53e3e, #f56565);
    }

    .status-badge.status-unreachable {
        background: linear-gradient(135deg, #e53e3e, #f56565);
    }

    .status-badge.status-warning {
        background: linear-gradient(135deg, #d69e2e, #f6d55c);
    }

    .response-badge {
        padding: 0.4rem 0.8rem;
        border-radius: 12px;
        font-size: 0.8rem;
        font-weight: 600;
        color: white;
    }

    .response-badge.response-fast {
        background: linear-gradient(135deg, #38a169, #48bb78);
    }

    .response-badge.response-medium {
        background: linear-gradient(135deg, #d69e2e, #f6d55c);
    }

    .response-badge.response-slow {
        background: linear-gradient(135deg, #e53e3e, #f56565);
    }

    .location-info {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #718096;
    }

    .no-data {
        color: #a0aec0;
    }

    .last-checked {
        color: #718096;
    }

    .never-checked {
        color: #f6ad55;
    }

    .actions-col {
        width: 180px;
        text-align: center;
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
        justify-content: center;
    }

    .btn-action {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        border: none;
        background: rgba(255, 255, 255, 0.8);
        color: #4a5568;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        border: 1px solid rgba(0, 0, 0, 0.1);
    }

    .btn-action:hover {
        background: rgba(0, 0, 0, 0.05);
        transform: translateY(-1px);
    }

    .table-footer {
        padding: 1.5rem 2rem;
        background: rgba(0, 0, 0, 0.02);
        border-top: 1px solid rgba(0, 0, 0, 0.05);
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: #718096;
    }

    .empty-icon {
        font-size: 4rem;
        margin-bottom: 1.5rem;
        color: #cbd5e0;
    }

    .empty-title {
        font-size: 1.5rem;
        font-weight: 600;
        margin-bottom: 1rem;
        color: #4a5568;
    }

    .empty-description {
        margin-bottom: 2rem;
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
    }

    /* Loading Overlay */
    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(10px);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }

    .loading-overlay.d-none {
        display: none;
    }

    .loading-spinner {
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .spinner {
        width: 40px;
        height: 40px;
        border: 4px solid #e2e8f0;
        border-top: 4px solid #667eea;
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .dashboard-container {
            padding: 1rem;
        }

        .header-content {
            flex-direction: column;
            align-items: stretch;
        }

        .filters-grid {
            grid-template-columns: 1fr;
        }

        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .table-wrapper {
            overflow-x: auto;
        }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const table = document.getElementById('resourcesTable');
    const searchInput = document.getElementById('searchInput');
    const statusFilter = document.getElementById('statusFilter');
    const locationFilter = document.getElementById('locationFilter');
    const sortBy = document.getElementById('sortBy');
    const clearFilters = document.getElementById('clearFilters');
    const refreshAll = document.getElementById('refreshAll');
    const loadingOverlay = document.getElementById('loadingOverlay');

    let sortDirection = 'asc';
    let currentSort = 'name';

    document.querySelectorAll('.check-now-btn').forEach(button => {
        button.addEventListener('click', function() {
            const resourceId = this.dataset.resourceId;
            const originalContent = this.innerHTML;
            const row = this.closest('tr');

            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            this.disabled = true;

            fetch(`/resources/${resourceId}/check`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateResourceRow(row, data.resource);
                    updateLastUpdated();
                    showNotification('Resource checked successfully', 'success');
                } else {
                    showNotification('Check failed: ' + data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('An error occurred while checking the resource', 'error');
            })
            .finally(() => {
                this.innerHTML = originalContent;
                this.disabled = false;
            });
        });
    });

    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function() {
            const resourceId = this.dataset.resourceId;
            const row = this.closest('tr');
            const resourceName = row.querySelector('.resource-link').textContent.trim();

            if (confirm(`Are you sure you want to delete "${resourceName}"? This action cannot be undone.`)) {
                const originalContent = this.innerHTML;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                this.disabled = true;
                loadingOverlay.classList.remove('d-none');

                fetch(`/resources/${resourceId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        row.remove();
                        showNotification('Resource deleted successfully', 'success');
                        updateStats();
                    } else {
                        showNotification('Deletion failed: ' + data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('An error occurred while deleting the resource', 'error');
                })
                .finally(() => {
                    this.innerHTML = originalContent;
                    this.disabled = false;
                    loadingOverlay.classList.add('d-none');
                });
            }
        });
    });

    if (refreshAll) {
        refreshAll.addEventListener('click', function() {
            const originalContent = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Refreshing...';
            this.disabled = true;

            loadingOverlay.classList.remove('d-none');

            fetch('/resources/check-all', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    showNotification('Refresh failed: ' + data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('An error occurred while refreshing resources', 'error');
            })
            .finally(() => {
                this.innerHTML = originalContent;
                this.disabled = false;
                loadingOverlay.classList.add('d-none');
            });
        });
    }

    if (searchInput) searchInput.addEventListener('input', filterTable);
    if (statusFilter) statusFilter.addEventListener('change', filterTable);
    if (locationFilter) locationFilter.addEventListener('change', filterTable);
    if (clearFilters) {
        clearFilters.addEventListener('click', function() {
            if (searchInput) searchInput.value = '';
            if (statusFilter) statusFilter.value = '';
            if (locationFilter) locationFilter.value = '';
            if (sortBy) sortBy.value = 'name';
            filterTable();
        });
    }

    document.querySelectorAll('.sortable').forEach(header => {
        header.addEventListener('click', function() {
            const sortKey = this.dataset.sort;
            if (currentSort === sortKey) {
                sortDirection = sortDirection === 'asc' ? 'desc' : 'asc';
            } else {
                currentSort = sortKey;
                sortDirection = 'asc';
            }
            sortTable(sortKey, sortDirection);
            updateSortIcons(this);
        });
    });

    function filterTable() {
        if (!table) return;
        const searchTerm = searchInput?.value.toLowerCase() || '';
        const status = statusFilter?.value || '';
        const location = locationFilter?.value.toLowerCase() || '';
        const rows = table.querySelectorAll('tbody tr');

        rows.forEach(row => {
            const name = row.cells[0].textContent.toLowerCase();
            const address = row.cells[1].textContent.toLowerCase();
            const statusText = row.cells[2].textContent.toLowerCase();
            const locationText = row.cells[4].textContent.toLowerCase();

            const matchesSearch = name.includes(searchTerm) || address.includes(searchTerm);
            const matchesStatus = !status || statusText.includes(status);
            const matchesLocation = !location || locationText.includes(location);

            row.style.display = matchesSearch && matchesStatus && matchesLocation ? '' : 'none';
        });
    }

    function sortTable(column, direction) {
        if (!table) return;
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr'));

        rows.sort((a, b) => {
            let aVal, bVal;
            switch(column) {
                case 'name':
                    aVal = a.cells[0].textContent.trim();
                    bVal = b.cells[0].textContent.trim();
                    break;
                case 'status':
                    aVal = a.cells[2].textContent.trim();
                    bVal = b.cells[2].textContent.trim();
                    break;
                case 'response_time':
                    aVal = parseInt(a.cells[3].textContent.replace('ms', '')) || 0;
                    bVal = parseInt(b.cells[3].textContent.replace('ms', '')) || 0;
                    break;
                case 'last_checked':
                    aVal = a.cells[5].textContent.trim();
                    bVal = b.cells[5].textContent.trim();
                    break;
                default:
                    aVal = a.cells[0].textContent.trim();
                    bVal = b.cells[0].textContent.trim();
            }
            return typeof aVal === 'string'
                ? (direction === 'asc' ? aVal.localeCompare(bVal) : bVal.localeCompare(aVal))
                : (direction === 'asc' ? aVal - bVal : bVal - aVal);
        });

        tbody.innerHTML = '';
        rows.forEach(row => tbody.appendChild(row));
    }

    function updateSortIcons(activeHeader) {
        document.querySelectorAll('.sortable i').forEach(icon => {
            icon.className = 'fas fa-sort text-muted';
        });

        const icon = activeHeader.querySelector('i');
        icon.className = sortDirection === 'asc'
            ? 'fas fa-sort-up text-primary'
            : 'fas fa-sort-down text-primary';
    }

    function updateResourceRow(row, resource) {
        const statusBadge = row.querySelector('.status-badge');
        statusBadge.className = `badge bg-${resource.status_color} status-badge status-${resource.current_status}`;
        statusBadge.innerHTML = `<i class="fas fa-${resource.current_status === 'up' ? 'check' : (resource.current_status === 'down' || resource.current_status === 'unreachable' ? 'times' : 'exclamation-triangle')} me-1"></i>${resource.current_status.charAt(0).toUpperCase() + resource.current_status.slice(1)}`;

        const responseTimeCell = row.querySelector('.response-time');
        if (resource.current_response_time) {
            const color = resource.current_response_time < 500 ? 'success' : (resource.current_response_time < 1000 ? 'warning' : 'danger');
            responseTimeCell.innerHTML = `<span class="badge bg-${color}">${resource.current_response_time}ms</span>`;
        } else {
            responseTimeCell.innerHTML = '<span class="text-muted">-</span>';
        }

        const statusIndicator = row.querySelector('.fa-circle');
        statusIndicator.className = `fas fa-circle text-${resource.status_color} me-2`;
    }

    function updateLastUpdated() {
        const now = new Date();
        const lastUpdated = document.getElementById('lastUpdated');
        if (lastUpdated) {
            lastUpdated.textContent = now.toLocaleTimeString();
        }
    }

    function updateStats() {
        const totalBadge = document.querySelector('.total-badge');
        const rows = document.querySelectorAll('#resourcesTable tbody tr');
        if (totalBadge) {
            totalBadge.textContent = `${rows.length} total`;
        }

        const onlineCount = document.querySelectorAll('.status-badge.status-up').length;
        const offlineCount = document.querySelectorAll('.status-badge:not(.status-up)').length;
        const responseTimes = Array.from(document.querySelectorAll('.response-time .response-badge'))
            .map(span => parseInt(span.textContent.replace('ms', '')) || 0)
            .filter(time => time > 0);

        const onlineStat = document.querySelector('.stat-success .stat-value');
        const offlineStat = document.querySelector('.stat-danger .stat-value');
        const avgStat = document.querySelector('.stat-info .stat-value');

        if (onlineStat) onlineStat.textContent = onlineCount;
        if (offlineStat) offlineStat.textContent = offlineCount;
        if (avgStat) {
            avgStat.textContent = responseTimes.length > 0
                ? `${Math.round(responseTimes.reduce((a, b) => a + b, 0) / responseTimes.length)}ms`
                : '0ms';
        }
    }

    function showNotification(message, type) {
        const notification = document.createElement('div');
        notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show position-fixed`;
        notification.style.top = '20px';
        notification.style.right = '20px';
        notification.style.zIndex = '9999';
        notification.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.remove();
        }, 5000);
    }

    setInterval(function() {
        updateLastUpdated();
        location.reload();
    }, 300000);
});
</script>
@endpush

@endsection
