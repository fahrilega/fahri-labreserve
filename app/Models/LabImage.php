<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabImage extends Model
{
    use HasFactory;

    protected $fillable = ['lab_id', 'image_path'];

    public function lab()
    {
        return $this->belongsTo(Lab::class);
    }
}
