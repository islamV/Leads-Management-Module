<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Deal extends Model
{
       protected $fillable = [
            'lead_id',
            'title',
            'amount',
            'status',
        ];
    
        protected $casts = [
            'created_at' => 'datetime:Y-m-d H:i:s',
            'updated_at' => 'datetime:Y-m-d H:i:s',
        ];
    
        public function lead() : \Illuminate\Database\Eloquent\Relations\BelongsTo
        {
            return $this->belongsTo(Lead::class);
        }
        
        public function actions() : \Illuminate\Database\Eloquent\Relations\HasMany
        {
            return $this->hasMany(Action::class);
        }
}
