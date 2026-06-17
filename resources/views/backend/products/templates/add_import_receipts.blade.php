@extends('backend.index')
@section('style')
    @include('backend.components.head')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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
        padding: 25px !important;
    }
    
    .product-selector {
        background: #f8f9fc;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 30px;
        border: 1px solid #e3e6f0;
    }
    
    .product-row {
        display: flex;
        gap: 15px;
        align-items: flex-end;
        margin-bottom: 15px;
        flex-wrap: wrap;
    }
    
    .product-row .form-group {
        flex: 1;
        margin-bottom: 0;
        min-width: 150px;
    }
    
    .select2-container {
        width: 100% !important;
    }
    
    .select2-container--default .select2-selection--single {
        height: 38px;
        border-radius: 8px;
        border: 1px solid #d1d3e2;
    }
    
    .table-custom {
        width: 100%;
        border-collapse: collapse;
    }
    
    .table-custom thead th {
        background: #f8f9fc;
        padding: 12px;
        border-bottom: 2px solid #e3e6f0;
        font-weight: 600;
        color: #4e73df;
        font-size: 13px;
        text-transform: uppercase;
    }
    
    .table-custom tbody td {
        padding: 12px;
        border-bottom: 1px solid #eef2f7;
        vertical-align: middle;
    }
    
    .btn-remove {
        background: #e74a3b;
        color: white;
        border: none;
        padding: 5px 10px;
        border-radius: 6px;
        cursor: pointer;
    }
    
    .btn-add {
        background: #4e73df;
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 500;
        height: 38px;
    }
    
    .btn-submit {
        background: #1cc88a;
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        font-size: 16px;
        margin-top: 20px;
    }
    
    .total-price {
        font-size: 20px;
        font-weight: bold;
        color: #1cc88a;
        text-align: right;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 2px solid #e3e6f0;
    }
    
    .form-control {
        border-radius: 8px;
        border: 1px solid #d1d3e2;
        padding: 8px 12px;
    }
    
    label {
        font-weight: 600;
        color: #5a5c69;
        margin-bottom: 5px;
        font-size: 13px;
    }
    </style>
@endsection
@section('title')
    {{ $title }}
@endsection
@section('content')
    @include('backend.components.breadcrumb')
    <div class="wrapper wrapper-content">
        <div class="ibox">
            <div class="ibox-content">
                <form id="importForm">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><i class="fas fa-hashtag"></i> Mã phiếu</label>
                                <input type="text" class="form-control" id="receiptCode" name="code" value="{{ $code }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label><i class="fas fa-calendar"></i> Ngày nhập</label>
                                <input type="text" class="form-control" value="{{ date('d/m/Y H:i:s') }}" readonly>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Khu vực chọn sản phẩm (variant) -->
                    <div class="product-selector">
                        <h5><i class="fas fa-plus-circle"></i> Thêm sản phẩm</h5>
                        <div class="product-row">
                            <div class="form-group" style="flex: 2;">
                                <label>Biến thể sản phẩm</label>
                                <select class="form-control product-select" id="productVariantSelect">
                                    <option value="">-- Chọn biến thể sản phẩm --</option>
                                    @foreach($productVariants as $variant)
                                        @php
                                            // Lấy attributes của variant
                                            $attributesText = '';
                                            if($variant->attributeValues && count($variant->attributeValues) > 0) {
                                                $attrs = [];
                                                foreach($variant->attributeValues as $attrValue) {
                                                    if($attrValue->attributes) {
                                                        $attrs[] = $attrValue->attributes->name . ': ' . $attrValue->name;
                                                    }
                                                }
                                                $attributesText = implode(', ', $attrs);
                                            }
                                        @endphp
                                        <option value="{{ $variant->id }}" 
                                                data-product-name="{{ $variant->product->name }}"
                                                data-sku="{{ $variant->sku }}"
                                                data-attributes="{{ $attributesText }}"
                                                data-stock="{{ $variant->stock }}">
                                            {{ $variant->product->name }} - {{ $variant->sku }} 
                                            @if($attributesText) ({{ $attributesText }}) @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Số lượng</label>
                                <input type="number" class="form-control quantity-input" id="quantity" value="1" min="1">
                            </div>
                            <div class="form-group">
                                <label>Giá nhập (VNĐ)</label>
                                <input type="number" class="form-control price-input" id="importPrice" placeholder="Giá nhập" required>
                            </div>
                            <div class="form-group">
                                <button type="button" class="btn-add" id="addProductBtn">
                                    <i class="fas fa-plus"></i> Thêm
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Danh sách sản phẩm đã chọn -->
                    <div class="product-list-table">
                        <h5><i class="fas fa-list"></i> Danh sách sản phẩm nhập</h5>
                        <div class="table-responsive">
                            <table class="table-custom">
                                <thead>
                                    32
                                        <th width="5%">STT</th>
                                        <th width="25%">Sản phẩm</th>
                                        <th width="15%">SKU</th>
                                        <th width="20%">Thuộc tính</th>
                                        <th width="10%">Số lượng</th>
                                        <th width="15%">Giá nhập</th>
                                        <th width="10%">Thành tiền</th>
                                        <th width="5%">Xóa</th>
                                    </thead>
                                <tbody id="productList">
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">
                                            <i class="fas fa-box-open"></i> Chưa có sản phẩm nào
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="total-price">
                            <strong>Tổng giá trị nhập kho:</strong> 
                            <span id="totalAmount">0</span> VNĐ
                        </div>
                    </div>
                    
                    <div class="note-input">
                        <div class="form-group">
                            <label><i class="fas fa-sticky-note"></i> Ghi chú</label>
                            <textarea class="form-control" id="note" name="note" rows="3" placeholder="Nhập ghi chú cho phiếu nhập..."></textarea>
                        </div>
                    </div>
                    
                    <div class="text-right">
                        <button type="button" class="btn-submit" id="submitBtn">
                            <i class="fas fa-save"></i> Tạo phiếu nhập
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
    $(document).ready(function() {
        $('.product-select').select2({
            placeholder: "-- Chọn biến thể sản phẩm --",
            allowClear: true
        });
        
        let products = [];
        let productIdCounter = 1;
        
        function formatMoney(amount) {
            return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(amount);
        }
        
        function calculateTotal() {
            let total = 0;
            products.forEach(product => {
                total += product.quantity * product.importPrice;
            });
            $('#totalAmount').html(formatMoney(total));
            return total;
        }
        
        function renderProductTable() {
            const tbody = $('#productList');
            if (products.length === 0) {
                tbody.html('<tr><td colspan="8" class="text-center text-muted"><i class="fas fa-box-open"></i> Chưa có sản phẩm nào</td></tr>');
                calculateTotal();
                return;
            }
            
            let html = '';
            products.forEach((product, index) => {
                const totalPrice = product.quantity * product.importPrice;
                html += `
                    <tr data-id="${product.id}">
                        <td class="text-center">${index + 1}</td>
                        <td><strong>${product.productName}</strong></td>
                        <td><small class="text-muted">${product.sku}</small></td>
                        <td><small class="text-muted">${product.attributes || '-'}</small></td>
                        <td class="text-center">
                            <input type="number" class="form-control form-control-sm quantity-update" 
                                   style="width: 80px; text-align: center; display: inline-block;" 
                                   value="${product.quantity}" data-id="${product.id}" min="1">
                        </td>
                        <td class="text-right">
                            <input type="number" class="form-control form-control-sm price-update" 
                                   style="width: 120px; text-align: right; display: inline-block;" 
                                   value="${product.importPrice}" data-id="${product.id}" min="0">
                        </td>
                        <td class="text-right price-total">${formatMoney(totalPrice)}</td>
                        <td class="text-center">
                            <button type="button" class="btn-remove" data-id="${product.id}">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
            tbody.html(html);
            calculateTotal();
        }
        
        $('#addProductBtn').on('click', function() {
            const variantSelect = $('#productVariantSelect');
            const variantId = variantSelect.val();
            const productName = variantSelect.find('option:selected').data('product-name');
            const sku = variantSelect.find('option:selected').data('sku');
            const attributes = variantSelect.find('option:selected').data('attributes');
            const quantity = parseInt($('#quantity').val());
            const importPrice = parseInt($('#importPrice').val());
            
            if (!variantId) {
                Swal.fire('Lỗi', 'Vui lòng chọn biến thể sản phẩm', 'error');
                return;
            }
            
            if (quantity <= 0) {
                Swal.fire('Lỗi', 'Số lượng phải lớn hơn 0', 'error');
                return;
            }
            
            if (!importPrice || importPrice <= 0) {
                Swal.fire('Lỗi', 'Vui lòng nhập giá nhập', 'error');
                return;
            }
            
            const existingProduct = products.find(p => p.variant_id == variantId);
            if (existingProduct) {
                Swal.fire({
                    title: 'Sản phẩm đã tồn tại',
                    text: 'Bạn có muốn cập nhật số lượng và giá?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Cập nhật',
                    cancelButtonText: 'Hủy'
                }).then((result) => {
                    if (result.isConfirmed) {
                        existingProduct.quantity += quantity;
                        existingProduct.importPrice = importPrice;
                        renderProductTable();
                        Swal.fire('Thành công', 'Đã cập nhật sản phẩm', 'success');
                    }
                });
                return;
            }
            
            products.push({
                id: productIdCounter++,
                variant_id: variantId,
                productName: productName,
                sku: sku,
                attributes: attributes,
                quantity: quantity,
                importPrice: importPrice
            });
            
            renderProductTable();
            variantSelect.val('').trigger('change');
            $('#quantity').val(1);
            $('#importPrice').val('');
            
            Swal.fire('Thành công', 'Đã thêm sản phẩm vào danh sách', 'success');
        });
        
        $(document).on('click', '.btn-remove', function() {
            const id = parseInt($(this).data('id'));
            products = products.filter(p => p.id !== id);
            renderProductTable();
            Swal.fire('Đã xóa', 'Sản phẩm đã được xóa khỏi danh sách', 'info');
        });
        
        $(document).on('change', '.quantity-update', function() {
            const id = parseInt($(this).data('id'));
            const newQuantity = parseInt($(this).val());
            const product = products.find(p => p.id === id);
            if (product && newQuantity > 0) {
                product.quantity = newQuantity;
                renderProductTable();
            } else {
                Swal.fire('Lỗi', 'Số lượng không hợp lệ', 'error');
                $(this).val(product.quantity);
            }
        });
        
        $(document).on('change', '.price-update', function() {
            const id = parseInt($(this).data('id'));
            const newPrice = parseInt($(this).val());
            const product = products.find(p => p.id === id);
            if (product && newPrice > 0) {
                product.importPrice = newPrice;
                renderProductTable();
            } else {
                Swal.fire('Lỗi', 'Giá nhập không hợp lệ', 'error');
                $(this).val(product.importPrice);
            }
        });
        
        $('#submitBtn').on('click', function() {
            if (products.length === 0) {
                Swal.fire('Lỗi', 'Vui lòng thêm ít nhất một sản phẩm', 'error');
                return;
            }
            
            const receiptCode = $('#receiptCode').val();
            const note = $('#note').val();
            const totalAmount = calculateTotal();
            
            const formData = {
                _token: '{{ csrf_token() }}',
                code: receiptCode,
                note: note,
                total_amount: totalAmount,
                variants: products.map(p => ({
                    variant_id: p.variant_id,
                    quantity: p.quantity,
                    import_price: p.importPrice
                }))
            };
            
            Swal.fire({
                title: 'Xác nhận tạo phiếu',
                html: `
                    <div style="text-align: left;">
                        <p><strong>Mã phiếu:</strong> ${receiptCode}</p>
                        <p><strong>Số lượng sản phẩm:</strong> ${products.length}</p>
                        <p><strong>Tổng giá trị:</strong> ${formatMoney(totalAmount)}</p>
                        <p><strong>Ghi chú:</strong> ${note || 'Không có'}</p>
                    </div>
                `,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Tạo phiếu',
                cancelButtonText: 'Hủy'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("admin.product.import-receipts.store") }}',
                        type: 'POST',
                        data: formData,
                        dataType: 'json',
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: 'Thành công!',
                                    text: response.message,
                                    icon: 'success',
                                    confirmButtonText: 'Đóng'
                                }).then(() => {
                                    window.location.href = '{{ route("admin.product.import-receipts") }}';
                                });
                            } else {
                                Swal.fire('Lỗi!', response.message, 'error');
                            }
                        },
                        error: function(xhr) {
                            Swal.fire('Lỗi!', 'Có lỗi xảy ra, vui lòng thử lại', 'error');
                            console.error(xhr.responseText);
                        }
                    });
                }
            });
        });
    });
    </script>
@endsection
@push('scripts')
    @include('backend.components.scripts')
@endpush