<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class product extends Model
{
    protected $table = 'product';
    protected $primaryKey = 'product_id';
    public $timestamps = false;
    protected $fillable = [
        'product_id',
        'user_id',
        'product_name',
        'product_price',
        'product_stock'
    ];

    public function products()
    {
        return $this->hasMany(User::class, 
        'product_id',
        'user_id',
        'product_name',
        'product_price',
        'product_stock');
    }
}
