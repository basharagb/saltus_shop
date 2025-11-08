@extends('layouts.app')

@section('title', 'نبذة عنا - متجر سالتوس')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="text-center mb-5">
                <img src="{{ asset('images/brand/logo.png') }}" alt="سالتوس" style="height: 80px;" class="mb-3">
                <h1 class="text-saltus">نبذة عن متجر سالتوس</h1>
                <p class="lead">رواد التسوق الإلكتروني منذ عام 2015</p>
            </div>
            
            <div class="bg-light p-4 rounded mb-4">
                <h3 class="text-saltus mb-3">من نحن</h3>
                <p>نحن في متجر سالتوس نسعى دائماً لبناء ثقة حقيقية بين متجرنا والعميل ونعمل على ذلك على مدار الساعة ومن خلال التطوير والتحديث المستمر ونحن محترفين في عالم التسوق الإلكتروني حيثُ أننا بدأنا العمل الحقيقي منذ عام 2015 وكنا رواد في هذا المجال ونحن من أوائل الحاصلين على موافقات وتراخيص من المؤسسة العامة للغذاء والدواء لإجازة تداول منتجاتنا محلياً وعالمياً.</p>
            </div>
            
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="bg-saltus text-white p-4 rounded h-100">
                        <h4 class="mb-3">أهدافنا</h4>
                        <ol class="list-unstyled">
                            <li class="mb-3">
                                <strong>1. تسهيل عملية الحصول على المنتجات والخدمات</strong>
                                <br><small>للعميل في أي قارة أو دولة في العالم</small>
                            </li>
                            <li class="mb-3">
                                <strong>2. الوصول للعميل بالطرق السليمة والصحيحة</strong>
                                <br><small>لإطلاعه على أحدث المنتجات والخدمات لدى متجر سالتوس</small>
                            </li>
                            <li class="mb-3">
                                <strong>3. التواجد في كل مكان</strong>
                                <br><small>على جميع منصات التواصل الاجتماعي</small>
                            </li>
                        </ol>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="bg-light p-4 rounded h-100">
                        <h4 class="text-saltus mb-3">مميزاتنا</h4>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>شركة أردنية بامتياز</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>حاصلة على التراخيص اللازمة للاحتراف والعمل في مجال البيع والتسويق الإلكتروني</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>لدينا الكثير من المنتجات الحاصلة على ترخيص وموافقة من المؤسسة العامة للغذاء والدواء</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>حاصلين على دروع وجوائز تدل على كفاءة منتجاتنا</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>إرضاء العميل وتفهم متطلبات العميل أحد أساسيات العمل لدينا</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>نسعى دائماً لتوفير جميع طرق الشحن والتوصيل وطرق الدفع لتسهيل العملية على عميلنا</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="text-center">
                <h3 class="text-saltus mb-3">رؤيتنا</h3>
                <p class="lead">أن نكون الخيار الأول للعملاء في عالم التسوق الإلكتروني من خلال تقديم منتجات عالية الجودة وخدمة عملاء متميزة.</p>
                
                <div class="mt-4">
                    <a href="{{ route('contact') }}" class="btn btn-saltus btn-lg me-3">تواصل معنا</a>
                    <a href="{{ route('home') }}" class="btn btn-outline-primary btn-lg">العودة للرئيسية</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
