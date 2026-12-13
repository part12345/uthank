
<x-layouts.app title="Daily Collection">

    <div class="space-y-6">

        <!-- Date Filter -->
        <form method="GET"
              action="{{ route('daily-collections.index') }}"
              class="flex items-center gap-4">

            <input
                type="date"
                name="date"
                value="{{ $date }}"
                class="rounded-md border border-gray-400 px-4 py-2"
            >

            <button
                type="submit"
                class="rounded-md bg-gray-200 px-8 py-2 font-semibold text-gray-900 hover:bg-gray-300">
                Go
            </button>

        </form>

        <!-- Payment History -->
        <div class="overflow-x-auto">

            <table class="w-full border-collapse border border-gray-400 text-left">

                <thead class="bg-gray-100 text-gray-900">
                    <tr>
                        <th class="border border-gray-400 px-4 py-3">
                            ↑ Time
                        </th>

                        <th class="border border-gray-400 px-4 py-3">
                            Loan ID
                        </th>

                        <th class="border border-gray-400 px-4 py-3">
                            Debtor
                        </th>

                        <th class="border border-gray-400 px-4 py-3">
                            Amount
                        </th>

                        <th class="border border-gray-400 px-4 py-3">
                            Payment Allocation
                        </th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($collections as $collection)

                        <tr class="align-top">

                            <!-- Payment Time -->
                            <td class="border border-gray-400 px-4 py-4">
                                {{ \Carbon\Carbon::parse($collection['payment']->paid_at)->format('H:i:s') }}
                            </td>

                            <!-- Loan ID -->
                            <td class="border border-gray-400 px-4 py-4">
                                {{ $collection['loan']->id }}
                            </td>

                            <!-- Debtor -->
                            <td class="border border-gray-400 px-4 py-4">
                                {{ $collection['debtor']?->fname }}
                                {{ $collection['debtor']?->lname }}
                            </td>

                            <!-- Actual Payment Amount -->
                            <td class="border border-gray-400 px-4 py-4">
                                {{ number_format($collection['payment']->amount, 0) }}
                            </td>

                            <!-- Payment Allocation History -->
                            <td class="border border-gray-400 px-4 py-3">

                                @foreach ($collection['allocations'] as $allocation)

                                    <div class="mb-2 border-b border-gray-300 pb-2">

                                        <div>
                                            #{{ $allocation->payment_schedule_id }}
                                            {{ \Carbon\Carbon::parse($allocation->paymentSchedule->date)->format('F j, Y') }}
                                        </div>

                                        <div>
                                            {{ number_format($allocation->amount, 0) }}
                                            &nbsp;
                                            Balance:
                                            {{ number_format($allocation->paymentSchedule->balance, 0) }}
                                        </div>

                                    </div>

                                @endforeach

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5"
                                class="border border-gray-400 px-4 py-6 text-center">
                                No payment history found for this date.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-layouts.app>
