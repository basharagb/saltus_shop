@extends('vendor.layouts.dashboard')

@section('title', 'نظام السحب')
@section('page-title', 'نظام السحب والأرباح')

@section('content')
<div class="container-fluid">
    <!-- Balance Overview -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="stats-card">
                <div class="icon bg-success mx-auto mb-3">
                    <i class="fas fa-wallet"></i>
                </div>
                <div class="stats-value text-success">{{ number_format($balance['available_balance'], 2) }} ر.س</div>
                <div class="stats-label">الرصيد المتاح للسحب</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card">
                <div class="icon bg-primary mx-auto mb-3">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stats-value text-primary">{{ number_format($balance['total_sales'], 2) }} ر.س</div>
                <div class="stats-label">إجمالي المبيعات</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card">
                <div class="icon bg-warning mx-auto mb-3">
                    <i class="fas fa-percentage"></i>
                </div>
                <div class="stats-value text-warning">{{ number_format($balance['commission'], 2) }} ر.س</div>
                <div class="stats-label">العمولة المخصومة</div>
            </div>
        </div>
    </div>
    
    <!-- Withdrawal Request Form -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="stats-card">
                <h5 class="mb-4">طلب سحب جديد</h5>
                <form>
                    <div class="mb-3">
                        <label for="amount" class="form-label">المبلغ المطلوب سحبه</label>
                        <div class="input-group">
                            <input type="number" class="form-control" id="amount" 
                                   placeholder="0.00" max="{{ $balance['available_balance'] }}" step="0.01">
                            <span class="input-group-text">ر.س</span>
                        </div>
                        <small class="form-text text-muted">
                            الحد الأقصى: {{ number_format($balance['available_balance'], 2) }} ر.س
                        </small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="payment_method" class="form-label">طريقة الدفع</label>
                        <select class="form-select" id="payment_method">
                            <option value="">اختر طريقة الدفع</option>
                            <option value="bank_transfer">تحويل بنكي</option>
                            <option value="paypal">PayPal</option>
                            <option value="wallet">محفظة إلكترونية</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="account_details" class="form-label">تفاصيل الحساب</label>
                        <textarea class="form-control" id="account_details" rows="3" 
                                  placeholder="أدخل تفاصيل الحساب البنكي أو معلومات المحفظة"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label">ملاحظات إضافية</label>
                        <textarea class="form-control" id="notes" rows="2" 
                                  placeholder="أي ملاحظات إضافية (اختياري)"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-paper-plane me-2"></i>إرسال طلب السحب
                    </button>
                </form>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="stats-card">
                <h5 class="mb-4">معلومات مهمة</h5>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>شروط السحب:</strong>
                </div>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        الحد الأدنى للسحب: 100 ر.س
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        مدة المعالجة: 3-5 أيام عمل
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        رسوم التحويل: 2% من المبلغ
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        السحب متاح من الأحد إلى الخميس
                    </li>
                </ul>
                
                <div class="alert alert-warning mt-3">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>تنبيه:</strong> تأكد من صحة بيانات الحساب قبل الإرسال
                </div>
            </div>
        </div>
    </div>
    
    <!-- Withdrawal History -->
    <div class="row">
        <div class="col-12">
            <div class="stats-card">
                <h5 class="mb-4">سجل طلبات السحب</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>رقم الطلب</th>
                                <th>المبلغ</th>
                                <th>طريقة الدفع</th>
                                <th>الحالة</th>
                                <th>تاريخ الطلب</th>
                                <th>تاريخ التنفيذ</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Sample withdrawal requests -->
                            <tr>
                                <td><span class="fw-bold text-primary">#W001</span></td>
                                <td><span class="fw-bold text-success">1,500.00 ر.س</span></td>
                                <td><span class="badge bg-info">تحويل بنكي</span></td>
                                <td><span class="badge bg-success">مكتمل</span></td>
                                <td>2024/11/01</td>
                                <td>2024/11/05</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" title="عرض التفاصيل">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td><span class="fw-bold text-primary">#W002</span></td>
                                <td><span class="fw-bold text-success">750.00 ر.س</span></td>
                                <td><span class="badge bg-warning">PayPal</span></td>
                                <td><span class="badge bg-warning">قيد المراجعة</span></td>
                                <td>2024/11/06</td>
                                <td>-</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" title="عرض التفاصيل">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" title="إلغاء">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-history fa-2x mb-2"></i>
                                        <p>لا توجد طلبات سحب إضافية</p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Monthly Earnings Chart -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="stats-card">
                <h5 class="mb-4">الأرباح الشهرية</h5>
                <canvas id="earningsChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Earnings Chart
    const ctx = document.getElementById('earningsChart').getContext('2d');
    
    // Sample data - replace with actual data from controller
    const monthlyData = [
        { month: '2024-01', earnings: 2500 },
        { month: '2024-02', earnings: 3200 },
        { month: '2024-03', earnings: 2800 },
        { month: '2024-04', earnings: 4100 },
        { month: '2024-05', earnings: 3600 },
        { month: '2024-06', earnings: 4500 }
    ];
    
    const labels = monthlyData.map(item => {
        const date = new Date(item.month + '-01');
        return date.toLocaleDateString('ar-SA', { month: 'long', year: 'numeric' });
    });
    
    const data = monthlyData.map(item => item.earnings);
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'الأرباح الشهرية',
                data: data,
                backgroundColor: 'rgba(46, 204, 113, 0.8)',
                borderColor: '#2ecc71',
                borderWidth: 2,
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0,0,0,0.1)'
                    },
                    ticks: {
                        callback: function(value) {
                            return value.toLocaleString('ar-SA') + ' ر.س';
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
    
    // Form validation
    const form = document.querySelector('form');
    const amountInput = document.getElementById('amount');
    const maxAmount = {{ $balance['available_balance'] }};
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const amount = parseFloat(amountInput.value);
        
        if (amount < 100) {
            alert('الحد الأدنى للسحب هو 100 ر.س');
            return;
        }
        
        if (amount > maxAmount) {
            alert('المبلغ يتجاوز الرصيد المتاح');
            return;
        }
        
        // Submit form logic here
        alert('تم إرسال طلب السحب بنجاح');
    });
});
</script>
@endpush
