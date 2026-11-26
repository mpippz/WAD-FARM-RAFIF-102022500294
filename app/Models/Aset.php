<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aset extends Model
{
    protected $table = 'aset';

    public $timestamps = false;

    protected $fillable = ['nama_aset', 'jenis', 'merek', 'status', 'id_departemen'];

    public function departemen()
    {
        return $this->belongsTo(Departemen::class, 'id_departemen');
    }
}

