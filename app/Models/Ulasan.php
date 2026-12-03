<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ulasan extends Model
{
    protected $table = 'tbl_ulasan';

    protected $primaryKey = 'id_ulasan';

    protected $fillable = [
        'portofolio_id',
        'nama_pengulas',
        'rating',
        'komentar',
    ];

    /**
     * @return BelongsTo<Portofolio, $this>
     */
    public function portofolio(): BelongsTo
    {
        return $this->belongsTo(Portofolio::class, 'portofolio_id', 'id_portofolio');
    }
}
