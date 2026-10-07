<?php

namespace Database\Seeders\Providers;

use Illuminate\Support\Facades\Cache;

class GeminiData
{
    // base url y cambiar el provider_action por el que corresponda
    public function __invoke()
    {
        Cache::forget('proveedor_geminis');

        $url_base = 'https://pruebanovonordiskbackend.emtelco.co/api/';
        return [
            'name' => 'Gemini',
            'slug' => 'gemini',
            'description' => 'Proveedor de integración con Gemini',
            'data' => null,
            'type' => 'cliente',
            'parameters' => [
                [
                    'action' => 'login',
                    'provider_action' => 'get_token/',
                    'url' => $url_base,
                    'direction' => 'OUT',
                    'verb' => 'POST',
                    'active' => true ,
                    'data' => '{ "auth": { "user": "elipse_whatsapp", "password": "Temporal2023_" } }',
                ],
                [
                    'action' => 'consulta_celular',
                    'provider_action' => 'account_whatsapp/',
                    'url' => $url_base,
                    'direction' => 'OUT',
                    'verb' => 'GET',
                    'active' => true ,
                    'data' => '{ "parameters" : { "phone": null } }'
                ] ,
            ]
        ];
    }
}
