<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataPribadi extends Model
{
    protected $table = 'tbl_data_pribadi';

    protected $primaryKey = 'id_data';

    public $timestamps = false;

    protected $guarded = [];
}
