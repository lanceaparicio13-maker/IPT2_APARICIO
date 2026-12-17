<x-layouts.app title="Daily Collection Report">

    <div class="space-y-6">

        <div>
            <h1 class="text-3xl font-semibold">
                Daily Collection Report
            </h1>

            <p class="mt-2 text-gray-600">
                Generate a report of payments received on a selected date.
            </p>
        </div>

        <div class="rounded-lg border bg-white p-6 shadow-sm text-gray-900">

            <form method="GET"
                  action="{{ route('reports.daily-collection') }}"
                  class="flex flex-col gap-4 sm:flex-row sm:items-end">

                <div class="flex-1">
                    <label for="date"
                           class="mb-2 block text-sm font-semibold">
                        Select Date
                    </label>

                    <input
                        type="date"
                        name="date"
                        id="date"
                        value="{{ $selectedDate }}"
                        required
                        class="w-full rounded-md border border-gray-300 px-4 py-2"
                    >
                </div>

                <button
                    type="submit"
                    class="rounded-md bg-teal-950 px-6 py-2 font-semibold text-white hover:bg-teal-800"
                >
                    Generate
                </button>

            </form>

        </div>

        @if($selectedDate)

            <div class="rounded-lg border bg-white p-6 shadow-sm">

                <div class="mb-5">
                    <h2 class="text-xl font-semibold !text-gray-900">
                        Collection Records
                    </h2>

                    <p class="text-sm !text-gray-700">
    Report Date:
    {{ \Carbon\Carbon::parse($selectedDate)->format('F d, Y') }}
</p>
                </div>

                <div class="overflow-x-auto">

                    
<table class="w-full border-collapse border border-gray-300 text-left">

    <thead class="bg-gray-100">
        <tr>
            <th class="border px-4 py-3 !text-gray-900">TIME</th>
            <th class="border px-4 py-3 !text-gray-900">DEBTOR NAME</th>
            <th class="border px-4 py-3 !text-gray-900">AMOUNT</th>
            <th class="border px-4 py-3 !text-gray-900">PAYMENT ALLOCATION</th>
        </tr>
    </thead>

    <tbody>

        @forelse($payments as $payment)

            <tr class="bg-white">

                <td class="border px-4 py-3 !text-gray-900">
                    {{ $payment['time'] }}
                </td>

                <td class="border px-4 py-3 !text-gray-900">
                    {{ $payment['debtor_name'] ?: 'N/A' }}
                </td>

                <td class="border px-4 py-3 !text-gray-900">
                    {{ number_format($payment['amount'], 2) }}
                </td>

                <td class="border px-4 py-3 !text-gray-900">

                    @forelse($payment['allocations'] as $month => $allocation)

                        <div class="py-1 !text-gray-900">
                            {{ $month }}
                            {{ number_format($allocation['paid'], 2) }}
                            Bal: {{ number_format($allocation['balance'], 2) }}
                        </div>

                    @empty

                        <span class="!text-gray-600">
                            No allocation found.
                        </span>

                    @endforelse

                </td>

            </tr>

        @empty

            <tr>
                <td colspan="4"
                    class="border px-4 py-6 text-center !text-gray-700">
                    No payments received on the selected date.
                </td>
            </tr>

        @endforelse

    </tbody>

</table>


                </div>

            </div>

        @endif

    </div>

</x-layouts.app>
