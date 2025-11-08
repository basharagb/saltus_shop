@extends('layouts.app')

@section('title', 'سياسة الإرجاع - متجر سالتوس')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="text-center mb-5">
                <h1 class="text-saltus">سياسة الإرجاع</h1>
                <p class="lead">نضمن لك استرداد أموالك بالكامل</p>
            </div>
            
            <div class="bg-light p-4 rounded mb-4">
                <h3 class="text-saltus mb-3">ضمان الاسترداد</h3>
                <p>في موقع متجر سالتوس نحن نضمن لك استرداد أموالك بالكامل في أحد الحالات التالية وخلال 72 ساعة عمل:</p>
            </div>
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="bg-saltus text-white p-4 rounded h-100">
                        <h4 class="mb-3">حالات الاسترداد</h4>
                        <div class="mb-3">
                            <h6>1. عدم مطابقة المنتج</h6>
                            <p class="mb-0">إذا كان المنتج الذي قمت باستلامه مخالفاً للمنتج الذي قمت بطلبه من موقعنا</p>
                        </div>
                        <div>
                            <h6>2. تلف المنتج</h6>
                            <p class="mb-0">إذا كان المنتج الذي قمت باستلامه تالف أو منتهي الصلاحية</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="bg-light p-4 rounded h-100">
                        <h4 class="text-saltus mb-3">شروط الإرجاع</h4>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-clock text-warning me-2"></i>خلال 72 ساعة عمل من الاستلام</li>
                            <li class="mb-2"><i class="fas fa-box text-info me-2"></i>المنتج في حالته الأصلية</li>
                            <li class="mb-2"><i class="fas fa-receipt text-success me-2"></i>وجود فاتورة الشراء</li>
                            <li class="mb-2"><i class="fas fa-camera text-primary me-2"></i>صور توضح حالة المنتج</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="alert alert-info">
                <h5><i class="fas fa-info-circle me-2"></i>كيفية طلب الإرجاع</h5>
                <ol>
                    <li>تواصل معنا خلال 72 ساعة من استلام المنتج</li>
                    <li>أرسل صور المنتج ورقم الطلب</li>
                    <li>سيتم مراجعة طلبك خلال 24 ساعة</li>
                    <li>في حالة الموافقة، سيتم استرداد المبلغ كاملاً</li>
                </ol>
            </div>
            
            <div class="text-center">
                <a href="{{ route('contact') }}" class="btn btn-saltus btn-lg me-3">طلب إرجاع</a>
                <a href="{{ route('home') }}" class="btn btn-outline-primary btn-lg">العودة للتسوق</a>
            </div>
        </div>
    </div>
</div>
@endsection
