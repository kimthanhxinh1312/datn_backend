<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImportReceiptDetail extends Model
{
    protected $fillable = ['import_receipt_id', 'product_variant_id', 'quantity', 'import_price'];
    
    public function importReceipt()
    {
        return $this->belongsTo(ImportReceipt::class);
    }
    
    public function productVariant()
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }
}