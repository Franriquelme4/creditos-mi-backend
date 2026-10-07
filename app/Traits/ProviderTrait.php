<?php

namespace App\Traits;

use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Models\IntegrationParameter;
use App\Models\IntegrationProvider;
use App\Models\IntegrationAudit;
use App\Models\ResponseCode;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Request;

trait ProviderTrait
{
    protected function validateRequest(Request $request, array $rules): Collection
    {
        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            throw new Exception($validator->errors()->first(), 422);
        }

        return collect($validator->validated());
    }

    protected function getUniqueId(Request $request): string
    {
        if (isset($request->id_transaccion)) {
            return $request->id_transaccion;
        }

        if (isset($request->id_call)) {
            return $request->id_call;
        }

        return $this->generateUniqueId();
    }

    protected function getProvider(string $cache_name, string $provider_slug): IntegrationProvider
    {
        return Cache::rememberForever($cache_name, function () use ($provider_slug) {
            return IntegrationProvider::where('slug', $provider_slug)
                ->with('integrationParameters')
                ->first();
        });
    }

    protected function getParameter(string $slug)
    {
        return IntegrationParameter::where('action', $slug)->first();
    }

    protected function validateMethod(
        IntegrationProvider $provider,
        ?string $internal_method,
        Collection &$response,
    ): ?IntegrationParameter {
        $method = null;

        try {
            if (is_null($provider) || $provider->integrationParameters->count() == 0) {
                $providerName = $provider->name;
                throw new Exception("$providerName no se encontró o no está configurado correctamente.", 404);
            }

            $method = $provider->integrationParameters->where('action', $internal_method)->first();
            if (is_null($method) || !$method->active) {
                throw new Exception("El método $internal_method no está configurado correctamente.", 404);
            }
        } catch (\Throwable $th) {
            $code = ResponseCode::where('abbreviation', 'ERRI')->first();
            $response->put('trx_code', $code->id ?? null);
            $response->put('message', $th->getMessage());
            $response->put('code', 404);
            return null;
        }

        return $method;
    }

    protected function updateIntegrationAudit(IntegrationAudit $audit, Collection $response): void
    {
        $audit->update([
            'response' => json_encode($response),
            'response_at' => now(),
            'response_code_id' => $response->get('trx_code')
        ]);
    }

    protected function validateEmptyResponse(Collection &$response, ?string $err = null): void
    {
        if ($response->isEmpty()) {
            $code = ResponseCode::where('abbreviation', '=', 'ERRI')->first();
            $response->put('trx_code', $code->id ?? null);
            if (is_null($response->get('trx_description'))) {
                $response->put('trx_description', 'Transacción: ' . $code->name ?? '');
            }
        }

        if ($err !== null) {
            $response->put('error', $err);
        }
    }

    protected function generateIntegrationAudit($data = [], $return_model = true)
    {
        $changes = collect([
            'integration_provider_id' => null,
            'integration_parameter_id' => null,
            'user_id' => null,
            'retry' => 0,
            'unique_id' => null,
            'group_id' => null,
            'request' => null,
            'response' => null,
            'response_code_id' => null,
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'response_at' => null,
            'group_id' => null,
            'async' => false,
            'url' => null,
            'request_at' => null,
            'header' => null
        ]);

        $data = collect($data);
        $hasChange = false;

        foreach ($changes as $key => $change) {
            $value = $data->get($key, null);
            if (!is_null($value)) {
                $changes->put($key, $value);
                $hasChange = true;
            }
        }

        if ($hasChange) {
            try {
                $audit = new IntegrationAudit($changes->toArray());
                $audit->save();
            } catch (Exception $exception) {
                Log::error('ProviderTrait->generateIntegrationAudit: ' . $exception->getMessage());
            }
        }

        if ($return_model) {
            return $audit ?? null;
        }
    }

    protected function generateUniqueId()
    {
        return hash("sha256",uniqid());
    }

}
