<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $table = 'tbl_teacher';

    protected $fillable = [
        'full_name',
        'gender',
        'tel',
    ];

    public $timestamps = false;
}