<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Interfaces\ProductCatelogueServiceInterface;
use App\Models\ProductCatelogue;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ProductCatelogueController extends Controller
{
    private $breadcrumbs = [];
    private $productCatelogueService;
   
    public function __construct(ProductCatelogueServiceInterface $productCatelogueService){
        $this->productCatelogueService = $productCatelogueService;
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = "Quản lý danh mục sản phẩm";
        array_push($this->breadcrumbs,[
            "active"=>true,
            "url"=> route("admin.post-catelogue.create"),
            "name"=>"Quản lý danh mục sản phẩm"
         ]);
         $table_name = "Bảng quản lý danh mục sản phẩm ";
         $productCatelogue = $this->productCatelogueService->getAllProductCatelogue();   
         $pagination = $productCatelogue["data"];     
         $productCatelogue = $productCatelogue["html"];
         $total = 0;
         foreach($pagination as $item) {
            $total += $total +1 + count($item->children); 
         };
         $breadcrumbs = $this->breadcrumbs;
         return view("backend.product_catelogues.templates.index",compact("title","breadcrumbs","pagination","table_name","productCatelogue","total"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = "Quản lý danh mục sản phẩm";
        array_push($this->breadcrumbs,[
            "active"=>false,
            "url"=> route("admin.post-catelogue"),
            "name"=>"Quản lý danh mục sản phẩm"
        ],[
            "active"=>true,
            "url"=> route("admin.post-catelogue.create"),
            "name"=>"Thêm mới danh mục bài viết"
         ]);  
         $productCatelogues = $this->productCatelogueService->dropdownCatelogue();
         $breadcrumbs = $this->breadcrumbs;
         return view("backend.product_catelogues.templates.create",compact("breadcrumbs","title","productCatelogues"));
    }

    /**
     * Store a newly created resource in storage.
     */
  public function store(Request $request)
{
    // Validate chỉ trường code
    $validator = Validator::make($request->all(), [
        'cat_code' => [
            'required',
            'string',
            'max:50',
            'unique:product_catelogues,cat_code',
            'regex:/^[A-Z0-9_]+$/' // Chỉ cho phép chữ hoa, số và dấu gạch dưới
        ],
    ], [
        'cat_code.required' => 'Mã danh mục không được để trống',
        'cat_code.unique' => 'Mã danh mục đã tồn tại trong hệ thống',
        'cat_code.max' => 'Mã danh mục không được vượt quá 50 ký tự',
        'cat_code.regex' => 'Mã danh mục chỉ được nhập chữ hoa, số và dấu gạch dưới (_)',
    ]);
    
    // Nếu validation thất bại
    if ($validator->fails()) {
        return response()->json([
            'errors' => $validator->errors()
        ], 422);
    }
    
    // Gọi service để lưu
    if($this->productCatelogueService->StoreProductCatelogue($request->except("_token"))){
        return response()->json(["success","Thêm mới danh mục sản phẩm thành công"]);
    }
    else {
        return response()->json(["error","Thêm mới danh mục sản phẩm thất bại"]);
    }
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Code show detail nếu cần
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $title = "Quản lý danh mục sản phẩm - Sửa danh mục sản phẩm";
        array_push($this->breadcrumbs,[
            "active"=>false,
            "url"=> route("admin.product_catelogue"),
            "name"=>"Quản lý danh mục sản phẩm"
        ],[
            "active"=>true,
            "url"=> route("admin.post-catelogue.create"),
            "name"=>"Sửa danh mục bài viết"
         ]);  
        $breadcrumbs = $this->breadcrumbs;
        return $this->productCatelogueService->EditProductCatelogue(request(), $title, $breadcrumbs);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
{
    // Validate chỉ trường code
    $validator = Validator::make($request->all(), [
        'cat_code' => [
            'required',
            'string',
            'max:50',
            'unique:product_catelogues,cat_code,' . $id,
            'regex:/^[A-Z0-9_]+$/'
        ],
    ], [
        'cat_code.required' => 'Mã danh mục không được để trống',
        'cat_code.unique' => 'Mã danh mục đã tồn tại trong hệ thống',
        'cat_code.max' => 'Mã danh mục không được vượt quá 50 ký tự',
        'cat_code.regex' => 'Mã danh mục chỉ được nhập chữ hoa, số và dấu gạch dưới (_)',
    ]);
    
    // Nếu validation thất bại
    if ($validator->fails()) {
        return response()->json([
            'errors' => $validator->errors()
        ], 422);
    }
    
    // Gọi service để cập nhật
    if($this->productCatelogueService->UpdateProductCatelogue($request->except("_token"), $id)){
        return response()->json(["success","Sửa danh mục sản phẩm thành công"]);
    }
    else {
        return response()->json(["error","Sửa danh mục sản phẩm thất bại"]);
    }
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        DB::beginTransaction();
        try {
            ProductCatelogue::find($request->id)->forceDelete();
            DB::commit();
            return response()->json(["success", "Xoá thành công"]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(["error", "Xóa không thành công"]);
        }
    }
}