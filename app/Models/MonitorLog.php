<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonitorLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'resource_id',
        'status',
        'response_time',
        'http_code',
        'error_message',
        'response_headers',
        'location_data',
        'checked_at'
    ];

    protected $casts = [
        'response_headers' => 'array',
        'location_data' => 'array',
        'checked_at' => 'datetime',
        'response_time' => 'decimal:3'
    ];

    public function resource()
    {
        return $this->belongsTo(Resource::class);
    }
}
