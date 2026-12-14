<?php

namespace App\Modules\Operations\Models;

use App\Modules\Operations\Factories\JabatanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama'])]
class Jabatan extends Model
{
    protected $table = 'jabatan';

    /** @use HasFactory<JabatanFactory> */
    use HasFactory;

    protected static function newFactory(): JabatanFactory
    {
        return JabatanFactory::new();
    }

    public function petugas(): HasMany
    {
        return $this->hasMany(Petugas::class);
    }
}
