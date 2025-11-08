@extends('layouts.app')

@section('title', 'سياسة الخصوصية - متجر سالتوس')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="text-center mb-5">
                <h1 class="text-saltus">سياسة الخصوصية</h1>
                <p class="lead">حماية خصوصيتك أولويتنا</p>
            </div>
            
            <div class="bg-light p-4 rounded mb-4">
                <p>في موقع متجر سالتوس ندرك أن خصوصية معلوماتك الشخصية هامة لك ولنا.</p>
                <p>لذلك نحن نقوم باتباع أعلى درجات السرية والأمان في الحفاظ على المعلومات الشخصية التي نتلقاها ونقوم بجمعها عند زيارتك متجر سالتوس.</p>
                <p>إذا كان لديك أي سؤال أو كان هناك أي مشكلة في سياسة استخدام البيانات الخاصة بنا الرجاء المراسلة من خلال صفحة الاتصال بنا.</p>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="bg-saltus text-white p-4 rounded h-100">
                        <h4 class="mb-3">التزامنا</h4>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-shield-alt me-2"></i>حماية بياناتك الشخصية</li>
                            <li class="mb-2"><i class="fas fa-lock me-2"></i>تشفير جميع المعاملات</li>
                            <li class="mb-2"><i class="fas fa-user-shield me-2"></i>عدم مشاركة معلوماتك مع أطراف ثالثة</li>
                            <li class="mb-2"><i class="fas fa-eye-slash me-2"></i>السرية التامة في التعامل</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="bg-light p-4 rounded h-100">
                        <h4 class="text-saltus mb-3">حقوقك</h4>
                        <ul class="list-unstyled">
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>الحق في معرفة البيانات المحفوظة</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>الحق في تعديل بياناتك</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>الحق في حذف حسابك</li>
                            <li class="mb-2"><i class="fas fa-check text-success me-2"></i>الحق في الاعتراض على المعالجة</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="{{ route('contact') }}" class="btn btn-saltus btn-lg">تواصل معنا للاستفسار</a>
            </div>
        </div>
    </div>
</div>
@endsection
