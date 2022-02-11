<?php

namespace App;
use Illuminate\Database\Eloquent\Model;

class Buy extends Model
{

    protected $table = 'buys';
    protected $primaryKey = 'id';
    protected $guarded = [];

    public function supplier()
    {
        return $this->belongsTo('App\Supplier', 'id', 'supplier_id');
    }
}
