<?php

namespace App\Models;

use Database\Factories\PortofolioFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Portofolio extends Model
{
    /** @use HasFactory<PortofolioFactory> */
    use HasFactory;

    protected $table = 'tbl_portofolio';

    protected $primaryKey = 'id_portofolio';

    public $timestamps = false;

    protected $fillable = [
        'kategori_id',
        'judul',
        'deskripsi',
        'gambar',
        'tags',
        'link',
        'label_link',
        'gaya_link',
        'urutan',
    ];

    /**
     * @return BelongsTo<Kategori, $this>
     */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id', 'id_kategori');
    }

    /**
     * @return HasMany<Ulasan, $this>
     */
    public function ulasan(): HasMany
    {
        return $this->hasMany(Ulasan::class, 'portofolio_id', 'id_portofolio');
    }
}
