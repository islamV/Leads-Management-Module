<?php

namespace App\Models;

use App\Enums\DealStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Deal extends Model
{
    use HasUuids;
    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'lead_id',
        'product_service',
        'budget',
        'status',
        'notes',
    ];

    protected $casts = [
        'status' => DealStatus::class,
        'budget' => 'decimal:2',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function actions(): HasMany
    {
        return $this->hasMany(Action::class);
    }
}
