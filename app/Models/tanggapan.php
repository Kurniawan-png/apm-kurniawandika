<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tanggapan extends Model
{
    protected $fillable = ['users_id','pengaduan_id', 'tanggaltanggapan', 'tanggapan'];
    protected $table = 'tanggapan';
    //Nilai balik ke table pengaduan
    public function pengaduan()
    {
        return $this->belongsTo('pengaduan', 'pengaduan_id', 'id');
    }
    // Nilai balik ke table user
    public function user()
    {
        return $this->belongsTo('users', 'users_id', 'id');
    }
}
