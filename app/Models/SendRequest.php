<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SendRequest extends Model
{
    use HasFactory;
    protected $fillable=[
        'from_id',
        'to_id',
        'email',
        'name',
        'property_id',
        'category_type',
        'method_type',
        'response'
    ];
}
