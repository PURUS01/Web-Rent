<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable=[
        'user_id',
        'method',
        'category_type',
        'vehicle_type',
        'address',
        'province',
        'city',
        'price',
        'contact_number',
        'further_details',
        'first-img',
        'second_img',
        'third_img'
    ];
    
}
