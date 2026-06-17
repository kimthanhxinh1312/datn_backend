{{-- backend/products/components/stats.blade.php --}}
<div class="row mb-4">
    <!-- Card 1: Tổng số lượng sản phẩm -->
    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
        <div class="stats-card stats-card-primary">
            <div class="stats-card-body">
                <div class="stats-icon">
                    <i class="fa fa-cubes"></i>
                </div>
                <div class="stats-content">
                    <span class="stats-label">Tổng sản phẩm</span>
                    <span class="stats-value">{{ number_format($totalProducts) }}</span>
                    <span class="stats-note">Sau khi lọc</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Card 2: Tổng tồn kho -->
    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
        <div class="stats-card stats-card-info">
            <div class="stats-card-body">
                <div class="stats-icon">
                    <i class="fa fa-database"></i>
                </div>
                <div class="stats-content">
                    <span class="stats-label">Tổng tồn kho</span>
                    <span class="stats-value">{{ number_format($totalStock) }}</span>
                    <span class="stats-note">Tổng số lượng</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Card 3: Giá trị tồn kho -->
    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
        <div class="stats-card stats-card-success">
            <div class="stats-card-body">
                <div class="stats-icon">
                    <i class="fa fa-money"></i>
                </div>
                <div class="stats-content">
                    <span class="stats-label">Giá trị tồn kho</span>
                    <span class="stats-value">{{ number_format($totalStockValue, 0, ',', '.') }}đ</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Card 4: Sắp hết hàng - Click để lọc -->
    <div class="col-lg-2 col-md-4 col-sm-6 mb-3">
        <a href="{{ route('admin.product', ['stock_status' => 'nearly_out']) }}" class="stats-card-link">
            <div class="stats-card stats-card-warning stats-card-clickable">
                <div class="stats-card-body">
                    <div class="stats-icon">
                        <i class="fa fa-exclamation-triangle"></i>
                    </div>
                    <div class="stats-content">
                        <span class="stats-label">Sắp hết hàng</span>
                        <span class="stats-value">{{ number_format($nearlyOutOfStock) }}</span>
                    </div>
                </div>
                <div class="stats-footer">
                    <span class="stats-click-hint">
                        <i class="fa fa-mouse-pointer"></i> Click để lọc
                    </span>
                </div>
            </div>
        </a>
    </div>
    
    <!-- Card 5: Hết hàng - Click để lọc -->
    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
        <a href="{{ route('admin.product', ['stock_status' => 'out_of_stock']) }}" class="stats-card-link">
            <div class="stats-card stats-card-danger stats-card-clickable" style="height: 100%;">
                <div class="stats-card-body">
                    <div class="stats-icon">
                        <i class="fa fa-ban"></i>
                    </div>
                    <div class="stats-content">
                        <span class="stats-label">Hết hàng</span>
                        <span class="stats-value">{{ number_format($outOfStock) }}</span>
                        <span class="stats-note">Cần nhập thêm</span>
                    </div>
                </div>
                <div class="stats-footer">
                    <span class="stats-click-hint">
                        <i class="fa fa-mouse-pointer"></i> Click để lọc
                    </span>
                </div>
            </div>
        </a>
    </div>
</div>

<style>
    .stats-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        border: 1px solid #eef2f7;
    }
    
    .stats-card-link {
        text-decoration: none;
        display: block;
        height: 100%;
    }
    
    .stats-card-link:hover {
        text-decoration: none;
    }
    
    .stats-card-clickable {
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .stats-card-clickable:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    }
    
    .stats-card-body {
        padding: 20px 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        flex: 1;
    }
    
    .stats-icon {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        color: white;
        flex-shrink: 0;
    }
    
    .stats-card-primary .stats-icon {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .stats-card-info .stats-icon {
        background: linear-gradient(135deg, #36b9cc 0%, #258391 100%);
    }
    
    .stats-card-success .stats-icon {
        background: linear-gradient(135deg, #1cc88a 0%, #169b6b 100%);
    }
    
    .stats-card-warning .stats-icon {
        background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%);
    }
    
    .stats-card-danger .stats-icon {
        background: linear-gradient(135deg, #e74a3b 0%, #be2617 100%);
    }
    
    .stats-content {
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    
    .stats-label {
        font-size: 13px;
        color: #858796;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 5px;
    }
    
    .stats-value {
        font-size: 24px;
        font-weight: 700;
        color: #2c3e50;
        line-height: 1.2;
        margin-bottom: 4px;
    }
    
    .stats-note {
        font-size: 11px;
        color: #95a5a6;
        font-weight: 400;
    }
    
    .stats-footer {
        background: #f8fafc;
        padding: 8px 16px;
        border-top: 1px solid #eef2f7;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .stats-click-hint {
        font-size: 11px;
        color: #6c757d;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    
    .stats-click-hint i {
        font-size: 10px;
    }
    
    /* Responsive adjustments */
    @media (max-width: 1200px) {
        .col-lg-2, .col-lg-3 {
            flex: 0 0 auto;
        }
        
        .col-lg-2 {
            width: 20%;
        }
        
        .col-lg-3 {
            width: 25%;
        }
    }
    
    @media (max-width: 992px) {
        .col-lg-2, .col-lg-3 {
            width: 33.333%;
        }
    }
    
    @media (max-width: 768px) {
        .stats-value {
            font-size: 20px;
        }
        
        .stats-icon {
            width: 44px;
            height: 44px;
            font-size: 22px;
        }
        
        .stats-card-body {
            padding: 16px 12px;
        }
        
        .stats-click-hint {
            font-size: 9px;
        }
        
        .col-lg-2, .col-lg-3 {
            width: 50%;
        }
    }
    
    @media (max-width: 576px) {
        .stats-card-body {
            flex-direction: column;
            text-align: center;
        }
        
        .stats-content {
            align-items: center;
        }
        
        .col-lg-2, .col-lg-3 {
            width: 100%;
        }
    }
</style>