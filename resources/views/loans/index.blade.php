<x-layouts.app title="Loans">
    <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">
        Loans
    </h1>

    <div class="mt-5 overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr>
                    <th class="border px-4 py-2">ID</th>
                    <th class="border px-4 py-2">Debtor Name</th>
                    <th class="border px-4 py-2">Type</th>
                    <th class="border px-4 py-2">Terms</th>
                    <th class="border px-4 py-2">Principal</th>
                    <th class="border px-4 py-2">Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($loans as $loan)
                    <tr>
                        <td class="border px-4 py-2">
                            {{ $loan->id }}
                        </td>

                        <td class="border px-4 py-2">
                            {{ $loan->debtor->fname }}
                            {{ $loan->debtor->lname }}
                        </td>

                        <td class="border px-4 py-2">
                            {{ ucfirst($loan->type) }}
                        </td>

                        <td class="border px-4 py-2">
                            {{ $loan->terms }}
                        </td>

                        <td class="border px-4 py-2">
                            {{ number_format($loan->principal, 2) }}
                        </td>

                        <td class="border px-4 py-2">
                            <a
                                href="{{ route('loans.show', $loan->id) }}"
                                class="text-blue-600 hover:underline"
                            >
                                View
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="border px-4 py-2">
                            No loans found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $loans->links() }}
    </div>
</x-layouts.app>
