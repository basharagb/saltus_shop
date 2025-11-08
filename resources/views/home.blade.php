@extends('layouts.app')

@section('title', 'سوق سالتوس - الصفحة الرئيسية')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">مرحباً بك في سوق سالتوس</h1>
                <p class="lead mb-4">اكتشف أفضل المنتجات من بائعين موثوقين بأسعار تنافسية</p>
                <div class="d-flex gap-3">
                    <a href="#categories" class="btn btn-light btn-lg">تصفح الفئات</a>
                    <a href="#featured" class="btn btn-outline-light btn-lg">المنتجات المميزة</a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <i class="fas fa-shopping-bag" style="font-size: 8rem; opacity: 0.3;"></i>
            </div>
        </div>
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

<!-- Featured Products Section -->
<section id="featured" class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">المنتجات المميزة</h2>
            <p class="text-muted">اكتشف أفضل العروض والمنتجات المختارة بعناية</p>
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
            <!-- Demo products -->
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card product-card h-100">
                    <img src="https://via.placeholder.com/300x200?text=iPhone+15" class="card-img-top" alt="iPhone 15">
                    <div class="card-body">
                        <h6 class="card-title">آيفون 15 برو</h6>
                        <p class="card-text text-muted small">أحدث هاتف من آبل بتقنيات متطورة</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="price">$999</span>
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
            
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card product-card h-100">
                    <img src="https://via.placeholder.com/300x200?text=MacBook+Air" class="card-img-top" alt="MacBook Air">
                    <div class="card-body">
                        <h6 class="card-title">ماك بوك إير M2</h6>
                        <p class="card-text text-muted small">جهاز كمبيوتر محمول خفيف وقوي</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="price">$1,199</span>
                                <span class="original-price small">$1,299</span>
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
            
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card product-card h-100">
                    <img src="https://via.placeholder.com/300x200?text=iPad+Pro" class="card-img-top" alt="iPad Pro">
                    <div class="card-body">
                        <h6 class="card-title">آيباد برو 12.9</h6>
                        <p class="card-text text-muted small">جهاز لوحي احترافي للعمل والإبداع</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="price">$799</span>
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
            
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card product-card h-100">
                    <img src="https://via.placeholder.com/300x200?text=AirPods+Pro" class="card-img-top" alt="AirPods Pro">
                    <div class="card-body">
                        <h6 class="card-title">إيربودز برو</h6>
                        <p class="card-text text-muted small">سماعات لاسلكية بتقنية إلغاء الضوضاء</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="price">$249</span>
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
            @endforelse
        </div>
        
        <div class="text-center mt-5">
            <a href="#" class="btn btn-primary btn-lg">عرض جميع المنتجات</a>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3 text-center">
                <div class="mb-3">
                    <i class="fas fa-shipping-fast fa-3x text-primary"></i>
                </div>
                <h5>شحن سريع</h5>
                <p class="text-muted">توصيل مجاني للطلبات أكثر من $50</p>
            </div>
            <div class="col-md-3 text-center">
                <div class="mb-3">
                    <i class="fas fa-undo fa-3x text-success"></i>
                </div>
                <h5>إرجاع مجاني</h5>
                <p class="text-muted">إرجاع مجاني خلال 30 يوم</p>
            </div>
            <div class="col-md-3 text-center">
                <div class="mb-3">
                    <i class="fas fa-headset fa-3x text-info"></i>
                </div>
                <h5>دعم 24/7</h5>
                <p class="text-muted">خدمة عملاء متاحة على مدار الساعة</p>
            </div>
            <div class="col-md-3 text-center">
                <div class="mb-3">
                    <i class="fas fa-shield-alt fa-3x text-warning"></i>
                </div>
                <h5>دفع آمن</h5>
                <p class="text-muted">معاملات آمنة ومشفرة</p>
            </div>
        </div>
    </div>
</section>
@endsection
