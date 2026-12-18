<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'suppliers';
    public $timestamps = true;

    // public function product()
    // {
    // 	return $this->hasMany('App\Product', 'supplier_id', 'id');
    // }
}
