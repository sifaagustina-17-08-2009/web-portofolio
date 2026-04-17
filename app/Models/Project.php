<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    // Nama tabel (opsional)
    protected $table = 'projects';

    // Kolom yang bisa diisi
    protected $fillable = [
        'title',
        'description',
        'image',
        'link'
    ];

    // Format tanggal (opsional tapi bagus)
    protected $dates = [
        'created_at',
        'updated_at',
    ];

    // Default value (opsional)
    protected $attributes = [
        'image' => 'default.png',
        'link' => '#',
    ];
}