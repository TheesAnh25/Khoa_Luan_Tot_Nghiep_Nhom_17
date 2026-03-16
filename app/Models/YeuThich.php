<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YeuThich extends Model
{
    protected $table = 'yeu_thich';

    protected $fillable = [
        'nguoi_dung_id',
        'dia_diem_id',
        'diem_tham_quan_id',
        'khach_san_id'
    ];
}