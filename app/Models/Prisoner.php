<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prisoner extends Model
{
    use HasFactory;
    protected $fillable =[
        'first_name',
        'last_name',
        'national_id',
        'prisoner_number',
        'prisoner_card_id',
        'phone_number',
        'date_of_birth',
        'is_active',
        'entry_date',
        'cri_type',
        'prison_name',
    ];
}
