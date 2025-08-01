<?php

namespace Database\Seeders;

use App\Models\ResourceType;
use Illuminate\Database\Seeder;

class ResourceTypeSeeder extends Seeder
{
    public function run()
    {
        $types = [
            ['name' => 'URL', 'description' => 'Website URLs and endpoints'],
            ['name' => 'Server', 'description' => 'Server monitoring'],
            ['name' => 'IP Address', 'description' => 'IP address monitoring'],
            ['name' => 'Domain', 'description' => 'Domain name monitoring'],
            ['name' => 'Subdomain', 'description' => 'Subdomain monitoring'],
        ];

        foreach ($types as $type) {
            ResourceType::create($type);
        }
    }
}
