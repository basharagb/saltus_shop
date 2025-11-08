@extends('layouts.app')

@section('title', 'المتاجر - متجر سالتوس')

@section('content')
<div class="container py-5">
    <!-- Page Header -->
    <div class="text-center mb-5">
        <h1 class="text-saltus mb-3">متاجرنا</h1>
        <p class="lead">اكتشف متاجر سالتوس في جميع أنحاء الأردن والعالم</p>
    </div>
    
    <!-- Main Store Info -->
    <div class="row mb-5">
        <div class="col-lg-8 mx-auto">
            <div class="card border-0 shadow-lg">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <img src="{{ asset('images/brand/logo.png') }}" alt="سالتوس" style="height: 80px;" class="mb-3">
                        <h2 class="text-saltus">المتجر الرئيسي - الأردن</h2>
                        <p class="text-muted">شركة أردنية بامتياز منذ عام 2015</p>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="text-saltus mb-3">معلومات التواصل</h5>
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="fas fa-map-marker-alt text-danger me-2"></i>عمان، الأردن</li>
                                <li class="mb-2"><i class="fas fa-phone text-success me-2"></i>+962 XX XXX XXXX</li>
                                <li class="mb-2"><i class="fas fa-envelope text-primary me-2"></i>info@shopsaltus.com</li>
                                <li class="mb-2"><i class="fas fa-globe text-info me-2"></i>www.shopsaltus.com</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-saltus mb-3">أوقات العمل</h5>
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="fas fa-clock text-warning me-2"></i>السبت - الخميس: 9:00 ص - 9:00 م</li>
                                <li class="mb-2"><i class="fas fa-clock text-warning me-2"></i>الجمعة: 2:00 م - 9:00 م</li>
                                <li class="mb-2"><i class="fas fa-shipping-fast text-success me-2"></i>التوصيل: 24/7</li>
                                <li class="mb-2"><i class="fas fa-headset text-info me-2"></i>خدمة العملاء: 24/7</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Services Section -->
    <div class="row mb-5">
        <div class="col-12">
            <h3 class="text-center text-saltus mb-4">خدماتنا</h3>
            <div class="row g-4">
                <div class="col-md-3 text-center">
                    <div class="bg-light p-4 rounded-3 h-100">
                        <i class="fas fa-truck fa-3x text-success mb-3"></i>
                        <h5>التوصيل المجاني</h5>
                        <p class="text-muted">توصيل مجاني لجميع أنحاء الأردن</p>
                    </div>
                </div>
                <div class="col-md-3 text-center">
                    <div class="bg-light p-4 rounded-3 h-100">
                        <i class="fas fa-certificate fa-3x text-primary mb-3"></i>
                        <h5>منتجات معتمدة</h5>
                        <p class="text-muted">جميع منتجاتنا مرخصة من المؤسسة العامة للغذاء والدواء</p>
                    </div>
                </div>
                <div class="col-md-3 text-center">
                    <div class="bg-light p-4 rounded-3 h-100">
                        <i class="fas fa-award fa-3x text-warning mb-3"></i>
                        <h5>جودة عالية</h5>
                        <p class="text-muted">حاصلون على دروع وجوائز للكفاءة</p>
                    </div>
                </div>
                <div class="col-md-3 text-center">
                    <div class="bg-light p-4 rounded-3 h-100">
                        <i class="fas fa-globe fa-3x text-info mb-3"></i>
                        <h5>خدمة عالمية</h5>
                        <p class="text-muted">نخدم العملاء في جميع أنحاء العالم</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Online Presence -->
    <div class="row mb-5">
        <div class="col-lg-8 mx-auto">
            <div class="bg-saltus text-white p-5 rounded-3 text-center">
                <h3 class="mb-4">تواجدنا الرقمي</h3>
                <p class="lead mb-4">نحن متواجدون على جميع منصات التواصل الاجتماعي</p>
                <div class="d-flex justify-content-center gap-4">
                    <a href="#" class="text-white fs-2"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-white fs-2"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-white fs-2"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-white fs-2"><i class="fab fa-youtube"></i></a>
                    <a href="#" class="text-white fs-2"><i class="fab fa-tiktok"></i></a>
                    <a href="#" class="text-white fs-2"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Expansion Plans -->
    <div class="row">
        <div class="col-lg-10 mx-auto">
            <div class="text-center">
                <h3 class="text-saltus mb-4">خطط التوسع</h3>
                <p class="lead text-muted mb-4">نعمل على توسيع شبكة متاجرنا لتشمل المزيد من المواقع</p>
                
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center p-4">
                                <i class="fas fa-map-marked-alt fa-3x text-primary mb-3"></i>
                                <h5>فروع جديدة</h5>
                                <p class="text-muted">نخطط لافتتاح فروع جديدة في عمان وإربد والزرقاء</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center p-4">
                                <i class="fas fa-shipping-fast fa-3x text-success mb-3"></i>
                                <h5>توسيع التوصيل</h5>
                                <p class="text-muted">توسيع خدمات التوصيل لتشمل دول الخليج والشام</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body text-center p-4">
                                <i class="fas fa-mobile-alt fa-3x text-info mb-3"></i>
                                <h5>تطبيق الجوال</h5>
                                <p class="text-muted">قريباً تطبيق سالتوس للهواتف الذكية</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Contact CTA -->
    <div class="row mt-5">
        <div class="col-lg-8 mx-auto text-center">
            <div class="bg-light p-5 rounded-3">
                <h4 class="text-saltus mb-3">هل تريد أن تصبح شريكاً؟</h4>
                <p class="text-muted mb-4">انضم إلى شبكة متاجر سالتوس وكن جزءاً من قصة نجاحنا</p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="{{ route('contact') }}" class="btn btn-saltus btn-lg">تواصل معنا</a>
                    <a href="{{ route('about') }}" class="btn btn-outline-primary btn-lg">اعرف المزيد</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
