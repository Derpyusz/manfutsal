<!DOCTYPE html>
<html lang="en">

@php
// Helper functions
if (!function_exists('formatRupiah')) {
    function formatRupiah($amount) {
        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}

if (!function_exists('getStatusBadge')) {
    function getStatusBadge($status) {
        $badges = [
            'pending' => '<span class="badge bg-warning">Pending</span>',
            'confirmed' => '<span class="badge bg-success">Confirmed</span>',
            'rejected' => '<span class="badge bg-danger">Rejected</span>',
            'completed' => '<span class="badge bg-info">Completed</span>',
            'cancelled' => '<span class="badge bg-secondary">Cancelled</span>',
            'aktif' => '<span class="badge bg-success">Aktif</span>',
            'tidak_aktif' => '<span class="badge bg-danger">Tidak Aktif</span>',
            'verified' => '<span class="badge bg-success">Verified</span>',
        ];
        
        return $badges[$status] ?? '<span class="badge bg-secondary">' . ucfirst($status) . '</span>';
    }
}

if (!function_exists('getUserRolePrefix')) {
    function getUserRolePrefix() {
        if (!Auth::check()) {
            return 'customer';
        }
        
        return match(Auth::user()->role) {
            'superadmin' => 'superadmin',
            'admin' => 'admin',
            'manager' => 'manager',
            'customer' => 'customer',
            default => 'customer',
        };
    }
}

if (!function_exists('getPaymentBadgeHtml')) {
    function getPaymentBadgeHtml($status) {
        $badges = [
            'pending' => '<span class="badge bg-warning">Pending</span>',
            'verified' => '<span class="badge bg-success">Verified</span>',
            'rejected' => '<span class="badge bg-danger">Rejected</span>'
        ];
        
        return $badges[$status] ?? '<span class="badge bg-secondary">' . ucfirst($status) . '</span>';
    }
}
@endphp

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} - @yield('title', 'Dashboard') }}</title>
    
    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Select2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    
    <style>
        .sidebar {
            min-height: 100vh;
            background-color: #343a40;
        }
        .sidebar .nav-link {
            color: #fff;
        }
        .sidebar .nav-link:hover {
            color: #fff;
            background-color: #495057;
        }
        .sidebar .nav-link.active {
            background-color: #007bff;
        }
        .main-content {
            min-height: 100vh;
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    @if(Auth::check())
        <div class="container-fluid">
            <div class="row">
                <!-- Sidebar -->
                <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                    <div class="position-sticky pt-3">
                        <div class="text-center mb-4">
                            <h5 class="text-white">{{ config('app.name') }}</h5>
                            <small class="text-muted">{{ Auth::user()->name }} ({{ ucfirst(Auth::user()->role) }})</small>
                        </div>
                        
                        <ul class="nav flex-column">
                            <!-- Dashboard -->
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('*.dashboard') ? 'active' : '' }}" 
                                   href="{{ route(getUserRolePrefix() . '.dashboard') }}">
                                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                                </a>
                            </li>
                            
                            <!-- Customer Menu -->
                            @if(Auth::user()->isCustomer())
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('*.lapangan.*') ? 'active' : '' }}" 
                                       href="{{ route('customer.lapangan.index') }}">
                                        <i class="fas fa-search me-2"></i> Cari Lapangan
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('*.booking.*') ? 'active' : '' }}" 
                                       href="{{ route('customer.booking.index') }}">
                                        <i class="fas fa-calendar me-2"></i> Booking Saya
                                    </a>
                                </li>
                            @endif
                            
                            <!-- Manager Menu -->
                            @if(Auth::user()->isManager())
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('*.booking.*') ? 'active' : '' }}" 
                                       href="{{ route('manager.booking.index') }}">
                                        <i class="fas fa-calendar-check me-2"></i> Konfirmasi Booking
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('*.keuangan.*') ? 'active' : '' }}" 
                                       href="{{ route('manager.keuangan.index') }}">
                                        <i class="fas fa-money-bill-wave me-2"></i> Keuangan
                                    </a>
                                </li>
                            @endif
                            
                            <!-- Admin Menu -->
                            @if(Auth::user()->isAdmin())
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('*.user.*') ? 'active' : '' }}" 
                                       href="{{ route('admin.user.index') }}">
                                        <i class="fas fa-users me-2"></i> Kelola User
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('*.lapangan.*') ? 'active' : '' }}" 
                                       href="{{ route('admin.lapangan.index') }}">
                                        <i class="fas fa-map me-2"></i> Kelola Lapangan
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('*.booking.*') ? 'active' : '' }}" 
                                       href="{{ route('admin.booking.index') }}">
                                        <i class="fas fa-calendar me-2"></i> Semua Booking
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('*.keuangan.*') ? 'active' : '' }}" 
                                       href="{{ route('admin.keuangan.index') }}">
                                        <i class="fas fa-money-bill-wave me-2"></i> Keuangan
                                    </a>
                                </li>
                            @endif
                            
                            <!-- SuperAdmin Menu -->
                            @if(Auth::user()->isSuperAdmin())
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('*.hak-akses.*') ? 'active' : '' }}" 
                                       href="{{ route('superadmin.hak-akses.index') }}">
                                        <i class="fas fa-shield-alt me-2"></i> Hak Akses
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ request()->routeIs('*.setting.*') ? 'active' : '' }}" 
                                       href="{{ route('superadmin.setting.index') }}">
                                        <i class="fas fa-cog me-2"></i> Web Setting
                                    </a>
                                </li>
                            @endif
                            
                            <!-- Common Menu -->
                            <li class="nav-item mt-3">
                                <a class="nav-link {{ request()->routeIs('*.activity.*') ? 'active' : '' }}" 
                                   href="{{ route(getUserRolePrefix() . '.activity.index') }}">
                                    <i class="fas fa-history me-2"></i> Log Activity
                                </a>
                            </li>
                            
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('logout') }}" 
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </a>
                            </li>
                        </ul>
                    </div>
                </nav>
                
                <!-- Main Content -->
                <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                        <h1 class="h2">@yield('title', 'Dashboard')</h1>
                    </div>
                    
                    <!-- Flash Messages -->
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Error!</strong> Silakan periksa kembali input Anda.
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @yield('content')
                </main>
            </div>
        </div>
    @else
        @yield('content')
    @endif

    <!-- Logout Form -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
    
    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery (dibutuhkan Select2) -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    
    <!-- JavaScript Helper Functions -->
    <script>
        // Format number to Rupiah
        function formatRupiah(amount) {
            return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
        }
        
        // Get status badge HTML
        function getStatusBadgeHtml(status) {
            const badges = {
                'pending': '<span class="badge bg-warning">Pending</span>',
                'confirmed': '<span class="badge bg-success">Confirmed</span>',
                'rejected': '<span class="badge bg-danger">Rejected</span>',
                'completed': '<span class="badge bg-info">Completed</span>',
                'cancelled': '<span class="badge bg-secondary">Cancelled</span>',
                'aktif': '<span class="badge bg-success">Aktif</span>',
                'tidak_aktif': '<span class="badge bg-danger">Tidak Aktif</span>',
                'verified': '<span class="badge bg-success">Verified</span>',
            };
            
            return badges[status] || '<span class="badge bg-secondary">' + status.charAt(0).toUpperCase() + status.slice(1) + '</span>';
        }
        
        // Get payment badge HTML
        function getPaymentBadgeHtml(status) {
            const badges = {
                'pending': '<span class="badge bg-warning">Pending</span>',
                'verified': '<span class="badge bg-success">Verified</span>',
                'rejected': '<span class="badge bg-danger">Rejected</span>'
            };
            
            return badges[status] || '<span class="badge bg-secondary">' + status.charAt(0).toUpperCase() + status.slice(1) + '</span>';
        }
    </script>
    
    @yield('scripts')
</body>
</html>
