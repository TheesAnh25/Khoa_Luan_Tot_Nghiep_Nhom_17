<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NgayLichTrinh extends Model
{
    protected $table = 'ngay_lich_trinh';

    protected $fillable = [
        'ke_hoach_id',
        'so_ngay',
        'ngay'
    ];

    public $timestamps = false;

    public function keHoach()
    {
        return $this->belongsTo(KeHoachDuLich::class, 'ke_hoach_id');
    }
}