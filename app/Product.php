<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    public $timestamps = true;

    public function category()
    {
    	return $this->belongsTo('App\Category', 'category_id');
    }

    // public function supplier()
    // {
    // 	return $this->belongsTo('App\Supplier', 'supplier_id');
    // }
}
