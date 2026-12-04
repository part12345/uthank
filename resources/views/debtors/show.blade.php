<x-layouts.app title="View Debtor">
    <div class="mb-6">
        <a href="{{ route('debtors.index') }}" class="text-sm font-semibold text-teal-800 hover:underline dark:text-teal-300">&larr; Back to Debtors</a>
        <h1 class="mt-3 text-3xl font-semibold tracking-tight sm:text-4xl">Debtor Details</h1>
        <p class="mt-2 text-stone-600 dark:text-stone-400">{{ $debtor->fname }} {{ $debtor->lname }}</p>
    </div>

    <section class="mb-8 rounded-xl border border-stone-200 bg-white p-5 dark:border-stone-800 dark:bg-stone-900">
        <h2 class="text-xl font-semibold">Debtor Information</h2>
        <dl class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div><dt class="text-sm text-stone-500">ID</dt><dd class="mt-1 font-medium">{{ $debtor->id }}</dd></div>
            <div><dt class="text-sm text-stone-500">Full Name</dt><dd class="mt-1 font-medium">{{ $debtor->fname }} {{ $debtor->lname }}</dd></div>
            <div><dt class="text-sm text-stone-500">Address</dt><dd class="mt-1 font-medium">{{ $debtor->barangay }}, {{ $debtor->town }}, {{ $debtor->province }}</dd></div>
            <div><dt class="text-sm text-stone-500">Phone</dt><dd class="mt-1 font-medium">{{ $debtor->cell_no }}</dd></div>
            <div><dt class="text-sm text-stone-500">Email</dt><dd class="mt-1 font-medium">{{ $debtor->email }}</dd></div>
            <div><dt class="text-sm text-stone-500">Occupation</dt><dd class="mt-1 font-medium">{{ $debtor->occupation }}</dd></div>
            <div><dt class="text-sm text-stone-500">Credit Limit</dt><dd class="mt-1 font-medium">₱{{ number_format((float) $debtor->credit_limit, 2) }}</dd></div>
        </dl>
    </section>

    <section>
        <div class="mb-4 flex items-center justify-between gap-3">
            <h2 class="text-xl font-semibold">Loans</h2>
            <span class="text-sm text-stone-500">{{ $debtor->loans->count() }} total</span>
        </div>
        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                    <tr>
                        <th class="px-5 py-3 font-semibold">ID</th><th class="px-5 py-3 font-semibold">Type</th>
                        <th class="px-5 py-3 font-semibold">Terms</th><th class="px-5 py-3 text-right font-semibold">Principal</th>
                        <th class="px-5 py-3 font-semibold">Status</th><th class="px-5 py-3"> </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                    @forelse ($debtor->loans as $loan)
                        <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50">
                            <td class="px-5 py-4">{{ $loan->id }}</td>
                            <td class="px-5 py-4">{{ ucfirst($loan->type) }}</td>
                            <td class="px-5 py-4">{{ $loan->terms }}</td>
                            <td class="px-5 py-4 text-right tabular-nums">₱{{ number_format((float) $loan->principal, 2) }}</td>
                            <td class="px-5 py-4">{{ ucfirst($loan->status) }}</td>
                            <td class="px-5 py-4 text-right"><a class="font-semibold text-teal-800 hover:underline dark:text-teal-300" href="{{ route('loans.show', $loan) }}">View loan</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">This debtor has no loans.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.app>
