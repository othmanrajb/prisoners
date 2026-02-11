<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prison extends Model
{
    use HasFactory;
    protected $fillable = [
        'prison_name',
        'prison_city',
        'prison_code',
        'prison_manager',
        'prisoners_number',
    ];
}
