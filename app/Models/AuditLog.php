<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    public $timestamps = false;
    protected $fillable = ['actor_id', 'action', 'target_entity', 'created_at'];
    protected $casts = ['created_at' => 'datetime'];

    public function actor() { return $this->belongsTo(User::class, 'actor_id'); }

    public static function record(string $action, ?string $target = null, ?int $actorId = null): void
    {
        static::create(['actor_id' => $actorId ?? auth()->id(), 'action' => $action, 'target_entity' => $target, 'created_at' => now()]);
    }
}
