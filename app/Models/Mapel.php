<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mapel extends Model
{
    protected $table = 'mapel';
    protected $primaryKey = 'id_mapel';
    public $timestamps = false;

    protected $fillable = ['nama_mapel', 'biaya'];

    public function jadwal()
    {
        return $this->hasMany(Jadwal::class, 'id_mapel', 'id_mapel');
    }
}