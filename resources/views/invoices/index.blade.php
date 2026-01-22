@extends('layouts.app')

@section('title', 'All Invoices')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2><i class="fas fa-file-invoice"></i> Invoice List</h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('invoices.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Create New Invoice
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <form method="GET" action="{{ route('invoices.index') }}" class="row g-3">
            <div class="col-md-10">
                <input type="text" name="search" class="form-control" placeholder="Search by Invoice Number or Client Name" value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search"></i> Search
                </button>
            </div>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Invoice #</th>
                        <th>Date</th>
                        <th>Client Name</th>
                        <th>Amount</th>
                        <th>Advance</th>
                        <th>Balance</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                    <tr class="{{ $invoice->isOverdue() ? 'table-danger' : '' }}">
                        <td>
                            <strong>{{ $invoice->invoice_number }}</strong>
                            @if($invoice->isOverdue())
                                <span class="badge bg-danger ms-2">
                                    <i class="fas fa-exclamation-triangle"></i> {{ $invoice->getDaysOverdue() }} days overdue
                                </span>
                            @endif
                        </td>
                        <td>{{ $invoice->invoice_date->format('d M Y') }}</td>
                        <td>{{ $invoice->client_name }}</td>
                        <td>${{ number_format($invoice->amount, 2) }}</td>
                        <td>${{ number_format($invoice->advance_payment, 2) }}</td>
                        <td>${{ number_format($invoice->balance_amount, 2) }}</td>
                        <td>
                            @if($invoice->status == 'paid')
                                <span class="badge bg-success status-badge">Paid</span>
                            @elseif($invoice->status == 'partial')
                                <span class="badge bg-warning status-badge">Partial</span>
                            @else
                                <span class="badge bg-secondary status-badge">Pending</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('invoices.show', $invoice->id) }}" class="btn btn-sm btn-info" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('invoices.edit', $invoice->id) }}" class="btn btn-sm btn-warning" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('invoices.destroy', $invoice->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No invoices found.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="card-footer">
        {{ $invoices->links() }}
    </div>
</div>
@endsection