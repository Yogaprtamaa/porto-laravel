<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendidikan extends Model
{
    protected $table = 'tbl_pendidikan';

    protected $primaryKey = 'id_pendidikan';

    public $timestamps = false;

    protected $guarded = [];
}
