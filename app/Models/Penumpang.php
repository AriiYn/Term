<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penumpang extends Model
{
    use HasFactory;
    protected $table = 'penumpang';
    protected $fillable = ['nama_bus', 'jumlah_penumpang','jurusan'];

    public function bus()
    {
        return $this->belongsTo(Bus::class, 'nama_bus', 'nama_bus');
    }
}
