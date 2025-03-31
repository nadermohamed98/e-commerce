<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Header extends Model
{
    protected $guarded = [];

    public function links(){
        return $this->hasMany(HeaderLink::class);
    }

    public function coupon(){
        return $this->belongsTo(Coupon::class);
    }
}
