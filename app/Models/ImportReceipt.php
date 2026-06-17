<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImportReceipt extends Model
{
    protected $fillable = ['code', 'note', 'status'];
    
    public function details()
    {
        return $this->hasMany(ImportReceiptDetail::class, 'import_receipt_id');
    }
}