<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penghuni extends Model
{
    use HasFactory;

    protected $table = 'penghunis';

    protected $fillable = [
        'nama',
        'ktp',
        'pekerjaan',
        'hp',
        'kamar',
        'kd_nama',
        'kd_hubungan',
        'kd_hp',
    ];
}
