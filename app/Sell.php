<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Sell extends Model
{
    protected $table = 'sells';
    protected $primaryKey = 'id';
    protected $guarded = [];

    public function customer()
    {
        return $this->hasOne('App\Customer', 'id', 'customer_id');
    }

    public function user()
    {
        return $this->hasOne('App\User', 'id', 'id_user');
    }
}
