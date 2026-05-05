<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BillDetail extends Model
{
    protected $table = 'bill_detail';

    public function product()
    {
        return $this->belongsTo(Product::class, 'id_product', 'id');
    }
}
