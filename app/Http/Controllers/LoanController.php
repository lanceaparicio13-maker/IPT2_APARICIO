<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;
use Illuminate\View\View;

class LoanController extends Controller
{
    
    public function index()
    {
        
       $loans = Loan::with('debtor')
            ->orderBy('id')
            ->paginate(25);

        return view('loans.index', ['loans' => $loans]);
    }

    public function store(Request $request)
    {
        
    }

  
    public function show(Loan $loan): View
    {
    $loan->load([
        'debtor',
        'paymentSchedules.paidPaymentSchedules.payment'
    ]);

    return view('loans.show', compact('loan'));
    }

}

