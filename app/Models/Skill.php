<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    use HasFactory;

    /**
     * Nama tabel (opsional kalau beda dari default)
     */
    protected $table = 'skills';

    /**
     * Primary key (opsional)
     */
    protected $primaryKey = 'id';

    /**
     * Apakah pakai timestamps (created_at & updated_at)
     */
    public $timestamps = true;

    /**
     * Kolom yang boleh diisi (mass assignment)
     */
    protected $fillable = [
        'name',
        'level',
        'percentage',
        'description'
    ];

    /**
     * Casting tipe data
     */
    protected $casts = [
        'percentage' => 'integer',
    ];

    /**
     * Default value attribute
     */
    protected $attributes = [
        'level' => 'Beginner',
        'percentage' => 0,
    ];

    /**
     * Scope untuk filter skill berdasarkan level
     */
    public function scopeLevel($query, $level)
    {
        return $query->where('level', $level);
    }

    /**
     * Accessor untuk menampilkan level dengan huruf besar di awal
     */
    public function getLevelAttribute($value)
    {
        return ucfirst($value);
    }

    /**
     * Accessor untuk format percentage (contoh: 80%)
     */
    public function getPercentageAttribute($value)
    {
        return $value . '%';
    }

    /**
     * Mutator untuk memastikan percentage berupa angka
     */
    public function setPercentageAttribute($value)
    {
        $this->attributes['percentage'] = (int) $value;
    }

    /**
     * Contoh relasi (opsional)
     * Misal skill dimiliki oleh banyak project
     */
    public function projects()
    {
        return $this->belongsToMany(Project::class);
    }
}