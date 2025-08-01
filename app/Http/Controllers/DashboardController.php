<?php
namespace App\Http\Controllers;

use App\Models\ResourceType;
use App\Models\Resource;
use App\Models\MonitorLog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB; // Added DB facade for more efficient chart data queries
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index()
    {
        $resourceTypes = ResourceType::withCount('resources')
            ->withAvg('resources', 'current_response_time')
            ->get();

        $totalResources = Resource::count();
        $upResources = Resource::where('current_status', 'up')->count();
        $downResources = Resource::whereIn('current_status', ['down', 'timeout', 'error'])->count();

        // Recent logs
        $recentLogs = MonitorLog::with('resource')
            ->orderBy('checked_at', 'desc')
            ->limit(5)
            ->get();

        $responseTimes = $resourceTypes->map(function ($type) {
            $avgResponseTime = $type->resources_avg_current_response_time ?? 0;
            return [
                'name' => $type->name,
                'avg_response_time' => round($avgResponseTime, 0),
            ];
        })->toArray();

        // Calculate overall average response time
        $avgResponseTime = Resource::avg('current_response_time') ?? 0;
        $avgResponseTime = round($avgResponseTime, 0);
        $slowestResources = Resource::with('resourceType')
            ->whereNotNull('current_response_time')
            ->orderBy('current_response_time', 'desc')
            ->take(5)
            ->get();


        Log::info('Slowest Resources', [
            'count' => $slowestResources->count(),
            'data' => $slowestResources->toArray(),
        ]);


        $responseChartData = $this->prepareResponseChartData();

        // Recent resources
        $recentResources = Resource::latest()->take(5)->with('resourceType')->get();

        return view('dashboard.index', compact(
            'resourceTypes',
            'totalResources',
            'upResources',
            'downResources',
            'recentLogs',
            'responseTimes',
            'recentResources',
            'avgResponseTime',
            'slowestResources',
            'responseChartData'
        ));
    }

    /**
     * Prepares response time data for a chart over the last 24 hours.
     * This implementation uses a single, efficient database query to
     * get hourly averages, avoiding N+1 query issues.
     *
     * @return array
     */
    protected function prepareResponseChartData()
    {
        $endTime = Carbon::now();
        $startTime = $endTime->copy()->subHours(24);
        $labels = [];

        // Generate hourly labels for the last 24 hours
        for ($time = $startTime->copy(); $time <= $endTime; $time->addHour()) {
            $labels[] = $time->format('H:i');
        }

        $hourlyData = MonitorLog::query()
            ->select('resource_id')
            ->selectRaw('AVG(response_time) as avg_response_time')
            ->selectRaw('DATE_FORMAT(checked_at, "%Y-%m-%d %H:00:00") as hour_label')
            ->whereBetween('checked_at', [$startTime, $endTime])
            ->groupBy('resource_id', 'hour_label')
            ->orderBy('hour_label', 'asc')
            ->get()
            ->groupBy('resource_id');

        $resources = Resource::all();
        $datasets = [];

        foreach ($resources as $resource) {
            $data = array_fill(0, count($labels), null);
            if ($hourlyData->has($resource->id)) {
                $resourceData = $hourlyData->get($resource->id);
                foreach ($resourceData as $item) {
                    $itemHour = Carbon::parse($item->hour_label);

                    $hourIndex = floor($itemHour->diffInHours($startTime));
                    if ($hourIndex >= 0 && $hourIndex < count($labels)) {
                        $data[$hourIndex] = round($item->avg_response_time, 2);
                    }
                }
            }

            $datasets[] = [
                'name' => $resource->name,
                'data' => $data,
                'color' => '#' . str_pad(dechex(mt_rand(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT),
            ];
        }

        return [
            'labels' => $labels,
            'datasets' => $datasets,
        ];
    }

    public function type($type)
    {
        $resourceType = ResourceType::where('name', $type)->firstOrFail();
        $resources = Resource::where('resource_type_id', $resourceType->id)
            ->with('monitorLogs')
            ->paginate(10);

        return view('dashboard.type', compact('resourceType', 'resources'));
    }
}
