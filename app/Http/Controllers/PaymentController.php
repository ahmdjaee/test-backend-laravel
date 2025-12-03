<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(string $transactionId)
    {
        $transaction = Transaction::with('payments')->findOrFail($transactionId);

        return response()->json([
            'success' => true,
            'data' => [
                'transaction' => $transaction,
                'total_paid' => $transaction->totalPaid(),
                'remaining_debt' => $transaction->remainingDebt(),
                'is_paid_off' => $transaction->isPaidOff()
            ],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, string $transactionId)
    {
        Log::debug($request->all());
        $request->validate([
            'amount' => 'required|numeric|min:10000',
            'method' => 'required|in:cash,transfer',
            'note' => 'nullable|string'
        ]);

        $transaction = Transaction::findOrFail($transactionId);

        $payment = Payment::create([
            'transaction_id' => $transaction->id,
            'date' => now()->format('Y-m-d'),
            'amount' => $request->input('amount'),
            'method' => $request->input('method'),
            'note' => $request->input('note')
        ]);

        if ($transaction->remainingDebt() <= 0) {
            $transaction->update(['status' => 'lunas']);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'payment' => $payment,
                'total_paid' => $transaction->totalPaid(),
                'remaining_debt' => $transaction->remainingDebt(),
                'is_paid_off' => $transaction->isPaidOff()
            ]
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
