<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Mail\OrderPlaced;
use App\Models\Cart;
use App\Models\Order; // Import model Order hoặc model tương ứng
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Promotion;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PaymentController extends Controller
{
    public function vnpay_payment(Request $request)
    {
        $orderItems = $request->input('order_items', $request->input('orderItems', []));
        $request->merge([
            'order_items' => $orderItems,
            'total_amount' => $request->input('total_amount', $request->input('total_price')),
            'discount_amount' => $request->input('discount_amount', 0),
            'final_amount' => $request->input('final_amount', $request->input('total_price')),
            'status' => Order::STATUS_PENDING,
            'payment_status' => Order::PAYMENT_PENDING,
        ]);

        $validatedData = $request->validate([
            'customer_id' => 'required|exists:users,id',
            'customer_name' => 'required|string|max:255',
            'promotion_id' => 'nullable|exists:promotions,id',
            'total_amount' => 'required|numeric',
            'discount_amount' => 'nullable|numeric',
            'final_amount' => 'required|numeric',
            'status' => 'required|in:1,2,3,4,5,6,7,8',
            'payment_status' => 'required|in:1,2,3,4',
            'shipping_address' => 'required|string|max:255',
            'shipping_fee' => 'required|numeric',
            'payment_method_id' => 'nullable|exists:payment_methods,id',
            'discount_code' => 'nullable|string|max:255',
            'email' => 'required|email|max:255',
            'phone_number' => 'required|string|max:15',
            'note' => 'nullable|string',
            'order_items' => 'required|array',
            'order_items.*.product_id' => 'required|exists:products,id',
            'order_items.*.product_variants_id' => 'nullable|exists:product_variants,id',
            'order_items.*.product_name' => 'required|string|max:255',
            'order_items.*.quantity' => 'required|integer|min:1',
            'order_items.*.price' => 'required|numeric',
            'order_items.*.total' => 'required|numeric',
            'order_items.*.variant' => 'nullable|json',
        ]);

        $order_item = $validatedData['order_items'];
        foreach ($order_item as $item) {
            $stock = null;
            $productName = null;
    
            if ($item['product_variants_id']) {
                $variant = ProductVariant::find($item['product_variants_id']);
                $stock = $variant->stock;
                $productName = $variant->product->name;
            } else {
                $product = Product::find($item['product_id']);
                $stock = $product->stock;
                $productName = $product->name;
            }
            if ($item['quantity'] > $stock) {
                return response()->json([
                    'error' => "Sản phẩm '{$productName}' không đủ số lượng trong kho.",
                ], 400);
            }
        }

        error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);
        date_default_timezone_set('Asia/Ho_Chi_Minh');
        $vnp_Url = "https://sandbox.vnpayment.vn/paymentv2/vpcpay.html";
        $vnp_Returnurl = route("api.vnpay.return");
        $vnp_TmnCode = env('VNP_TMN_CODE'); // Mã website tại VNPAY
        $vnp_HashSecret = env('VNP_HASH_SECRET'); // Chuỗi bí mật
        
        $vnp_TxnRef = "BND-" . time(); // Mã giao dịch tạm, chỉ tạo đơn sau khi VNPAY thành công
        $vnp_OrderInfo ="Thanh toán đơn hàng : $vnp_TxnRef"; // Thông tin đơn hàng
        $vnp_OrderType = "Đồ gỗ"; // Loại đơn hàng
        $vnp_Amount = $validatedData['final_amount'] * 100; // Số tiền thanh toán (nhân với 100 để chuyển sang đơn vị VNĐ)
        $vnp_Locale = "vn"; // Ngôn ngữ
        $vnp_BankCode ="NCB"; // Mã ngân hàng
        $vnp_IpAddr = $request->ip(); // Địa chỉ IP của khách hàng
        $vnp_ExpireDate = date('YmdHis', strtotime('+15 minutes')); // Thời gian hết hạn

        Cache::put('vnpay_order_' . $vnp_TxnRef, [
            'order' => $validatedData,
            'cart_id' => $request->cart_id,
        ], now()->addMinutes(30));

        $inputData = array(
            "vnp_Version" => "2.1.0",
            "vnp_TmnCode" => $vnp_TmnCode,
            "vnp_Amount" => $vnp_Amount,
            "vnp_Command" => "pay",
            "vnp_CreateDate" => date('YmdHis'),
            "vnp_CurrCode" => "VND",
            "vnp_IpAddr" => $vnp_IpAddr,
            "vnp_Locale" => $vnp_Locale,
            "vnp_OrderInfo" => $vnp_OrderInfo,
            "vnp_OrderType" => $vnp_OrderType,
            "vnp_ReturnUrl" => $vnp_Returnurl,
            "vnp_TxnRef" => $vnp_TxnRef,
            "vnp_ExpireDate" => $vnp_ExpireDate,
           
        );
    
        
        if (isset($vnp_BankCode) && $vnp_BankCode != "") {
            $inputData['vnp_BankCode'] = $vnp_BankCode;
        }

        ksort($inputData);
    
        $query = "";
        $i = 0;
        $hashdata = "";
        foreach ($inputData as $key => $value) {
            if ($i == 1) {
                $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
            } else {
                $hashdata .= urlencode($key) . "=" . urlencode($value);
                $i = 1;
            }
            $query .= urlencode($key) . "=" . urlencode($value) . '&';
        }

        $vnp_Url = $vnp_Url . "?" . $query;
        if (isset($vnp_HashSecret)) {
            $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret); // Hash dữ liệu
            $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
        }

        return response()->json([
            'success' => true,
            'payment_url' => $vnp_Url,
            'order_code' => $vnp_TxnRef,
            
        ]);
}

public function vnpay_return(Request $request)
{
    $vnp_HashSecret = env('VNP_HASH_SECRET');
    $frontendUrl = rtrim(env('FRONTEND_URL', 'http://localhost:5173'), '/') . '/';
    $inputData = [];
    $data = $request->all();
   
  
    // Extract vnp_ parameters
    foreach ($data as $key => $value) {
        if (substr($key, 0, 4) == "vnp_") {
            if ($key == 'vnp_Amount') {
                $inputData[$key] = (int) $value;
            }
            else {
                $inputData[$key] = $value;
            }
           
        }
    }

    // Check if 'vnp_SecureHash' exists and remove it for verification
    $vnp_SecureHash = $inputData['vnp_SecureHash'] ?? null;
    unset($inputData['vnp_SecureHash']);

    // Sort parameters and build hash data
    ksort($inputData);
   
    $query = "";
    $i = 0;
    $hashdata = "";
    foreach ($inputData as $key => $value) {
        if ($i == 1) {
            $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
        } else {
            $hashdata .= urlencode($key) . "=" . urlencode($value);
            $i = 1;
        }
        $query .= urlencode($key) . "=" . urlencode($value) . '&';
    }


    if (isset($vnp_HashSecret)) {
        $secureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret); 
  
       
    }

    // Verify the signature
    if ($secureHash === $vnp_SecureHash) {
        // Check if 'vnp_ResponseCode' exists before using it
        if (isset($inputData['vnp_ResponseCode']) && $inputData['vnp_ResponseCode'] == '00') {
            // Xử lý cập nhật database khi thanh toán thành công
            try {
                $pendingOrder = Cache::pull('vnpay_order_' . $inputData["vnp_TxnRef"]);
                if (!$pendingOrder) {
                    return redirect()->away($frontendUrl . 'order-success?' . http_build_query([
                        'status' => 'error',
                        'message' => 'Không tìm thấy dữ liệu đơn hàng'
                    ]));
                }

                DB::beginTransaction();
                try {
                    $orderData = $pendingOrder['order'];
                    $orderData['payment_status'] = Order::PAYMENT_COMPLETED;
                    $order = Order::create($orderData);

                    foreach ($orderData['order_items'] as $item) {
                        $order->orderItems()->create($item);
                    }

                    if (!empty($pendingOrder['cart_id'])) {
                        $carts = explode(",", $pendingOrder['cart_id']);
                        foreach ($carts as $cartId) {
                            $cart = Cart::find($cartId);
                            if ($cart) {
                                if ($cart->product_variants_id) {
                                    $variant = $cart->productVariant;
                                    if ($variant && $variant->stock >= $cart->quantity) {
                                        $variant->stock -= $cart->quantity;
                                        $variant->save();
                                    }
                                } else {
                                    $product = $cart->product;
                                    if ($product && $product->stock >= $cart->quantity) {
                                        $product->stock -= $cart->quantity;
                                        $product->save();
                                    }
                                }

                                $cart->delete();
                            }
                        }
                    }

                    if (!empty($orderData['discount_code'])) {
                        $promotion = Promotion::where('code', $orderData['discount_code'])->first();
                        if ($promotion && $promotion->max_uses > $promotion->quantity) {
                            $promotion->quantity += 1;
                            $promotion->used_count += 1;
                            $promotion->save();
                        } else {
                            DB::rollBack();
                            return redirect()->away($frontendUrl . 'order-success?' . http_build_query([
                                'status' => 'error',
                                'message' => 'Mã giảm giá không hợp lệ hoặc đã hết lượt sử dụng'
                            ]));
                        }
                    }

                    $order->final_amount = $order->total_amount - $order->discount_amount + $order->shipping_fee;
                    $order->save();
                    DB::commit();

                    try {
                        Mail::to($order->email)->send(new OrderPlaced($order->load('orderItems')));
                    } catch (\Exception $mailException) {
                        Log::error('Không gửi được email xác nhận đơn hàng VNPAY', [
                            'order_id' => $order->id,
                            'error' => $mailException->getMessage(),
                        ]);
                    }
                } catch (\Exception $e) {
                    DB::rollBack();
                    Log::error('Lỗi tạo đơn hàng sau callback VNPAY', [
                        'vnp_TxnRef' => $inputData["vnp_TxnRef"] ?? null,
                        'error' => $e->getMessage(),
                    ]);

                    return redirect()->away($frontendUrl . 'order-success?' . http_build_query([
                        'status' => 'error',
                        'message' => 'Lỗi xử lý thanh toán'
                    ]));
                }

                return redirect()->away($frontendUrl . 'order-success?' . http_build_query([
                    'status' => 'success',
                    'orderId' => $order->id,
                    'amount' => $inputData['vnp_Amount'] / 100,
                    'message' => 'Thanh toán thành công'
                ]));
                
            } catch (\Exception $e) {
                Log::error('Lỗi xử lý callback VNPAY', [
                    'vnp_TxnRef' => $inputData["vnp_TxnRef"] ?? null,
                    'error' => $e->getMessage(),
                ]);

                return redirect()->away($frontendUrl . 'order-success?' . http_build_query([
                    'status' => 'error',
                    'message' => 'Lỗi xử lý thanh toán'
                ]));
            }
        }
    }
    
    return redirect()->away($frontendUrl . 'order-success?' . http_build_query([
        'status' => 'failure',
        'message' => 'Thanh toán thất bại hoặc bị hủy'
    ]));
}


}
