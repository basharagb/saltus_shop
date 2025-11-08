@extends('vendor.layouts.dashboard')

@section('title', 'إدارة المنتجات')
@section('page-title', 'إدارة المنتجات')

@section('content')
<div class="container-fluid">
    <!-- Action Buttons -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="stats-card">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">منتجاتي</h5>
                    <button class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>إضافة منتج جديد
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Products Table -->
    <div class="row">
        <div class="col-12">
            <div class="stats-card">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>الصورة</th>
                                <th>اسم المنتج</th>
                                <th>الفئة</th>
                                <th>السعر</th>
                                <th>المخزون</th>
                                <th>الحالة</th>
                                <th>تاريخ الإضافة</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                            <tr>
                                <td>
                                    @if($product->images->count() > 0)
                                        <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                                             alt="{{ $product->name_ar }}" 
                                             class="img-thumbnail" 
                                             style="width: 50px; height: 50px; object-fit: cover;">
                                    @else
                                        <div class="bg-light d-flex align-items-center justify-content-center" 
                                             style="width: 50px; height: 50px; border-radius: 8px;">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $product->name_ar }}</div>
                                    <small class="text-muted">{{ Str::limit($product->description_ar, 50) }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $product->category->name_ar ?? 'غير محدد' }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold text-success">{{ number_format($product->price, 2) }} ر.س</span>
                                </td>
                                <td>
                                    @if($product->stock_quantity > 10)
                                        <span class="badge bg-success">{{ $product->stock_quantity }}</span>
                                    @elseif($product->stock_quantity > 0)
                                        <span class="badge bg-warning">{{ $product->stock_quantity }}</span>
                                    @else
                                        <span class="badge bg-danger">نفد المخزون</span>
                                    @endif
                                </td>
                                <td>
                                    @if($product->status === 'active')
                                        <span class="badge bg-success">نشط</span>
                                    @else
                                        <span class="badge bg-secondary">غير نشط</span>
                                    @endif
                                </td>
                                <td>
                                    <small class="text-muted">{{ $product->created_at->format('Y/m/d') }}</small>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button type="button" class="btn btn-sm btn-outline-primary" title="تعديل">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-info" title="عرض">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger" title="حذف">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-box fa-3x mb-3"></i>
                                        <h5>لا توجد منتجات</h5>
                                        <p>ابدأ بإضافة منتجك الأول</p>
                                        <button class="btn btn-primary">
                                            <i class="fas fa-plus me-2"></i>إضافة منتج
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                @if($products->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $products->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Product Statistics -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="stats-card text-center">
                <div class="stats-value text-primary">{{ $products->total() }}</div>
                <div class="stats-label">إجمالي المنتجات</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card text-center">
                <div class="stats-value text-success">{{ $products->where('status', 'active')->count() }}</div>
                <div class="stats-label">المنتجات النشطة</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card text-center">
                <div class="stats-value text-warning">{{ $products->where('stock_quantity', '<=', 10)->where('stock_quantity', '>', 0)->count() }}</div>
                <div class="stats-label">مخزون منخفض</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card text-center">
                <div class="stats-value text-danger">{{ $products->where('stock_quantity', 0)->count() }}</div>
                <div class="stats-label">نفد المخزون</div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.table th {
    border-top: none;
    font-weight: 600;
    color: #2c3e50;
}

.btn-group .btn {
    border-radius: 6px !important;
    margin: 0 2px;
}

.img-thumbnail {
    border: 2px solid #e9ecef;
}
</style>
@endpush
