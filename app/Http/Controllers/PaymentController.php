<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Invoice;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function store(Request $request, $invoiceId)
    {
        $validated = $request->validate([
            'payment_amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $invoice = Invoice::findOrFail($invoiceId);
        
        // Check if payment exceeds balance
        if ($validated['payment_amount'] > $invoice->balance_amount) {
            return back()->withErrors(['payment_amount' => 'Payment amount exceeds balance amount.']);
        }

        $payment = new Payment($validated);
        $payment->invoice_id = $invoiceId;
        $payment->save();

        // Update invoice balance
        $invoice->updateBalanceAmount();

        return redirect()->route('invoices.show', $invoiceId)
            ->with('success', 'Payment recorded successfully!');
    }

    public function destroy($id)
    {
        $payment = Payment::findOrFail($id);
        $invoiceId = $payment->invoice_id;
        $payment->delete();

        // Update invoice balance
        $invoice = Invoice::find($invoiceId);
        $invoice->updateBalanceAmount();

        return redirect()->route('invoices.show', $invoiceId)
            ->with('success', 'Payment deleted successfully!');
    }
}