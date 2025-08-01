@extends('layouts.app')

@section('title', 'Settings')

@section('content')
<div class="min-vh-100" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);">
    <div class="container-fluid py-5">
        <div class="row justify-content-center mb-5">
            <div class="col-12">
                <div class="text-center mb-5">
                    <h1 class="display-4 fw-bold mb-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">Settings</h1>
                    <p class="text-muted lead fs-5">Manage your account preferences, notifications, and users</p>
                </div>


                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if (session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
                        {{ session('warning') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card border-0 shadow-lg mb-4 h-100" style="backdrop-filter: blur(10px); background: rgba(255, 255, 255, 0.95);">
                    <div class="card-header border-0 py-4 position-relative overflow-hidden" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <div class="position-absolute top-0 start-0 w-100 h-100 opacity-10">
                            <div class="position-absolute" style="top: -50px; right: -50px; width: 200px; height: 200px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
                            <div class="position-absolute" style="bottom: -30px; left: -30px; width: 120px; height: 120px; background: rgba(255,255,255,0.1); border-radius: 50%;"></div>
                        </div>
                        <div class="d-flex align-items-center position-relative">
                            <div>
                                <h4 class="text-white mb-1 fw-bold">User Management</h4>
                                <p class="text-white-50 mb-0">Add and manage users</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('settings.users.store') }}">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="name" class="form-label fw-semibold text-dark mb-2">Name</label>
                                    <input type="text" name="name" id="name" value="{{ old('name') }}" class="form-control form-control-lg border-0 shadow-sm" style="background: rgba(102, 126, 234, 0.05); border-radius: 12px;" placeholder="Enter user name" required>
                                    @error('name')
                                        <div class="text-danger small mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="email" class="form-label fw-semibold text-dark mb-2">Email</label>
                                    <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control form-control-lg border-0 shadow-sm" style="background: rgba(102, 126, 234, 0.05); border-radius: 12px;" placeholder="Enter user email" required>
                                    @error('email')
                                        <div class="text-danger small mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="password" class="form-label fw-semibold text-dark mb-2">Password</label>
                                    <input type="password" name="password" id="password" class="form-control form-control-lg border-0 shadow-sm" style="background: rgba(102, 126, 234, 0.05); border-radius: 12px;" placeholder="Enter password" required>
                                    @error('password')
                                        <div class="text-danger small mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label for="password_confirmation" class="form-label fw-semibold text-dark mb-2">Confirm Password</label>
                                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control form-control-lg border-0 shadow-sm" style="background: rgba(102, 126, 234, 0.05); border-radius: 12px;" placeholder="Confirm password" required>
                                    @error('password_confirmation')
                                        <div class="text-danger small mt-2">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12">
                                    <div class="form-check d-flex align-items-center p-3 rounded-3" style="background: rgba(102, 126, 234, 0.05);">
                                        <input type="checkbox" name="is_admin" id="is_admin" class="form-check-input me-3" style="transform: scale(1.2);" {{ old('is_admin') ? 'checked' : '' }}>
                                        <label for="is_admin" class="form-check-label fw-semibold">Grant Admin Privileges</label>
                                    </div>
                                    @error('is_admin')
                                        <div class="text-danger small mt-2">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn btn-lg w-100 text-white fw-semibold py-3" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 12px; border: none; transition: all 0.3s ease;">
                                        <svg width="20" height="20" fill="currentColor" class="me-2" viewBox="0 0 24 24">
                                            <path d="M15,14C12.33,14 7,15.33 7,18V20H23V18C23,15.33 17.67,14 15,14M1,10V12H9V10M15,12A4,4 0 0,0 19,8A4,4 0 0,0 15,4A4,4 0 0,0 11,8A4,4 0 0,0 15,12Z"/>
                                        </svg>
                                        Add User
                                    </button>
                                </div>
                            </div>
                        </form>

                        <div class="mt-5">
                            <h6 class="fw-bold text-dark mb-3 d-flex align-items-center">
                                <span class="badge me-2 px-3 py-2" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">{{ count($users) }}</span>
                                Current Users
                            </h6>
                            <div class="list-group list-group-flush">
                                @foreach($users as $user)
                                    <div class="list-group-item border-0 px-0 py-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                                    <span class="text-white fw-bold">{{ substr($user->name, 0, 1) }}</span>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold">{{ $user->name }}</div>
                                                    <div class="text-muted small">{{ $user->email }}</div>
                                                    @if($user->is_admin)
                                                        <span class="badge badge-sm mt-1" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">Admin</span>
                                                    @endif
                                                </div>
                                            </div>
                                            @if($user->id !== Auth::id())
                                                <form method="POST" action="{{ route('settings.users.destroy', $user->id) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill" onclick="return confirm('Are you sure you want to delete this user?')" style="transition: all 0.3s ease;">
                                                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                                                            <path d="M19,4H15.5L14.5,3H9.5L8.5,4H5V6H19M6,19A2,2 0 0,0 8,21H16A2,2 0 0,0 18,19V7H6V19Z"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card border-0 shadow-lg mb-4" style="backdrop-filter: blur(10px); background: rgba(255, 255, 255, 0.95);">
                    <div class="card-header border-0 py-4 position-relative overflow-hidden" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                        <div class="position-absolute top-0 start-0 w-100 h-100 opacity-10">
                            <div class="position-absolute" style="top: -30px; right: -30px; width: 150px; height: 150px; background: rgba(255,255,255,0.2); border-radius: 50%;"></div>
                        </div>
                        <div class="d-flex align-items-center position-relative">
                            <div>
                                <h4 class="text-white mb-1 fw-bold">Notification Emails</h4>
                                <p class="text-white-50 mb-0">Manage email notifications</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('settings.emails.store') }}">
                            @csrf
                            <div class="mb-4">
                                <label for="new_email" class="form-label fw-semibold text-dark mb-2">Add Email Address</label>
                                <div class="input-group input-group-lg">
                                    <input type="email" name="email" id="new_email" value="{{ old('email') }}" class="form-control border-0 shadow-sm" style="background: rgba(252, 182, 159, 0.1); border-radius: 12px 0 0 12px;" placeholder="Enter email address" required>
                                    <button type="submit" class="btn text-white fw-semibold px-4" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); border-radius: 0 12px 12px 0; border: none;">
                                        <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z"/>
                                        </svg>
                                    </button>
                                </div>
                                @error('email')
                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                @enderror
                            </div>
                        </form>

                        <div class="mb-4">
                            <h6 class="fw-bold text-dark mb-3 d-flex align-items-center">
                                <span class="badge me-2 px-3 py-2" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); color: #333;">{{ \App\Models\NotificationEmail::where('is_active', true)->count() }}</span>
                                Active Notifications
                            </h6>
                            <div class="list-group list-group-flush">
                                @foreach(\App\Models\NotificationEmail::where('is_active', true)->get() as $email)
                                    <div class="list-group-item border-0 px-0 py-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px; background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                                                    <svg width="20" height="20" fill="currentColor" class="text-white" viewBox="0 0 24 24">
                                                        <path d="M20,8L12,13L4,8V6L12,11L20,6M20,4H4C2.89,4 2,4.89 2,6V18A2,2 0 0,0 4,20H20A2,2 0 0,0 22,18V6C22,4.89 21.1,4 20,4Z"/>
                                                    </svg>
                                                </div>
                                                <span class="fw-semibold">{{ $email->email }}</span>
                                            </div>
                                            <form method="POST" action="{{ route('settings.emails.destroy', $email->id) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill" style="transition: all 0.3s ease;">
                                                    <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                                                        <path d="M19,4H15.5L14.5,3H9.5L8.5,4H5V6H19M6,19A2,2 0 0,0 8,21H16A2,2 0 0,0 18,19V7H6V19Z"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-lg" style="backdrop-filter: blur(10px); background: rgba(255, 255, 255, 0.95);">
                    <div class="card-header border-0 py-4 position-relative overflow-hidden" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                        <div class="position-absolute top-0 start-0 w-100 h-100 opacity-10">
                            <div class="position-absolute" style="top: -40px; left: -40px; width: 120px; height: 120px; background: rgba(255,255,255,0.2); border-radius: 50%;"></div>
                        </div>
                        <div class="d-flex align-items-center position-relative">
                            <div>
                                <h4 class="text-white mb-1 fw-bold">Account Security</h4>
                                <p class="text-white-50 mb-0">Protect your account</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-12">
                                <button class="btn btn-lg w-100 py-4 border-0 shadow-sm fw-semibold" style="background: rgba(168, 237, 234, 0.1); color: #2d3748; border-radius: 12px; transition: all 0.3s ease;">
                                    <svg width="24" height="24" fill="currentColor" class="me-3" viewBox="0 0 24 24">
                                        <path d="M12,17A2,2 0 0,0 14,15C14,13.89 13.1,13 12,13A2,2 0 0,0 10,15A2,2 0 0,0 12,17M18,8A2,2 0 0,1 20,10V20A2,2 0 0,1 18,22H6A2,2 0 0,1 4,20V10C4,8.89 4.9,8 6,8H7V6A5,5 0 0,1 12,1A5,5 0 0,1 17,6V8H18M12,3A3,3 0 0,0 9,6V8H15V6A3,3 0 0,0 12,3Z"/>
                                    </svg>
                                    Change Password
                                </button>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-lg w-100 py-4 border-0 shadow-sm fw-semibold" style="background: rgba(254, 214, 227, 0.3); color: #2d3748; border-radius: 12px; transition: all 0.3s ease;">
                                    <svg width="24" height="24" fill="currentColor" class="me-3" viewBox="0 0 24 24">
                                        <path d="M12,1L3,5V11C3,16.55 6.84,21.74 12,23C17.16,21.74 21,16.55 21,11V5L12,1M12,7C13.4,7 14.8,8.6 14.8,10V11.5C15.4,11.5 16,12.1 16,12.7V16.2C16,16.8 15.4,17.3 14.8,17.3H9.2C8.6,17.3 8,16.8 8,16.2V12.7C8,12.1 8.6,11.5 9.2,11.5V10C9.2,8.6 10.6,7 12,7M12,8.2C11.2,8.2 10.5,8.7 10.5,10V11.5H13.5V10C13.5,8.7 12.8,8.2 12,8.2Z"/>
                                    </svg>
                                    Two-Factor Authentication
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .form-check-input:checked {
        background-color: #667eea;
        border-color: #667eea;
    }

    .form-check-input:focus {
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        border-color: #667eea;
    }

    .form-control:focus {
        border-color: rgba(102, 126, 234, 0.5);
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
        background: rgba(102, 126, 234, 0.08) !important;
    }

    .card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 20px !important;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15) !important;
    }

    .btn {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    .list-group-item {
        transition: all 0.3s ease;
        border-radius: 12px;
        margin-bottom: 8px;
        background: rgba(102, 126, 234, 0.02);
    }

    .list-group-item:hover {
        background: rgba(102, 126, 234, 0.05);
        transform: translateX(5px);
    }

    .badge {
        font-size: 0.75rem;
        font-weight: 600;
    }

    .input-group .form-control:focus {
        z-index: 3;
    }

    @media (max-width: 991.98px) {
        .col-lg-6:first-child {
            margin-bottom: 2rem;
        }
    }

    /* Glassmorphism effect */
    .card {
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    /* Smooth animations */
    * {
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }
</style>
@endsection
