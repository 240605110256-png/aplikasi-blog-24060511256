<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CMS Blog - Beranda')</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { 
            background-color: #f8f9fa; 
            font-size: 15px; 
            font-family: 'Outfit', sans-serif;
            color: #333;
        }
        
        /* Navbar with Glassmorphism / Vibrant Gradient */
        .navbar {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            padding: 16px 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            color: #ffffff !important;
            font-weight: 700;
            font-size: 22px;
            letter-spacing: -0.5px;
        }
        .navbar-brand sub {
            font-size: 12px;
            color: #e2e8f0;
            font-weight: 400;
            letter-spacing: 0.5px;
        }
        .nav-link {
            color: rgba(255,255,255,0.85) !important;
            font-weight: 500;
            padding: 8px 16px !important;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .nav-link:hover {
            color: #ffffff !important;
            background: rgba(255,255,255,0.15);
        }
        
        /* Main Layout */
        .main-container {
            margin-top: 40px;
            margin-bottom: 60px;
        }
        
        /* Modern Cards */
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            margin-bottom: 30px;
            background: #ffffff;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.08);
        }
        .card-title {
            color: #1e293b;
            font-weight: 700;
            font-size: 1.25rem;
            margin-bottom: 12px;
        }
        
        /* Widgets & Sidebar */
        .widget-title {
            font-size: 18px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #f1f5f9;
            position: relative;
        }
        .widget-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -2px;
            width: 40px;
            height: 2px;
            background: #6366f1;
        }
        .category-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 16px;
            margin-bottom: 8px;
            border-radius: 10px;
            background: #f8fafc;
            text-decoration: none;
            color: #475569;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .category-item:hover {
            background: #e0e7ff;
            color: #4f46e5;
        }
        .badge-count {
            background-color: #c7d2fe;
            color: #3730a3;
            border-radius: 20px;
            padding: 4px 10px;
            font-size: 12px;
            font-weight: 600;
        }
        
        /* Images and Articles */
        .article-img {
            width: 100%;
            height: 240px;
            object-fit: cover;
            border-top-left-radius: 16px;
            border-top-right-radius: 16px;
        }
        .article-meta {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .related-article-item {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            align-items: center;
        }
        .related-article-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .related-article-title {
            font-size: 15px;
            font-weight: 600;
            color: #1e293b;
            text-decoration: none;
            margin-bottom: 6px;
            display: block;
            line-height: 1.3;
            transition: color 0.2s ease;
        }
        .related-article-title:hover {
            color: #4f46e5;
        }
        .related-article-date {
            font-size: 12px;
            color: #94a3b8;
        }
        
        /* Buttons */
        .btn-primary {
            background: #4f46e5;
            border: none;
            border-radius: 8px;
            padding: 8px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background: #4338ca;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(79,70,229,0.3);
        }
        .btn-outline-light {
            border-radius: 8px;
            font-weight: 500;
            padding: 8px 20px;
            border-width: 2px;
            transition: all 0.3s ease;
        }
        .btn-outline-light:hover {
            background: #ffffff;
            color: #4f46e5;
            transform: translateY(-2px);
        }
        
        /* Footer */
        .footer {
            background: #0f172a;
            color: #f8fafc;
            padding: 40px 0 20px;
            text-align: center;
            margin-top: auto;
        }
        .footer p {
            color: #cbd5e1;
            font-size: 14px;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">
    
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                Sistem Manajemen Blog <br>
                <sub>db_blog</sub>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav gap-2">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#artikel">Artikel</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#kategori">Kategori</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#footer">Tentang</a>
                    </li>
                </ul>
            </div>
            <div class="d-none d-lg-block">
                @auth
                    <a class="btn btn-light text-primary fw-bold" style="border-radius: 8px; padding: 8px 20px;" href="{{ route('dashboard') }}">Dashboard CMS</a>
                @else
                    <a class="btn btn-outline-light" href="{{ route('login') }}">Login Penulis</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container main-container flex-grow-1">
        <div class="row g-4">
            <!-- Content Column -->
            <div class="col-lg-8" id="artikel">
                @yield('content')
            </div>

            <!-- Sidebar Column -->
            <div class="col-lg-4" id="kategori">
                @yield('sidebar')
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer" id="footer">
        <div class="container">
            <p class="mb-2 fw-semibold">&copy; {{ date('Y') }} Sistem Manajemen Blog. Hak Cipta Dilindungi.</p>
            <p class="mb-0" style="font-size: 13px; color: #94a3b8;">Aplikasi ini dikembangkan untuk Ujian Akhir Semester Pemrograman Web.</p>
            <p class="mt-3 mb-0" style="font-size: 12px; color: #64748b; font-weight: 300;">Mahasiswa: Ahmad Naqib Asy-Syibly (240605110256)</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
