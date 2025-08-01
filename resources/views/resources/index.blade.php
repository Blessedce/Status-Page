
@extends('layouts.app')

@section('title', 'Resource Types Dashboard')

@section('content')
<style>
    :root {
        --primary-color: #4f46e5;
        --primary-hover: #3b82f6;
        --success-color: #10b981;
        --danger-color: #ef4444;
        --warning-color: #f59e0b;
        --secondary-color: #6b7280;
        --text-primary: #1f2937;
        --text-secondary: #6b7280;
        --text-muted: #9ca3af;
        --bg-light: #f8fafc;
        --bg-card: #ffffff;
        --border-radius: 16px;
        --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
        --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
        --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
        --transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }

    body {
        background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
        min-height: 100vh;
    }

    /* Header styling */
    .page-header {
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: var(--border-radius);
        margin-bottom: 2rem;
        padding: 2rem;
        box-shadow: var(--shadow-lg);
    }

    .page-header h1 {
        color: white;
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .page-header p {
        color: rgba(255,255,255,0.9);
        font-size: 1.1rem;
        margin: 0;
    }

    /* Card styling */
    .card {
        border-radius: var(--border-radius);
        box-shadow: var(--shadow-md);
        border: none;
        background: var(--bg-card);
        overflow: hidden;
        transition: var(--transition);
    }

    .card:hover {
        box-shadow: var(--shadow-lg);
        transform: translateY(-2px);
    }

    /* Resource Type Card Specific */
    .resource-type-card {
        text-align: center;
        padding: 1.5rem;
    }

    .resource-type-icon {
        font-size: 3.5rem;
        color: var(--primary-color);
        margin-bottom: 1rem;
        line-height: 1;
        opacity: 0.8;
    }

    .resource-type-card .card-title {
        font-size: 1.5rem;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 0.5rem;
    }

    .resource-type-card .card-text {
        color: var(--text-secondary);
        font-size: 0.95rem;
        margin-bottom: 1rem;
    }

    .resource-count {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 1.5rem;
    }

    .btn-modern {
       background: linear-gradient(135deg, #667eea, #764ba2);
        border: none;
        border-radius: 12px;
        padding: 0.875rem 1.75rem;
        font-weight: 600;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-size: 0.875rem;
        box-shadow: var(--shadow-sm);
        position: relative;
        overflow: hidden;
    }


    /* Empty state styling */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: linear-gradient(135deg, #f8fafc, #e2e8f0);
        border-radius: var(--border-radius);
        box-shadow: var(--shadow-md);
    }

    .empty-state-icon {
        font-size: 4rem;
        color: var(--text-muted);
        margin-bottom: 1.5rem;
        opacity: 0.7;
    }

    .empty-state h4 {
        color: var(--text-primary);
        font-weight: 600;
        margin-bottom: 1rem;
    }

    .empty-state p {
        color: var(--text-secondary);
        font-size: 1.1rem;
        margin-bottom: 2rem;
    }

    .section-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--text-primary);
        margin-bottom: 2rem;
        text-align: center;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .page-header {
            padding: 1.5rem;
        }

        .page-header h1 {
            font-size: 2rem;
        }

        .page-header .d-flex {
            flex-direction: column;
            align-items: flex-start !important;
            gap: 1rem;
        }
    }

    /* Animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in-up {
        animation: fadeInUp 0.6s ease-out;
    }
</style>

<div class="animate-fade-in-up">
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1>
                    <i class="fas fa-cubes me-3"></i>Resource Types Overview
                </h1>
                <p>Explore different categories of resources being monitored.</p>
            </div>
            <div>
                {{-- Back to Dashboard Button --}}
                <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg rounded-pill px-4">
                    <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-12">
            <h3 class="section-title">Resource Types</h3>
        </div>
        @forelse($resourceTypes as $type)
        <div class="col-lg-4 col-md-6 mb-4" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 100 }}">
            <div class="card resource-type-card">
                <div class="card-body">
                    <div class="resource-type-icon">
                        <i class="fas fa-{{ $type->icon }}"></i>
                    </div>
                    <h5 class="card-title">{{ $type->name }}</h5>
                    <p class="text-muted mb-3">{{ $type->description }}</p>
                    <div class="resource-count">
                        {{ number_format($type->resources_count) }}
                        {{ Str::plural('resource', $type->resources_count) }}
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 p-4 pt-0">
                    <a href="{{ route('dashboard.type', $type->name) }}" class="btn btn-modern w-100">
                        <i class="fas fa-tachometer-alt me-2"></i>
                        View Dashboard
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="empty-state">
                <i class="fas fa-inbox empty-state-icon"></i>
                <h4>No Resource Types</h4>
                <p>Start by creating your first resource to see it categorized here.</p>
            </div>
        </div>
        @endforelse
    </div>
</div>

<script>
    // tooltips
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof bootstrap !== 'undefined') {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        }
    });
</script>
@endsection

