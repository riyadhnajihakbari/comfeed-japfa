<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - PT Comfeed Japfa</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            border-radius: 8px;
            margin: 2px 0;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: rgba(255,255,255,0.1);
            color: white;
        }
        .main-content {
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar p-0">
                <div class="p-3">
                    <div class="text-center text-white mb-4">
                        <i class="fas fa-industry fa-2x mb-2"></i>
                        <h5>PT Comfeed Japfa</h5>
                        <small>Sistem Manajemen Pakan Ternak</small>
                    </div>
                    
                    <nav class="nav flex-column">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="fas fa-tachometer-alt me-2"></i>
                            Dashboard
                        </a>
                        
                        <a class="nav-link {{ request()->routeIs('barang.*') ? 'active' : '' }}" href="{{ route('barang.index') }}">
                            <i class="fas fa-boxes me-2"></i>
                            Data Barang
                        </a>
                        
                        <div class="nav-item">
                            <a class="nav-link {{ request()->routeIs('transaksi.*') ? 'active' : '' }}" 
                               data-bs-toggle="collapse" href="#transaksiMenu" role="button">
                                <i class="fas fa-exchange-alt me-2"></i>
                                Transaksi
                                <i class="fas fa-chevron-down float-end mt-1"></i>
                            </a>
                            <div class="collapse {{ request()->routeIs('transaksi.*') ? 'show' : '' }}" id="transaksiMenu">
                                <div class="ps-4">
                                    <a class="nav-link" href="{{ route('transaksi.index') }}">
                                        <i class="fas fa-list me-2"></i> Semua Transaksi
                                    </a>
                                    <a class="nav-link" href="{{ route('transaksi.create') }}">
                                        <i class="fas fa-plus me-2"></i> Buat Transaksi
                                    </a>
                                    <a class="nav-link" href="{{ route('transaksi.masuk') }}">
                                        <i class="fas fa-arrow-down me-2"></i> Barang Masuk
                                    </a>
                                    <a class="nav-link" href="{{ route('transaksi.keluar') }}">
                                        <i class="fas fa-arrow-up me-2"></i> Barang Keluar
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="nav-item">
                            <a class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}" 
                               data-bs-toggle="collapse" href="#laporanMenu" role="button">
                                <i class="fas fa-chart-bar me-2"></i>
                                Laporan
                                <i class="fas fa-chevron-down float-end mt-1"></i>
                            </a>
                            <div class="collapse {{ request()->routeIs('laporan.*') ? 'show' : '' }}" id="laporanMenu">
                                <div class="ps-4">
                                    <a class="nav-link" href="{{ route('laporan.index') }}">
                                        <i class="fas fa-file-alt me-2"></i> Dashboard Laporan
                                    </a>
                                    <a class="nav-link" href="{{ route('laporan.stok') }}">
                                        <i class="fas fa-warehouse me-2"></i> Laporan Stok
                                    </a>
                                    <a class="nav-link" href="{{ route('laporan.transaksi') }}">
                                        <i class="fas fa-history me-2"></i> Laporan Transaksi
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        @if(auth()->user()->isAdmin())
                        <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                            <i class="fas fa-users me-2"></i>
                            Kelola User
                        </a>
                        @endif
                    </nav>
                </div>
                
                <!-- User Info & Logout -->
                <div class="mt-auto p-3 border-top border-light border-opacity-25">
                    <div class="text-white text-center mb-2">
                        <i class="fas fa-user-circle fa-2x mb-1"></i>
                        <div class="small">{{ auth()->user()->name }}</div>
                        <div class="small opacity-75">{{ ucfirst(auth()->user()->role) }}</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm w-100">
                            <i class="fas fa-sign-out-alt me-1"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                <!-- Alert Messages -->
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif
                
                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif
                
                @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Ada kesalahan:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif
                
                @yield('content')
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @yield('scripts')
</body>
</html>