<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'لوحة تحكم البائع') - سالتوس</title>
    
    <!-- Bootstrap RTL CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Custom CSS -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap');
        
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #f8f9fa;
            direction: rtl;
        }
        
        .sidebar {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            min-height: 100vh;
            position: fixed;
            top: 0;
            right: 0;
            width: 250px;
            z-index: 1000;
            transition: all 0.3s ease;
        }
        
        .sidebar .nav-link {
            color: #ecf0f1;
            padding: 12px 20px;
            border-radius: 8px;
            margin: 5px 10px;
            transition: all 0.3s ease;
            border: none;
        }
        
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(52, 152, 219, 0.2);
            color: #3498db;
            transform: translateX(-5px);
        }
        
        .sidebar .nav-link i {
            width: 20px;
            margin-left: 10px;
        }
        
        .main-content {
            margin-right: 250px;
            padding: 20px;
            transition: all 0.3s ease;
        }
        
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            border: none;
            margin-bottom: 20px;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
        }
        
        .stats-card .icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
            margin-bottom: 15px;
        }
        
        .stats-card.sales .icon { background: linear-gradient(135deg, #e74c3c, #c0392b); }
        .stats-card.commission .icon { background: linear-gradient(135deg, #3498db, #2980b9); }
        .stats-card.items .icon { background: linear-gradient(135deg, #f39c12, #e67e22); }
        .stats-card.orders .icon { background: linear-gradient(135deg, #2ecc71, #27ae60); }
        
        .stats-value {
            font-size: 2rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .stats-label {
            color: #7f8c8d;
            font-size: 0.9rem;
        }
        
        .chart-container {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-top: 20px;
        }
        
        .user-profile {
            background: rgba(255,255,255,0.1);
            border-radius: 15px;
            padding: 20px;
            margin: 20px 10px;
            text-align: center;
        }
        
        .user-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #3498db;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            color: white;
            font-size: 24px;
        }
        
        .user-name {
            color: #ecf0f1;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .user-role {
            color: #bdc3c7;
            font-size: 0.9rem;
        }
        
        .page-header {
            background: white;
            border-radius: 15px;
            padding: 20px 25px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .page-title {
            color: #2c3e50;
            font-weight: 700;
            margin: 0;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(100%);
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-right: 0;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar">
        <!-- User Profile -->
        <div class="user-profile">
            <div class="user-avatar">
                <i class="fas fa-user"></i>
            </div>
            <div class="user-name">{{ auth()->user()->name ?? 'البائع' }}</div>
            <div class="user-role">مرحباً بك في لوحة التحكم</div>
        </div>
        
        <!-- Navigation Menu -->
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('vendor.dashboard') ? 'active' : '' }}" href="{{ route('vendor.dashboard') }}">
                    <i class="fas fa-home"></i>
                    الرئيسية
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('vendor.media') ? 'active' : '' }}" href="{{ route('vendor.media') }}">
                    <i class="fas fa-images"></i>
                    الوسائط
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('vendor.articles') ? 'active' : '' }}" href="{{ route('vendor.articles') }}">
                    <i class="fas fa-newspaper"></i>
                    المقالات
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('vendor.products') ? 'active' : '' }}" href="{{ route('vendor.products') }}">
                    <i class="fas fa-box"></i>
                    المنتجات
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('vendor.orders') ? 'active' : '' }}" href="{{ route('vendor.orders') }}">
                    <i class="fas fa-shopping-cart"></i>
                    الطلبات
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('vendor.withdrawal') ? 'active' : '' }}" href="{{ route('vendor.withdrawal') }}">
                    <i class="fas fa-money-bill-wave"></i>
                    السحب
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('vendor.coupons') ? 'active' : '' }}" href="{{ route('vendor.coupons') }}">
                    <i class="fas fa-ticket-alt"></i>
                    الكوبونات
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('vendor.store-vendors') ? 'active' : '' }}" href="{{ route('vendor.store-vendors') }}">
                    <i class="fas fa-store"></i>
                    بائعي المتجر
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('vendor.customers') ? 'active' : '' }}" href="{{ route('vendor.customers') }}">
                    <i class="fas fa-users"></i>
                    العملاء
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('vendor.reviews') ? 'active' : '' }}" href="{{ route('vendor.reviews') }}">
                    <i class="fas fa-star"></i>
                    التقييمات
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('vendor.refund') ? 'active' : '' }}" href="{{ route('vendor.refund') }}">
                    <i class="fas fa-undo"></i>
                    المرتجعات
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('vendor.reports') ? 'active' : '' }}" href="{{ route('vendor.reports') }}">
                    <i class="fas fa-chart-bar"></i>
                    التقارير
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('vendor.settings') ? 'active' : '' }}" href="{{ route('vendor.settings') }}">
                    <i class="fas fa-cog"></i>
                    الإعدادات
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('vendor.capability') ? 'active' : '' }}" href="{{ route('vendor.capability') }}">
                    <i class="fas fa-shield-alt"></i>
                    الصلاحيات
                </a>
            </li>
            <li class="nav-item mt-3">
                <a class="nav-link" href="{{ route('home') }}">
                    <i class="fas fa-sign-out-alt"></i>
                    تسجيل الخروج
                </a>
            </li>
        </ul>
    </nav>
    
    <!-- Main Content -->
    <main class="main-content">
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">@yield('page-title', 'لوحة التحكم')</h1>
        </div>
        
        <!-- Content -->
        @yield('content')
    </main>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @stack('scripts')
</body>
</html>
