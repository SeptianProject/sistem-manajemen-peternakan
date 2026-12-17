<?php

namespace App\Modules\Commerce\Models;

use App\Modules\Identity\Models\Client;
use App\Modules\Operations\Models\JenisProduksi;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['client_id', 'jenis_produksi_id', 'name', 'description', 'unit_price', 'stock_quantity', 'unit', 'is_active'])]
class Product extends Model
{
    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'stock_quantity' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function productionType(): BelongsTo
    {
        return $this->belongsTo(JenisProduksi::class, 'jenis_produksi_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
