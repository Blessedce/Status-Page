<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resource extends Model
{
    use HasFactory;

    protected $fillable = [
        'resource_type_id',
        'name',
        'url_or_address',
        'description',
        'check_interval',
        'is_active',
        'last_checked_at',
        'current_status',
        'current_response_time',
        'location_data'
    ];

    protected $casts = [
        'location_data' => 'array',
        'last_checked_at' => 'datetime',
        'current_response_time' => 'decimal:3'
    ];

    public function resources()
    {
        return $this->hasMany(Resource::class);
    }
    public function resourceType()
    {
        return $this->belongsTo(ResourceType::class);
    }

    public function monitorLogs()
    {
        return $this->hasMany(MonitorLog::class);
    }

    public function getStatusColorAttribute()
    {
        return match($this->current_status) {
            'up' => 'success',
            'down' => 'danger',
            'timeout' => 'warning',
            'error' => 'danger',
            default => 'secondary'
        };
    }

    public function getIconAttribute()
    {
        $icons = [
            'server' => 'server',
            'url' => 'globe',
            'webhook' => 'link',
            'api' => 'code',
            'database' => 'database',
        ];
        return $icons[strtolower($this->name)] ?? 'cog';
    }
}
