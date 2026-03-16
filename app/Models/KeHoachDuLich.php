<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KeHoachDuLich extends Model
{
    protected $table = 'ke_hoach_du_lich';

    protected $fillable = [
        'nguoi_dung_id',
        'dia_diem_id',
        'ngay_bat_dau',
        'ngay_ket_thuc',
        'ngan_sach',
        'so_nguoi',
        'loai_khach_san',
        'trang_thai',
        'duoc_ai_tao',
        'ngay_tao'
    ];

    public $timestamps = false;
}