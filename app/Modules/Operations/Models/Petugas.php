<?php

namespace App\Modules\Operations\Models;

use App\Modules\Identity\Models\Client;
use App\Modules\Identity\Models\User;
use App\Modules\Operations\Factories\PetugasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['client_id', 'user_id', 'jabatan_id'])]
class Petugas extends Model
{
    protected $table = 'petugas';

    /** @use HasFactory<PetugasFactory> */
    use HasFactory;

    protected static function newFactory(): PetugasFactory
    {
        return PetugasFactory::new();
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class);
    }

    public function healthRecords(): HasMany
    {
        return $this->hasMany(HealthRecord::class);
    }
}
