@extends('layouts.app')

@section('title', 'طلباتي - متجر سالتوس')

@section('content')
<div class="container py-5">
    <!-- Page Header -->
    <div class="text-center mb-5">
        <h1 class="text-saltus mb-3">طلباتي</h1>
        <p class="lead">تتبع وإدارة جميع طلباتك من مكان واحد</p>
    </div>
    
    <!-- Login Required Message -->
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="alert alert-info text-center">
                <i class="fas fa-info-circle fa-2x mb-3"></i>
                <h4>تسجيل الدخول مطلوب</h4>
                <p>يجب عليك تسجيل الدخول أولاً لعرض طلباتك</p>
                <div class="d-flex justify-content-center gap-3">
                    <button class="btn btn-saltus">تسجيل الدخول</button>
                    <button class="btn btn-outline-primary">إنشاء حساب جديد</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Order Tracking Section -->
    <div class="row mt-5">
        <div class="col-lg-8 mx-auto">
            <div class="card border-0 shadow-lg">
                <div class="card-body p-5">
                    <h3 class="text-saltus mb-4">تتبع طلب برقم الطلب</h3>
                    <p class="text-muted mb-4">أدخل رقم الطلب لتتبع حالة طلبك</p>
                    <form>
                        <div class="input-group mb-3">
                            <input type="text" class="form-control form-control-lg" placeholder="رقم الطلب (مثال: #12345)" required>
                            <button class="btn btn-saltus btn-lg" type="submit">
                                <i class="fas fa-search me-2"></i>تتبع الطلب
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Order Status Guide -->
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="text-center text-saltus mb-4">دليل حالات الطلب</h3>
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="text-center p-4 bg-light rounded-3">
                        <i class="fas fa-clock fa-3x text-warning mb-3"></i>
                        <h5>قيد المراجعة</h5>
                        <p class="text-muted small">تم استلام طلبك وهو قيد المراجعة</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center p-4 bg-light rounded-3">
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <h5>تم التأكيد</h5>
                        <p class="text-muted small">تم تأكيد طلبك وجاري التحضير</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center p-4 bg-light rounded-3">
                        <i class="fas fa-shipping-fast fa-3x text-info mb-3"></i>
                        <h5>قيد التوصيل</h5>
                        <p class="text-muted small">طلبك في الطريق إليك</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center p-4 bg-light rounded-3">
                        <i class="fas fa-star fa-3x text-primary mb-3"></i>
                        <h5>تم التسليم</h5>
                        <p class="text-muted small">تم تسليم طلبك بنجاح</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Sample Orders (for demo) -->
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="text-center text-saltus mb-4">نماذج من الطلبات</h3>
            <div class="row g-4">
                <!-- Order 1 -->
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="mb-1">طلب #12345</h5>
                                    <small class="text-muted">تاريخ الطلب: 2025/11/08</small>
                                </div>
                                <span class="badge bg-success">تم التسليم</span>
                            </div>
                            <div class="mb-3">
                                <p class="mb-1"><strong>المنتجات:</strong></p>
                                <ul class="list-unstyled small">
                                    <li>• رويال سالتوس المطور للتنحيف × 1</li>
                                    <li>• حفارة كوسا ومحاشي × 1</li>
                                </ul>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <strong class="text-saltus">المجموع: 20 د.أ</strong>
                                <button class="btn btn-outline-primary btn-sm">عرض التفاصيل</button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Order 2 -->
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="mb-1">طلب #12346</h5>
                                    <small class="text-muted">تاريخ الطلب: 2025/11/07</small>
                                </div>
                                <span class="badge bg-info">قيد التوصيل</span>
                            </div>
                            <div class="mb-3">
                                <p class="mb-1"><strong>المنتجات:</strong></p>
                                <ul class="list-unstyled small">
                                    <li>• جنسنغ سالتوس المطور للتسمين × 2</li>
                                    <li>• عصارة الفواكه × 1</li>
                                </ul>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <strong class="text-saltus">المجموع: 37 د.أ</strong>
                                <button class="btn btn-outline-primary btn-sm">تتبع الطلب</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Help Section -->
    <div class="row mt-5">
        <div class="col-lg-8 mx-auto text-center">
            <div class="bg-light p-5 rounded-3">
                <h4 class="text-saltus mb-3">تحتاج مساعدة؟</h4>
                <p class="text-muted mb-4">فريق خدمة العملاء متاح لمساعدتك في أي وقت</p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="{{ route('contact') }}" class="btn btn-saltus">تواصل معنا</a>
                    <a href="https://wa.me/962xxxxxxxx" class="btn btn-success">
                        <i class="fab fa-whatsapp me-2"></i>واتساب
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
