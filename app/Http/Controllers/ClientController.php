<?php

namespace App\Http\Controllers;

use App\Helpers\SearchHelper;
use App\Models\Client;
use App\Models\Attachment;
use App\Models\Status;
use App\Enum\StatusEnum;
use App\Traits\Indexable;
use Illuminate\Http\Request;
use App\Traits\ApiGeneralResponser;
use App\Http\Resources\ClientResource;
use App\Http\Resources\ClientCollection;
use App\Http\Requests\RoleIndexRequest;
use App\Http\Requests\ClientStoreRequest;
use App\Http\Requests\ClientUpdateRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Credit;
use App\Models\Payment;
use App\Models\PaymentType;
use App\Models\CashBox;
use App\Models\CreditInstallment;
use App\Helpers\TransactionHelper;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
    use ApiGeneralResponser, Indexable;

    public function getModel()
    {
        return Client::class;
    }

    public function getResourceCollection()
    {
        return ClientCollection::class;
    }

    /**
     * Display a listing of the resource.
     */
    public function index(RoleIndexRequest $request)
    {
        $query = Client::query();
        return $this->indexGeneric($request, $query);
    }

    /**
     * Display the specified resource.
     */
    public function show(Client $client)
    {
        return new ClientResource($client);
    }

    public function store(ClientStoreRequest $request)
    {
        // Crear el cliente
        $clientData = $request->validated();

        // // Remover files y descriptions de los datos del cliente
        // $files = $clientData['files'] ?? [];
        // $descriptions = $clientData['descriptions'] ?? [];
        // unset($clientData['files'], $clientData['descriptions']);

        $client = Client::create($clientData);

        // // Procesar archivos si existen
        // if (!empty($files)) {
        //     $this->storeClientAttachments($client, $files, $descriptions);
        // }

        // // Cargar las relaciones para la respuesta
        // $client->load('attachments');

        return new ClientResource($client);
    }

    /**
     * Almacenar archivos adjuntos del cliente
     */
    private function storeClientAttachments(Client $client, array $files, array $descriptions = [])
    {
        foreach ($files as $index => $file) {
            if ($file && $file->isValid()) {
                // Generar nombre único para el archivo
                $fileName = Str::uuid() . '.' . $file->getClientOriginalExtension();

                // Crear directorio por cliente
                $directory = 'clients/' . $client->id;

                // Almacenar archivo
                $filePath = $file->storeAs($directory, $fileName, 'public');

                // Crear registro en la base de datos
                Attachment::create([
                    'client_id' => $client->id,
                    'file_name' => $fileName,
                    'original_file_name' => $file->getClientOriginalName(),
                    'file_path' => $filePath,
                    'mime_type' => $file->getMimeType(),
                    'file_size' => $file->getSize(),
                    'description' => $descriptions[$index] ?? null,
                ]);
            }
        }
    }

    public function update(ClientUpdateRequest $request,Client $client)
    {

        $client->update($request->validated());
        return new ClientResource($client);
    }

    public function destroy(Client $client)
    {
        $client->delete();
        return response()->json(['message' => 'Client deleted successfully']);
    }

    public function listAllClients()
    {
        $clients = Client::all();
        return $this->successResponse(ClientResource::collection($clients));
    }

    public function listDefaultersCliente(Request $request){
        $user = Auth::user();

        // Obtener el ID del status "vencido" y "activo"
        $overdueStatusId = Status::where('slug', StatusEnum::VENCIDO->value)->first()?->id;
        $activeStatusId = Status::where('slug', StatusEnum::ACTIVO->value)->first()?->id;

        // Validar que los status existen
        if (!$overdueStatusId) {
            return $this->errorResponse('Estado "vencido" no encontrado en el sistema', 404);
        }
        if (!$activeStatusId) {
            return $this->errorResponse('Estado "activo" no encontrado en el sistema', 404);
        }

        // Obtener parámetros de búsqueda
        $search = $request->input('search', '');

        // Query base con filtros de cuotas vencidas
        $query = Client::with(['credits' => function ($creditQuery) use ($overdueStatusId, $activeStatusId) {
            // Solo créditos ACTIVOS
            $creditQuery->where('status_id', $activeStatusId)
                ->with([
                    'installments' => function ($installmentQuery) use ($overdueStatusId) {
                        // Obtener solo cuotas con estado "vencido"
                        $installmentQuery->where('status_id', $overdueStatusId)
                            ->orderBy('expiration_date', 'asc');
                    },
                    'installments.status',
                    'installmentType' // Cargar el tipo de crédito (semanal/diario)
                ])
                ->whereHas('installments', function ($installmentQuery) use ($overdueStatusId) {
                    // Filtrar créditos que tengan al menos 1 cuota vencida
                    $installmentQuery->where('status_id', $overdueStatusId);
                });
        }])->whereHas('credits', function ($creditQuery) use ($overdueStatusId, $activeStatusId) {
            // Filtrar solo clientes con créditos ACTIVOS que tengan cuotas vencidas
            $creditQuery->where('status_id', $activeStatusId)
                ->whereHas('installments', function ($installmentQuery) use ($overdueStatusId) {
                    $installmentQuery->where('status_id', $overdueStatusId);
                });
        });

        // Verificar rol del usuario
        if (!$user->hasRole(['admin', 'supervisor', 'secretaria'])) {
            // Si es cobranza, filtrar solo clientes asignados a este usuario
            $query->where('user_id', $user->id);
        }
        // Si es admin, no aplicar filtro de usuario (traer todos)

        // Aplicar búsqueda por nombre o apellido del cliente
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                SearchHelper::whereContains($q, 'name', "%{$search}%");
                SearchHelper::orWhereContains($q, 'last_name', "%{$search}%");
                SearchHelper::orWhereContains($q, DB::raw("CONCAT(name, ' ', last_name)"), "%{$search}%");
                SearchHelper::orWhereContains($q, 'document', "%{$search}%");
            });
        }

        // Obtener todos los clientes que cumplen los criterios
        $allClients = $query->get();

        // Filtrar clientes según el tipo de crédito y umbral de morosidad
        $defaultersClients = $allClients->filter(function ($client) {
            $hasDefaulterCredit = false;

            foreach ($client->credits as $credit) {
                $overdueCount = $credit->installments->count();
                $creditType = $credit->installmentType?->slug;

                $date = $credit->installments[0]->expiration_date;

                $date = Carbon::parse($credit->installments[0]->expiration_date);

                // info($date);

                // info(now());


                $difference = $date->diffInDays(now());

                // info($difference);x

            // info($date);

                if ($difference >= 15) {
                    $hasDefaulterCredit = true;
                    break;
                }



                // info($credit->installments[0]);



                // // Aplicar umbral según tipo de crédito
                // if ($creditType === 'semanal' && $overdueCount >= 3) {
                //     $hasDefaulterCredit = true;
                //     break;
                // } elseif ($creditType === 'diario' && $overdueCount >= 15) {
                //     $hasDefaulterCredit = true;
                //     break;
                // }
            }

            return $hasDefaulterCredit;
        })->values();

        // Formatear la respuesta con información detallada
        $formattedClients = $defaultersClients->map(function ($client) {
            $creditsData = $client->credits->map(function ($credit) {
                $overdueCount = $credit->installments->count();
                $creditType = $credit->installmentType?->slug;
                $isDefaulter = false;

                // Determinar si este crédito específico es moroso según su tipo
                if ($creditType === 'semanal' && $overdueCount >= 3) {
                    $isDefaulter = true;
                } elseif ($creditType === 'diario' && $overdueCount >= 15) {
                    $isDefaulter = true;
                }

                return [
                    'credit_id' => $credit->id,
                    'credit_type' => $creditType,
                    'amount' => $credit->amount,
                    'total_amount' => $credit->total_amount,
                    'paid_amount' => $credit->paid_amount,
                    'remaining_amount' => $credit->remaining_amount,
                    'overdue_installments_count' => $overdueCount,
                    'is_defaulter' => $isDefaulter,
                ];
            });

            // Filtrar solo créditos morosos para el total
            $defaulterCredits = $creditsData->filter(function ($credit) {
                return $credit['is_defaulter'];
            });

            $totalOverdueInstallments = $defaulterCredits->sum('overdue_installments_count');

            return [
                'id' => $client->id,
                'full_name' => $client->full_name,
                'document' => $client->document,
                'phone' => $client->phone,
                'email' => $client->email,
                'city' => $client->city,
                'total_overdue_installments' => $totalOverdueInstallments,
                'total_defaulter_credits' => $defaulterCredits->count(),
                'total_credits' => $creditsData->count(),
                'credits' => $creditsData,
            ];
        });

        return $this->successResponse($formattedClients);
    }

    // listClientsWithDefaulterCredits
    public function listClientsWithDefaulterCredits(Request $request){
        $user = Auth::user();

        // Obtener el ID del status "moroso"
        $morosoStatusId = Status::where('slug', StatusEnum::MOROSO->value)->first()?->id;

        // Validar que el status existe
        if (!$morosoStatusId) {
            return $this->errorResponse('Estado "moroso" no encontrado en el sistema', 404);
        }

        // Obtener parámetros de búsqueda
        $search = $request->input('search', '');

        // Query base para clientes con has_informconf = true
        $query = Client::where('has_informconf', true)
            ->with([
                'credits' => function ($creditQuery) use ($morosoStatusId) {
                    // Solo créditos con estado MOROSO
                    $creditQuery->where('status_id', $morosoStatusId)
                        ->with([
                            'status',
                            'installmentType',
                            'installmentPlan',
                            'installments' => function ($installmentQuery) {
                                $installmentQuery->with('status')
                                    ->orderBy('expiration_date', 'asc');
                            }
                        ]);
                },
                'user' // Incluir información del usuario asignado
            ])
            ->whereHas('credits', function ($creditQuery) use ($morosoStatusId) {
                // Filtrar solo clientes que tengan al menos un crédito moroso
                $creditQuery->where('status_id', $morosoStatusId);
            });

        // Verificar rol del usuario
        if (!$user->hasRole(['admin', 'supervisor', 'secretaria'])) {
            // Si es cobranza, filtrar solo clientes asignados a este usuario
            $query->where('user_id', $user->id);
        }
        // Si es admin, no aplicar filtro de usuario (traer todos)

        // Aplicar búsqueda por nombre, apellido o documento del cliente
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                SearchHelper::whereContains($q, 'name', "%{$search}%");
                SearchHelper::orWhereContains($q, 'last_name', "%{$search}%");
                SearchHelper::orWhereContains($q, DB::raw("CONCAT(name, ' ', last_name)"), "%{$search}%");
                SearchHelper::orWhereContains($q, 'document', "%{$search}%");
            });
        }

        // Obtener todos los clientes
        $clients = $query->get();

        // Formatear la respuesta
        $formattedClients = $clients->map(function ($client) {
            $creditsData = $client->credits->map(function ($credit) {
                // Contar cuotas por estado
                $totalInstallments = $credit->installments->count();
                $paidInstallments = $credit->installments->where('status.slug', 'pagado')->count();
                $overdueInstallments = $credit->installments->where('status.slug', 'vencido')->count();
                $pendingInstallments = $credit->installments->whereIn('status.slug', ['pendiente', 'parcialmente-pagado'])->count();

                return [
                    'credit_id' => $credit->id,
                    'credit_type' => $credit->installmentType?->slug,
                    'credit_type_name' => $credit->installmentType?->name,
                    'status' => $credit->status?->name,
                    'status_slug' => $credit->status?->slug,
                    'amount' => $credit->amount,
                    'total_amount' => $credit->total_amount,
                    'paid_amount' => $credit->paid_amount,
                    'remaining_amount' => $credit->remaining_amount,
                    'payment_progress' => $credit->payment_progress,
                    'start_date' => $credit->start_date?->format('Y-m-d'),
                    'end_date' => $credit->end_date?->format('Y-m-d'),
                    'installments_summary' => [
                        'total' => $totalInstallments,
                        'paid' => $paidInstallments,
                        'overdue' => $overdueInstallments,
                        'pending' => $pendingInstallments,
                    ],
                ];
            });

            return [
                'id' => $client->id,
                'full_name' => $client->full_name,
                'document' => $client->document,
                'phone' => $client->phone,
                'email' => $client->email,
                'city' => $client->city,
                'address' => $client->address,
                'occupation' => $client->occupation,
                'has_informconf' => $client->has_informconf,
                'assigned_user' => [
                    'id' => $client->user?->id,
                    'name' => $client->user?->name,
                ],
                'total_credits' => $creditsData->count(),
                'credits' => $creditsData,
            ];
        });

        return $this->successResponse($formattedClients);
    }

    // addClientInformconf
    public function addClientInformconf(Request $request){
        $client = Client::find($request->id);

        if (!$client) {
            return $this->errorResponse('Client not found', 404);
        }

        $client->has_informconf = true;
        $client->save();

        $credit = Credit::where('client_id', $client->id)->where('status_id', Status::where('slug', StatusEnum::ACTIVO->value)->first()->id)->get();

        foreach ($credit as $credit) {
            $credit->status_id = Status::where('slug', StatusEnum::MOROSO->value)->first()->id;
            $credit->save();
        }

        return $this->successResponse('Client informconf added successfully');
    }


    public function informconfPayment(Request $request){
        // Validar los datos de entrada
        $request->validate([
            'client_id' => 'required|exists:clients,id',
            'amount' => 'required|numeric|min:1',
            'description' => 'nullable|string',
            'payment_method' => 'nullable|string'
        ]);

        $client = Client::find($request->client_id);
        $totalAmount = $request->amount;
        $description = $request->description ?? 'Pago de informconf';

        if (!$client) {
            return $this->errorResponse('Cliente no encontrado', 404);
        }

        // Obtener IDs de estados necesarios
        $morosoStatusId = Status::where('slug', StatusEnum::MOROSO->value)->first()?->id;
        $pagadoStatusId = Status::where('slug', StatusEnum::PAGADO->value)->first()?->id;
        $vencidoStatusId = Status::where('slug', StatusEnum::VENCIDO->value)->first()?->id;
        $parcialmentePagadoStatusId = Status::where('slug', StatusEnum::PARCIALMENTE_PAGADO->value)->first()?->id;
        $pendienteStatusId = Status::where('slug', StatusEnum::PENDIENTE->value)->first()?->id;

        // Validar que los estados existen
        if (!$morosoStatusId || !$pagadoStatusId || !$vencidoStatusId || !$parcialmentePagadoStatusId || !$pendienteStatusId) {
            return $this->errorResponse('Estados del sistema no encontrados', 500);
        }

        // Obtener todos los créditos MOROSOS del cliente, ordenados del más antiguo al más nuevo
        $morosoCredits = Credit::where('client_id', $client->id)
            ->where('status_id', $morosoStatusId)
            ->orderBy('start_date', 'asc') // Del más antiguo al más nuevo
            ->orderBy('id', 'asc')
            ->get();

        if ($morosoCredits->isEmpty()) {
            return $this->errorResponse('El cliente no tiene créditos morosos', 404);
        }

        // Obtener tipo de pago
        $paymentType = PaymentType::where('slug',$request->payment_method )->first();
        if (!$paymentType) {
            return $this->errorResponse('Método de pago no válido', 404);
        }

        $remainingAmount = $totalAmount;
        $paymentsCreated = [];
        $creditsUpdated = [];

        try {
            DB::beginTransaction();

            // Iterar sobre cada crédito moroso
            foreach ($morosoCredits as $credit) {
                if ($remainingAmount <= 0) {
                    break;
                }

                // Caja del usuario asignado al crédito (mismo criterio que los otros pagos)
                $cashBox = CashBox::where('user_id', $credit->user->id)->where('name', 'CAJA_COBRANZA')->first();
                $activeCashClosing = $cashBox?->activeClosing();

                // Obtener las cuotas pendientes de este crédito, ordenadas por prioridad
                $pendingInstallments = $credit->installments()
                    ->whereIn('status_id', [$vencidoStatusId, $parcialmentePagadoStatusId, $pendienteStatusId])
                    ->orderByRaw("CASE
                        WHEN status_id = {$parcialmentePagadoStatusId} THEN 1
                        WHEN status_id = {$vencidoStatusId} THEN 2
                        WHEN status_id = {$pendienteStatusId} THEN 3
                        ELSE 4
                    END")
                    ->orderBy('number')
                    ->get();

                $creditInitialPaidAmount = $credit->paid_amount;

                // Procesar las cuotas de este crédito
                foreach ($pendingInstallments as $installment) {
                    if ($remainingAmount <= 0) {
                        break;
                    }

                    // Calcular cuánto falta por pagar en esta cuota
                    $installmentPendingAmount = $installment->amount - $installment->paid_amount;

                    // Determinar cuánto pagar en esta cuota
                    $paymentForThisInstallment = min($remainingAmount, $installmentPendingAmount);

                    // Actualizar la cuota
                    $installment->paid_amount += $paymentForThisInstallment;

                    // Actualizar el estado de la cuota
                    if ($installment->paid_amount >= $installment->amount) {
                        $installment->status_id = $pagadoStatusId;
                    } else {
                        $installment->status_id = $parcialmentePagadoStatusId;
                    }

                    $installment->save();

                    // Crear el registro de pago
                    $payment = Payment::create([
                        'credit_installment_id' => $installment->id,
                        'payment_type_id' => $paymentType->id,
                        'user_id' => $credit->user->id,
                        'cash_closing_id' => $activeCashClosing?->id,
                        'amount' => $paymentForThisInstallment,
                        'payment_date' => now(),
                        'description' => $description . " - Crédito #{$credit->id} - Cuota #{$installment->number}",
                    ]);

                    $paymentsCreated[] = $payment;

                    // Actualizar balance de caja
                    if ($cashBox) {
                        $cashBox->current_balance += $paymentForThisInstallment;
                        $cashBox->save();
                    }

                    // Registrar en caja
                    $transactionHelper = new TransactionHelper();
                    $transactionHelper->registerPayment($payment);

                    // Reducir el monto restante
                    $remainingAmount -= $paymentForThisInstallment;
                }

                // Actualizar el paid_amount del crédito
                $totalPaidToCredit = $credit->paid_amount - $creditInitialPaidAmount + ($totalAmount - $remainingAmount - array_sum(array_column($paymentsCreated, 'amount')) + $creditInitialPaidAmount);
                $credit->paid_amount = $creditInitialPaidAmount + array_sum(
                    array_map(
                        function($payment) use ($credit) {
                            return $payment->creditInstallment->credit_id == $credit->id ? $payment->amount : 0;
                        },
                        $paymentsCreated
                    )
                );

                // Recalcular correctamente sumando los pagos de este crédito
                $creditPayments = array_filter($paymentsCreated, function($payment) use ($credit) {
                    return $payment->creditInstallment->credit_id == $credit->id;
                });

                $totalPaidToThisCredit = array_sum(array_column($creditPayments, 'amount'));
                $credit->paid_amount = $creditInitialPaidAmount + $totalPaidToThisCredit;

                // Verificar si el crédito está completamente pagado
                if ($credit->paid_amount >= $credit->total_amount) {
                    $credit->status_id = $pagadoStatusId;
                }

                $credit->save();
                $creditsUpdated[] = $credit;
            }

            DB::commit();

            $response = [
                'message' => 'Pago procesado exitosamente',
            ];

            return $this->successResponse($response);
        } catch (\Exception $e) {
            DB::rollback();
            return $this->errorResponse('Error al procesar el pago de informconf: ' . $e->getMessage(), 500);
        }
    }



}
