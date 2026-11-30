<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
   protected $table = 'kategories';

    protected $fillable = [
        'jenis_proyek',
    ];

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class, 'kategori_id');
    }
}
