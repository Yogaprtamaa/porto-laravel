<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    protected $table = 'tbl_kategori';

    protected $primaryKey = 'id_kategori';

    protected $fillable = [
        'nama',
        'slug',
    ];

    /**
     * @return HasMany<Portofolio, $this>
     */
    public function portofolios(): HasMany
    {
        return $this->hasMany(Portofolio::class, 'kategori_id', 'id_kategori');
    }
}
