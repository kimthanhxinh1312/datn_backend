<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductComment;
use App\Models\ProductReview;
use App\Models\OrderItem;
use App\Models\Promotion;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashBoardController extends Controller
{
    public function index()
    {
        // ========== 1. THỐNG KÊ ĐÁNH GIÁ ==========
        $ratingStats = ProductReview::select(DB::raw('rating, COUNT(*) as count'))
            ->groupBy('rating')
            ->orderBy('rating', 'asc')
            ->get();

        $ratingLabels = [1, 2, 3, 4, 5];
        $ratingCounts = [0, 0, 0, 0, 0];

        foreach ($ratingStats as $stat) {
            if ($stat->rating >= 1 && $stat->rating <= 5) {
                $ratingCounts[$stat->rating - 1] = $stat->count;
            }
        }

        // Top 10 sản phẩm được đánh giá trung bình sao cao nhất
        $topRatedProducts = ProductReview::select('product_id', DB::raw('AVG(rating) as average_rating'))
            ->groupBy('product_id')
            ->orderBy('average_rating', 'desc')
            ->take(10)
            ->with('product')
            ->get();

        // Top 10 sản phẩm bán chạy nhất
        $topSellingProducts = OrderItem::select('product_id', DB::raw('SUM(quantity) as total_sold'))
            ->with('product')
            ->groupBy('product_id')
            ->orderBy('total_sold', 'desc')
            ->take(10)
            ->get();

        $topSellingChartData = $topSellingProducts->map(function ($item) {
            return [
                'name' => $item->product->name ?? 'Không xác định',
                'total_sold' => $item->total_sold,
            ];
        });

        // ========== 2. THỐNG KÊ DOANH THU (CHỈ TÍNH KHI ĐƠN HÀNG HOÀN THÀNH) ==========
        
        // 2.1. Tổng doanh thu toàn thời gian
        // CHỈ tính đơn có status = COMPLETED (6) và payment_status = COMPLETED (2)
        $totalRevenue = Order::where('status', Order::STATUS_COMPLETED)
            ->where('payment_status', Order::PAYMENT_COMPLETED)
            ->sum('final_amount');

        // 2.2. Doanh thu hôm nay (tính theo ngày HOÀN THÀNH đơn - dùng updated_at)
        // SỬA: Dùng updated_at thay vì created_at, thêm điều kiện status = COMPLETED
        $todayRevenue = Order::whereDate('updated_at', Carbon::today())
            ->where('status', Order::STATUS_COMPLETED)
            ->where('payment_status', Order::PAYMENT_COMPLETED)
            ->sum('final_amount');

        // 2.3. Đơn hàng mới cần xử lý (status = PENDING = 1)
        $newOrders = Order::where('status', Order::STATUS_PENDING)->count();

        // ========== 3. BIỂU ĐỒ DOANH THU (THEO NGÀY HOÀN THÀNH) ==========
        // SỬA: Dùng updated_at (ngày hoàn thành) thay vì created_at (ngày tạo)
        $fromDate = Carbon::now()->subDays(365)->startOfDay();
        $toDate = Carbon::now()->endOfDay();

        // Lấy các đơn hàng đã hoàn thành và đã thanh toán trong 1 năm qua
        $orders = Order::whereBetween('updated_at', [$fromDate, $toDate])
            ->where('status', Order::STATUS_COMPLETED)
            ->where('payment_status', Order::PAYMENT_COMPLETED)
            ->orderBy('updated_at', 'ASC')
            ->get(['final_amount', 'updated_at']);

        // Nhóm các đơn hàng theo ngày hoàn thành và tính tổng doanh thu
        $chartData = $orders->groupBy(function ($order) {
            return $order->updated_at->format('Y-m-d');
        })->map(function ($orders, $date) {
            return [
                'created_at' => $date,
                'final_amount' => $orders->sum('final_amount')
            ];
        })->values();

        // Nếu không có dữ liệu, trả về mảng rỗng
        if ($chartData->isEmpty()) {
            $chartData = collect([]);
        }

        // ========== 4. THỐNG KÊ TRẠNG THÁI ĐƠN HÀNG ==========
        $orderStatusCounts = Order::select('status', DB::raw('count(*) as count'))
            ->whereBetween('created_at', [Carbon::now()->subDays(365), Carbon::now()])
            ->groupBy('status')
            ->orderBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $orderStatusData = [
            ['label' => 'Chờ xử lý', 'value' => $orderStatusCounts[Order::STATUS_PENDING] ?? 0],
            ['label' => 'Xác nhận', 'value' => $orderStatusCounts[Order::STATUS_CONFIRM] ?? 0],
            ['label' => 'Đang xử lí', 'value' => $orderStatusCounts[Order::STATUS_PROCESSING] ?? 0],
            ['label' => 'Đang giao', 'value' => $orderStatusCounts[Order::STATUS_SHIPPED] ?? 0],
            ['label' => 'Đã giao', 'value' => $orderStatusCounts[Order::STATUS_SHIPPEDS] ?? 0],
            ['label' => 'Hoàn thành', 'value' => $orderStatusCounts[Order::STATUS_COMPLETED] ?? 0],
            ['label' => 'Đã hủy', 'value' => $orderStatusCounts[Order::STATUS_CANCELLED] ?? 0],
            ['label' => 'Hoàn tiền', 'value' => $orderStatusCounts[Order::STATUS_REFUNDED] ?? 0]
        ];

        // ========== 5. THỐNG KÊ MÃ GIẢM GIÁ ==========
        $totalCoupons = Promotion::count();
        $activeCoupons = Promotion::where('status', 'active')->count();
        $inactiveCoupons = $totalCoupons - $activeCoupons;
        
        // Top 5 mã giảm giá được sử dụng nhiều nhất
        $topCoupons = Promotion::select('code', 'used_count')
            ->orderBy('used_count', 'desc')
            ->limit(5)
            ->get();

        return view('backend.dashboard.home', compact(
            'ratingLabels',
            'ratingCounts',
            'topRatedProducts',
            'totalRevenue',
            'todayRevenue',
            'chartData',
            'orderStatusData',
            'totalCoupons',
            'activeCoupons',
            'inactiveCoupons',
            'topCoupons',
            'topSellingChartData',
            'newOrders'
        ));
    }

    /**
     * API: Lọc doanh thu theo khoảng ngày tùy chỉnh (từ form datepicker)
     * SỬA: Dùng updated_at thay vì created_at
     */
    public function filterSalesData(Request $request)
    {
        $data = $request->all();
        $fromDate = $data['fromDate'];
        $toDate = $data['toDate'];

        // Lấy các đơn hàng đã hoàn thành và đã thanh toán, nhóm theo ngày HOÀN THÀNH
        $get = Order::whereBetween('updated_at', [$fromDate, $toDate])
            ->where('status', Order::STATUS_COMPLETED)
            ->where('payment_status', Order::PAYMENT_COMPLETED)
            ->selectRaw('SUM(final_amount) as total_amount, DATE(updated_at) as order_date')
            ->groupBy('order_date')
            ->orderBy('order_date', 'ASC')
            ->get();

        $chart_data = [];
        foreach ($get as $value) {
            $chart_data[] = array(
                'final_amount' => $value->total_amount,
                'created_at' => $value->order_date,
            );
        }

        return response()->json($chart_data);
    }

    /**
     * API: Lọc doanh thu theo select (7 ngày, tháng này, tháng trước, 365 ngày)
     * SỬA: Dùng updated_at thay vì created_at
     */
    public function selectSalesData(Request $request)
    {
        $data = $request->all();
        $dauthangnay = Carbon::now()->startOfMonth();
        $dauthangtruoc = Carbon::now()->subMonth()->startOfMonth();
        $cuoithangtruoc = Carbon::now()->subMonth()->endOfMonth();
        $sub7days = Carbon::now()->subDays(7);
        $sub365days = Carbon::now()->subDays(365);

        $get = null;

        if ($data['dashboard_value'] == '7ngay') {
            $get = Order::where('updated_at', '>=', $sub7days)
                ->where('status', Order::STATUS_COMPLETED)
                ->where('payment_status', Order::PAYMENT_COMPLETED)
                ->selectRaw('SUM(final_amount) as total_amount, DATE(updated_at) as order_date')
                ->groupBy('order_date')
                ->orderBy('order_date', 'ASC')
                ->get();
        } elseif ($data['dashboard_value'] == 'thangtruoc') {
            $get = Order::whereBetween('updated_at', [$dauthangtruoc, $cuoithangtruoc])
                ->where('status', Order::STATUS_COMPLETED)
                ->where('payment_status', Order::PAYMENT_COMPLETED)
                ->selectRaw('SUM(final_amount) as total_amount, DATE(updated_at) as order_date')
                ->groupBy('order_date')
                ->orderBy('order_date', 'ASC')
                ->get();
        } elseif ($data['dashboard_value'] == 'thangnay') {
            $get = Order::where('updated_at', '>=', $dauthangnay)
                ->where('status', Order::STATUS_COMPLETED)
                ->where('payment_status', Order::PAYMENT_COMPLETED)
                ->selectRaw('SUM(final_amount) as total_amount, DATE(updated_at) as order_date')
                ->groupBy('order_date')
                ->orderBy('order_date', 'ASC')
                ->get();
        } else {
            $get = Order::where('updated_at', '>=', $sub365days)
                ->where('status', Order::STATUS_COMPLETED)
                ->where('payment_status', Order::PAYMENT_COMPLETED)
                ->selectRaw('SUM(final_amount) as total_amount, DATE(updated_at) as order_date')
                ->groupBy('order_date')
                ->orderBy('order_date', 'ASC')
                ->get();
        }

        $chart_data = [];
        foreach ($get as $value) {
            $chart_data[] = array(
                'final_amount' => $value->total_amount,
                'created_at' => $value->order_date,
            );
        }

        return response()->json($chart_data);
    }

    /**
     * API: Lọc trạng thái đơn hàng theo thời gian
     * GIỮ NGUYÊN: Dùng created_at vì đây là thống kê đơn theo ngày TẠO
     */
    public function selectOrderStatusData(Request $request)
    {
        $data = $request->all();
        $startOfToday = Carbon::now()->startOfDay();
        $startOfMonth = Carbon::now()->startOfMonth();
        $startOfLastMonth = Carbon::now()->subMonth()->startOfMonth();
        $endOfLastMonth = Carbon::now()->subMonth()->endOfMonth();
        $sub7days = Carbon::now()->subDays(7);
        $sub365days = Carbon::now()->subDays(365);

        $query = Order::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->orderBy('status');

        // Thêm điều kiện dựa trên khoảng thời gian đã chọn
        if ($data['order_value'] == 'homnay') {
            $query->where('created_at', '>=', $startOfToday);
        } elseif ($data['order_value'] == '7ngay') {
            $query->where('created_at', '>=', $sub7days);
        } elseif ($data['order_value'] == 'thangtruoc') {
            $query->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth]);
        } elseif ($data['order_value'] == 'thangnay') {
            $query->where('created_at', '>=', $startOfMonth);
        } else {
            $query->where('created_at', '>=', $sub365days);
        }

        $statusData = $query->pluck('total', 'status')->toArray();

        // Khởi tạo mảng mặc định với các trạng thái có giá trị 0
        $orderStatusCounts = [
            Order::STATUS_PENDING => 0,
            Order::STATUS_CONFIRM => 0,
            Order::STATUS_PROCESSING => 0,
            Order::STATUS_SHIPPED => 0,
            Order::STATUS_SHIPPEDS => 0,
            Order::STATUS_COMPLETED => 0,
            Order::STATUS_CANCELLED => 0,
            Order::STATUS_REFUNDED => 0,
        ];

        // Ghi đè số lượng thực tế từ dữ liệu truy vấn
        foreach ($statusData as $status => $total) {
            $orderStatusCounts[$status] = $total;
        }

        // Chuẩn bị dữ liệu cho biểu đồ
        $chartData = [];
        foreach ($orderStatusCounts as $status => $total) {
            $chartData[] = [
                'label' => $this->getStatusLabel($status),
                'value' => $total,
            ];
        }

        if (array_sum(array_column($chartData, 'value')) === 0) {
            return response()->json([
                'error' => 'Không có đơn hàng nào cho khoảng thời gian này.'
            ], 404);
        }

        return response()->json($chartData);
    }

    /**
     * Hàm để lấy nhãn trạng thái
     */
    private function getStatusLabel($status)
    {
        return match ($status) {
            Order::STATUS_PENDING => 'Chờ xử lý',
            Order::STATUS_CONFIRM => 'Xác nhận',
            Order::STATUS_PROCESSING => 'Đang xử lí',
            Order::STATUS_SHIPPED => 'Đang giao',
            Order::STATUS_SHIPPEDS => 'Đã giao',
            Order::STATUS_COMPLETED => 'Hoàn thành',
            Order::STATUS_CANCELLED => 'Đã hủy',
            Order::STATUS_REFUNDED => 'Hoàn tiền',
            default => 'Không xác định'
        };
    }
}