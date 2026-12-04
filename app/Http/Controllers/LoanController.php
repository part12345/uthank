<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(): View
    {
        $loans = Loan::query()
            ->with('debtor')
            ->orderByDesc('id')
            ->paginate(25);

        return view('loans.index', compact('loans'));
    }

    public function show(Loan $loan): View
    {
        $loan->load([
            'debtor',
            'paymentSchedules.paidPaymentSchedules.payment',
        ]);

        // Each allocation connects a payment to a schedule belonging to this loan.
        $recordedPayments = $loan->paymentSchedules
            ->flatMap(fn ($schedule) => $schedule->paidPaymentSchedules)
            ->filter(fn ($allocation) => $allocation->payment !== null)
            ->sortByDesc(fn ($allocation) => $allocation->payment->paid_at)
            ->values();

        return view('loans.show', compact('loan', 'recordedPayments'));
    }
}
