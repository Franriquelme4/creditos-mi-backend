<?php

namespace App\Helpers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Traits\ProviderTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use App\Models\IntegrationProvider;
use Illuminate\Support\Facades\Log;
use App\Models\IntegrationParameter;
use App\Interfaces\IntegrationProviderInterface;
use App\Models\IntegrationAudit;

abstract class BaseIntegrationProviderHelper implements IntegrationProviderInterface
{
    use ProviderTrait;

    protected IntegrationProvider $integrationProvider;
    protected ?string $groupId;

    abstract protected function handle(
        Request $request,
        IntegrationParameter $parameter,
        ?IntegrationAudit &$integrationAudit = null):Collection;

    public function __construct(string $cacheName, string $providerSlug, ?string $groupId = null)
    {
        $this->integrationProvider = $this->getProvider($cacheName, $providerSlug);
        $this->groupId = $groupId ?? Str::uuid();
    }

    public function index(Request $request, bool $httpResponse = false): Collection|JsonResponse
    {
        $uniqueId = $this->getUniqueId($request);
        $integrationProvider = $this->integrationProvider;
        $result = collect([
            'result' => false,
            'transaction_id' => $uniqueId,
            'reason_fails' => null,
        ]);
        $integrationParameter = $this->validateMethod($integrationProvider, $request->action, $result);
        if ($integrationParameter === null) {
            return $this->handleResponse(
                collect(['error' => $result->get('message')]),
                $httpResponse,
                $result->get('code', 500)
            );
        }

        $integrationAudit = $this->generateIntegrationAudit([
            'unique_id' => $uniqueId,
            'group_id' => $this->groupId ?? Str::uuid(),
            'user_id' => auth()->user()->id ?? null,
            'request' => json_encode($request->except(['action', 'verb'])),
            'request_at' => now(),
            'integration_provider_id' => $integrationProvider->id,
            'integration_parameter_id' => $integrationParameter->id,
            'url' => $integrationParameter->full_url
        ]);

        try {
            $this->validateRequest($request, [
                'verb' => ['required', 'in:' . $integrationParameter->verb],
            ]);

            $request->merge([
                'ip' => $request->ip(),
                'verb' => $request->method(),
                'unique_id' => $uniqueId
            ]);

            $result = $this->handle($request, $integrationParameter, $integrationAudit);
        } catch (\Exception $exception) {
            Log::error('Error @ '.__METHOD__.': ' . $exception->getMessage() . ' Linea: ' . $exception->getLine());
            $code = $exception->getCode() === 0 ? 500 : $exception->getCode();
            $result->put('reason_fails', 'Algún error ocurrió al procesar la solicitud');
        }

        $this->validateEmptyResponse($result);

        $integrationAudit->update([
            'response' => json_encode($result),
            'response_at' => now(),
            'response_code_id' => $result->get('trx_code')
        ]);

        return $this->handleResponse($result, $httpResponse, $code ?? 200);
    }

    protected function handleResponse(Collection $result, bool $httpResponse = false, int $code = 200): Collection|JsonResponse
    {
        return $httpResponse ? response()->json($result, $code ?? 200) : $result;
    }

    public function getIntegrationProvider(): IntegrationProvider
    {
        return $this->integrationProvider;
    }
}
