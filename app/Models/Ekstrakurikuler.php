<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ekstrakurikuler extends Model
{
    protected $primaryKey = 'id_kegiatan';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['id_kegiatan', 'gambar', 'nama_kegiatan', 'hari', 'waktu', 'pembina'];
}
