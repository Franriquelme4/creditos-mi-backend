<?php

namespace App\Http\Controllers;

use App\Helpers\NumberHelper;
use App\Models\Credit;
use App\Models\SalaryPayment;
use App\Traits\ApiGeneralResponser;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PDFController extends Controller
{
    use ApiGeneralResponser;

    public function downloadContract(Request $request)
    {
        $credit = Credit::find($request->credit_id);

        $amount_in_words = NumberHelper::toWords($credit->total_amount);

        $data = [
            'credit' => $credit,
            'client' => $credit->client,
            'date' => now(),
            'amount_in_words' => $amount_in_words,
        ];

        // Use the unified template instead of concatenating separate views
        $pdf = Pdf::loadView('pdf.unified-contract', $data);

        return $pdf->stream('contract.pdf');
    }

    public function downloadUserCard(Request $request)
    {
        $credit = Credit::find($request->credit_id);

        $data = [
            'credit' => $credit,
            'installments' => $credit->installments()
                ->with([
                    'status',
                    'payments' => function ($query) {
                        $query->orderBy('payment_date', 'desc');
                    },
                ])
                ->orderBy('number', 'asc')
                ->get(),
            'client' => $credit->client,
            'date' => now(),
            'amount_in_words' => NumberHelper::toWords($credit->amount),
        ];

        // Use the unified template instead of concatenating separate views
        $pdf = Pdf::loadView('pdf.user_card', $data);

        return $pdf->stream('user_card.pdf');
    }

    public function downloadSalaryPaymentReceipt(SalaryPayment $salaryPayment)
    {
        $salaryPayment->load([
            'salary.user.person',
            'salary.salaryType',
            'user.person',
            'movements' => function ($query) {
                $query->orderBy('movement_date')->orderBy('id');
            },
            'movements.employeeLoan',
        ]);

        $salary = $salaryPayment->salary;
        $employee = $salary?->user;
        $collector = $salaryPayment->user;

        $advances = $salaryPayment->movements->where('type', 'advance');
        $totalAdvances = $advances->sum('amount');

        $loanInstallments = $salaryPayment->movements->where('type', 'loan_installment');
        $totalLoanInstallments = $loanInstallments->sum('amount');

        $data = [
            'salaryPayment' => $salaryPayment,
            'salary' => $salary,
            'employee' => $employee,
            'collector' => $collector,
            'advances' => $advances,
            'totalAdvances' => $totalAdvances,
            'loanInstallments' => $loanInstallments,
            'totalLoanInstallments' => $totalLoanInstallments,
        ];

        $pdf = Pdf::loadView('pdf.salary_payment_receipt', $data);

        return $pdf->stream("salary_payment_{$salaryPayment->id}.pdf");
    }
}
