@extends('layouts.app')

@section('title', 'Add New Resource')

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

    .main-container {
        min-height: 100vh;
        padding: 2rem 0;
        background: var(--bg-primary);
        background-image:
            radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.1) 0%, transparent 50%),
            radial-gradient(circle at 80% 20%, rgba(255, 119, 198, 0.1) 0%, transparent 50%);
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }

    .form-container {
        max-width: 800px;
        margin: 0 auto;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: var(--border-radius);
        box-shadow: var(--shadow-heavy);
        overflow: hidden;
        transition: var(--transition);
    }

    .form-header {
        background: var(--primary-gradient);
        color: white;
        padding: 2rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .form-header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.2) 0%, transparent 70%);
        animation: shimmer 3s infinite;
    }

    @keyframes shimmer {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .form-header h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin: 0;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        position: relative;
        z-index: 1;
    }

    .form-header .subtitle {
        font-size: 1.1rem;
        opacity: 0.9;
        margin-top: 0.5rem;
        position: relative;
        z-index: 1;
    }

    .form-body {
        padding: 2.5rem;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group.full-width {
        grid-column: 1 / -1;
    }

    .form-label {
        font-weight: 600;
        color: var(--text-primary);
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
        font-size: 0.95rem;
        letter-spacing: -0.01em;
    }

    .form-label i {
        margin-right: 0.5rem;
        color: #667eea;
        font-size: 1.1rem;
    }

    .form-control, .form-select {
        border: 2px solid rgba(0, 0, 0, 0.06);
        border-radius: 12px;
        padding: 0.75rem 1rem;
        font-size: 1rem;
        transition: var(--transition);
        background: #fafafa;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
    }

    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1), 0 4px 16px rgba(0, 0, 0, 0.08);
        background: white;
        outline: none;
        transform: translateY(-1px);
    }

    .form-control:hover, .form-select:hover {
        border-color: rgba(0, 0, 0, 0.1);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .form-control::placeholder {
        color: var(--text-secondary);
        font-style: italic;
    }

    .form-control.is-invalid, .form-select.is-invalid {
        border-color: #ef4444;
        background: #fef2f2;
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

    .button-group {
        display: flex;
        justify-content: space-between;
        align-items: center;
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

    .btn-outline-secondary {
        background: transparent;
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

    /* Responsive Design */
    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-container {
            margin: 0 1rem;
            padding: 1.5rem;
        }

        .button-group {
            flex-direction: column;
            gap: 1rem;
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
</style>

<div class="main-container">
    <div class="form-container">
        <div class="form-header">
            <h1><i class="fas fa-plus-circle"></i> Add New Resource</h1>
            <div class="subtitle">Configure monitoring for your infrastructure</div>
        </div>

        <div class="form-body">
            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('resources.store') }}" id="resourceForm">
                @csrf

                <div class="form-grid">
                    <!-- Resource Name -->
                    <div class="form-group">
                        <label for="name" class="form-label">
                            <i class="fas fa-tag"></i> Resource Name
                        </label>
                        <input type="text"
                               id="name"
                               name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               placeholder="e.g. Production API, Main Database"
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Resource Type -->
                    <div class="form-group">
                        <label for="resource_type_id" class="form-label">
                            <i class="fas fa-cogs"></i> Resource Type
                        </label>
                        <select id="resource_type_id"
                                name="resource_type_id"
                                class="form-select @error('resource_type_id') is-invalid @enderror"
                                required>
                            <option value="">Choose a type...</option>
                            @foreach($resourceTypes as $type)
                                <option value="{{ $type->id }}" {{ old('resource_type_id', request('type')) == $type->id ? 'selected' : '' }}>
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('resource_type_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Resource Address -->
                    <div class="form-group full-width">
                        <label for="url_or_address" class="form-label">
                            <i class="fas fa-link"></i> Resource Address
                        </label>
                        <input type="text"
                               id="url_or_address"
                               name="url_or_address"
                               class="form-control @error('url_or_address') is-invalid @enderror"
                               value="{{ old('url_or_address') }}"
                               placeholder="e.g., https://api.example.com or 192.168.1.100"
                               required>
                        @error('url_or_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div class="form-group full-width">
                        <label for="description" class="form-label">
                            <i class="fas fa-align-left"></i> Description
                        </label>
                        <textarea id="description"
                                  name="description"
                                  class="form-control @error('description') is-invalid @enderror"
                                  rows="4"
                                  placeholder="Brief description of this resource and its purpose...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Check Interval -->
                    <div class="form-group full-width">
                        <label for="check_interval" class="form-label">
                            <i class="fas fa-clock"></i> Check Interval
                        </label>
                        <input type="number"
                               id="check_interval"
                               name="check_interval"
                               class="form-control @error('check_interval') is-invalid @enderror"
                               value="{{ old('check_interval', 300) }}"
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
                </div>

                <!-- Button Group -->
                <div class="button-group">
                    <a href="{{ route('resources.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="fas fa-save"></i> Create Resource
                    </button>
                </div>
            </form>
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
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Creating...';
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

    // This is to update the placeholder based on resource type
    const resourceTypeSelect = document.getElementById('resource_type_id');
    const urlInput = document.getElementById('url_or_address');
    const types = @json($resourceTypes->pluck('name', 'id'));

    function updatePlaceholder() {
        const typeId = resourceTypeSelect.value;
        const typeName = types[typeId];

        if (typeName && ['URL', 'Webhook', 'API'].includes(typeName)) {
            urlInput.placeholder = 'Enter URL (e.g., https://api.example.com)';
        } else if (typeName === 'Server') {
            urlInput.placeholder = 'Enter IP address (e.g., 192.168.1.100)';
        } else {
            urlInput.placeholder = 'Enter URL or IP address';
        }
    }

    resourceTypeSelect.addEventListener('change', updatePlaceholder);
    updatePlaceholder();
});
</script>

@endsection
