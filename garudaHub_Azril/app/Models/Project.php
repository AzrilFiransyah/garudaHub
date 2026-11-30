<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
   protected $fillable = [
        'judul',
        'deskripsi',
        'budget_min',
        'budget_max',
        'status',
        'batas_lelang',
        'kategori_id',
        'client_id',
    ];

    protected function casts(): array
    {
        return [
            'batas_lelang' => 'date',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function bids(): HasMany
    {
        return $this->hasMany(Bid::class, 'project_id');
    }
}
