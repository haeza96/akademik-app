<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dokumen extends Model
{
    protected $table = 'dokumens';

    public const KATEGORI = ['Proposal', 'Laporan', 'Surat', 'Lainnya'];

    protected $fillable = ['user_id', 'judul', 'kategori', 'disk', 'path', 'original_name', 'mime_type', 'size'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lampirans(): HasMany
    {
        return $this->hasMany(Lampiran::class);
    }
}
