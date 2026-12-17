<?php

namespace App\Modules\Identity\Models;

use App\Modules\Identity\Factories\ClientFactory;
use App\Modules\Livestock\Models\Kandang;
use App\Modules\Livestock\Models\Ternak;
use App\Modules\Operations\Models\HealthRecord;
use App\Modules\Operations\Models\Petugas;
use App\Modules\Operations\Models\ProductionRecord;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_peternakan', 'alamat', 'no_telp', 'status'])]
class Client extends Model
{
    /** @use HasFactory<ClientFactory> */
    use HasFactory;

    protected static function newFactory(): ClientFactory
    {
        return ClientFactory::new();
    }

    /**
     * @return HasMany<User, $this>
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function kandang(): HasMany
    {
        return $this->hasMany(Kandang::class);
    }

    public function ternak(): HasMany
    {
        return $this->hasMany(Ternak::class);
    }

    public function petugas(): HasMany
    {
        return $this->hasMany(Petugas::class);
    }

    public function healthRecords(): HasMany
    {
        return $this->hasMany(HealthRecord::class);
    }

    public function productionRecords(): HasMany
    {
        return $this->hasMany(ProductionRecord::class);
    }
}
