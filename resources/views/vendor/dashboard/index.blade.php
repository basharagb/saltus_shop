@extends('vendor.layouts.dashboard')

@section('title', 'لوحة التحكم الرئيسية')
@section('page-title', 'مرحباً بك في لوحة تحكم سالتوس')

@section('content')
<div class="container-fluid">
    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stats-card sales">
                <div class="icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="stats-value">{{ number_format($stats['gross_sales'], 0) }}</div>
                <div class="stats-label">إجمالي المبيعات في آخر 7 أيام</div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stats-card commission">
                <div class="icon">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <div class="stats-value">{{ number_format($stats['commission'], 0) }}</div>
                <div class="stats-label">العمولة في آخر 7 أيام</div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stats-card items">
                <div class="icon">
                    <i class="fas fa-box"></i>
                </div>
                <div class="stats-value">{{ $stats['items_sold'] }}</div>
                <div class="stats-label">عدد القطع المباعة في آخر 7 أيام</div>
            </div>
        </div>
        
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="stats-card orders">
                <div class="icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="stats-value">{{ $stats['orders_received'] }}</div>
                <div class="stats-label">الطلبات المستلمة في آخر 7 أيام</div>
            </div>
        </div>
    </div>
    
    <!-- Sales Chart -->
    <div class="row">
        <div class="col-12">
            <div class="chart-container">
                <h4 class="mb-4">مخطط المبيعات - آخر 30 يوم</h4>
                <canvas id="salesChart" height="100"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="stats-card">
                <h5 class="mb-3">إجراءات سريعة</h5>
                <div class="d-grid gap-2">
                    <a href="{{ route('vendor.products') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>إضافة منتج جديد
                    </a>
                    <a href="{{ route('vendor.orders') }}" class="btn btn-success">
                        <i class="fas fa-eye me-2"></i>عرض الطلبات
                    </a>
                    <a href="{{ route('vendor.reports') }}" class="btn btn-info">
                        <i class="fas fa-chart-bar me-2"></i>عرض التقارير
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="stats-card">
                <h5 class="mb-3">آخر النشاطات</h5>
                <div class="activity-list">
                    <div class="activity-item d-flex align-items-center mb-3">
                        <div class="activity-icon bg-success rounded-circle p-2 me-3">
                            <i class="fas fa-shopping-cart text-white"></i>
                        </div>
                        <div>
                            <div class="fw-bold">طلب جديد تم استلامه</div>
                            <small class="text-muted">منذ ساعتين</small>
                        </div>
                    </div>
                    
                    <div class="activity-item d-flex align-items-center mb-3">
                        <div class="activity-icon bg-primary rounded-circle p-2 me-3">
                            <i class="fas fa-box text-white"></i>
                        </div>
                        <div>
                            <div class="fw-bold">تم إضافة منتج جديد</div>
                            <small class="text-muted">منذ 4 ساعات</small>
                        </div>
                    </div>
                    
                    <div class="activity-item d-flex align-items-center">
                        <div class="activity-icon bg-warning rounded-circle p-2 me-3">
                            <i class="fas fa-star text-white"></i>
                        </div>
                        <div>
                            <div class="fw-bold">تقييم جديد من عميل</div>
                            <small class="text-muted">منذ يوم واحد</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sales Chart
    const ctx = document.getElementById('salesChart').getContext('2d');
    const chartData = @json($chartData);
    
    const labels = chartData.map(item => {
        const date = new Date(item.date);
        return date.toLocaleDateString('ar-SA', { month: 'short', day: 'numeric' });
    });
    
    const data = chartData.map(item => item.sales);
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'المبيعات',
                data: data,
                borderColor: '#3498db',
                backgroundColor: 'rgba(52, 152, 219, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#3498db',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 6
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
                        color: 'rgba(0,0,0,0.1)'
                    }
                }
            },
            elements: {
                point: {
                    hoverRadius: 8
                }
            }
        }
    });
});
</script>
@endpush
