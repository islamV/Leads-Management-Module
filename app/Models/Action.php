<?php

namespace App\Models;

use App\Enums\ActionType;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Action extends Model
{
        use HasUuids;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'deal_id',
        'type',
        'scheduled_at',
        'notes',
    ];

    protected $casts = [
        'type' => ActionType::class,
        'scheduled_at' => 'datetime',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];

    public function deal(): BelongsTo
    {
        return $this->belongsTo(Deal::class);
    }
}
