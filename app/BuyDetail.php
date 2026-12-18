<?php

namespace App;
use Illuminate\Database\Eloquent\Model;

class BuyDetail extends Model
{

    protected $table = 'buys_detail';
    protected $primaryKey = 'id';
    protected $guarded = [];

    public function product()
    {
        return $this->hasOne('App\Product', 'id', 'product_id');
    }
}
