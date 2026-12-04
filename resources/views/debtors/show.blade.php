
<x-layouts.app title="View Debtor">

    <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Debtors Details</h1>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 mt-5">
        <div>
            <h2 class="text-xl font-semibold">Debtor Info</h2>
            
            <hr>
            <div class="mt-3 grid-cols-2 grid">
                <div><b>Last Name:</b></div>
                <div>{{ $debtor->lname }}</div>
            </div>
             
            <div class="mt-3 grid-cols-2 grid">
                <div><b>First Name:</b></div>
                <div>{{ $debtor->fname }}</div>
            </div>
            <div class="mt-3 grid-cols-2 grid">
                <div><b>Address:</b></div>
                <div>{{ $debtor->barangay }}, {{ $debtor->town }}, {{ $debtor->province }}</div>
            </div>
            <div class="mt-3 grid-cols-2 grid">
                <div><b>Phone Number:</b></div>
                <div>{{ $debtor->cell_no }}</div>
            </div>
        </div>
        <div>
            <h2 class="text-xl font-semibold">Loans</h2>
            <hr>

            <table class="w-100">
                <thead>
                    <tr>
                        <th class="  px-6 py-2">Loan ID</th>
                        <th class=" px-6 py-2">Debtor Name</th>
                        <th class="px-6 py-2">Type</th>
                        <th class="px-6 py-2">Terms</th>
                        <th class=" px-6 py-2">Principal</th>
                        
                    </tr>
                </thead>
                <tbody>
                  @forelse ($loans as $loan)
                                        <tr data-loan-type="{{ strtolower($loan->type) }}">
                        <td class=" px-6 py-2">{{ $loan->id }}</td>
                        <td class=" px-6 py-2">{{ $loan->debtor->fname }} {{ $loan->debtor->lname }}</td>
                        <td class=" px-6 py-2">{{ $loan->type }}</td>
                        <td class=" px-6 py-2">{{ $loan->terms }}</td>
                        <td class=" px-6 py-2">{{ $loan->principal }}</td>

                      
                    </tr>
                  @empty
                    <tr>
                        <td colspan="6" class="text-center">No loans yet.</td>
                    </tr>
                  @endforelse
                </tbody>
            </table>
        </div>
    </div>

   

</x-layouts.app>
