<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class AuditLog extends Model
{
    protected $fillable = [
        'admin_id',
        'action',
        'target_type',
        'target_id',
        'description',
        'ip_address',
    ];

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    /**
     * Mencatat aksi penting ke log audit.
     */
    public static function record(
        ?User $actor,
        string $action,
        string $description,
        ?Model $target = null,
        ?string $ipAddress = null
    ): ?self {
        if (! Schema::hasTable('audit_logs')) {
            return null;
        }

        return static::create([
            'admin_id' => $actor?->id,
            'action' => $action,
            'target_type' => $target ? class_basename($target) : null,
            'target_id' => $target?->getKey(),
            'description' => $description,
            'ip_address' => $ipAddress ?? request()?->ip(),
        ]);
    }
}
