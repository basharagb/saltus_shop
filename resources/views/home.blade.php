@extends('layouts.app')

@section('title', 'متجر سالتوس - رواد التسوق الإلكتروني منذ 2015')

@section('content')
<!-- Hero Slider Section -->
<section class="hero-slider">
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="hero-section" style="background: linear-gradient(rgba(90, 2, 44, 0.8), rgba(96, 1, 45, 0.8)), url('{{ asset('images/sliders/homev6-slider-01-1.jpg') }}') center/cover;">
                    <div class="container">
                        <div class="row align-items-center min-vh-50">
                            <div class="col-lg-8">
                                <h1 class="display-4 fw-bold mb-4">مرحباً بك في متجر سالتوس</h1>
                                <p class="lead mb-4">نحن في متجر سالتوس نسعى دائماً لبناء ثقة حقيقية بين متجرنا والعميل. رواد في عالم التسوق الإلكتروني منذ عام 2015.</p>
                                <div class="d-flex gap-3">
                                    <a href="#categories" class="btn btn-saltus btn-lg">تصفح المنتجات</a>
                                    <a href="#featured" class="btn btn-outline-light btn-lg">المنتجات المميزة</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <div class="hero-section" style="background: linear-gradient(rgba(96, 1, 45, 0.8), rgba(226, 86, 149, 0.8)), url('{{ asset('images/sliders/homev6-slider2-1.jpg') }}') center/cover;">
                    <div class="container">
                        <div class="row align-items-center min-vh-50">
                            <div class="col-lg-8">
                                <h1 class="display-4 fw-bold mb-4">شركة أردنية بامتياز</h1>
                                <p class="lead mb-4">حاصلة على التراخيص اللازمة للاحتراف والعمل في مجال البيع والتسويق الإلكتروني من المؤسسة العامة للغذاء والدواء.</p>
                                <div class="d-flex gap-3">
                                    <a href="#about" class="btn btn-saltus btn-lg">اعرف المزيد</a>
                                    <a href="#contact" class="btn btn-outline-light btn-lg">تواصل معنا</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <div class="hero-section" style="background: linear-gradient(rgba(226, 86, 149, 0.8), rgba(90, 2, 44, 0.8)), url('{{ asset('images/sliders/homev6-slider3-1.jpg') }}') center/cover;">
                    <div class="container">
                        <div class="row align-items-center min-vh-50">
                            <div class="col-lg-8">
                                <h1 class="display-4 fw-bold mb-4">نعمل في جميع أنحاء العالم</h1>
                                <p class="lead mb-4">تسهيل عملية الحصول على المنتجات والخدمات للعميل في أي قارة أو دولة في العالم.</p>
                                <div class="d-flex gap-3">
                                    <a href="#shipping" class="btn btn-saltus btn-lg">سياسة التوصيل</a>
                                    <a href="#products" class="btn btn-outline-light btn-lg">تسوق الآن</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <div class="hero-section" style="background: linear-gradient(rgba(90, 2, 44, 0.8), rgba(226, 86, 149, 0.8)), url('{{ asset('images/sliders/homev6-slider4-1.jpg') }}') center/cover;">
                    <div class="container">
                        <div class="row align-items-center min-vh-50">
                            <div class="col-lg-8">
                                <h1 class="display-4 fw-bold mb-4">جودة وكفاءة معتمدة</h1>
                                <p class="lead mb-4">حاصلون على دروع وجوائز تدل على كفاءة منتجاتنا وإرضاء العميل أحد أساسيات العمل لدينا.</p>
                                <div class="d-flex gap-3">
                                    <a href="#quality" class="btn btn-saltus btn-lg">ضمان الجودة</a>
                                    <a href="#awards" class="btn btn-outline-light btn-lg">الجوائز والشهادات</a>
                                </div>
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
            <!-- Sample products with real images -->
            <div class="col-lg-3 col-md-4 col-sm-6">
                <div class="card product-card h-100">
                    <img src="{{ asset('images/products/1-1.jpeg') }}" class="card-img-top" alt="منتج سالتوس المميز" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h6 class="card-title">منتج سالتوس المميز</h6>
                        <p class="card-text text-muted small">منتج عالي الجودة مرخص من المؤسسة العامة للغذاء والدواء</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="price text-saltus">299 ر.س</span>
                                <span class="original-price small">350 ر.س</span>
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
        
        <div class="text-center mt-5">
            <a href="#" class="btn btn-primary btn-lg">عرض جميع المنتجات</a>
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
