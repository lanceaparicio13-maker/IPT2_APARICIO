<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Carbon\Carbon;

class DailyCollectionReportController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date'],
        ]);

        $selectedDate = $validated['date'] ?? null;

        $payments = collect();

        if ($selectedDate) {

            $records = Payment::with([
                'paidPaymentSchedules.paymentSchedule.loan.debtor',
                'paidPaymentSchedules.paymentSchedule.paidPaymentSchedules'
            ])
            ->whereDate('paid_at', $selectedDate)
            ->orderBy('paid_at')
            ->get();

            $payments = $records->map(function ($payment) {

                $allocationByMonth = [];
                $debtorNames = [];

                $scheduleGroups = $payment->paidPaymentSchedules
                    ->groupBy('payment_schedule_id');

                foreach ($scheduleGroups as $allocations) {

                    $schedule = $allocations->first()->paymentSchedule;

                    if (!$schedule || !$schedule->loan || !$schedule->loan->debtor) {
                        continue;
                    }

                    $debtor = $schedule->loan->debtor;

                    $debtorNames[] = $debtor->fname . ' ' . $debtor->lname;

                    $month = Carbon::parse($schedule->date)->format('M Y');

                    $paidAmount = $allocations->sum('amount');

                    $totalPaid = $schedule->paidPaymentSchedules->sum('amount');

                    $remainingBalance = max(
                        0,
                        (float) $schedule->payable - (float) $totalPaid
                    );

                    if (!isset($allocationByMonth[$month])) {
                        $allocationByMonth[$month] = [
                            'paid' => 0,
                            'balance' => 0,
                        ];
                    }

                    $allocationByMonth[$month]['paid'] += $paidAmount;
                    $allocationByMonth[$month]['balance'] += $remainingBalance;
                }

                return [
                    'time' => Carbon::parse($payment->paid_at)->format('g:i A'),
                    'debtor_name' => collect($debtorNames)->unique()->implode(', '),
                    'amount' => $payment->amount,
                    'allocations' => $allocationByMonth,
                ];
            });
        }

        return view('reports.daily-collection', [
            'payments' => $payments,
            'selectedDate' => $selectedDate,
        ]);
    }
}
