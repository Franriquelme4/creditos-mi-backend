<?php

namespace App\Traits;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

trait ApiGeneralResponser
{
    public function response($data, int $code, string | null $special_code, ?string $message): JsonResponse
    {
        $response = compact('special_code', 'message', 'data');

        return response()->json($response, $code);
    }

    public function successResponse($data = null, int $code = 200, string $special_code = null, string $message = 'Success response'): JsonResponse
    {
        return $this->response($data, $code, $special_code, $message);
    }

    public function createdResponse($data = null, string $special_code = null, string $message = 'Created'): JsonResponse
    {
        return $this->successResponse(
          data: $data,
          code: 201,
          special_code: $special_code,
          message: $message
        );
    }

    public function updatedResponse($data = null, string $special_code = 'updated', string $message = 'Updated'): JsonResponse
    {
        return $this->successResponse(
          data: $data,
          code: 200,
          special_code: $special_code,
          message: $message
        );
    }

    public function deletedResponse($data = null, string $special_code = 'deleted', string $message = 'Deleted'): JsonResponse
    {
        return $this->successResponse(
          data: $data,
          code: 200,
          special_code: $special_code,
          message: $message
        );
    }

    public function errorResponse($data = null, int $code = null, string $special_code = null, string $message = null): JsonResponse
    {
        return $this->response($data, $code, $special_code, $message);
    }

    public function internalServerErrorResponse($message = 'Internal server error')
    {
        return $this->errorResponse(
          code: 500,
          special_code: 'internal_server_error',
          message: $message
        );
    }

    public function unauthenticatedResponse($message = 'User is not authenticated')
    {
        return $this->errorResponse(
          code: 401,
          special_code: 'unauthenticated',
          message: $message
        );
    }

    public function unauthorizedResponse($message = 'User is not authorized')
    {
        return $this->errorResponse(
          code: 403,
          special_code: 'unauthorized',
          message: $message
        );
    }

    public function handleException(Throwable $exception)
    {
        Log::error($exception);
        if ($exception instanceof ThrottleRequestsException) {
            return $this->errorResponse(
              code: 429,
              special_code: 'too_many_requests',
              message: 'Exceeded the limit of requests per minute'
            );
        }

        if($exception instanceof ValidationException) {
            return $this->errorResponse(
              code: 422,
              special_code: 'invalid_fields',
              message: 'Invalid fields',
              data: ['errors' => $exception->errors()]
            );
        }

        if ($exception instanceof AuthenticationException) {
            return $this->unauthenticatedResponse();
        }

        if ($exception instanceof AuthorizationException) {
            return $this->unauthorizedResponse();
        }

        if ($exception instanceof ModelNotFoundException) {
            $modelName = mb_strtolower(class_basename($exception->getModel()));
            return $this->errorResponse(
              code: 404,
              message: "There is no resource of type {$modelName} with the indicated identifier"
            );
        }

        if ($exception instanceof NotFoundHttpException) {
            return $this->errorResponse(
              code: 404,
              special_code: 'url_not_found',
              message: 'url not found'
            );
        }

        if ($exception instanceof QueryException) {
            $errorCode = $exception->errorInfo[1] ?? null;
            $sqlState = $exception->errorInfo[0] ?? null;

            // Fila referenciada por otra tabla: 1451 en MySQL; SQLSTATE 23503 (foreign key)
            // o 23001 (restrict) en PostgreSQL.
            if ($errorCode == 1451 || in_array($sqlState, ['23503', '23001'], true)) {
                return $this->errorResponse(
                  code: 409,
                  message: 'This resource cannot be permanently deleted, it is related to any other resource'
                );
            }
        }

        if ($exception instanceof HttpException) {
            return $this->errorResponse(
              code: $exception->getStatusCode(),
              message: $exception->getMessage()
            );
        }

        Log::error($exception);
        return $this->internalServerErrorResponse();
    }
}
