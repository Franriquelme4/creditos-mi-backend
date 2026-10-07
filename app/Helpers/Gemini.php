<?php

namespace App\Helpers;

use GuzzleHttp\Client;
use Illuminate\Support\Str;
use App\Models\ResponseCode;
use Illuminate\Http\Request;
use App\Models\IntegrationAudit;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use App\Models\IntegrationParameter;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class Gemini extends BaseIntegrationProviderHelper
{
    protected $client;

    public function __construct(string $cacheName, string $providerSlug)
    {
        parent::__construct($cacheName, $providerSlug);
        $this->client = new Client([
            'verify' => false,
            'http_errors' => false
        ]);
    }

    public function handle(Request $request, IntegrationParameter $parameter, ?IntegrationAudit &$integrationAudit = null): Collection
    {
        try {
            $respuesta = collect([
                'result' => false,
                'transaction_id' => $request->unique_id,
                'reason_fails' => null
            ]);

            $data = json_decode($parameter->data, true);

            $token = $this->getToken($request, $integrationAudit->group_id ?? null);

            $headers = ['Authorization' => 'Bearer ' . $token['token']];
            $integrationAudit->fill(['header' => $headers]);

            $http = $response = Http::withHeaders($headers)->timeout($parameter->timeout);
            if ($parameter->verb === 'GET' && isset($data['parameters'])) {
                $queryParams = $data['parameters'];

                foreach ($queryParams as $paramName => $paramValue) {
                    if ($request->has($paramName)) {
                        $queryParams[$paramName] = $request->input($paramName);
                    }
                }

                $http->withQueryParameters($queryParams);
            } elseif ($parameter->verb !== 'GET') {
                $http->withBody(json_encode($request->except(['action', 'verb'])));
            }
            $response = $http->baseUrl($parameter->url)->send($parameter->verb, $parameter->provider_action);

            $data = collect($response->json());

            $integrationAudit->fill([
                'http_code' => $response->status(),
                'response' => $data,
                'response_at' => now()
            ]);

            $response->throw();

            if ($data->get('detail')) {
                $respuesta->put('reason_fails', $data->get('detail'));
            } else {
                $respuesta->put('data', $data);
                $respuesta->put('result', true);
            }

            $respuesta->put('trx_code', ResponseCode::OK());
        } catch (\Exception $error) {
            Log::error($parameter->action . ' error: ' . $error->getMessage());
            $respuesta->put('reason_fails', $error->getMessage());
            $respuesta->put('trx_code', ResponseCode::ERRP());
        }

        $integrationAudit->save();

        return $respuesta;
    }

    public function getClient()
    {
        try {
            $exists = Storage::disk('google_gemini')->exists('/client_secret_gemini_admin.json');
            if ($exists) {
                $client = new \Google\Client();
                $client->setApplicationName('Mi Aplicación');
                $client->setAuthConfig(storage_path('app/google_gemini') . '/client_secret_gemini_admin.json');
                $scope = [
                    \Google\Service\Calendar::CALENDAR,
                    \Google\Service\PeopleService::USERINFO_PROFILE,
                    \Google\Service\Oauth2::USERINFO_EMAIL
                ];
                $client->setScopes($scope);
                $client->setAccessType('offline');
                $client->setPrompt('select_account consent');
                return $client;
            }
            $this->errorLog(__FUNCTION__, 'Archivo configuración OAuth de Google no existe.');
        } catch (\Google\Exception $e) {
            $this->errorLog(__FUNCTION__, $e->getMessage());
        }
        return ['status' => 500];
    }
}

