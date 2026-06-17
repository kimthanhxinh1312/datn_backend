<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function vnpayReturn(Request $request)
    {
        $vnp_SecureHash = $request->vnp_SecureHash;
        $inputData = $request->all();
        unset($inputData['vnp_SecureHash']);
        
        ksort($inputData);
        $hashData = http_build_query($inputData);
        
        // Kiểm tra chữ ký (cần cấu hình đúng vnp_HashSecret trong .env)
        $secureHash = hash_hmac('sha512', $hashData, env('VNP_HASH_SECRET'));
        
        $paymentStatus = '';
        $orderId = $request->vnp_TxnRef ?? '';
        $amount = $request->vnp_Amount ?? 0;
        $bankCode = $request->vnp_BankCode ?? '';
        $responseCode = $request->vnp_ResponseCode ?? '';
        
        if ($secureHash === $vnp_SecureHash) {
            if ($responseCode == '00') {
                $paymentStatus = 'success';
            } else {
                $paymentStatus = 'failed';
            }
        } else {
            $paymentStatus = 'invalid_signature';
        }
        
        $data = [
            'orderId' => $orderId,
            'amount' => $amount / 100, // VNPay trả về *100
            'bankCode' => $bankCode,
            'responseCode' => $responseCode,
            'paymentStatus' => $paymentStatus,
            'paymentDate' => $request->vnp_PayDate ?? '',
            'transactionNo' => $request->vnp_TransactionNo ?? '',
            'orderInfo' => $request->vnp_OrderInfo ?? '',
            'cardType' => $request->vnp_CardType ?? ''
        ];
        
        return view('backend.checkout_vnpay', compact('data'));
    }
}