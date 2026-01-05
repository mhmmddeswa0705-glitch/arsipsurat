<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuratMasuk extends Model
{
    protected $table = 'surat_masuk';

    protected $fillable = [
        'no_surat','pengirim','tanggal_surat',
        'tanggal_terima','perihal','file','keterangan'
    ];
}
