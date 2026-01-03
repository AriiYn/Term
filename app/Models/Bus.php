<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bus extends Model
{
    use HasFactory;
    protected $table = 'bus';
    protected $fillable = ['nama_bus', 'kelas', 'jurusan', 'foto'];

    public function penumpang()
    {
        return $this->hasOne(Penumpang::class, 'nama_bus', 'nama_bus');
    }
}
