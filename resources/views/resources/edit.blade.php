@extends('layouts.app')

@section('title', 'Edit Resource')

@section('content')
<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        --glass-bg: rgba(255, 255, 255, 0.1);
        --glass-border: rgba(255, 255, 255, 0.2);
        --shadow-light: 0 8px 32px rgba(0, 0, 0, 0.1);
        --shadow-heavy: 0 20px 60px rgba(0, 0, 0, 0.15);
        --text-primary: #2d3748;
        --text-secondary: #718096;
        --bg-primary: #f8fafc;
        --border-radius: 16px;
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    body {
        background: var(--bg-primary);
        background-image:
            radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.1) 0%, transparent 50%);
        min-height: 100vh;
        font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    .container {
        padding: 2rem 1rem;
    }

    .main-card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: var(--border-radius);
        box-shadow: var(--shadow-heavy);
        overflow: hidden;
        transition: var(--transition);
    }

    .main-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 25px 70px rgba(0, 0, 0, 0.2);
    }

    .card-header {
        background: var(--primary-gradient);
        color: white;
        padding: 2rem;
        border: none;
        position: relative;
        overflow: hidden;
    }

    .card-header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
        animation: shimmer 3s infinite;
    }

    @keyframes shimmer {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .header-content {
        display: flex;
        align-items: center;
        position: relative;
        z-index: 1;
    }

    .header-icon {
        width: 48px;
        height: 48px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
        font-size: 1.5rem;
    }

    .header-title {
        font-size: 1.5rem;
        font-weight: 600;
        margin: 0;
        letter-spacing: -0.025em;
    }

    .card-body {
        padding: 2.5rem;
    }

    .form-group {
        margin-bottom: 2rem;
        position: relative;
    }

    .form-label {
        display: flex;
        align-items: center;
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 0.75rem;
        font-size: 0.95rem;
        letter-spacing: -0.01em;
    }

    .form-label i {
        width: 20px;
        height: 20px;
        background: var(--primary-gradient);
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        margin-right: 0.75rem;
        font-size: 0.85rem;
    }

    .form-control, .form-select {
        background: rgba(255, 255, 255, 0.8);
        border: 2px solid rgba(0, 0, 0, 0.06);
        border-radius: 12px;
        padding: 0.875rem 1rem;
        font-size: 1rem;
        transition: var(--transition);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
    }

    .form-control:focus, .form-select:focus {
        background: white;
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1), 0 4px 16px rgba(0, 0, 0, 0.08);
        outline: none;
        transform: translateY(-1px);
    }

    .form-control:hover, .form-select:hover {
        border-color: rgba(0, 0, 0, 0.1);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .form-control::placeholder {
        color: var(--text-secondary);
    }

    .invalid-feedback {
        display: flex;
        align-items: center;
        color: #e53e3e;
        font-size: 0.875rem;
        margin-top: 0.5rem;
        font-weight: 500;
    }

    .invalid-feedback::before {
        content: '⚠';
        margin-right: 0.5rem;
    }

    .is-invalid {
        border-color: #e53e3e !important;
        box-shadow: 0 0 0 4px rgba(229, 62, 62, 0.1) !important;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        justify-content: space-between;
        margin-top: 3rem;
        flex-wrap: wrap;
    }

    .btn {
        padding: 0.875rem 1.5rem;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.95rem;
        border: none;
        cursor: pointer;
        transition: var(--transition);
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 140px;
        letter-spacing: -0.01em;
    }

    .btn i {
        margin-right: 0.5rem;
    }

    .btn-primary {
        background: var(--primary-gradient);
        color: white;
        box-shadow: 0 4px 16px rgba(102, 126, 234, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(102, 126, 234, 0.4);
    }

    .btn-primary:active {
        transform: translateY(0);
    }

    .btn-outline-secondary {
        background: rgba(255, 255, 255, 0.8);
        color: var(--text-primary);
        border: 2px solid rgba(0, 0, 0, 0.06);
        backdrop-filter: blur(10px);
    }

    .btn-outline-secondary:hover {
        background: white;
        border-color: rgba(0, 0, 0, 0.1);
        transform: translateY(-1px);
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        color: var(--text-primary);
    }

    .input-hint {
        font-size: 0.875rem;
        color: var(--text-secondary);
        margin-top: 0.25rem;
        display: flex;
        align-items: center;
    }

    .input-hint i {
        margin-right: 0.5rem;
        opacity: 0.7;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .container {
            padding: 1rem;
        }

        .card-header {
            padding: 1.5rem;
        }

        .card-body {
            padding: 1.5rem;
        }

        .action-buttons {
            flex-direction: column;
        }

        .btn {
            width: 100%;
        }
    }

    /* Loading Animation */
    .btn:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }

    .btn-primary:disabled {
        background: linear-gradient(135deg, #a0aec0 0%, #718096 100%);
    }

    /* Focus Styles for Accessibility */
    .btn:focus {
        outline: none;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.2);
    }

    .form-control:focus,
    .form-select:focus {
        outline: none;
    }
</style>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            <div class="main-card">
                <div class="card-header">
                    <div class="header-content">
                        <div class="header-icon">
                            <i class="fas fa-edit"></i>
                        </div>
                        <h1 class="header-title">Edit Resource</h1>
                    </div>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('resources.update', $resource->id) }}" id="resourceForm">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="name" class="form-label">
                                <i class="fas fa-tag"></i>
                                Resource Name
                            </label>
                            <input type="text"
                                   id="name"
                                   name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $resource->name) }}"
                                   placeholder="Enter a descriptive name for your resource"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="resource_type_id" class="form-label">
                                <i class="fas fa-cogs"></i>
                                Resource Type
                            </label>
                            <select id="resource_type_id"
                                    name="resource_type_id"
                                    class="form-select @error('resource_type_id') is-invalid @enderror"
                                    required>
                                @foreach($resourceTypes as $type)
                                    <option value="{{ $type->id }}"
                                            {{ $type->id == $resource->resource_type_id ? 'selected' : '' }}>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('resource_type_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="url_or_address" class="form-label">
                                <i class="fas fa-link"></i>
                                URL or IP Address
                            </label>
                            <input type="text"
                                   id="url_or_address"
                                   name="url_or_address"
                                   class="form-control @error('url_or_address') is-invalid @enderror"
                                   value="{{ old('url_or_address', $resource->url_or_address) }}"
                                   placeholder="https://example.com or 192.168.1.1"
                                   required>
                            <div class="input-hint">
                                <i class="fas fa-info-circle"></i>
                                Enter the full URL or IP address to monitor
                            </div>
                            @error('url_or_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="check_interval" class="form-label">
                                <i class="fas fa-clock"></i>
                                Check Interval
                            </label>
                            <input type="number"
                                   id="check_interval"
                                   name="check_interval"
                                   class="form-control @error('check_interval') is-invalid @enderror"
                                   value="{{ old('check_interval', $resource->check_interval) }}"
                                   min="60"
                                   max="3600"
                                   step="60"
                                   placeholder="300"
                                   required>
                            <div class="input-hint">
                                <i class="fas fa-info-circle"></i>
                                How often to check (60-3600 seconds)
                            </div>
                            @error('check_interval')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="description" class="form-label">
                                <i class="fas fa-align-left"></i>
                                Description
                            </label>
                            <textarea id="description"
                                      name="description"
                                      class="form-control @error('description') is-invalid @enderror"
                                      rows="4"
                                      placeholder="Optional description of this resource and its purpose...">{{ old('description', $resource->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="action-buttons">
                            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left"></i>
                                Back to Dashboard
                            </a>
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="fas fa-save"></i>
                                Update Resource
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('resourceForm');
    const submitBtn = document.getElementById('submitBtn');

    // Form submission handling
    form.addEventListener('submit', function() {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Updating...';
    });

    // Real-time validation feedback
    const inputs = form.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            if (this.classList.contains('is-invalid')) {
                this.classList.remove('is-invalid');
                const feedback = this.parentNode.querySelector('.invalid-feedback');
                if (feedback) {
                    feedback.style.display = 'none';
                }
            }
        });
    });

    // Check interval validation
    const checkIntervalInput = document.getElementById('check_interval');
    checkIntervalInput.addEventListener('input', function() {
        const value = parseInt(this.value);
        if (value < 60) {
            this.value = 60;
        } else if (value > 3600) {
            this.value = 3600;
        }
    });
});
</script>

@endsection
