<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    //
    protected $fillable = [
    'name',
    'class',
    'fee_amount',
    'payment_method',
    'payment_status',
    'transaction_id'
];
}
