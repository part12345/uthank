<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class DailyCollectionController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->date ?? now()->toDateString();

        // Get actual payment history for the selected date
        $payments = Payment::with([
            'paidPaymentSchedules.paymentSchedule.loan.debtor'
        ])
        ->whereDate('paid_at', $date)
        ->whereHas('paidPaymentSchedules.paymentSchedule.loan')
        ->orderBy('paid_at')
        ->get();

        // One row for every payment transaction
        $collections = $payments->map(function ($payment) {

            $allocations = $payment->paidPaymentSchedules
                ->filter(function ($allocation) {
                    return $allocation->paymentSchedule?->loan !== null;
                });

            $firstAllocation = $allocations->first();
            $loan = $firstAllocation?->paymentSchedule?->loan;

            return [
                'payment' => $payment,
                'loan' => $loan,
                'debtor' => $loan?->debtor,
                'allocations' => $allocations,
            ];

        })->filter(function ($collection) {
            return $collection['loan'] !== null;
        });

        return view('daily-collections.index', compact(
            'collections',
            'date'
        ));
    }
}
