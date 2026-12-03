<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hobi extends Model
{
    protected $table = 'tbl_hobi';

    protected $primaryKey = 'id_hobi';

    public $timestamps = false;

    protected $guarded = [];
}
