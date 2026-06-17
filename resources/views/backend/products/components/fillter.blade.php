{{-- backend/products/components/fillter.blade.php --}}
<div class="ibox-content_top">
    <div class="form_seach" style="padding-bottom: 12px">
        <form method="GET" class="row" id="filterForm">
            <div class="col-md-2 p-2" style="padding-right: 2px !important">
                <input type="text" class="form-control" name="ky_tu" @if(request()->has('ky_tu')) value="{{ request('ky_tu') }}" @endif placeholder="Tìm kiếm theo tên">
            </div>
            <div class="col-md-2 p-2" style="padding-right: 2px !important">
                <select name="chuyen_muc" class="form-control">
                    <option value="">-- Chọn danh mục --</option>
                    @if(isset($categories) && count($categories) > 0)
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" 
                                @if(request('chuyen_muc') == $category->id) selected @endif>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>
            <div class="col-md-2 p-2" style="padding-right: 2px !important">
                <select name="trang_thai" id="" class="form-control">
                    <option value="">-- Chọn trạng thái --</option>
                    <option @if(request('trang_thai') == '1') selected @endif value="1">Hoạt động</option>
                    <option @if(request('trang_thai') == '0') selected @endif value="0">Không hoạt động</option>
                </select>
            </div>
            <div class="col-md-2 p-2">
                <div>
                    <input type="datetime-local" name="ngay_dang" @if(request()->has('ngay_dang')) value="{{ request('ngay_dang') }}" @endif class="form-control" placeholder="Ngày đăng">
                </div>
            </div>
            <div class="col-md-4 d-flex align-items-center" style="padding-left: 12px;display: flex; justify-content: space-between; gap: 8px;">
                <button type="submit" class="btn btn-search">
                    <i class="fa fa-search"></i> Tìm kiếm
                </button>
                
                @php
                    $hasFilter = request()->has('ky_tu') || 
                                  request()->has('chuyen_muc') || 
                                  request()->has('trang_thai') || 
                                  request()->has('ngay_dang') || 
                                  request()->has('stock_status');
                @endphp
                
                @if($hasFilter)
                    <a href="{{ route('admin.product') }}" class="btn btn-reset">
                        <i class="fa fa-rotate-left"></i> Xóa lọc
                    </a>
                @endif
                
                <a class="btn btn-add" href="{{route('admin.product.create')}}">
                    <i class="fa fa-plus"></i> Thêm mới
                </a>
            </div>
            
            {{-- Giữ lại stock_status để hiển thị khi lọc từ stats --}}
            @if(request()->has('stock_status'))
                <input type="hidden" name="stock_status" value="{{ request('stock_status') }}">
            @endif
        </form>
    </div>
</div>

<style>
    .form_seach .btn {
        border-radius: 8px;
        font-weight: 500;
        font-size: 13px;
        padding: 8px 20px;
        transition: all 0.2s ease;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    /* Nút Tìm kiếm */
    .form_seach .btn-search {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        color: white;
        box-shadow: 0 2px 5px rgba(78, 115, 223, 0.3);
    }
    
    .form_seach .btn-search:hover {
        background: linear-gradient(135deg, #224abe 0%, #1a3a9e 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(78, 115, 223, 0.4);
        color: white;
    }
    
    /* Nút Xóa lọc - Nền đỏ chữ trắng */
    .form_seach .btn-reset {
        background: linear-gradient(135deg, #e74a3b 0%, #c0392b 100%);
        color: white;
        box-shadow: 0 2px 5px rgba(231, 74, 59, 0.3);
    }
    
    .form_seach .btn-reset:hover {
        background: linear-gradient(135deg, #c0392b 0%, #a93226 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(231, 74, 59, 0.4);
        color: white;
    }
    
    /* Nút Thêm mới */
    .form_seach .btn-add {
        background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%);
        color: white;
        box-shadow: 0 2px 5px rgba(40, 167, 69, 0.3);
    }
    
    .form_seach .btn-add:hover {
        background: linear-gradient(135deg, #1e7e34 0%, #166b2c 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(40, 167, 69, 0.4);
        color: white;
    }
    
    /* Active effect khi click */
    .form_seach .btn:active {
        transform: translateY(0);
    }
    
    .form-control {
        border-radius: 8px;
        border: 1px solid #e3e6f0;
        font-size: 13px;
        padding: 8px 12px;
        transition: all 0.2s ease;
    }
    
    .form-control:focus {
        border-color: #4e73df;
        box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        outline: none;
    }
    
    select.form-control {
        cursor: pointer;
        background-color: white;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .form_seach .btn {
            padding: 6px 12px;
            font-size: 12px;
        }
    }
</style>