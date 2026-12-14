
<x-layouts.app title="Daily Collection Report">

    <div class="space-y-6">

        <h1 class="text-2xl font-semibold">
            Daily Collection Report
        </h1>

        <!-- Date Picker -->
        <form method="GET"
              action="{{ route('daily-collections.index') }}"
              class="flex items-center gap-3">

            <input
                type="date"
                name="date"
                value="{{ $date }}"
                required
                class="rounded-md border border-gray-400 bg-white px-4 py-2 text-gray-900"
            >

            <button
                type="submit"
                class="rounded-md bg-teal-950 px-6 py-2 font-semibold text-white hover:bg-teal-800">
                Generate
            </button>

        </form>

        <!-- Report Table -->
        <div class="overflow-x-auto">

            <table class="w-full border-collapse border border-gray-400 text-left">

                <thead class="bg-gray-100 text-gray-900">
                    <tr>
                        <th class="border border-gray-400 px-3 py-2">
                            TIME
                        </th>

                        <th class="border border-gray-400 px-3 py-2">
                            DEBTOR NAME
                        </th>

                        <th class="border border-gray-400 px-3 py-2">
                            AMOUNT
                        </th>

                        <th class="border border-gray-400 px-3 py-2">
                            PAYMENT ALLOCATION
                        </th>
                    </tr>
                </thead>

                <tbody class="bg-white text-gray-900">

                    @forelse ($collections as $collection)

                        <tr class="align-top">

                            <!-- Time -->
                            <td class="border border-gray-400 px-3 py-3">
                                {{ \Carbon\Carbon::parse($collection['payment']->paid_at)->format('g:i A') }}
                            </td>

                            <!-- Debtor Name -->
                            <td class="border border-gray-400 px-3 py-3">
                                {{ $collection['debtor']->fname }}
                                {{ $collection['debtor']->lname }}
                            </td>

                            <!-- Payment Amount -->
                            <td class="border border-gray-400 px-3 py-3">
                                {{ number_format($collection['payment']->amount, 0) }}
                            </td>

                            <!-- Payment Allocation -->
                            <td class="border border-gray-400 px-3 py-3">

                                @foreach ($collection['allocations'] as $allocation)

                                    <div class="mb-2 border-b border-gray-300 pb-2">

                                        {{ \Carbon\Carbon::parse($allocation->paymentSchedule->date)->format('M Y') }}

                                        {{ number_format($allocation->amount, 0) }}

                                        Bal:
                                        {{ number_format($allocation->paymentSchedule->balance, 0) }}

                                    </div>

                                @endforeach

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4"
                                class="border border-gray-400 px-4 py-6 text-center">
                                No payments found for the selected date.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-layouts.app>
