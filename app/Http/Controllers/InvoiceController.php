<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Invoice::with('payments');

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('invoice_number', 'LIKE', "%{$search}%")
                  ->orWhere('client_name', 'LIKE', "%{$search}%");
            });
        }

        $invoices = $query->orderBy('created_at', 'desc')->paginate(15);
        
        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        return view('invoices.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_date' => 'required|date',
            'client_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'advance_payment' => 'nullable|numeric|min:0',
        ]);

        // Generate unique invoice number
        $validated['invoice_number'] = 'INV-' . strtoupper(Str::random(8));
        $validated['advance_payment'] = $validated['advance_payment'] ?? 0;
        $validated['balance_amount'] = $validated['amount'] - $validated['advance_payment'];

        if ($validated['balance_amount'] <= 0) {
            $validated['status'] = 'paid';
        } elseif ($validated['advance_payment'] > 0) {
            $validated['status'] = 'partial';
        }

        Invoice::create($validated);

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice created successfully!');
    }

    public function show($id)
    {
        $invoice = Invoice::with(['payments', 'notifications'])->findOrFail($id);
        return view('invoices.show', compact('invoice'));
    }

    public function edit($id)
    {
        $invoice = Invoice::findOrFail($id);
        return view('invoices.edit', compact('invoice'));
    }

    public function update(Request $request, $id)
    {
        $invoice = Invoice::findOrFail($id);

        $validated = $request->validate([
            'invoice_date' => 'required|date',
            'client_name' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'advance_payment' => 'nullable|numeric|min:0',
        ]);

        $validated['advance_payment'] = $validated['advance_payment'] ?? 0;
        
        $invoice->update($validated);
        $invoice->updateBalanceAmount();

        return redirect()->route('invoices.show', $invoice->id)
            ->with('success', 'Invoice updated successfully!');
    }

    public function destroy($id)
    {
        $invoice = Invoice::findOrFail($id);
        $invoice->delete();

        return redirect()->route('invoices.index')
            ->with('success', 'Invoice deleted successfully!');
    }

    public function search(Request $request)
    {
        $search = $request->get('q');
        
        $invoices = Invoice::where('invoice_number', 'LIKE', "%{$search}%")
            ->orWhere('client_name', 'LIKE', "%{$search}%")
            ->get();

        return response()->json($invoices);
    }
}