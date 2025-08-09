<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RentHouse extends Model
{
    use HasFactory;
    protected $fillable=[
        'user_id',
        'method',
        'category_type',
        'address',
        'province',
        'city',
        'rooms',
        'bathrooms',
        'price',
        'contact_number',
        'further_details',
        'first_img',
        'second_img',
        'third_img'
    ];
}
