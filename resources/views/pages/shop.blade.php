@extends('layouts.app')

@section('title', 'المتجر - متجر سالتوس')

@section('content')
<div class="container py-5">
    <!-- Page Header -->
    <div class="text-center mb-5">
        <h1 class="text-saltus mb-3">متجر سالتوس</h1>
        <p class="lead">اكتشف مجموعتنا الواسعة من المنتجات الطبيعية والأجهزة عالية الجودة</p>
    </div>
    
    <!-- Categories Filter -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <button class="btn btn-saltus active">جميع المنتجات</button>
                <button class="btn btn-outline-primary">منتجات طبيعية</button>
                <button class="btn btn-outline-success">أجهزة</button>
                <button class="btn btn-outline-info">مكس</button>
            </div>
        </div>
    </div>
    
    <!-- Products Grid -->
    <div class="row g-4">
        <!-- Product 1 -->
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="product-card-modern position-relative">
                <div class="product-image-container position-relative overflow-hidden" style="height: 250px; background: #f8f9fa; border-radius: 15px;">
                    <span class="badge bg-success position-absolute" style="top: 10px; right: 10px; z-index: 2;">جديد</span>
                    <img src="{{ asset('images/products/1-1.jpeg') }}" class="w-100 h-100" alt="رويال سالتوس المطور للتنحيف" style="object-fit: cover; border-radius: 15px;">
                    <div class="product-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background: rgba(0,0,0,0.1); opacity: 0; transition: all 0.3s;">
                        <div class="btn-group">
                            <button class="btn btn-light btn-sm me-2" title="إضافة للمقارنة"><i class="fas fa-exchange-alt"></i></button>
                            <button class="btn btn-light btn-sm" title="عرض سريع"><i class="fas fa-eye"></i></button>
                        </div>
                    </div>
                </div>
                <div class="product-info mt-3">
                    <h6 class="fw-bold mb-1">رويال سالتوس المطور للتنحيف</h6>
                    <p class="text-muted small mb-2">منتج طبيعي آمن وفعال للتنحيف</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-bold text-dark fs-5">15 د.أ</span>
                        </div>
                        <div class="product-actions">
                            <button class="btn btn-outline-secondary btn-sm me-1" title="إضافة للمفضلة"><i class="fas fa-heart"></i></button>
                            <button class="btn btn-primary btn-sm" title="إضافة للسلة"><i class="fas fa-cart-plus"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Product 2 -->
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="product-card-modern position-relative">
                <div class="product-image-container position-relative overflow-hidden" style="height: 250px; background: #f8f9fa; border-radius: 15px;">
                    <span class="badge bg-info position-absolute" style="top: 10px; right: 10px; z-index: 2;">مميز</span>
                    <img src="{{ asset('images/products/1-3-1.jpg') }}" class="w-100 h-100" alt="جنسنغ سالتوس المطور للتسمين" style="object-fit: cover; border-radius: 15px;">
                    <div class="product-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background: rgba(0,0,0,0.1); opacity: 0; transition: all 0.3s;">
                        <div class="btn-group">
                            <button class="btn btn-light btn-sm me-2" title="إضافة للمقارنة"><i class="fas fa-exchange-alt"></i></button>
                            <button class="btn btn-light btn-sm" title="عرض سريع"><i class="fas fa-eye"></i></button>
                        </div>
                    </div>
                </div>
                <div class="product-info mt-3">
                    <h6 class="fw-bold mb-1">جنسنغ سالتوس المطور للتسمين</h6>
                    <p class="text-muted small mb-2">منتج طبيعي لزيادة الوزن بشكل صحي</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-bold text-dark fs-5">15 د.أ</span>
                        </div>
                        <div class="product-actions">
                            <button class="btn btn-outline-secondary btn-sm me-1" title="إضافة للمفضلة"><i class="fas fa-heart"></i></button>
                            <button class="btn btn-primary btn-sm" title="إضافة للسلة"><i class="fas fa-cart-plus"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Product 3 -->
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="product-card-modern position-relative">
                <div class="product-image-container position-relative overflow-hidden" style="height: 250px; background: #f8f9fa; border-radius: 15px;">
                    <span class="badge bg-warning position-absolute" style="top: 10px; right: 10px; z-index: 2;">عرض</span>
                    <img src="{{ asset('images/products/1-5-1.jpg') }}" class="w-100 h-100" alt="حفارة كوسا ومحاشي" style="object-fit: cover; border-radius: 15px;">
                    <div class="product-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background: rgba(0,0,0,0.1); opacity: 0; transition: all 0.3s;">
                        <div class="btn-group">
                            <button class="btn btn-light btn-sm me-2" title="إضافة للمقارنة"><i class="fas fa-exchange-alt"></i></button>
                            <button class="btn btn-light btn-sm" title="عرض سريع"><i class="fas fa-eye"></i></button>
                        </div>
                    </div>
                </div>
                <div class="product-info mt-3">
                    <h6 class="fw-bold mb-1">حفارة كوسا ومحاشي 4 رؤوس</h6>
                    <p class="text-muted small mb-2">أداة مطبخ عملية ومفيدة</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-bold text-dark fs-5">5 د.أ</span>
                        </div>
                        <div class="product-actions">
                            <button class="btn btn-outline-secondary btn-sm me-1" title="إضافة للمفضلة"><i class="fas fa-heart"></i></button>
                            <button class="btn btn-primary btn-sm" title="إضافة للسلة"><i class="fas fa-cart-plus"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Product 4 -->
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="product-card-modern position-relative">
                <div class="product-image-container position-relative overflow-hidden" style="height: 250px; background: #f8f9fa; border-radius: 15px;">
                    <img src="{{ asset('images/products/1-7-2.jpg') }}" class="w-100 h-100" alt="عصارة الفواكه" style="object-fit: cover; border-radius: 15px;">
                    <div class="product-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background: rgba(0,0,0,0.1); opacity: 0; transition: all 0.3s;">
                        <div class="btn-group">
                            <button class="btn btn-light btn-sm me-2" title="إضافة للمقارنة"><i class="fas fa-exchange-alt"></i></button>
                            <button class="btn btn-light btn-sm" title="عرض سريع"><i class="fas fa-eye"></i></button>
                        </div>
                    </div>
                </div>
                <div class="product-info mt-3">
                    <h6 class="fw-bold mb-1">عصارة الفواكه</h6>
                    <p class="text-muted small mb-2">جهاز عصر الفواكه الطبيعية</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-bold text-dark fs-5">7 د.أ</span>
                        </div>
                        <div class="product-actions">
                            <button class="btn btn-outline-secondary btn-sm me-1" title="إضافة للمفضلة"><i class="fas fa-heart"></i></button>
                            <button class="btn btn-primary btn-sm" title="إضافة للسلة"><i class="fas fa-cart-plus"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Product 5 -->
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="product-card-modern position-relative">
                <div class="product-image-container position-relative overflow-hidden" style="height: 250px; background: #f8f9fa; border-radius: 15px;">
                    <span class="badge bg-primary position-absolute" style="top: 10px; right: 10px; z-index: 2;">تعليمي</span>
                    <img src="{{ asset('images/products/1-8-1.jpg') }}" class="w-100 h-100" alt="فلاش الطفل المسلم" style="object-fit: cover; border-radius: 15px;">
                    <div class="product-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background: rgba(0,0,0,0.1); opacity: 0; transition: all 0.3s;">
                        <div class="btn-group">
                            <button class="btn btn-light btn-sm me-2" title="إضافة للمقارنة"><i class="fas fa-exchange-alt"></i></button>
                            <button class="btn btn-light btn-sm" title="عرض سريع"><i class="fas fa-eye"></i></button>
                        </div>
                    </div>
                </div>
                <div class="product-info mt-3">
                    <h6 class="fw-bold mb-1">فلاش الطفل المسلم 64 جيجا</h6>
                    <p class="text-muted small mb-2">محتوى تعليمي إسلامي للأطفال</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-bold text-dark fs-5">9 د.أ</span>
                        </div>
                        <div class="product-actions">
                            <button class="btn btn-outline-secondary btn-sm me-1" title="إضافة للمفضلة"><i class="fas fa-heart"></i></button>
                            <button class="btn btn-primary btn-sm" title="إضافة للسلة"><i class="fas fa-cart-plus"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Product 6 -->
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="product-card-modern position-relative">
                <div class="product-image-container position-relative overflow-hidden" style="height: 250px; background: #f8f9fa; border-radius: 15px;">
                    <img src="{{ asset('images/products/1-15-1.jpg') }}" class="w-100 h-100" alt="جهاز مساج صغير" style="object-fit: cover; border-radius: 15px;">
                    <div class="product-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background: rgba(0,0,0,0.1); opacity: 0; transition: all 0.3s;">
                        <div class="btn-group">
                            <button class="btn btn-light btn-sm me-2" title="إضافة للمقارنة"><i class="fas fa-exchange-alt"></i></button>
                            <button class="btn btn-light btn-sm" title="عرض سريع"><i class="fas fa-eye"></i></button>
                        </div>
                    </div>
                </div>
                <div class="product-info mt-3">
                    <h6 class="fw-bold mb-1">Mini Massage Stick</h6>
                    <p class="text-muted small mb-2">جهاز مساج صغير ومحمول</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-bold text-dark fs-5">5 د.أ</span>
                        </div>
                        <div class="product-actions">
                            <button class="btn btn-outline-secondary btn-sm me-1" title="إضافة للمفضلة"><i class="fas fa-heart"></i></button>
                            <button class="btn btn-primary btn-sm" title="إضافة للسلة"><i class="fas fa-cart-plus"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Product 7 -->
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="product-card-modern position-relative">
                <div class="product-image-container position-relative overflow-hidden" style="height: 250px; background: #f8f9fa; border-radius: 15px;">
                    <span class="badge bg-danger position-absolute" style="top: 10px; right: 10px; z-index: 2;">صحي</span>
                    <img src="{{ asset('images/products/1-17-1.jpg') }}" class="w-100 h-100" alt="جهاز شفط سوائل الأنف" style="object-fit: cover; border-radius: 15px;">
                    <div class="product-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background: rgba(0,0,0,0.1); opacity: 0; transition: all 0.3s;">
                        <div class="btn-group">
                            <button class="btn btn-light btn-sm me-2" title="إضافة للمقارنة"><i class="fas fa-exchange-alt"></i></button>
                            <button class="btn btn-light btn-sm" title="عرض سريع"><i class="fas fa-eye"></i></button>
                        </div>
                    </div>
                </div>
                <div class="product-info mt-3">
                    <h6 class="fw-bold mb-1">جهاز شفط سوائل الأنف</h6>
                    <p class="text-muted small mb-2">جهاز طبي آمن للأطفال</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-bold text-dark fs-5">7 د.أ</span>
                        </div>
                        <div class="product-actions">
                            <button class="btn btn-outline-secondary btn-sm me-1" title="إضافة للمفضلة"><i class="fas fa-heart"></i></button>
                            <button class="btn btn-primary btn-sm" title="إضافة للسلة"><i class="fas fa-cart-plus"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Product 8 -->
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="product-card-modern position-relative">
                <div class="product-image-container position-relative overflow-hidden" style="height: 250px; background: #f8f9fa; border-radius: 15px;">
                    <img src="{{ asset('images/products/1-19-1.jpg') }}" class="w-100 h-100" alt="أداة تصغير وتقويم الأنف" style="object-fit: cover; border-radius: 15px;">
                    <div class="product-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center" style="background: rgba(0,0,0,0.1); opacity: 0; transition: all 0.3s;">
                        <div class="btn-group">
                            <button class="btn btn-light btn-sm me-2" title="إضافة للمقارنة"><i class="fas fa-exchange-alt"></i></button>
                            <button class="btn btn-light btn-sm" title="عرض سريع"><i class="fas fa-eye"></i></button>
                        </div>
                    </div>
                </div>
                <div class="product-info mt-3">
                    <h6 class="fw-bold mb-1">أداة تصغير وتقويم الأنف</h6>
                    <p class="text-muted small mb-2">أداة تجميلية آمنة وفعالة</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <span class="fw-bold text-dark fs-5">5 د.أ</span>
                        </div>
                        <div class="product-actions">
                            <button class="btn btn-outline-secondary btn-sm me-1" title="إضافة للمفضلة"><i class="fas fa-heart"></i></button>
                            <button class="btn btn-primary btn-sm" title="إضافة للسلة"><i class="fas fa-cart-plus"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Pagination -->
    <div class="row mt-5">
        <div class="col-12">
            <nav aria-label="صفحات المنتجات">
                <ul class="pagination justify-content-center">
                    <li class="page-item disabled">
                        <a class="page-link" href="#" tabindex="-1">السابق</a>
                    </li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item">
                        <a class="page-link" href="#">التالي</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
</div>
@endsection
