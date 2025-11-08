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
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-saltus">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('images/brand/logo.png') }}" alt="سالتوس" class="d-inline-block align-text-top">
                متجر سالتوس
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('orders') }}">الطلبات</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about') }}">نبذة عنا</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('contact') }}">تواصل معنا</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">English</a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fas fa-search"></i>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fas fa-heart"></i>
                            <span class="badge bg-danger">0</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="badge" style="background-color: var(--saltus-accent);">0</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">تسجيل الدخول</a>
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
