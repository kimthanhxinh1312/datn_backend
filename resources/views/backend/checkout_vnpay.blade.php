@include('backend.components.scripts');
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết quả thanh toán</title>
    <!-- Bootstrap CSS -->
    <!-- Font Awesome -->
    <style>
        body {
            background: #f0f2f5;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            padding: 20px;
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        }

        .payment-box {
            max-width: 400px;
            width: 100%;
            background: white;
            border-radius: 16px;
            padding: 32px 24px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .success-icon {
            width: 70px;
            height: 70px;
            background: #28a745;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            margin: 0 auto 20px;
        }

        h2 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }

        .message {
            font-size: 15px;
            color: #666;
            margin-bottom: 24px;
        }

        .btn-custom {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: #28a745;
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            border: none;
            min-width: 140px;
        }

        .btn-custom:hover {
            background: #218838;
        }

        .time {
            margin-top: 20px;
            font-size: 14px;
            color: #999;
        }

        .time i {
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <div class="payment-box">
        <div class="success-icon">
            <i class="fas fa-check"></i>
        </div>
        
        <h2>Thanh toán thành công!</h2>
        <p class="message">Cảm ơn bạn đã sử dụng dịch vụ</p>
        
        <a href="http://localhost:5173/" class="btn-custom">
            <i class="fas fa-home"></i>
            Trang chủ
        </a>
        
    </div>
</body>
</html>