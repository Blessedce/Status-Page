<?php
namespace App\Console\Commands;

use App\Jobs\MonitorResource;
use App\Models\Resource;
use Illuminate\Console\Command;

class MonitorResources extends Command
{
    protected $signature = 'monitor:resources';
    protected $description = 'Monitor all active resources';

    public function handle()
    {
        $resources = Resource::where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('last_checked_at')
                    ->orWhere('last_checked_at', '<=', now()->subSeconds(300));
            })
            ->get();

        foreach ($resources as $resource) {
            MonitorResource::dispatch($resource);
        }

        $this->info('Dispatched ' . $resources->count() . ' monitoring jobs.');
    }
}
