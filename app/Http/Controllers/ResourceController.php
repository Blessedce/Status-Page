<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use App\Models\ResourceType;
use App\Models\MonitorLog;
use App\Services\MonitoringService;
use App\Notifications\ResourceCreated;
use App\Notifications\ResourceUpdated;
use App\Notifications\ResourceDeleted;
use App\Notifications\ResourceStatusChanged;
use App\Notifications\EmailNotifier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Notification;

class ResourceController extends Controller
{
    protected $monitoringService;

    public function __construct(MonitoringService $monitoringService)
    {
        $this->monitoringService = $monitoringService;
    }

    public function index()
    {
       $resourceTypes = ResourceType::withCount('resources')->get();
        return view('resources.index', compact('resourceTypes'));
    }

    public function create()
    {
        $resourceTypes = ResourceType::all();
        return view('resources.create', compact('resourceTypes'));
    }

    public function store(Request $request)
    {
        $input = $request->all();
        $input['is_active'] = $request->has('is_active');

        $validator = Validator::make($input, [
            'name' => 'required|string|max:255|unique:resources,name',
            'resource_type_id' => 'required|exists:resource_types,id',
            'url_or_address' => [
                'required',
                'string',
                'max:255',
                'unique:resources,url_or_address',
                function ($attribute, $value, $fail) use ($request) {
                    $type = ResourceType::find($request->resource_type_id);
                    if ($type) {
                        $typeName = strtolower($type->name);
                        if (in_array($typeName, ['url', 'webhook', 'api']) && !filter_var($value, FILTER_VALIDATE_URL)) {
                            $fail('The URL or Address must be a valid URL for ' . $type->name . ' resources.');
                        } elseif ($typeName === 'server' && !filter_var($value, FILTER_VALIDATE_IP)) {
                            $fail('The URL or Address must be a valid IP address for Server resources.');
                        }
                    }
                },
            ],
            'description' => 'nullable|string|max:1000',
            'check_interval' => 'required|integer|in:60,300,600,900,1800,3600',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            \Log::warning('Resource creation validation failed', [
                'errors' => $validator->errors()->toArray(),
                'input' => $input,
            ]);
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $resource = Resource::create([
                'name' => $input['name'],
                'resource_type_id' => $input['resource_type_id'],
                'url_or_address' => $input['url_or_address'],
                'description' => $input['description'],
                'check_interval' => $input['check_interval'],
                'is_active' => $input['is_active'],
                'current_status' => 'pending',
                'current_response_time' => null,
                'location_data' => [],
            ]);

            Notification::send(new EmailNotifier(), new ResourceCreated($resource));

            try {
                $result = $this->monitoringService->checkResource($resource);
                \Log::info('Initial check for new resource', [
                    'resource_id' => $resource->id,
                    'result' => $result,
                ]);

                if ($result['status_changed']) {
                    Notification::send(new EmailNotifier(), new ResourceStatusChanged($resource, $result['new_status']));
                }
            } catch (\Exception $e) {
                \Log::warning('Initial monitoring check failed', [
                    'resource_id' => $resource->id,
                    'error' => $e->getMessage(),
                ]);
            }

            return redirect()->route('resources.show', $resource)
                ->with('success', 'Resource created successfully.');
        } catch (\Exception $e) {
            \Log::error('Failed to create resource', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'input' => $input,
            ]);
            return redirect()->back()
                ->with('error', 'Failed to create resource: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(Resource $resource)
    {
        $resource->load('resourceType', 'monitorLogs');

        $recentLogs = $resource->monitorLogs()
            ->orderBy('checked_at', 'desc')
            ->limit(50)
            ->get();

        $totalChecks = $resource->monitorLogs()->count();
        $upChecks = $resource->monitorLogs()->where('status', 'up')->count();
        $uptime = $totalChecks > 0 ? round(($upChecks / $totalChecks) * 100, 2) : 0;

        return view('resources.show', compact('resource', 'recentLogs', 'uptime'));
    }

    public function edit(Resource $resource)
    {
        $resourceTypes = ResourceType::all();
        return view('resources.edit', compact('resource', 'resourceTypes'));
    }

    public function update(Request $request, Resource $resource)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:resources,name,' . $resource->id,
            'resource_type_id' => 'required|exists:resource_types,id',
            'url_or_address' => 'required|string|max:255|unique:resources,url_or_address,' . $resource->id,
            'description' => 'nullable|string',
            'check_interval' => 'required|integer|min:60|max:3600',
        ]);

        $resource->update($request->all());

        Notification::send(new EmailNotifier(), new ResourceUpdated($resource));

        return redirect()->route('resources.show', $resource)
            ->with('success', 'Resource updated successfully.');
    }

    public function destroy(Resource $resource)
    {
        try {
            $resourceName = $resource->name;
            $resource->delete();

            Notification::send(new EmailNotifier(), new ResourceDeleted($resourceName));

            \Log::info('Resource deleted successfully', ['resource_id' => $resource->id, 'name' => $resourceName]);

            return redirect()->route('resources.index')
                ->with('success', 'Resource "' . $resourceName . '" deleted successfully.');
        } catch (\Exception $e) {
            \Log::error('Failed to delete resource', [
                'resource_id' => $resource->id,
                'name' => $resource->name,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->back()
                ->with('error', 'Failed to delete resource "' . $resource->name . '": ' . $e->getMessage());
        }
    }

    public function checkNow(Resource $resource)
    {
        \Log::info("Running checkNow for resource ID {$resource->id}, address: {$resource->url_or_address}");

        $result = $this->monitoringService->checkResource($resource);

        if ($result['status_changed']) {
            Notification::send(new EmailNotifier(), new ResourceStatusChanged($resource, $result['new_status']));
        }

        return response()->json([
            'success' => true,
            'status' => $result['status'],
            'response_time' => $result['response_time'],
            'message' => 'Check completed successfully'
        ]);
    }

    public function check(Resource $resource)
    {
        $result = $this->monitoringService->checkResource($resource);

        if ($result['status_changed']) {
            Notification::send(new EmailNotifier(), new ResourceStatusChanged($resource, $result['new_status']));
        }

        return response()->json([
            'success' => true,
            'resource' => $resource,
        ]);
    }

    public function checkAll()
    {
        $resources = Resource::where('is_active', true)->get();
        $results = [];

        foreach ($resources as $resource) {
            $result = $this->monitoringService->checkResource($resource);
            if ($result['status_changed']) {
                Notification::send(new EmailNotifier(), new ResourceStatusChanged($resource, $result['new_status']));
            }
            $results[] = $result;
        }

        return response()->json(['success' => true, 'results' => $results]);
    }
}
