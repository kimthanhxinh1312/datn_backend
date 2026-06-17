@extends('backend.index')
@section('style')
    @include('backend.components.head')
    <link href="{{ asset('backend/css/plugins/dataTables/datatables.min.css') }}" rel="stylesheet">
    <style>
    
    .modal-title {
        font-size: 1.75rem;
        font-weight: bold;
    }
    
    .table-borderless th {
        width: 150px;
        font-weight: bold;
        font-size: 1.1rem;
    }
    
    .table td, .table th {
        font-size: 1.1rem;
    }
    
    .gallery img {
        width: 80px;
        height: 80px;
        margin-right: 8px;
    }
    
    .modal-footer .btn {
        font-size: 1.1rem;
    }
    
    /* Style cho phần filter và table */
    .wrapper-content {
        background: #f8fafc;
        padding: 20px 20px 0 !important;
    }
    
    .ibox {
        background: white;
        border-radius: 15px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.05);
        margin-bottom: 20px;
    }
    
    .ibox-content {
        border: none !important;
        padding: 25px !important;
    }
    
    /* Style cho phân trang */
    .dataTables_paginate {
        margin-top: 15px;
    }
    
    .pagination {
        display: flex;
        gap: 5px;
    }
    
    .page-item .page-link {
        border-radius: 8px;
        color: #4e73df;
        border: 1px solid #e3e6f0;
        padding: 8px 14px;
        font-size: 13px;
    }
    
    .page-item.active .page-link {
        background: #4e73df;
        border-color: #4e73df;
        color: white;
    }
    
    .page-item.disabled .page-link {
        color: #b7b9cc;
    }
    .float-e-margins {
        margin-top: 20px;
    }
    
    /* Style cho bảng */
    .table {
        margin-bottom: 0;
    }
    
    .table thead th {
        border-bottom: 2px solid #eef2f7;
        font-weight: 600;
        color: #2c3e50;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        background: #f8fafc;
        padding: 15px 12px;
    }
    
    .table tbody td {
        padding: 15px 12px;
        vertical-align: middle;
        border-bottom: 1px solid #eef2f7;
    }
    
    .table tbody tr:hover {
        background: #f8fafc;
    }
    
    .btn {
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 12px;
        transition: all 0.2s;
    }
    
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 10px rgba(0,0,0,0.1);
    }
    
    </style>
@endsection
@section('title')
    {{ $title }}
@endsection
@section('content')
    @include('backend.components.breadcrumb')
    <div class="wrapper wrapper-content animated fadeInRight">
        <!-- Thống kê -->
        @include('backend.products.components.stats')
        
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox float-e-margins">
                    <div class="ibox-content">
                        <!-- Bộ lọc -->
                        @include('backend.products.components.fillter')
                        
                        <!-- Bảng sản phẩm -->
                        @include('backend.products.components.table')
                        
                        <!-- Phân trang -->
                        <div class="row mt-4">
                            <div class="col-sm-6">
                                <div class="per_page">
                                    <p style="color: #6c757d; font-size: 13px; margin: 10px 0;">
                                        Hiển thị <strong>{{ $products->firstItem() ?? 0 }}</strong> 
                                        đến <strong>{{ $products->lastItem() ?? 0 }}</strong> 
                                        trong tổng số <strong>{{ $products->total() }}</strong> sản phẩm
                                    </p>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="dataTables_paginate paging_simple_numbers float-right" id="DataTables_Table_0_paginate">
                                    {{ $products->appends(request()->query())->links() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    @include('backend.components.scripts');
    @include('backend.components.handles.switchery');
    @include('backend.components.toastmsg');
    <script src="{{ asset('backend/js/framework/delete2.js') }}"></script>
    @include('backend.components.handles.delete');
    <script src="{{ asset('backend/js/plugins/dataTables/datatables.min.js') }}"></script>
    <script src="{{ asset('backend/js/framework/table.js') }}"></script>
    @include('backend.products.handle.productdetail')
@endpush