<?php

namespace Database\Seeders;

use App\Models\IntegrationParameter;
use App\Models\IntegrationProvider;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class IntegrationProviderTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $providersData = [
        ];

        if (!empty($providersData)) {
            foreach ($providersData as $providerData) {
                $this->createOrUpdateProvider($providerData);
            }
        }
    }

    private function createOrUpdateProvider($provider)
    {
        $providerModel = IntegrationProvider::firstOrCreate(
            [
                'slug' => $provider['slug'],
            ],
            [
                'name' => $provider['name'],
                'description' => $provider['description'],
                'type' => $provider['type'],
                'data' => $provider['data'],
            ]
        );
        $this->createOrUpdateParameters($providerModel, $provider['parameters']);

    }

    private function createOrUpdateParameters($provider, $parametersData)
    {
        foreach ($parametersData as $parameterData) {
            IntegrationParameter::firstOrCreate(
                [
                    'integration_provider_id' => $provider->id,
                    'action' => $parameterData['action'],
                ],
                [
                    'provider_action' => $parameterData['provider_action'],
                    'url' => $parameterData['url'],
                    'direction' => $parameterData['direction'],
                    'verb' => $parameterData['verb'],
                    'active' => $parameterData['active'],
                    'data' => $parameterData['data'],
                ]
            );
        }
    }
}
