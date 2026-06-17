@extends('backend.index')
@section('style')
    @include('backend.components.head')
    <link href="{{ asset('backend/css/plugins/dataTables/datatables.min.css') }}" rel="stylesheet">
    <style>
    .wrapper-content {
        background: #f8fafc;
        padding: 20px !important;
    }
    
    .ibox {
        background: white;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        margin-bottom: 20px;
    }
    
    .ibox-content {
        border: none !important;
        padding: 0 !important;
    }
    
    /* Style bảng */
    .table {
        margin-bottom: 0;
    }
    
    .table thead th {
        background: #f8f9fc;
        border-bottom: 2px solid #e3e6f0;
        font-weight: 600;
        color: #4e73df;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 15px 12px;
        vertical-align: middle;
    }
    
    .table tbody td {
        padding: 14px 12px;
        vertical-align: middle;
        border-bottom: 1px solid #eef2f7;
        color: #5a5c69;
        font-size: 14px;
    }
    
    .table tbody tr:hover {
        background: #f8f9fc;
    }
    
    /* Badge trạng thái */
    .badge-status {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
        display: inline-block;
        text-align: center;
        min-width: 90px;
    }
    
    .badge-pending {
        background: #fff3cd;
        color: #856404;
        border: 1px solid #ffeeba;
    }
    
    .badge-approved {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    
    .badge-cancelled {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    
    /* Nút hành động */
    .action-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }
    
    .btn-action {
        padding: 5px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        transition: all 0.2s;
        border: none;
        cursor: pointer;
    }
    
    .btn-view {
        background: #4e73df;
        color: white;
    }
    
    .btn-view:hover {
        background: #2e59d9;
        transform: translateY(-1px);
    }
    
    .btn-approve {
        background: #1cc88a;
        color: white;
    }
    
    .btn-approve:hover {
        background: #169b6b;
        transform: translateY(-1px);
    }
    
    .btn-cancel {
        background: #e74a3b;
        color: white;
    }
    
    .btn-cancel:hover {
        background: #c72a1a;
        transform: translateY(-1px);
    }
    
    .btn-action:disabled {
        background: #b7b9cc;
        cursor: not-allowed;
        transform: none;
        opacity: 0.6;
    }
    
    /* Format tiền tệ */
    .price-value {
        font-weight: 600;
        color: #1cc88a;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .table thead th, 
        .table tbody td {
            padding: 10px 8px;
            font-size: 12px;
        }
        
        .badge-status {
            padding: 4px 8px;
            min-width: 70px;
            font-size: 10px;
        }
        
        .btn-action {
            padding: 4px 8px;
            font-size: 10px;
        }
        
        .action-buttons {
            gap: 4px;
        }
    }
    </style>
@endsection
@section('title')
    {{ $title }}
@endsection
@section('content')
    @include('backend.components.breadcrumb')
    <div class="wrapper wrapper-content">
        <!-- Nút tạo phiếu -->
        <div style="margin-bottom: 20px; text-align: right;">
            <a href="{{ route('admin.product.create-import-receipts') }}" class="btn btn-primary" style="background: #1cc88a; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 500;">
                <i class="fas fa-plus-circle"></i> Tạo phiếu nhập mới
            </a>
        </div>
        
        <div class="ibox">
            <div class="ibox-content">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                                <th width="5%">STT</th>
                                <th width="15%">Mã phiếu</th>
                                <th width="15%">Ngày tạo</th>
                                <th width="20%">Tổng giá trị</th>
                                <th width="15%">Trạng thái</th>
                                <th width="20%">Ghi chú</th>
                                <th width="10%">Thao tác</th>
                            </thead>
                        <tbody>
                            @if(isset($importReceipts) && count($importReceipts) > 0)
                                @foreach($importReceipts as $index => $receipt)
                                    <tr>
                                        <td class="text-center">{{ $index + 1 }}</td>
                                        <td><strong>{{ $receipt->code }}</strong></td>
                                        <td>{{ $receipt->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="price-value">{{ number_format($receipt->total_amount) }} ₫</td>
                                        <td>
                                            @if($receipt->status == 1)
                                                <span class="badge-status badge-pending">
                                                    <i class="fas fa-clock"></i> Chưa duyệt
                                                </span>
                                            @elseif($receipt->status == 2)
                                                <span class="badge-status badge-approved">
                                                    <i class="fas fa-check-circle"></i> Đã duyệt
                                                </span>
                                            @elseif($receipt->status == 3)
                                                <span class="badge-status badge-cancelled">
                                                    <i class="fas fa-times-circle"></i> Hủy
                                                </span>
                                            @endif
                                        </td>
                                        <td>{{ $receipt->note ?? 'Không có ghi chú' }}</td>
                                        <td>
                                            <div class="action-buttons" style="display: flex; gap: 5px; flex-wrap: wrap;">
                                                <button class="btn-action btn-view" onclick="viewDetail({{ $receipt->id }})" title="Xem chi tiết">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                @if($receipt->status == 1)
                                                    <button class="btn-action btn-approve" onclick="approveStock({{ $receipt->id }})" title="Duyệt phiếu">
                                                        <i class="fas fa-check-circle"></i>
                                                    </button>
                                                    <button class="btn-action btn-cancel" onclick="cancelStock({{ $receipt->id }})" title="Hủy phiếu">
                                                        <i class="fas fa-times-circle"></i>
                                                    </button>
                                                @else
                                                    <button class="btn-action btn-approve" disabled title="Đã duyệt/hủy">
                                                        <i class="fas fa-check-circle"></i>
                                                    </button>
                                                    <button class="btn-action btn-cancel" disabled title="Đã duyệt/hủy">
                                                        <i class="fas fa-times-circle"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="7" class="text-center text-muted">
                                        <i class="fas fa-box-open"></i> Không có phiếu nhập nào
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
    function formatMoney(amount) {
        return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(amount);
    }
    
    function viewDetail(id) {
        $.ajax({
            url: '{{ route("admin.product.import-receipts.detail") }}',
            type: 'GET',
            data: { id: id },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    let productsHtml = '';
                    response.products.forEach(product => {
                        const total = product.quantity * product.import_price;
                        productsHtml += `
                            <li>${product.product_name}: ${product.quantity} x ${formatMoney(product.import_price)} = ${formatMoney(total)}</li>
                        `;
                    });
                    
                    let statusText = '';
                    if (response.status == 1) statusText = '<span class="badge-status badge-pending">Chưa duyệt</span>';
                    else if (response.status == 2) statusText = '<span class="badge-status badge-approved">Đã duyệt</span>';
                    else if (response.status == 3) statusText = '<span class="badge-status badge-cancelled">Hủy</span>';
                    
                    Swal.fire({
                        title: 'Chi tiết phiếu nhập',
                        html: `
                            <div style="text-align: left;">
                                <p><strong>Mã phiếu:</strong> ${response.code}</p>
                                <p><strong>Ngày tạo:</strong> ${response.created_at}</p>
                                <p><strong>Trạng thái:</strong> ${statusText}</p>
                                <p><strong>Chi tiết sản phẩm:</strong></p>
                                <ul style="max-height: 300px; overflow-y: auto;">${productsHtml}</ul>
                                <p><strong>Tổng giá trị:</strong> ${formatMoney(response.total_amount)}</p>
                                <p><strong>Ghi chú:</strong> ${response.note || 'Không có'}</p>
                            </div>
                        `,
                        icon: 'info',
                        confirmButtonText: 'Đóng',
                        width: '600px'
                    });
                } else {
                    Swal.fire('Lỗi!', response.message, 'error');
                }
            },
            error: function() {
                Swal.fire('Lỗi!', 'Không thể tải chi tiết phiếu nhập', 'error');
            }
        });
    }
    
    function approveStock(id) {
        Swal.fire({
            title: 'Xác nhận duyệt',
            text: 'Bạn có chắc muốn duyệt phiếu nhập này?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#1cc88a',
            cancelButtonColor: '#858796',
            confirmButtonText: 'Duyệt',
            cancelButtonText: 'Hủy'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("admin.product.import-receipts.approve") }}',
                    type: 'POST',
                    data: {
                        id: id,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Đã duyệt!',
                                text: response.message,
                                icon: 'success',
                                confirmButtonText: 'Đóng'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Lỗi!', response.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Lỗi!', 'Duyệt phiếu nhập không thành công', 'error');
                    }
                });
            }
        });
    }
    
    function cancelStock(id) {
        Swal.fire({
            title: 'Xác nhận hủy',
            text: 'Bạn có chắc muốn hủy phiếu nhập này?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74a3b',
            cancelButtonColor: '#858796',
            confirmButtonText: 'Hủy phiếu',
            cancelButtonText: 'Quay lại'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ route("admin.product.import-receipts.cancel") }}',
                    type: 'POST',
                    data: {
                        id: id,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Đã hủy!',
                                text: response.message,
                                icon: 'success',
                                confirmButtonText: 'Đóng'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Lỗi!', response.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Lỗi!', 'Hủy phiếu nhập không thành công', 'error');
                    }
                });
            }
        });
    }
    </script>
@endsection
@push('scripts')
    @include('backend.components.scripts');
    @include('backend.components.handles.switchery');
    @include('backend.components.toastmsg');
    <script src="{{ asset('backend/js/framework/delete2.js') }}"></script>
    @include('backend.components.handles.delete');
    <script src="{{ asset('backend/js/plugins/dataTables/datatables.min.js') }}"></script>
    <script src="{{ asset('backend/js/framework/table.js') }}"></script>
@endpush