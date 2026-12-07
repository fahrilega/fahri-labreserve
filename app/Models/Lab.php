<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lab extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_lab',
        'lokasi',
        'kapasitas',
        'fasilitas',
    ];

    public function images()
    {
        return $this->hasMany(LabImage::class);
    }
}
