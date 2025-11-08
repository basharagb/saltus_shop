@extends('vendor.layouts.dashboard')

@section('title', 'إدارة الطلبات')
@section('page-title', 'إدارة الطلبات')

@section('content')
<div class="container-fluid">
    <!-- Order Statistics -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card text-center">
                <div class="icon bg-warning mx-auto mb-3">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stats-value text-warning">{{ $orders->where('status', 'pending')->count() }}</div>
                <div class="stats-label">طلبات معلقة</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card text-center">
                <div class="icon bg-info mx-auto mb-3">
                    <i class="fas fa-truck"></i>
                </div>
                <div class="stats-value text-info">{{ $orders->where('status', 'processing')->count() }}</div>
                <div class="stats-label">قيد التنفيذ</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card text-center">
                <div class="icon bg-success mx-auto mb-3">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stats-value text-success">{{ $orders->where('status', 'completed')->count() }}</div>
                <div class="stats-label">مكتملة</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card text-center">
                <div class="icon bg-danger mx-auto mb-3">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="stats-value text-danger">{{ $orders->where('status', 'cancelled')->count() }}</div>
                <div class="stats-label">ملغية</div>
            </div>
        </div>
    </div>
    
    <!-- Orders Table -->
    <div class="row">
        <div class="col-12">
            <div class="stats-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="mb-0">قائمة الطلبات</h5>
                    <div class="d-flex gap-2">
                        <select class="form-select form-select-sm" style="width: auto;">
                            <option value="">جميع الحالات</option>
                            <option value="pending">معلقة</option>
                            <option value="processing">قيد التنفيذ</option>
                            <option value="completed">مكتملة</option>
                            <option value="cancelled">ملغية</option>
                        </select>
                        <input type="date" class="form-control form-control-sm" style="width: auto;">
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>رقم الطلب</th>
                                <th>العميل</th>
                                <th>المنتجات</th>
                                <th>المبلغ الإجمالي</th>
                                <th>الحالة</th>
                                <th>تاريخ الطلب</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                            <tr>
                                <td>
                                    <span class="fw-bold text-primary">#{{ $order->id }}</span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="user-avatar bg-primary rounded-circle d-flex align-items-center justify-content-center me-2" 
                                             style="width: 35px; height: 35px; font-size: 14px;">
                                            {{ substr($order->user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold">{{ $order->user->name }}</div>
                                            <small class="text-muted">{{ $order->user->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach($order->items as $item)
                                            @if($item->product->vendor_id === auth()->user()->vendor->id)
                                                <span class="badge bg-light text-dark border">
                                                    {{ $item->product->name_ar }} ({{ $item->quantity }})
                                                </span>
                                            @endif
                                        @endforeach
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-bold text-success">
                                        {{ number_format($order->items->where('product.vendor_id', auth()->user()->vendor->id)->sum(function($item) { return $item->quantity * $item->price; }), 2) }} ر.س
                                    </span>
                                </td>
                                <td>
                                    @switch($order->status)
                                        @case('pending')
                                            <span class="badge bg-warning">معلق</span>
                                            @break
                                        @case('processing')
                                            <span class="badge bg-info">قيد التنفيذ</span>
                                            @break
                                        @case('completed')
                                            <span class="badge bg-success">مكتمل</span>
                                            @break
                                        @case('cancelled')
                                            <span class="badge bg-danger">ملغي</span>
                                            @break
                                        @default
                                            <span class="badge bg-secondary">{{ $order->status }}</span>
                                    @endswitch
                                </td>
                                <td>
                                    <div>{{ $order->created_at->format('Y/m/d') }}</div>
                                    <small class="text-muted">{{ $order->created_at->format('H:i') }}</small>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-sm btn-outline-primary" title="عرض التفاصيل">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        @if($order->status === 'pending')
                                            <button type="button" class="btn btn-sm btn-outline-success" title="قبول الطلب">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        @endif
                                        @if($order->status === 'processing')
                                            <button type="button" class="btn btn-sm btn-outline-info" title="تحديث الحالة">
                                                <i class="fas fa-truck"></i>
                                            </button>
                                        @endif
                                        <button type="button" class="btn btn-sm btn-outline-secondary" title="طباعة">
                                            <i class="fas fa-print"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-shopping-cart fa-3x mb-3"></i>
                                        <h5>لا توجد طلبات</h5>
                                        <p>لم يتم استلام أي طلبات بعد</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                @if($orders->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $orders->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Recent Activity -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="stats-card">
                <h5 class="mb-3">آخر النشاطات</h5>
                <div class="timeline">
                    @foreach($orders->take(5) as $order)
                    <div class="timeline-item d-flex align-items-center mb-3">
                        <div class="timeline-marker bg-primary rounded-circle me-3" style="width: 10px; height: 10px;"></div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between">
                                <span>طلب جديد #{{ $order->id }} من {{ $order->user->name }}</span>
                                <small class="text-muted">{{ $order->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.timeline-item {
    position: relative;
}

.timeline-item:not(:last-child)::after {
    content: '';
    position: absolute;
    right: 14px;
    top: 20px;
    width: 2px;
    height: calc(100% + 10px);
    background-color: #e9ecef;
}

.user-avatar {
    color: white;
    font-weight: 600;
}

.badge {
    font-size: 0.75rem;
}
</style>
@endpush
