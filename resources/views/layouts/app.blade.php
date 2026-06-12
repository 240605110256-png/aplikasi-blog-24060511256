<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard - CMS Blog')</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-light: #e0e7ff;
            --dark: #0f172a;
            --gray: #64748b;
            --bg: #f8fafc;
            --white: #ffffff;
        }
        
        body { 
            background-color: var(--bg); 
            font-size: 14px; 
            font-family: 'Outfit', sans-serif;
            color: #334155;
            margin: 0;
        }
        
        /* Modern Clean Header */
        .header { 
            background-color: var(--white); 
            color: var(--dark); 
            padding: 16px 24px; 
            border-bottom: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .header-title { font-size: 18px; font-weight: 700; margin: 0; letter-spacing: -0.3px; color: var(--dark); }
        .header-sub { font-size: 12px; color: var(--gray); margin: 0; font-weight: 500; }
        
        /* Premium Sidebar */
        .sidebar { 
            width: 260px; 
            min-height: calc(100vh - 65px); 
            background-color: var(--white); 
            border-right: 1px solid #e2e8f0; 
            padding: 24px 0; 
            flex-shrink: 0; 
            box-shadow: 1px 0 10px rgba(0,0,0,0.01);
        }
        
        .avatar-area { 
            padding: 0 24px 24px; 
            border-bottom: 1px dashed #e2e8f0; 
            margin-bottom: 24px; 
            text-align: center;
        }
        .avatar-circle { 
            width: 72px; 
            height: 72px; 
            border-radius: 50%; 
            object-fit: cover; 
            border: 3px solid var(--primary-light); 
            padding: 3px;
            margin-bottom: 12px; 
            background: #fff;
            box-shadow: 0 4px 10px rgba(79, 70, 229, 0.1);
        }
        .avatar-greeting { font-size: 12px; color: var(--gray); margin: 0 0 2px; font-weight: 500; }
        .avatar-name { font-size: 15px; font-weight: 700; color: var(--dark); margin: 0; }
        
        .sidebar-label { 
            font-size: 11px; 
            color: #94a3b8; 
            padding: 0 24px 12px; 
            text-transform: uppercase; 
            letter-spacing: 1px; 
            font-weight: 700; 
        }
        
        .nav-item { 
            padding: 12px 24px; 
            font-size: 14px; 
            color: #475569; 
            border-left: 3px solid transparent; 
            cursor: pointer; 
            display: flex; 
            align-items: center; 
            text-decoration: none; 
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .nav-item:hover { 
            background-color: #f1f5f9; 
            color: var(--primary); 
        }
        .nav-item.active { 
            background-color: var(--primary-light); 
            color: var(--primary); 
            border-left-color: var(--primary); 
            font-weight: 600; 
        }
        
        .sidebar-bottom { 
            padding: 24px; 
            margin-top: auto; 
        }
        .btn-logout {
            background-color: #fef2f2; 
            border: 1px solid #fecaca; 
            color: #ef4444;
            font-weight: 600;
            border-radius: 8px;
            padding: 10px;
            transition: all 0.2s ease;
        }
        .btn-logout:hover {
            background-color: #fee2e2;
            color: #dc2626;
            transform: translateY(-1px);
        }
        
        /* Main Content Area */
        .main-content { 
            flex: 1; 
            padding: 32px 40px; 
            max-width: calc(100vw - 260px);
        }
        
        /* Card Styles for Content */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .card-header {
            background: #fff;
            border-bottom: 1px solid #f1f5f9;
            padding: 16px 20px;
            border-top-left-radius: 12px !important;
            border-top-right-radius: 12px !important;
            font-weight: 600;
            color: var(--dark);
        }
        
        /* Alerts */
        .alert {
            border: none;
            border-radius: 10px;
            font-weight: 500;
        }
        
        /* General Buttons */
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
            font-weight: 500;
            border-radius: 6px;
        }
        .btn-primary:hover {
            background-color: #4338ca;
            border-color: #4338ca;
        }
    </style>
</head>
<body>
    <!-- Top Header -->
    <div class="header d-flex align-items-center justify-content-between">
        <div>
            <p class="header-title">Admin CMS</p>
            <p class="header-sub">Sistem Manajemen Blog Terpadu</p>
        </div>
        <div>
            <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary" style="border-radius: 6px; font-weight: 500;" target="_blank">Lihat Website</a>
        </div>
    </div>
    
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar d-flex flex-column">
            <div class="avatar-area">
                <img src="{{ asset('storage/foto/' . Auth::user()->foto) }}" alt="Foto Profil" class="avatar-circle">
                <p class="avatar-greeting">Selamat Datang,</p>
                <p class="avatar-name">{{ Auth::user()->nama_depan }} {{ Auth::user()->nama_belakang }}</p>
            </div>
            
            <div class="sidebar-label">Menu Utama</div>
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                Dashboard
            </a>
            <a href="{{ route('artikel.index') }}" class="nav-item {{ request()->routeIs('artikel.*') ? 'active' : '' }}">
                Kelola Artikel
            </a>
            <a href="{{ route('penulis.index') }}" class="nav-item {{ request()->routeIs('penulis.*') ? 'active' : '' }}">
                Kelola Penulis
            </a>
            <a href="{{ route('kategori.index') }}" class="nav-item {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                Kelola Kategori
            </a>
            
            <div class="sidebar-bottom mt-auto">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn w-100 btn-logout">
                        Keluar Akun
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            @if(session('sukses'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    {{ session('sukses') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if(session('gagal'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    {{ session('gagal') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @yield('content')
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>