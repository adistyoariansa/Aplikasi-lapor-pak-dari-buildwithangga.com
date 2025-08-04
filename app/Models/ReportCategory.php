<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Database\Eloquent\Model;

class ReportCategory extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'name',
        'image'
    ];
}
