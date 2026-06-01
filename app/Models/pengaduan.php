<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pengaduan extends Model
{
    use HasFactory;
    protected $fillable = ['masyarakat_id', 'kategori_id', 'tanggalpengaduan', 'isipengaduan', 'foto', 'Status'];
    protected $table = 'pengaduan';
    // relasi ke table kategori
    public function kategori_pengaduan()
    {
        return $this->belongsTo('kategori_pengaduan', 'kategori_id', 'id');
    }
    // relasi ke table tanggapan
    public function tanggapan()
    {
        return $this->hasMany('tanggapan', 'pengaduan_id', 'id');
    }
    // nilai balik ke table user
    public function user()
    {
        return $this->belongsTo('users', 'masyarakat_id', 'id');
    }
    
}
