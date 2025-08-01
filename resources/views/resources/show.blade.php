@extends('layouts.app')

@section('title', $resource->name . ' – Resource Details')

@section('content')
<style>
  :root {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    --danger-gradient: red;
    --glass-bg: rgba(255, 255, 255, 0.1);
    --glass-border: rgba(255, 255, 255, 0.2);
    --shadow-soft: 0 8px 32px rgba(0, 0, 0, 0.1);
    --shadow-hover: 0 20px 40px rgba(0, 0, 0, 0.15);
    --border-radius: 20px;
  }

  body {
    background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    min-height: 100vh;
  }

  /* Glass morphism cards */
  .glass-card {
    background: rgba(255, 255, 255, 0.25);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    border-radius: var(--border-radius);
    box-shadow: var(--shadow-soft);
    transition: all 0.4s cubic-bezier(0.23, 1, 0.320, 1);
    position: relative;
    overflow: hidden;
  }

  .glass-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.8), transparent);
  }

  .glass-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-hover);
    border-color: rgba(255, 255, 255, 0.4);
  }

  /* Header styling */
  .page-header {
    background: var(--primary-gradient);
    border-radius: var(--border-radius);
    padding: 2rem;
    margin-bottom: 2rem;
    color: white;
    position: relative;
    overflow: hidden;
  }

  .page-header::before {
    content: '';
    position: absolute;
    top: -50%;
    right: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    animation: shimmer 4s ease-in-out infinite;
  }

  @keyframes shimmer {
    0%, 100% { transform: rotate(0deg); }
    50% { transform: rotate(180deg); }
  }

  .page-title {
    font-size: 2.5rem;
    font-weight: 700;
    margin: 0;
    text-shadow: 0 2px 4px rgba(0,0,0,0.1);
  }

  /* Buttons */
  .btn-modern {
    padding: 0.75rem 1.5rem;
    border-radius: 50px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
    border: none;
    position: relative;
    overflow: hidden;
  }

  .btn-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
    transition: left 0.5s ease;
  }

  .btn-modern:hover::before {
    left: 100%;
  }

  .btn-primary-modern {
    background: var(--primary-gradient);
    color: white;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
  }

  .btn-success-modern {
    background: var(--success-gradient);
    color: white;
    box-shadow: 0 4px 15px rgba(79, 172, 254, 0.4);
  }

  .btn-info-modern {
    background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%);
    color: white;
    box-shadow: 0 4px 15px rgba(54, 209, 220, 0.4);
  }

  /* Status indicators */
  .status-indicator {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1rem;
    position: relative;
    font-size: 1.8rem;
    color: white;
    text-shadow: 0 2px 4px rgba(0,0,0,0.2);
  }

  .status-up {
    background: var(--success-gradient);
    animation: pulse-success 2s infinite;
  }

  .status-down {
    background: var(--danger-gradient);
    animation: pulse-danger 2s infinite;
  }

  @keyframes pulse-success {
    0% { box-shadow: 0 0 0 0 rgba(19, 233, 65, 0.7); }
    70% { box-shadow: 0 0 0 20px rgba(79, 172, 254, 0); }
    100% { box-shadow: 0 0 0 0 rgba(79, 172, 254, 0); }
  }

  @keyframes pulse-danger {
    0% { box-shadow: 0 0 0 0 rgba(211, 23, 9, 0.884); }
    70% { box-shadow: 0 0 0 20px rgba(250, 112, 154, 0); }
    100% { box-shadow: 0 0 0 0 rgba(248, 40, 25, 0); }
  }

  /* Metric cards */
  .metric-card {
    text-align: center;
    padding: 2rem 1rem;
    height: 100%;
  }

  .metric-value {
    font-size: 2.5rem;
    font-weight: 700;
    background: var(--primary-gradient);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin: 0.5rem 0;
  }

  .metric-label {
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: rgba(0,0,0,0.6);
    font-weight: 600;
  }

  /* Details table */
  .details-table {
    background: transparent;
  }

  .details-table td {
    padding: 1rem 0;
    border: none;
    border-bottom: 1px solid rgba(0,0,0,0.1);
  }

  .details-table td:first-child {
    font-weight: 600;
    color: rgba(0,0,0,0.7);
    width: 40%;
  }

  .details-table code {
    background: rgba(102, 126, 234, 0.1);
    color: #667eea;
    padding: 0.25rem 0.5rem;
    border-radius: 6px;
    font-family: 'JetBrains Mono', monospace;
  }

  /* Chart container */
  .chart-container {
    height: 300px;
    background: rgba(255, 255, 255, 0.5);
    border-radius: 15px;
    padding: 1rem;
  }

  /* Logs table */
  .logs-table {
    background: transparent;
  }

  .logs-table thead th {
    background: rgba(102, 126, 234, 0.1);
    border: none;
    padding: 1rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-size: 0.85rem;
  }

  .logs-table tbody td {
    padding: 1rem;
    border: none;
    border-bottom: 1px solid rgba(0,0,0,0.05);
  }

  .logs-table tbody tr:hover {
    background: rgba(102, 126, 234, 0.05);
    transform: scale(1.01);
    transition: all 0.2s ease;
  }

  /* Status badges */
  .status-badge {
    padding: 0.5rem 1rem;
    border-radius: 25px;
    font-weight: 600;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .status-badge.success {
    background: green;
    color: white;
  }

  .status-badge.danger {
    background: var(--danger-gradient);
    color: white;
  }

  /* Loading animations */
  .loading-spinner {
    width: 20px;
    height: 20px;
    border: 2px solid rgba(255,255,255,0.3);
    border-top: 2px solid white;
    border-radius: 50%;
    animation: spin 1s linear infinite;
  }

  @keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
  }

  /* Responsive design */
  @media (max-width: 768px) {
    .page-header {
      padding: 1.5rem;
    }

    .page-title {
      font-size: 2rem;
    }

    .metric-value {
      font-size: 2rem;
    }

    .btn-modern {
      padding: 0.6rem 1.2rem;
      font-size: 0.9rem;
    }
  }

  /* Scroll animations */
  .fade-in {
    opacity: 0;
    transform: translateY(30px);
    animation: fadeInUp 0.6s ease forwards;
  }

  @keyframes fadeInUp {
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }

  .fade-in:nth-child(1) { animation-delay: 0.1s; }
  .fade-in:nth-child(2) { animation-delay: 0.2s; }
  .fade-in:nth-child(3) { animation-delay: 0.3s; }
  .fade-in:nth-child(4) { animation-delay: 0.4s; }
</style>

<div class="container-fluid">
  <!-- Page Header -->
  <div class="page-header fade-in">
    <div class="row align-items-center">
      <div class="col-auto">
        <h1 class="page-title">
          <i class="fas fa-server me-3"></i>{{ $resource->name }}
        </h1>
        <p class="mb-0 opacity-75">Resource monitoring dashboard</p>
      </div>
      <div class="col text-end">
        <div class="btn-group">
          <a href="{{ route('resources.edit', $resource) }}" class="btn btn-modern btn-primary-modern">
            <i class="fas fa-edit me-2"></i>Edit Resource
          </a>
          <button class="btn btn-modern btn-info-modern" id="checkNowBtn">
            <i class="fas fa-sync me-2"></i>Check Now
          </button>
          <button class="btn btn-modern btn-success-modern" id="exportLogsBtn">
            <i class="fas fa-download me-2"></i>Export Logs
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Status Overview -->
  <div class="row g-4 mb-4">
    @php
    $metrics = [
      [
        'label' => 'Current Status',
        'value' => ucfirst($resource->current_status),
        'icon' => $resource->current_status === 'up' ? 'fas fa-check-circle' : 'fas fa-times-circle',
        'status' => $resource->current_status
      ],
      [
        'label' => 'Response Time',
        'value' => $resource->current_response_time ? $resource->current_response_time.'ms' : '—',
        'icon' => 'fas fa-tachometer-alt',
        'status' => 'neutral'
      ],
      [
        'label' => 'Uptime',
        'value' => $uptime.'%',
        'icon' => 'fas fa-chart-line',
        'status' => 'neutral'
      ],
      [
        'label' => 'Last Check',
        'value' => $resource->last_checked_at ? $resource->last_checked_at->diffForHumans() : 'Never',
        'icon' => 'fas fa-clock',
        'status' => 'neutral'
      ]
    ];
    @endphp

    @foreach($metrics as $index => $metric)
    <div class="col-lg-3 col-md-6 fade-in">
      <div class="glass-card metric-card">
        @if($metric['status'] !== 'neutral')
        <div class="status-indicator status-{{ $metric['status'] }}">
          <i class="{{ $metric['icon'] }}"></i>
        </div>
        @else
        <div class="status-indicator" style="background: var(--primary-gradient);">
          <i class="{{ $metric['icon'] }}"></i>
        </div>
        @endif
        <div class="metric-label">{{ $metric['label'] }}</div>
        <div class="metric-value">{{ $metric['value'] }}</div>
      </div>
    </div>
    @endforeach
  </div>

  <!-- Details Row -->
  <div class="row g-4 mb-4">
    <div class="col-lg-6 fade-in">
      <div class="glass-card h-100">
        <div class="card-body p-4">
          <h4 class="mb-4">
            <i class="fas fa-info-circle me-2" style="color: #667eea;"></i>
            Resource Details
          </h4>
          <table class="details-table w-100">
            <tr>
              <td><i class="fas fa-tag me-2"></i>Type</td>
              <td>{{ $resource->resourceType->name }}</td>
            </tr>
            <tr>
              <td><i class="fas fa-link me-2"></i>Address</td>
              <td><code>{{ $resource->url_or_address }}</code></td>
            </tr>
            <tr>
              <td><i class="fas fa-stopwatch me-2"></i>Check Interval</td>
              <td>{{ $resource->check_interval }} seconds</td>
            </tr>
            <tr>
              <td><i class="fas fa-align-left me-2"></i>Description</td>
              <td>{{ $resource->description ?: 'No description provided' }}</td>
            </tr>
          </table>
        </div>
      </div>
    </div>

    <div class="col-lg-6 fade-in">
      <div class="glass-card h-100">
        <div class="card-body p-4">
          <h4 class="mb-4">
            <i class="fas fa-map-marker-alt me-2" style="color: #667eea;"></i>
            Location Information
          </h4>
          @if($resource->location_data)
          <table class="details-table w-100">
            @foreach(['ip'=>'IP Address','country'=>'Country','region'=>'Region','city'=>'City'] as $k=>$label)
            <tr>
              <td><i class="fas fa-globe me-2"></i>{{ $label }}</td>
              <td>{{ $resource->location_data[$k] ?? 'Unknown' }}</td>
            </tr>
            @endforeach
            @if(!empty($resource->location_data['latitude']))
            <tr>
              <td><i class="fas fa-crosshairs me-2"></i>Coordinates</td>
              <td>{{ $resource->location_data['latitude'] }}, {{ $resource->location_data['longitude'] }}</td>
            </tr>
            @endif
          </table>
          @else
          <div class="text-center py-4">
            <i class="fas fa-map-marked-alt fa-3x mb-3" style="color: #667eea; opacity: 0.5;"></i>
            <p class="text-muted">No location data available</p>
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>

  <!-- Chart -->
  <div class="row mb-4">
    <div class="col-12 fade-in">
      <div class="glass-card">
        <div class="card-body p-4">
          <h4 class="mb-4">
            <i class="fas fa-chart-area me-2" style="color: #667eea;"></i>
            Response Time History
          </h4>
          <div class="chart-container">
            <canvas id="responseTimeChart"></canvas>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Logs Table -->
  <div class="row">
    <div class="col-12 fade-in">
      <div class="glass-card">
        <div class="card-body p-4">
          <h4 class="mb-4">
            <i class="fas fa-list-alt me-2" style="color: #667eea;"></i>
            Recent Monitoring Logs
          </h4>
          @if($recentLogs->count())
          <div class="table-responsive">
            <table class="logs-table w-100">
              <thead>
                <tr>
                  <th>Status</th>
                  <th>Response Time</th>
                  <th>HTTP Code</th>
                  <th>Location</th>
                  <th>Checked At</th>
                  <th>Error Message</th>
                </tr>
              </thead>
              <tbody>
                @foreach($recentLogs as $log)
                <tr>
                  <td>
                    <span class="status-badge {{ $log->status === 'up' ? 'success' : 'danger' }}">
                      {{ ucfirst($log->status) }}
                    </span>
                  </td>
                  <td>{{ $log->response_time ? $log->response_time.'ms' : '—' }}</td>
                  <td>
                    @if($log->http_code)
                    <span class="badge rounded-pill {{ $log->http_code < 400 ? 'bg-success' : 'bg-danger' }}">
                      {{ $log->http_code }}
                    </span>
                    @else
                    —
                    @endif
                  </td>
                 <td>
    @php
        $location = $log->location_data ?? [];
        $city = $location['city'] ?? '';
        $country = $location['country'] ?? '';
    @endphp
    {{ $city . ($city && $country ? ', ' : '') . $country }}
</td>

                  <td>{{ $log->checked_at->format('M d, Y H:i') }}</td>
                  <td>
                    <small class="text-danger">
                      {{ $log->error_message ? Str::limit($log->error_message, 50) : '—' }}
                    </small>
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          @else
          <div class="text-center py-5">
            <i class="fas fa-file-alt fa-4x mb-3" style="color: #667eea; opacity: 0.3;"></i>
            <h5 class="text-muted">No monitoring logs yet</h5>
            <p class="text-muted">Logs will appear here once monitoring begins</p>
          </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
  // Auto-check function
  function checkResource() {
    const btn = document.getElementById('checkNowBtn');
    const originalContent = btn.innerHTML;

    btn.innerHTML = '<div class="loading-spinner me-2"></div>Checking...';
    btn.disabled = true;
    btn.style.opacity = '0.7';

    fetch("{{ route('resources.check', $resource) }}", {
      method: 'GET',
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    })
    .then(response => {
      if (!response.ok) {
        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
      }
      return response.json();
    })
    .then(data => {
      if (data.success) {
        // Show success feedback
        btn.innerHTML = '<i class="fas fa-check me-2"></i>Success!';
        btn.style.background = 'var(--success-gradient)';

        setTimeout(() => {
          location.reload();
        }, 1000);
      } else {
        throw new Error(data.message || 'Check failed');
      }
    })
    .catch(error => {
      console.error('Check error:', error);
      btn.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i>Error';
      btn.style.background = 'var(--danger-gradient)';

      // Show error notification
      const errorDiv = document.createElement('div');
      errorDiv.className = 'alert alert-danger alert-dismissible fade show position-fixed';
      errorDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; max-width: 400px;';
      errorDiv.innerHTML = `
        <strong>Check Failed:</strong> ${error.message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      `;
      document.body.appendChild(errorDiv);

      setTimeout(() => {
        errorDiv.remove();
      }, 5000);
    })
    .finally(() => {
      setTimeout(() => {
        btn.innerHTML = originalContent;
        btn.disabled = false;
        btn.style.opacity = '1';
        btn.style.background = '';
      }, 2000);
    });
  }

  // Auto-check every 60 seconds
  setInterval(checkResource, 60000);

  // Manual check button
  document.getElementById('checkNowBtn').addEventListener('click', checkResource);

  //  export functionality
  document.getElementById('exportLogsBtn').addEventListener('click', () => {
    const btn = document.getElementById('exportLogsBtn');
    const originalContent = btn.innerHTML;

    btn.innerHTML = '<div class="loading-spinner me-2"></div>Exporting...';
    btn.disabled = true;

    const chartData = @json($recentLogs->reverse()->values());

    if (!chartData.length) {
      alert('No logs available to export.');
      btn.innerHTML = originalContent;
      btn.disabled = false;
      return;
    }

    // CSV export
    const headers = ['Status', 'Response Time', 'HTTP Code', 'Location', 'Checked At', 'Error Message'];
    const csvRows = [headers.join(',')];

    chartData.forEach(log => {
      const row = [
        `"${log.status}"`,
        `"${log.response_time ? log.response_time + 'ms' : 'N/A'}"`,
        `"${log.http_code || 'N/A'}"`,
        `"${(log.location_data?.city || '') + (log.location_data?.city && log.location_data?.country ? ', ' : '') + (log.location_data?.country || '')}"`,
        `"${log.checked_at}"`,
        `"${log.error_message || 'No error'}"`
      ];
      csvRows.push(row.join(','));
    });

    const csvContent = csvRows.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);

    link.setAttribute('href', url);
    link.setAttribute('download', `resource_logs_${{{ $resource->id }}}_${new Date().toISOString().slice(0, 10)}.csv`);
    link.style.display = 'none';

    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);

    // Success feedback
    btn.innerHTML = '<i class="fas fa-check me-2"></i>Downloaded!';
    setTimeout(() => {
      btn.innerHTML = originalContent;
      btn.disabled = false;
    }, 2000);
  });

  // Chart.js configuration
  const ctx = document.getElementById('responseTimeChart').getContext('2d');
  const chartData = @json($recentLogs->reverse()->values());

  new Chart(ctx, {
    type: 'line',
    data: {
      labels: chartData.map(log => new Date(log.checked_at).toLocaleString()),
      datasets: [{
        label: 'Response Time (ms)',
        data: chartData.map(log => log.response_time || 0),
        borderColor: '#667eea',
        backgroundColor: 'rgba(102, 126, 234, 0.1)',
        borderWidth: 3,
        fill: true,
        tension: 0.4,
        pointRadius: 5,
        pointHoverRadius: 8,
        pointBackgroundColor: '#667eea',
        pointBorderColor: '#ffffff',
        pointBorderWidth: 2
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          display: false
        },
        tooltip: {
          backgroundColor: 'rgba(0, 0, 0, 0.8)',
          titleColor: '#ffffff',
          bodyColor: '#ffffff',
          borderColor: '#667eea',
          borderWidth: 1,
          cornerRadius: 10,
          displayColors: false
        }
      },
      scales: {
        x: {
          grid: {
            display: false
          },
          ticks: {
            color: 'rgba(0, 0, 0, 0.6)'
          }
        },
        y: {
  beginAtZero: true,
  suggestedMax: Math.max(...chartData.map(log => log.response_time || 0)) + 100,
  grid: {
    color: 'rgba(0, 0, 0, 0.1)'
  },
  ticks: {
    color: 'rgba(0, 0, 0, 0.6)',
    callback: function(value) {
      return value + 'ms';
    }
  }
}
},
      interaction: {
        intersect: false,
        mode: 'index'
      }
    }
  });

  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('fade-in');
      }
    });
  }, observerOptions);

  document.querySelectorAll('.fade-in').forEach(el => {
    observer.observe(el);
  });
});
</script>
@endpush
@endsection
