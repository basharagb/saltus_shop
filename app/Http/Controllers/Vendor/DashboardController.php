<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('vendor.auth');
    }

    public function index()
    {
        $vendor = auth()->user()->vendor;
        
        // Get statistics for the last 7 days
        $stats = $this->getDashboardStats($vendor->id);
        
        // Get chart data for the last 30 days
        $chartData = $this->getChartData($vendor->id);
        
        return view('vendor.dashboard.index', compact('stats', 'chartData'));
    }

    public function media()
    {
        return view('vendor.dashboard.media');
    }

    public function articles()
    {
        return view('vendor.dashboard.articles');
    }

    public function products()
    {
        $vendor = auth()->user()->vendor;
        $products = Product::where('vendor_id', $vendor->id)
                          ->with('images')
                          ->paginate(10);
        
        return view('vendor.dashboard.products', compact('products'));
    }

    public function orders()
    {
        $vendor = auth()->user()->vendor;
        $orders = Order::whereHas('items.product', function($query) use ($vendor) {
            $query->where('vendor_id', $vendor->id);
        })->with(['items.product', 'user'])->paginate(10);
        
        return view('vendor.dashboard.orders', compact('orders'));
    }

    public function withdrawal()
    {
        $vendor = auth()->user()->vendor;
        $balance = $this->getVendorBalance($vendor->id);
        
        return view('vendor.dashboard.withdrawal', compact('balance'));
    }

    public function coupons()
    {
        return view('vendor.dashboard.coupons');
    }

    public function storeVendors()
    {
        return view('vendor.dashboard.store-vendors');
    }

    public function customers()
    {
        $vendor = auth()->user()->vendor;
        $customers = DB::table('users')
            ->join('orders', 'users.id', '=', 'orders.user_id')
            ->join('order_items', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('products.vendor_id', $vendor->id)
            ->select('users.*')
            ->distinct()
            ->paginate(10);
            
        return view('vendor.dashboard.customers', compact('customers'));
    }

    public function reviews()
    {
        return view('vendor.dashboard.reviews');
    }

    public function refund()
    {
        return view('vendor.dashboard.refund');
    }

    public function reports()
    {
        $vendor = auth()->user()->vendor;
        $monthlyStats = $this->getMonthlyStats($vendor->id);
        
        return view('vendor.dashboard.reports', compact('monthlyStats'));
    }

    public function settings()
    {
        $vendor = auth()->user()->vendor;
        return view('vendor.dashboard.settings', compact('vendor'));
    }

    public function capability()
    {
        return view('vendor.dashboard.capability');
    }

    private function getDashboardStats($vendorId)
    {
        $startDate = Carbon::now()->subDays(7);
        
        // Gross sales in last 7 days
        $grossSales = OrderItem::join('products', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('products.vendor_id', $vendorId)
            ->where('orders.created_at', '>=', $startDate)
            ->sum(DB::raw('order_items.quantity * order_items.price'));

        // Commission in last 7 days (assuming 10% commission)
        $commission = $grossSales * 0.10;

        // Items sold in last 7 days
        $itemsSold = OrderItem::join('products', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('products.vendor_id', $vendorId)
            ->where('orders.created_at', '>=', $startDate)
            ->sum('order_items.quantity');

        // Orders received in last 7 days
        $ordersReceived = Order::whereHas('items.product', function($query) use ($vendorId) {
            $query->where('vendor_id', $vendorId);
        })->where('created_at', '>=', $startDate)->count();

        return [
            'gross_sales' => $grossSales,
            'commission' => $commission,
            'items_sold' => $itemsSold,
            'orders_received' => $ordersReceived
        ];
    }

    private function getChartData($vendorId)
    {
        $data = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $sales = OrderItem::join('products', 'order_items.product_id', '=', 'products.id')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->where('products.vendor_id', $vendorId)
                ->whereDate('orders.created_at', $date)
                ->sum(DB::raw('order_items.quantity * order_items.price'));
            
            $data[] = [
                'date' => $date->format('Y-m-d'),
                'sales' => $sales
            ];
        }
        
        return $data;
    }

    private function getVendorBalance($vendorId)
    {
        $totalSales = OrderItem::join('products', 'order_items.product_id', '=', 'products.id')
            ->where('products.vendor_id', $vendorId)
            ->sum(DB::raw('order_items.quantity * order_items.price'));
            
        $commission = $totalSales * 0.10; // 10% commission
        $balance = $totalSales - $commission;
        
        return [
            'total_sales' => $totalSales,
            'commission' => $commission,
            'available_balance' => $balance
        ];
    }

    private function getMonthlyStats($vendorId)
    {
        $stats = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $sales = OrderItem::join('products', 'order_items.product_id', '=', 'products.id')
                ->join('orders', 'order_items.order_id', '=', 'orders.id')
                ->where('products.vendor_id', $vendorId)
                ->whereYear('orders.created_at', $date->year)
                ->whereMonth('orders.created_at', $date->month)
                ->sum(DB::raw('order_items.quantity * order_items.price'));
            
            $stats[] = [
                'month' => $date->format('Y-m'),
                'sales' => $sales
            ];
        }
        
        return $stats;
    }
}
