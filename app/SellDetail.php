<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SellDetail extends Model
{
    protected $table = 'sells_detail';
    protected $primaryKey = 'id';
    protected $guarded = [];

    public function product()
    {
        return $this->hasOne('App\Product', 'id', 'product_id');
    }
}
