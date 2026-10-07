<?php

namespace App\Http\Controllers;

use App\Models\CashBox;
use App\Models\CashClosing;
use App\Http\Requests\CashClosingStoreRequest;
use App\Http\Requests\CashClosingUpdateRequest;
use App\Http\Resources\CashClosingCollection;
use App\Http\Resources\CashClosingResource;
use App\Traits\ApiGeneralResponser;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CashClosingController extends Controller
{
    use ApiGeneralResponser;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = CashClosing::with(['cashBox', 'user'])
            ->orderBy('created_at', 'desc');

        // Filtrar por caja si se especifica
        if ($request->has('cash_box_id')) {
            $query->where('cash_box_id', $request->cash_box_id);
        }

        // Filtrar por estado
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filtrar por rango de fechas
        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('closing_date', [
                $request->start_date,
                $request->end_date
            ]);
        }

        // Filtrar por usuario actual si no es admin
        $user = Auth::user();
        if (!$user->hasRole('admin')) {
            $query->where('user_id', $user->id);
        }

        $closings = $query->paginate($request->get('per_page', 15));

        return $this->successResponse(
            new CashClosingCollection($closings),
            'Cierres de caja obtenidos exitosamente'
        );
    }

    /**
     * Abrir una nueva sesión de caja
     */
    public function store(CashClosingStoreRequest $request): JsonResponse
    {
        try {
            DB::beginTransaction();

            $validated = $request->validated();
            $cashBox = CashBox::findOrFail($validated['cash_box_id']);

            // Verificar permisos del usuario
            $user = Auth::user();
            if (!$user->hasRole('admin') && $cashBox->user_id !== $user->id) {
                return $this->errorResponse(
                    'No tienes permisos para abrir esta caja',
                    403
                );
            }

            $closing = $cashBox->openCashSession(
                $user->id,
                $validated['notes'] ?? null
            );

            DB::commit();

            return $this->createdResponse(
                new CashClosingResource($closing->load(['cashBox', 'user'])),
                'Sesión de caja abierta exitosamente'
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->errorResponse($e->getMessage(), 422);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(CashClosing $cashClosing): JsonResponse
    {
        // Verificar permisos del usuario
        $user = Auth::user();
        if (!$user->hasRole('admin') && $cashClosing->user_id !== $user->id) {
            return $this->errorResponse(
                'No tienes permisos para ver este cierre',
                403
            );
        }

        $cashClosing->load(['cashBox', 'user', 'transactions', 'payments.creditInstallment.credit.client', 'payments.paymentType']);

        return $this->successResponse(
            new CashClosingResource($cashClosing),
            'Cierre de caja obtenido exitosamente'
        );
    }

    /**
     * Cerrar la sesión de caja
     */
    public function update(CashClosingUpdateRequest $request, CashClosing $cashClosing): JsonResponse
    {
        try {
            DB::beginTransaction();

            // Verificar permisos del usuario
            $user = Auth::user();
            if (!$user->hasRole('admin') && $cashClosing->user_id !== $user->id) {
                return $this->errorResponse(
                    'No tienes permisos para cerrar esta caja',
                    403
                );
            }

            // Verificar que la sesión esté abierta
            if ($cashClosing->status !== 'open') {
                return $this->errorResponse(
                    'Esta sesión de caja ya está cerrada',
                    422
                );
            }

            $validated = $request->validated();
            $cashBox = $cashClosing->cashBox;
            $updatedClosing = $cashBox->closeCashSession(
                $user->id,
                $validated['physical_balance'],
                $validated['notes'] ?? null
            );

            DB::commit();

            return $this->successResponse(
                new CashClosingResource($updatedClosing->load(['cashBox', 'user'])),
                'Sesión de caja cerrada exitosamente'
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->errorResponse($e->getMessage(), 422);
        }
    }

    /**
     * Cancelar un cierre de caja
     */
    public function destroy(CashClosing $cashClosing): JsonResponse
    {
        try {
            // Verificar permisos del usuario
            $user = Auth::user();
            if (!$user->hasRole('admin')) {
                return $this->errorResponse(
                    'No tienes permisos para cancelar cierres de caja',
                    403
                );
            }

            if ($cashClosing->status === 'cancelled') {
                return $this->errorResponse(
                    'Este cierre ya está cancelado',
                    422
                );
            }

            $cashClosing->update(['status' => 'cancelled']);

            return $this->successResponse(
                new CashClosingResource($cashClosing),
                'Cierre de caja cancelado exitosamente'
            );
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), 422);
        }
    }

    /**
     * Obtener el resumen de la sesión actual
     */
    public function currentSession(Request $request): JsonResponse
    {
        $cashBoxId = $request->get('cash_box_id');

        if (!$cashBoxId) {
            return $this->errorResponse('ID de caja requerido', 422);
        }

        $cashBox = CashBox::findOrFail($cashBoxId);

        // Verificar permisos del usuario
        $user = Auth::user();
        if (!$user->hasRole('admin') && $cashBox->user_id !== $user->id) {
            return $this->errorResponse(
                'No tienes permisos para ver esta caja',
                403
            );
        }

        $summary = $cashBox->getCurrentSessionSummary();

        if (!$summary) {
            return $this->errorResponse(
                'No hay una sesión de caja activa',
                404
            );
        }

        return $this->successResponse(
            $summary,
            'Resumen de sesión actual obtenido exitosamente'
        );
    }

    /**
     * Obtener historial de cierres por caja
     */
    public function history(Request $request, CashBox $cashBox): JsonResponse
    {
        // Verificar permisos del usuario
        $user = Auth::user();
        if (!$user->hasRole('admin') && $cashBox->user_id !== $user->id) {
            return $this->errorResponse(
                'No tienes permisos para ver el historial de esta caja',
                403
            );
        }

        $closings = $cashBox->closings()
            ->with(['user'])
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 15));

        return $this->successResponse(
            new CashClosingCollection($closings),
            'Historial de cierres obtenido exitosamente'
        );
    }

    /**
     * Obtener pagos de un cierre específico
     */
    public function payments(Request $request, CashClosing $cashClosing): JsonResponse
    {
        // Verificar permisos del usuario
        $user = Auth::user();
        if (!$user->hasRole('admin') && $cashClosing->user_id !== $user->id) {
            return $this->errorResponse(
                'No tienes permisos para ver los pagos de este cierre',
                403
            );
        }

        $payments = $cashClosing->payments()
            ->with(['creditInstallment.credit.client', 'paymentType', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 15));

        return $this->successResponse(
            [
                'data' => $payments->items(),
                'meta' => [
                    'total' => $payments->total(),
                    'per_page' => $payments->perPage(),
                    'current_page' => $payments->currentPage(),
                    'total_amount' => $cashClosing->payments()->sum('amount'),
                    'total_payments' => $cashClosing->payments()->count(),
                ],
                'closing_info' => [
                    'id' => $cashClosing->id,
                    'status' => $cashClosing->status,
                    'opening_date' => $cashClosing->opening_date?->format('Y-m-d H:i:s'),
                    'closing_date' => $cashClosing->closing_date?->format('Y-m-d H:i:s'),
                ],
            ],
            'Pagos del cierre obtenidos exitosamente'
        );
    }
}
