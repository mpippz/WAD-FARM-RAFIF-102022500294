<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Departemen extends Model
{
    protected $table = 'departemen';

    public $timestamps = false;

    protected $fillable = ['nama_departemen', 'lokasi', 'penanggung_jawab'];

    public function aset()
    {
        return $this->hasMany(Aset::class, 'id_departemen');
    }
}
