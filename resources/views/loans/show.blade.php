<x-layouts.app title="View Loan">
    <div class="mb-6">
        <a href="{{ route('loans.index') }}" class="text-sm font-semibold text-teal-800 hover:underline dark:text-teal-300">&larr; Back to Loans</a>
        <h1 class="mt-3 text-3xl font-semibold tracking-tight sm:text-4xl">Loan Details #{{ $loan->id }}</h1>
    </div>

    <section class="mb-8 rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
        <h2 class="text-xl font-semibold">Loan Information</h2>
        <dl class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div><dt class="text-sm text-stone-500">Debtor</dt><dd class="mt-1 font-medium">{{ $loan->debtor?->fname }} {{ $loan->debtor?->lname }}</dd></div>
            <div><dt class="text-sm text-stone-500">Type</dt><dd class="mt-1 font-medium">{{ ucfirst($loan->type) }}</dd></div>
            <div><dt class="text-sm text-stone-500">Terms</dt><dd class="mt-1 font-medium">{{ $loan->terms }}</dd></div>
            <div><dt class="text-sm text-stone-500">Principal</dt><dd class="mt-1 font-medium">₱{{ number_format((float) $loan->principal, 2) }}</dd></div>
            <div><dt class="text-sm text-stone-500">Interest Rate</dt><dd class="mt-1 font-medium">{{ $loan->interest_rate }}%</dd></div>
            <div><dt class="text-sm text-stone-500">Status</dt><dd class="mt-1 font-medium">{{ ucfirst($loan->status) }}</dd></div>
            <div><dt class="text-sm text-stone-500">Start Date</dt><dd class="mt-1 font-medium">{{ $loan->start_date }}</dd></div>
            <div><dt class="text-sm text-stone-500">End Date</dt><dd class="mt-1 font-medium">{{ $loan->end_date }}</dd></div>
            <div><dt class="text-sm text-stone-500">Release Date</dt><dd class="mt-1 font-medium">{{ $loan->release_date }}</dd></div>
            @if ($loan->remarks)
                <div class="sm:col-span-2 lg:col-span-3"><dt class="text-sm text-stone-500">Remarks</dt><dd class="mt-1 font-medium">{{ $loan->remarks }}</dd></div>
            @endif
        </dl>
    </section>

    <section>
        <div class="mb-4 flex items-center justify-between gap-3">
            <h2 class="text-xl font-semibold">Recorded Payments</h2>
            <span class="text-sm text-stone-500">{{ $recordedPayments->count() }} records</span>
        </div>
        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Date</th><th class="px-5 py-3 font-semibold">OR No</th>
                        <th class="px-5 py-3 font-semibold">Payee</th><th class="px-5 py-3 text-right font-semibold">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                    @forelse ($recordedPayments as $allocation)
                        <tr>
                            <td class="px-5 py-4">{{ \Illuminate\Support\Carbon::parse($allocation->payment->paid_at)->format('M d, Y') }}</td>
                            <td class="px-5 py-4">{{ $allocation->payment->receipt_no }}</td>
                            <td class="px-5 py-4">{{ $allocation->payment->payor }}</td>
                            <td class="px-5 py-4 text-right tabular-nums">₱{{ number_format((float) $allocation->amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">No payments have been recorded for this loan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.app>
