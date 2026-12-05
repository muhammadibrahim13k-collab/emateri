<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model {
    protected $fillable = ['nama_kategori', 'warna_badge'];
    public function materis() { return $this->hasMany(Materi::class); }
}