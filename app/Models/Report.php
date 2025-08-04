<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Report extends Model
{
    use softDeletes;
    protected $fillable = [
        'code',
        'resident_id',
        'report_category_id',
        'title',
        'description',
        'image',
        'lat',
        'lng',
        'address'
    ];

    public function resident()
    {
        //satu laporan dimiliki oleh satu resident
        return $this->belongsTo(Resident::class);

    }
    public function reportCategory ()
    {
      //satu laporan dimiliki oleh satu category
      return $this->belongsTo(ReportCategory::class);
    }

    public function ReportStatuses()
    {
      //satu report bisa memiliki banyak status
      return $this->hasMany(ReportStatus::class);
    }
}
