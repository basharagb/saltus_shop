@extends('layouts.app')

@section('title', 'متجر سالتوس - رواد التسوق الإلكتروني منذ 2015')

@section('content')
<!-- Main Hero Slider -->
<section class="hero-slider" style="background: #000; position: relative; overflow: hidden;">
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3"></button>
        </div>
        <div class="carousel-inner">
            <!-- Slide 1: MacBook Pro Style -->
            <div class="carousel-item active">
                <div class="hero-slide" style="background: linear-gradient(135deg, #1a1a1a 0%, var(--saltus-primary) 50%, var(--saltus-secondary) 100%); min-height: 500px; position: relative;">
                    <div class="container">
                        <div class="row align-items-center" style="min-height: 500px;">
                            <div class="col-lg-6">
                                <div class="hero-content text-white">
                                    <p class="text-uppercase text-warning mb-2" style="font-size: 0.9rem; letter-spacing: 2px;">MACBOOKPRO</p>
                                    <h1 class="display-3 fw-bold mb-4" style="line-height: 1.1;">جميع الأنظمة المتطورة.</h1>
                                    <p class="lead mb-4" style="font-size: 1.1rem; opacity: 0.9;">شريحة Apple M1 تمنح MacBook Pro مقاس 13 بوصة سرعة وقوة تفوق التصور.</p>
                                    <div class="d-flex gap-3">
                                        <button class="btn btn-light btn-lg px-4 py-2" style="background: rgba(255,255,255,0.95); color: var(--saltus-primary); border: none; font-weight: 600;">اشتري الآن</button>
                                        <button class="btn btn-outline-light btn-lg px-4 py-2" style="border-color: rgba(255,255,255,0.8); font-weight: 500;">اعرف المزيد</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 text-center">
                                <img src="{{ asset('images/products/single-product-1-1-1.jpg') }}" alt="MacBook Pro" class="img-fluid" style="max-height: 350px; transform: rotate(-15deg); filter: drop-shadow(0 20px 40px rgba(0,0,0,0.3));">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Slide 2: iPad Style -->
            <div class="carousel-item">
                <div class="hero-slide" style="background: linear-gradient(135deg, #000 0%, var(--saltus-secondary) 50%, var(--saltus-accent) 100%); min-height: 500px;">
                    <div class="container">
                        <div class="row align-items-center" style="min-height: 500px;">
                            <div class="col-lg-6">
                                <div class="hero-content text-white">
                                    <p class="text-uppercase text-info mb-2" style="font-size: 0.9rem; letter-spacing: 2px;">IPAD PRO</p>
                                    <h1 class="display-3 fw-bold mb-4">حاسوبك التالي ليس حاسوباً.</h1>
                                    <p class="lead mb-4" style="opacity: 0.9;">قوة وأداء لا محدود في تصميم رفيع ومحمول.</p>
                                    <div class="d-flex gap-3">
                                        <button class="btn btn-lg px-4 py-2" style="background: var(--saltus-accent); color: white; border: none; font-weight: 600;">استكشف الآن</button>
                                        <button class="btn btn-outline-light btn-lg px-4 py-2" style="border-color: rgba(255,255,255,0.8); font-weight: 500;">اعرف المزيد</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 text-center">
                                <img src="{{ asset('images/products/1-16-1.jpg') }}" alt="iPad Pro" class="img-fluid" style="max-height: 350px; filter: drop-shadow(0 20px 40px rgba(0,0,0,0.3));">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Slide 3: Phone Style -->
            <div class="carousel-item">
                <div class="hero-slide" style="background: linear-gradient(135deg, #1a1a1a 0%, var(--saltus-accent) 50%, var(--saltus-primary) 100%); min-height: 500px;">
                    <div class="container">
                        <div class="row align-items-center" style="min-height: 500px;">
                            <div class="col-lg-6">
                                <div class="hero-content text-white">
                                    <p class="text-uppercase text-success mb-2" style="font-size: 0.9rem; letter-spacing: 2px;">SMARTPHONE</p>
                                    <h1 class="display-3 fw-bold mb-4">انطلق بسرعة البرق.</h1>
                                    <p class="lead mb-4" style="opacity: 0.9;">أحدث التقنيات في راحة يدك.</p>
                                    <div class="d-flex gap-3">
                                        <button class="btn btn-lg px-4 py-2" style="background: var(--saltus-primary); color: white; border: none; font-weight: 600;">استكشف الآن</button>
                                        <button class="btn btn-outline-light btn-lg px-4 py-2" style="border-color: rgba(255,255,255,0.8); font-weight: 500;">اعرف المزيد</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 text-center">
                                <img src="{{ asset('images/products/1-4-1-1.jpg') }}" alt="Smartphone" class="img-fluid" style="max-height: 350px; filter: drop-shadow(0 20px 40px rgba(0,0,0,0.3));">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Slide 4: Saltus Brand -->
            <div class="carousel-item">
                <div class="hero-slide" style="background: linear-gradient(135deg, var(--saltus-primary) 0%, var(--saltus-secondary) 50%, var(--saltus-accent) 100%); min-height: 500px;">
                    <div class="container">
                        <div class="row align-items-center" style="min-height: 500px;">
                            <div class="col-lg-6">
                                <div class="hero-content text-white">
                                    <p class="text-uppercase mb-2" style="font-size: 0.9rem; letter-spacing: 2px;">SALTUS</p>
                                    <h1 class="display-3 fw-bold mb-4">رواد التسوق الإلكتروني.</h1>
                                    <p class="lead mb-4" style="opacity: 0.9;">منذ عام 2015 ونحن نقدم أفضل المنتجات بأعلى معايير الجودة.</p>
                                    <div class="d-flex gap-3">
                                        <button class="btn btn-light btn-lg px-4 py-2" style="color: var(--saltus-primary);">تسوق الآن</button>
                                        <button class="btn btn-outline-light btn-lg px-4 py-2">اعرف المزيد</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 text-center">
                                <img src="{{ asset('images/brand/logo.png') }}" alt="Saltus" class="img-fluid" style="max-height: 200px; filter: drop-shadow(0 20px 40px rgba(0,0,0,0.3));">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</section>

<!-- Categories Section -->
<section id="categories" class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">تصفح حسب الفئة</h2>
            <p class="text-muted">اختر من مجموعة واسعة من الفئات</p>
        </div>
        
        <div class="row g-4">
            @forelse($categories as $category)
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card category-card h-100 text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-mobile-alt fa-3x text-primary"></i>
                        </div>
                        <h5 class="card-title">{{ $category->name_ar ?? $category->name }}</h5>
                        <p class="card-text text-muted">{{ $category->description_ar ?? $category->description }}</p>
                        <a href="#" class="btn btn-outline-primary">تصفح المنتجات</a>
                    </div>
                </div>
            </div>
            @empty
            <!-- Default categories for demo -->
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card category-card h-100 text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-mobile-alt fa-3x text-primary"></i>
                        </div>
                        <h5 class="card-title">الهواتف المحمولة</h5>
                        <p class="card-text text-muted">أحدث الهواتف الذكية</p>
                        <a href="#" class="btn btn-outline-primary">تصفح المنتجات</a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card category-card h-100 text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-laptop fa-3x text-success"></i>
                        </div>
                        <h5 class="card-title">أجهزة الكمبيوتر</h5>
                        <p class="card-text text-muted">أجهزة كمبيوتر محمولة ومكتبية</p>
                        <a href="#" class="btn btn-outline-success">تصفح المنتجات</a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card category-card h-100 text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-tablet-alt fa-3x text-info"></i>
                        </div>
                        <h5 class="card-title">الأجهزة اللوحية</h5>
                        <p class="card-text text-muted">آيباد وأجهزة لوحية أخرى</p>
                        <a href="#" class="btn btn-outline-info">تصفح المنتجات</a>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card category-card h-100 text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-headphones fa-3x text-warning"></i>
                        </div>
                        <h5 class="card-title">السماعات</h5>
                        <p class="card-text text-muted">سماعات عالية الجودة</p>
                        <a href="#" class="btn btn-outline-warning">تصفح المنتجات</a>
                    </div>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Today's Popular Picks -->
<section id="featured" class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">اختيارات اليوم الشائعة</h2>
            <a href="#" class="text-decoration-none">عرض جميع المنتجات <i class="fas fa-arrow-left ms-2"></i></a>
        </div>
        
        <div class="row g-4">
            @forelse($featuredProducts as $product)
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card product-card h-100">
                    <img src="https://via.placeholder.com/300x200?text={{ urlencode($product->name_ar ?? $product->name) }}" 
                         class="card-img-top" alt="{{ $product->name_ar ?? $product->name }}">
                    <div class="card-body">
                        <h6 class="card-title">{{ $product->name_ar ?? $product->name }}</h6>
                        <p class="card-text text-muted small">{{ Str::limit($product->short_description_ar ?? $product->short_description, 60) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                @if($product->sale_price)
                                    <span class="price">${{ $product->sale_price }}</span>
                                    <span class="original-price small">${{ $product->price }}</span>
                                @else
                                    <span class="price">${{ $product->price }}</span>
                                @endif
                            </div>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-outline-primary" title="إضافة للسلة">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                                <button class="btn btn-outline-danger" title="إضافة للمفضلة">
                                    <i class="fas fa-heart"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <!-- Sample products with modern design -->
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="product-card-modern position-relative">
                    <div class="product-image-container position-relative overflow-hidden" style="height: 250px; background: #f8f9fa; border-radius: 15px;">
                        <span class="badge bg-danger position-absolute" style="top: 10px; right: 10px; z-index: 2;">خصم</span>
                        <img src="{{ asset('images/products/1-1.jpeg') }}" class="w-100 h-100" alt="منتج سالتوس المميز" style="object-fit: cover; border-radius: 15px;">
                        <div class="product-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background: rgba(0,0,0,0.1); opacity: 0; transition: all 0.3s;">
                            <div class="btn-group">
                                <button class="btn btn-light btn-sm me-2" title="إضافة للمقارنة"><i class="fas fa-exchange-alt"></i></button>
                                <button class="btn btn-light btn-sm" title="عرض سريع"><i class="fas fa-eye"></i></button>
                            </div>
                        </div>
                    </div>
                    <div class="product-info mt-3">
                        <h6 class="fw-bold mb-1">منتج سالتوس المميز</h6>
                        <p class="text-muted small mb-2">منتج عالي الجودة مرخص من المؤسسة العامة للغذاء والدواء</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-bold text-dark fs-5">299 ر.س</span>
                                <span class="text-muted text-decoration-line-through small">350 ر.س</span>
                            </div>
                            <div class="product-actions">
                                <button class="btn btn-outline-secondary btn-sm me-1" title="إضافة للمفضلة"><i class="fas fa-heart"></i></button>
                                <button class="btn btn-primary btn-sm" title="إضافة للسلة"><i class="fas fa-cart-plus"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card product-card h-100">
                    <img src="{{ asset('images/products/1-3-1.jpg') }}" class="card-img-top" alt="منتج صحي معتمد" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h6 class="card-title">منتج صحي معتمد</h6>
                        <p class="card-text text-muted small">منتج طبيعي حاصل على شهادات الجودة العالمية</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="price text-saltus">199 ر.س</span>
                            </div>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-saltus btn-sm" title="إضافة للسلة">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                                <button class="btn btn-outline-danger btn-sm" title="إضافة للمفضلة">
                                    <i class="fas fa-heart"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card product-card h-100">
                    <img src="{{ asset('images/products/1-5-1.jpg') }}" class="card-img-top" alt="منتج تجميلي طبيعي" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h6 class="card-title">منتج تجميلي طبيعي</h6>
                        <p class="card-text text-muted small">منتج تجميلي طبيعي 100% مناسب لجميع أنواع البشرة</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="price text-saltus">149 ر.س</span>
                                <span class="original-price small">180 ر.س</span>
                            </div>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-saltus btn-sm" title="إضافة للسلة">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                                <button class="btn btn-outline-danger btn-sm" title="إضافة للمفضلة">
                                    <i class="fas fa-heart"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card product-card h-100">
                    <img src="{{ asset('images/products/1-7-2.jpg') }}" class="card-img-top" alt="مكمل غذائي طبيعي" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h6 class="card-title">مكمل غذائي طبيعي</h6>
                        <p class="card-text text-muted small">مكمل غذائي طبيعي مرخص ومعتمد للصحة العامة</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="price text-saltus">89 ر.س</span>
                            </div>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-saltus btn-sm" title="إضافة للسلة">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                                <button class="btn btn-outline-danger btn-sm" title="إضافة للمفضلة">
                                    <i class="fas fa-heart"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Additional products row -->
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card product-card h-100">
                    <img src="{{ asset('images/products/1-8-1.jpg') }}" class="card-img-top" alt="منتج عناية شخصية" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h6 class="card-title">منتج عناية شخصية</h6>
                        <p class="card-text text-muted small">منتج عناية شخصية عالي الجودة للاستخدام اليومي</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="price text-saltus">119 ر.س</span>
                            </div>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-saltus btn-sm" title="إضافة للسلة">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                                <button class="btn btn-outline-danger btn-sm" title="إضافة للمفضلة">
                                    <i class="fas fa-heart"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card product-card h-100">
                    <img src="{{ asset('images/products/1-15-1.jpg') }}" class="card-img-top" alt="منتج طبي معتمد" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h6 class="card-title">منتج طبي معتمد</h6>
                        <p class="card-text text-muted small">منتج طبي معتمد من المؤسسة العامة للغذاء والدواء</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="price text-saltus">249 ر.س</span>
                                <span class="original-price small">280 ر.س</span>
                            </div>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-saltus btn-sm" title="إضافة للسلة">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                                <button class="btn btn-outline-danger btn-sm" title="إضافة للمفضلة">
                                    <i class="fas fa-heart"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card product-card h-100">
                    <img src="{{ asset('images/products/1-17-1.jpg') }}" class="card-img-top" alt="منتج تغذية رياضية" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h6 class="card-title">منتج تغذية رياضية</h6>
                        <p class="card-text text-muted small">مكمل غذائي للرياضيين معتمد وآمن للاستخدام</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="price text-saltus">179 ر.س</span>
                            </div>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-saltus btn-sm" title="إضافة للسلة">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                                <button class="btn btn-outline-danger btn-sm" title="إضافة للمفضلة">
                                    <i class="fas fa-heart"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card product-card h-100">
                    <img src="{{ asset('images/products/1-19-1.jpg') }}" class="card-img-top" alt="منتج عضوي طبيعي" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h6 class="card-title">منتج عضوي طبيعي</h6>
                        <p class="card-text text-muted small">منتج عضوي طبيعي 100% حاصل على شهادات الجودة</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="price text-saltus">159 ر.س</span>
                                <span class="original-price small">190 ر.س</span>
                            </div>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-saltus btn-sm" title="إضافة للسلة">
                                    <i class="fas fa-cart-plus"></i>
                                </button>
                                <button class="btn btn-outline-danger btn-sm" title="إضافة للمفضلة">
                                    <i class="fas fa-heart"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforelse
        </div>
        
        <!-- New Arrival Banner -->
        <div class="row mt-5">
            <div class="col-lg-8">
                <div class="text-center">
                    <a href="#" class="btn btn-primary btn-lg">عرض جميع المنتجات</a>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="new-arrival-banner text-center position-relative">
                    <p class="text-uppercase mb-2" style="font-size: 0.8rem; letter-spacing: 1px; opacity: 0.9;">وصل حديثاً</p>
                    <h3 class="fw-bold mb-2">Galaxy Tab S7+</h3>
                    <p class="mb-3" style="opacity: 0.9;">اكتشف Galaxy Tab الجديد</p>
                    <div class="d-flex justify-content-center gap-2">
                        <button class="btn btn-light btn-sm">اشتري الآن</button>
                        <button class="btn btn-outline-light btn-sm">اعرف المزيد</button>
                    </div>
                    <img src="{{ asset('images/products/1-16-1.jpg') }}" alt="Galaxy Tab S7+" class="position-absolute" style="bottom: -20px; left: -20px; width: 120px; opacity: 0.3; z-index: 1;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Saltus Values Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-saltus">لماذا تختار متجر سالتوس؟</h2>
            <p class="text-muted">نحن نسعى دائماً لتوفير أفضل تجربة تسوق لعملائنا</p>
        </div>
        <div class="row g-4">
            <div class="col-md-3 text-center">
                <div class="mb-3">
                    <i class="fas fa-globe fa-3x" style="color: var(--saltus-primary);"></i>
                </div>
                <h5>نعمل عالمياً</h5>
                <p class="text-muted">نوصل منتجاتنا في جميع أنحاء العالم</p>
            </div>
            <div class="col-md-3 text-center">
                <div class="mb-3">
                    <i class="fas fa-certificate fa-3x" style="color: var(--saltus-secondary);"></i>
                </div>
                <h5>مرخص ومعتمد</h5>
                <p class="text-muted">حاصلون على تراخيص من المؤسسة العامة للغذاء والدواء</p>
            </div>
            <div class="col-md-3 text-center">
                <div class="mb-3">
                    <i class="fas fa-award fa-3x" style="color: var(--saltus-accent);"></i>
                </div>
                <h5>جودة معتمدة</h5>
                <p class="text-muted">حاصلون على دروع وجوائز للكفاءة والجودة</p>
            </div>
            <div class="col-md-3 text-center">
                <div class="mb-3">
                    <i class="fas fa-heart fa-3x" style="color: var(--saltus-primary);"></i>
                </div>
                <h5>إرضاء العميل</h5>
                <p class="text-muted">إرضاء العميل أحد أساسيات العمل لدينا</p>
            </div>
        </div>
        
        <!-- Company History Section -->
        <div class="row mt-5">
            <div class="col-md-6">
                <h3 class="text-saltus mb-3">رواد التسوق الإلكتروني منذ 2015</h3>
                <p>نحن في متجر سالتوس نسعى دائماً لبناء ثقة حقيقية بين متجرنا والعميل ونعمل على ذلك على مدار الساعة من خلال التطوير والتحديث المستمر.</p>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>شركة أردنية بامتياز</li>
                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>محترفين في عالم التسوق الإلكتروني</li>
                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>متواجدون على جميع منصات التواصل الاجتماعي</li>
                    <li class="mb-2"><i class="fas fa-check text-success me-2"></i>نوفر جميع طرق الشحن والتوصيل والدفع</li>
                </ul>
            </div>
            <div class="col-md-6">
                <div class="bg-saltus text-white p-4 rounded">
                    <h4 class="mb-3">أهدافنا</h4>
                    <div class="mb-3">
                        <h6>1. تسهيل عملية التسوق</h6>
                        <small>تسهيل عملية الحصول على المنتجات والخدمات للعميل في أي قارة أو دولة في العالم</small>
                    </div>
                    <div class="mb-3">
                        <h6>2. التواصل المستمر</h6>
                        <small>نسعى دائماً للحصول على الطرق السليمة والصحيحة للوصول للعميل</small>
                    </div>
                    <div class="mb-3">
                        <h6>3. الجودة والاحترافية</h6>
                        <small>لدينا الكثير من المنتجات الحاصلة على ترخيص وموافقة من المؤسسة العامة للغذاء والدواء</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
