<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'متجر سالتوس - رواد التسوق الإلكتروني منذ 2015')</title>
    
    <!-- Bootstrap RTL CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts - Arabic -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --saltus-primary: #5A022C;
            --saltus-secondary: #60012D;
            --saltus-accent: #E25695;
            --saltus-light: #f8f9fa;
            --saltus-dark: #2c3e50;
            --saltus-purple: #6f42c1;
            --saltus-purple-dark: #5a2d91;
        }
        
        body {
            font-family: 'Cairo', sans-serif;
            direction: rtl;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .navbar-brand img {
            height: 40px;
            margin-left: 10px;
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--saltus-primary) 0%, var(--saltus-secondary) 50%, var(--saltus-accent) 100%);
            color: white;
            padding: 80px 0;
        }
        
        .btn-saltus {
            background: linear-gradient(135deg, var(--saltus-primary), var(--saltus-secondary));
            border: none;
            color: white;
            transition: all 0.3s ease;
        }
        
        .btn-saltus:hover {
            background: linear-gradient(135deg, var(--saltus-secondary), var(--saltus-accent));
            color: white;
            transform: translateY(-2px);
        }
        
        .text-saltus {
            color: var(--saltus-primary);
        }
        
        .bg-saltus {
            background: linear-gradient(135deg, var(--saltus-primary), var(--saltus-secondary));
        }
        
        .min-vh-50 {
            min-height: 50vh;
        }
        
        .carousel-item {
            transition: transform 0.6s ease-in-out;
        }
        
        .carousel-indicators button {
            background-color: var(--saltus-accent);
        }
        
        .product-card {
            border: 1px solid rgba(90, 2, 44, 0.1);
        }
        
        .product-card:hover {
            border-color: var(--saltus-accent);
            box-shadow: 0 4px 20px rgba(90, 2, 44, 0.15);
        }
        
        .product-card-modern:hover .product-overlay {
            opacity: 1 !important;
        }
        
        .product-card-modern {
            transition: transform 0.3s ease;
        }
        
        .product-card-modern:hover {
            transform: translateY(-5px);
        }
        
        .new-arrival-banner {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 30px;
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .new-arrival-banner::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse 4s ease-in-out infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.1); opacity: 0.8; }
        }
        
        /* Navigation Improvements */
        .navbar-nav .nav-link {
            transition: all 0.3s ease;
            border-radius: 4px;
            margin: 0 2px;
        }
        
        .navbar-nav .nav-link:hover {
            background-color: rgba(255,255,255,0.1);
            color: white !important;
        }
        
        .dropdown-menu {
            border: none;
            margin-top: 8px;
        }
        
        .dropdown-item {
            transition: all 0.3s ease;
        }
        
        .dropdown-item:hover {
            background-color: var(--saltus-primary);
            color: white;
        }
        
        .dropdown-item:hover i {
            color: white !important;
        }
        
        /* Additional Utility Classes */
        .text-saltus {
            color: var(--saltus-primary) !important;
        }
        
        .btn-saltus {
            background-color: var(--saltus-primary);
            border-color: var(--saltus-primary);
            color: white;
        }
        
        .btn-saltus:hover {
            background-color: var(--saltus-secondary);
            border-color: var(--saltus-secondary);
            color: white;
        }
        
        .bg-saltus {
            background-color: var(--saltus-primary) !important;
        }
        
        /* Product Card Modern Styles */
        .product-card-modern:hover .product-overlay {
            opacity: 1 !important;
        }
        
        .product-card-modern .product-image-container {
            transition: transform 0.3s ease;
        }
        
        .product-card-modern:hover .product-image-container {
            transform: translateY(-2px);
        }
        
        .category-card {
            transition: transform 0.3s ease;
            border: none;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .category-card:hover {
            transform: translateY(-5px);
        }
        
        .product-card {
            transition: transform 0.3s ease;
            border: none;
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
        }
        
        .product-card:hover {
            transform: translateY(-3px);
        }
        
        .price {
            color: #28a745;
            font-weight: 600;
        }
        
        .original-price {
            text-decoration: line-through;
            color: #6c757d;
        }
        
        .footer {
            background-color: #2c3e50;
            color: white;
            padding: 40px 0;
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Top Header -->
    <div class="top-header" style="background: linear-gradient(135deg, var(--saltus-primary), var(--saltus-secondary)); padding: 15px 0;">
        <div class="container">
            <div class="row align-items-center">
                <!-- Logo -->
                <div class="col-md-3">
                    <a href="{{ route('home') }}" class="d-flex align-items-center text-decoration-none">
                        <img src="{{ asset('images/brand/logo.png') }}" alt="سالتوس" style="height: 50px;" class="me-3">
                        <span class="text-white fw-bold fs-4">سالتوس</span>
                    </a>
                </div>
                
                <!-- Search Bar -->
                <div class="col-md-6">
                    <div class="search-container">
                        <div class="input-group">
                            <select class="form-select" style="max-width: 150px; border-radius: 25px 0 0 25px;">
                                <option>جميع الفئات</option>
                                <option>الهواتف المحمولة</option>
                                <option>أجهزة الكمبيوتر</option>
                                <option>الأجهزة اللوحية</option>
                                <option>السماعات</option>
                                <option>الكاميرات</option>
                                <option>الأجهزة المنزلية</option>
                            </select>
                            <input type="text" class="form-control" placeholder="ابحث عن أي شيء...">
                            <button class="btn btn-warning" type="button" style="border-radius: 0 25px 25px 0;">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- User Actions -->
                <div class="col-md-3">
                    <div class="d-flex justify-content-end align-items-center gap-3">
                        <a href="#" class="text-white text-decoration-none d-flex align-items-center">
                            <i class="fas fa-exchange-alt me-2"></i>
                            <span class="d-none d-lg-inline">مقارنة</span>
                        </a>
                        <a href="#" class="text-white text-decoration-none d-flex align-items-center position-relative">
                            <i class="fas fa-heart me-2"></i>
                            <span class="d-none d-lg-inline">المفضلة</span>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.7rem;">0</span>
                        </a>
                        <a href="#" class="text-white text-decoration-none d-flex align-items-center">
                            <i class="fas fa-user me-2"></i>
                            <span class="d-none d-lg-inline">حسابي</span>
                        </a>
                        <a href="#" class="text-white text-decoration-none d-flex align-items-center position-relative">
                            <i class="fas fa-shopping-cart me-2"></i>
                            <span class="d-none d-lg-inline">السلة</span>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark" style="font-size: 0.7rem;">0</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background: #8B1538; padding: 12px 0;">
        <div class="container">
            <!-- Categories Dropdown -->
            <div class="dropdown me-4">
                <button class="btn btn-outline-light dropdown-toggle d-flex align-items-center" type="button" data-bs-toggle="dropdown" style="border-radius: 5px; padding: 8px 16px;">
                    <i class="fas fa-bars me-2"></i>تسوق حسب الفئات
                </button>
                <ul class="dropdown-menu" style="border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.15);">
                    <li><a class="dropdown-item py-2" href="#"><i class="fas fa-mobile-alt me-2 text-primary"></i>الهواتف المحمولة</a></li>
                    <li><a class="dropdown-item py-2" href="#"><i class="fas fa-laptop me-2 text-success"></i>أجهزة الكمبيوتر</a></li>
                    <li><a class="dropdown-item py-2" href="#"><i class="fas fa-tablet-alt me-2 text-info"></i>الأجهزة اللوحية</a></li>
                    <li><a class="dropdown-item py-2" href="#"><i class="fas fa-headphones me-2 text-warning"></i>السماعات</a></li>
                    <li><a class="dropdown-item py-2" href="#"><i class="fas fa-camera me-2 text-danger"></i>الكاميرات</a></li>
                    <li><a class="dropdown-item py-2" href="#"><i class="fas fa-home me-2 text-secondary"></i>الأجهزة المنزلية</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item py-2 fw-bold" href="#"><i class="fas fa-th-large me-2"></i>جميع الفئات</a></li>
                </ul>
            </div>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link fw-bold px-3" href="{{ route('home') }}" style="color: white;">الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="{{ route('shop') }}" style="color: rgba(255,255,255,0.9);">المتجر</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="{{ route('stores') }}" style="color: rgba(255,255,255,0.9);">المتاجر</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="{{ route('about') }}" style="color: rgba(255,255,255,0.9);">العلامة التجارية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="#" style="color: rgba(255,255,255,0.9);">المفضلة</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="#" style="color: rgba(255,255,255,0.9);">السلة</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link px-3" href="#" style="color: rgba(255,255,255,0.9);">حسابي</a>
                    </li>
                </ul>
                
                <!-- Quick Links -->
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link fw-bold px-3" href="#" style="color: #FFD700;">عروض اليوم</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-bold px-3" href="#" style="color: #87CEEB;">آيباد</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-bold px-3" href="#" style="color: #98FB98;">الهواتف المحمولة</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer mt-5 bg-saltus">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="d-flex align-items-center mb-3">
                        <img src="{{ asset('images/brand/logo.png') }}" alt="سالتوس" style="height: 50px;" class="me-3">
                        <h5 class="mb-0">متجر سالتوس</h5>
                    </div>
                    <p>نحن في متجر سالتوس نسعى دائماً لبناء ثقة حقيقية بين متجرنا والعميل. رواد في عالم التسوق الإلكتروني منذ عام 2015.</p>
                    <div class="d-flex gap-3 mt-3">
                        <a href="#" class="text-light"><i class="fab fa-facebook fa-2x"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-twitter fa-2x"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-instagram fa-2x"></i></a>
                        <a href="#" class="text-light"><i class="fab fa-youtube fa-2x"></i></a>
                    </div>
                </div>
                <div class="col-md-2">
                    <h6>روابط سريعة</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('home') }}" class="text-light text-decoration-none">الرئيسية</a></li>
                        <li><a href="{{ route('about') }}" class="text-light text-decoration-none">نبذة عنا</a></li>
                        <li><a href="{{ route('contact') }}" class="text-light text-decoration-none">تواصل معنا</a></li>
                        <li><a href="{{ route('orders') }}" class="text-light text-decoration-none">الطلبات</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6>السياسات</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('terms') }}" class="text-light text-decoration-none">الشروط والأحكام</a></li>
                        <li><a href="{{ route('privacy') }}" class="text-light text-decoration-none">سياسة الخصوصية</a></li>
                        <li><a href="{{ route('delivery') }}" class="text-light text-decoration-none">سياسة التوصيل</a></li>
                        <li><a href="{{ route('return') }}" class="text-light text-decoration-none">سياسة الإرجاع</a></li>
                        <li><a href="{{ route('cancellation') }}" class="text-light text-decoration-none">سياسة الإلغاء</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6>معلومات الشركة</h6>
                    <ul class="list-unstyled">
                        <li><small>شركة أردنية بامتياز</small></li>
                        <li><small>مرخصة من المؤسسة العامة للغذاء والدواء</small></li>
                        <li><small>نعمل في جميع القارات والدول</small></li>
                        <li><small>حاصلون على دروع وجوائز للكفاءة</small></li>
                    </ul>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p>&copy; 2025 متجر سالتوس. جميع الحقوق محفوظة. | رواد التسوق الإلكتروني منذ 2015</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
