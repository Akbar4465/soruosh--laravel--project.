<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class product extends Model
{
    use SoftDeletes;

    protected $fillable =[
        'title',
        'link',
        'pic',
        'sku',
        'count',
        'material',
        'weight',
        'price',
        'discount_price',
        'description',
        'deatal',
        'status',
        'deleted_at',
        




    ];
}
