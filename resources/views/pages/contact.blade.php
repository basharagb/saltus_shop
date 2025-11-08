@extends('layouts.app')

@section('title', 'تواصل معنا - متجر سالتوس')

@section('content')
<div class="container py-5">
    <!-- Page Header -->
    <div class="text-center mb-5">
        <h1 class="text-saltus mb-3">تواصل معنا</h1>
        <p class="lead">نحن هنا لمساعدتك، تواصل معنا في أي وقت</p>
    </div>
    
    <div class="row">
        <!-- Contact Form -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-lg">
                <div class="card-body p-5">
                    <h3 class="text-saltus mb-4">أرسل لنا رسالة</h3>
                    <form>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">الاسم الكامل</label>
                                <input type="text" class="form-control" id="name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">البريد الإلكتروني</label>
                                <input type="email" class="form-control" id="email" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">رقم الهاتف</label>
                                <input type="tel" class="form-control" id="phone">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="subject" class="form-label">الموضوع</label>
                                <select class="form-select" id="subject">
                                    <option value="">اختر الموضوع</option>
                                    <option value="order">استفسار عن طلب</option>
                                    <option value="product">استفسار عن منتج</option>
                                    <option value="complaint">شكوى</option>
                                    <option value="suggestion">اقتراح</option>
                                    <option value="partnership">شراكة</option>
                                    <option value="other">أخرى</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">الرسالة</label>
                            <textarea class="form-control" id="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-saltus btn-lg">إرسال الرسالة</button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Contact Info -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-lg h-100">
                <div class="card-body p-4">
                    <h4 class="text-saltus mb-4">معلومات التواصل</h4>
                    
                    <div class="mb-4">
                        <h6><i class="fas fa-map-marker-alt text-danger me-2"></i>العنوان</h6>
                        <p class="text-muted">عمان، الأردن</p>
                    </div>
                    
                    <div class="mb-4">
                        <h6><i class="fas fa-phone text-success me-2"></i>الهاتف</h6>
                        <p class="text-muted">+962 XX XXX XXXX</p>
                    </div>
                    
                    <div class="mb-4">
                        <h6><i class="fas fa-envelope text-primary me-2"></i>البريد الإلكتروني</h6>
                        <p class="text-muted">info@shopsaltus.com</p>
                    </div>
                    
                    <div class="mb-4">
                        <h6><i class="fas fa-clock text-warning me-2"></i>أوقات العمل</h6>
                        <p class="text-muted small">
                            السبت - الخميس: 9:00 ص - 9:00 م<br>
                            الجمعة: 2:00 م - 9:00 م
                        </p>
                    </div>
                    
                    <div class="mb-4">
                        <h6><i class="fas fa-headset text-info me-2"></i>خدمة العملاء</h6>
                        <p class="text-muted">متاحة 24/7</p>
                    </div>
                    
                    <div>
                        <h6 class="mb-3">تابعنا على</h6>
                        <div class="d-flex gap-3">
                            <a href="#" class="text-primary fs-4"><i class="fab fa-facebook"></i></a>
                            <a href="#" class="text-danger fs-4"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="text-info fs-4"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="text-success fs-4"><i class="fab fa-whatsapp"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- FAQ Section -->
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="text-center text-saltus mb-4">الأسئلة الشائعة</h3>
            <div class="accordion" id="faqAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="faq1">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1">
                            كيف يمكنني تتبع طلبي؟
                        </button>
                    </h2>
                    <div id="collapse1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            يمكنك تتبع طلبك من خلال صفحة "الطلبات" في حسابك، أو عبر الرابط المرسل في رسالة التأكيد.
                        </div>
                    </div>
                </div>
                
                <div class="accordion-item">
                    <h2 class="accordion-header" id="faq2">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2">
                            ما هي مدة التوصيل؟
                        </button>
                    </h2>
                    <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            التوصيل داخل عمان خلال 24-48 ساعة، وباقي المحافظات خلال 2-3 أيام عمل.
                        </div>
                    </div>
                </div>
                
                <div class="accordion-item">
                    <h2 class="accordion-header" id="faq3">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3">
                            هل يمكنني إرجاع المنتج؟
                        </button>
                    </h2>
                    <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            نعم، يمكنك إرجاع المنتج خلال 72 ساعة من الاستلام في حالة وجود عيب أو عدم مطابقة.
                        </div>
                    </div>
                </div>
                
                <div class="accordion-item">
                    <h2 class="accordion-header" id="faq4">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4">
                            هل منتجاتكم مرخصة؟
                        </button>
                    </h2>
                    <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body">
                            نعم، جميع منتجاتنا مرخصة ومعتمدة من المؤسسة العامة للغذاء والدواء الأردنية.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
