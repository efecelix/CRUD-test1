<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ogrenci extends Model
{
    protected $fillable = [
        'ogrenci_no',
        'ad',
        'soyad',
        'bolum',
        'email',
    ];
}
