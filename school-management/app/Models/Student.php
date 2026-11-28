<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'admission_no',
        'name',
        'class_name',
        'section',
        'date_of_birth',
        'gender',
        'guardian_name',
        'phone',
        'address',
    ];
}
