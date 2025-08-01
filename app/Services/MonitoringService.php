<?php

namespace App\Services;

use App\Models\Resource;
use App\Models\MonitorLog;
use GuzzleHttp\Client;
use Stevebauman\Location\Facades\Location;

class MonitoringService
{
    protected $client;

    public function __construct()
    {
        $this->client = new Client([
            'timeout' => 30,
            'verify' => false,
        ]);
    }

    public function checkResource(Resource $resource)
    {
        $startTime = microtime(true);
        $previousStatus = $resource->current_status; // this is to store the previous status

        try {
            $response = $this->performCheck($resource);
            $endTime = microtime(true);
            $responseTime = round(($endTime - $startTime) * 1000, 3);

            $logData = [
                'resource_id' => $resource->id,
                'status' => 'up',
                'response_time' => $responseTime,
                'http_code' => $response['http_code'] ?? null,
                'response_headers' => json_encode($response['headers'] ?? []),
                'location_data' => $this->getLocationData($resource->url_or_address),
                'checked_at' => now(),
            ];

            $resource->update([
                'current_status' => 'up',
                'current_response_time' => $responseTime,
                'last_checked_at' => now(),
                'location_data' => $logData['location_data'],
            ]);
        } catch (\Exception $e) {
            $endTime = microtime(true);
            $responseTime = round(($endTime - $startTime) * 1000, 3);

            $status = $this->determineErrorStatus($e);

            $logData = [
                'resource_id' => $resource->id,
                'status' => $status,
                'response_time' => $responseTime,
                'http_code' => method_exists($e, 'getResponse') && $e->getResponse()
                    ? $e->getResponse()->getStatusCode()
                    : null,
                'error_message' => $e->getMessage(),
                'location_data' => $this->getLocationData($resource->url_or_address),
                'checked_at' => now(),
            ];

            $resource->update([
                'current_status' => $status,
                'current_response_time' => $responseTime,
                'last_checked_at' => now(),
                'location_data' => $logData['location_data'],
            ]);
        }

        MonitorLog::create($logData);

        return array_merge($logData, [
            'status_changed' => $previousStatus !== $logData['status'],
            'previous_status' => $previousStatus,
            'new_status' => $logData['status'],
        ]);
    }

    protected function performCheck(Resource $resource)
    {
        $url = $this->normalizeUrl($resource->url_or_address);

        $response = $this->client->get($url, [
            'headers' => [
                'User-Agent' => 'Laravel Monitoring System/1.0',
            ],
            'http_errors' => true,
        ]);

        return [
            'http_code' => $response->getStatusCode(),
            'headers' => $response->getHeaders(),
            'body' => $response->getBody()->getContents(),
        ];
    }

    protected function normalizeUrl($urlOrAddress)
    {
        $urlOrAddress = trim($urlOrAddress);

        if (empty($urlOrAddress)) {
            throw new \InvalidArgumentException("Empty URL or address provided.");
        }

        if (!preg_match('/^https?:\/\//i', $urlOrAddress)) {
            $urlOrAddress = 'http://' . $urlOrAddress;
        }

        if (!filter_var($urlOrAddress, FILTER_VALIDATE_URL)) {
            throw new \InvalidArgumentException("Invalid URL provided: $urlOrAddress");
        }

        return $urlOrAddress;
    }

    protected function determineErrorStatus($exception)
    {
        if (method_exists($exception, 'getResponse') && $exception->getResponse()) {
            $code = $exception->getResponse()->getStatusCode();
            if ($code >= 500) {
                return 'error';
            } elseif ($code >= 400) {
                return 'down';
            }
        }

        if (strpos(strtolower($exception->getMessage()), 'timeout') !== false) {
            return 'timeout';
        }

        return 'down';
    }

    protected function getLocationData($address)
    {
        try {
            $parsedUrl = parse_url($this->normalizeUrl($address));
            $host = $parsedUrl['host'] ?? $address;

            $ip = filter_var($host, FILTER_VALIDATE_IP) ? $host : gethostbyname($host);
            $location = Location::get($ip);

            return [
                'ip' => $ip,
                'country' => $location->countryName ?? 'Unknown',
                'region' => $location->regionName ?? 'Unknown',
                'city' => $location->cityName ?? 'Unknown',
                'latitude' => $location->latitude ?? null,
                'longitude' => $location->longitude ?? null,
            ];
        } catch (\Exception $e) {
            return [
                'ip' => 'Unknown',
                'country' => 'Unknown',
                'region' => 'Unknown',
                'city' => 'Unknown',
                'latitude' => null,
                'longitude' => null,
            ];
        }
    }
}
