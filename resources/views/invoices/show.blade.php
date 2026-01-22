@extends('layouts.app')

@section('title', 'Invoice Details')

@section('content')
<div class="row mb-3">
    <div class="col-md-6">
        <h2><i class="fas fa-file-invoice-dollar"></i> Invoice Details</h2>
    </div>
    <div class="col-md-6 text-end">
        <a href="{{ route('invoices.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
        <a href="{{ route('invoices.edit', $invoice->id) }}" class="btn btn-warning">
            <i class="fas fa-edit"></i> Edit Invoice
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Invoice Information</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Invoice Number:</strong>
                        <p class="mb-0">{{ $invoice->invoice_number }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Invoice Date:</strong>
                        <p class="mb-0">{{ $invoice->invoice_date->format('d M Y') }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Client Name:</strong>
                        <p class="mb-0">{{ $invoice->client_name }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Status:</strong>
                        <p class="mb-0">
                            @if($invoice->status == 'paid')
                                <span class="badge bg-success">Paid</span>
                            @elseif($invoice->status == 'partial')
                                <span class="badge bg-warning">Partial Payment</span>
                            @else
                                <span class="badge bg-secondary">Pending</span>
                            @endif
                        </p>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-md-4">
                        <strong>Total Amount:</strong>
                        <h4 class="text-primary">${{ number_format($invoice->amount, 2) }}</h4>
                    </div>
                    <div class="col-md-4">
                        <strong>Advance Payment:</strong>
                        <h4 class="text-info">${{ number_format($invoice->advance_payment, 2) }}</h4>
                    </div>
                    <div class="col-md-4">
                        <strong>Balance Amount:</strong>
                        <h4 class="text-danger">${{ number_format($invoice->balance_amount, 2) }}</h4>
                    </div>
                </div>

                @if($invoice->isOverdue())
                <div class="alert alert-danger mt-3">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Overdue!</strong> This invoice is overdue by {{ $invoice->getDaysOverdue() }} days.
                </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-money-bill-wave"></i> Payment History</h5>
                @if($invoice->balance_amount > 0)
                <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#addPaymentModal">
                    <i class="fas fa-plus"></i> Add Payment
                </button>
                @endif
            </div>
            <div class="card-body">
                @if($invoice->payments->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Notes</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($invoice->payments as $payment)
                            <tr>
                                <td>{{ $payment->payment_date->format('d M Y') }}</td>
                                <td>${{ number_format($payment->payment_amount, 2) }}</td>
                                <td>{{ $payment->notes ?? '-' }}</td>
                                <td>
                                    <form action="{{ route('payments.destroy', $payment->id) }}" method="POST" 
                                          onsubmit="return confirm('Delete this payment?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-muted text-center py-3">No payments recorded yet.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-warning">
                <h5 class="mb-0"><i class="fas fa-bell"></i> Alerts & Notifications</h5>
            </div>
            <div class="card-body">
                @if($invoice->notifications->count() > 0)
                    @foreach($invoice->notifications as $notification)
                    <div class="alert alert-{{ $notification->is_read ? 'secondary' : 'danger' }} alert-dismissible">
                        <small class="text-muted d-block">{{ $notification->created_at->format('d M Y H:i') }}</small>
                        {{ $notification->message }}
                        @if(!$notification->is_read)
                        <form action="{{ route('notifications.read', $notification->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-link p-0">Mark as read</button>
                        </form>
                        @endif
                    </div>
                    @endforeach
                @else
                    <p class="text-muted text-center">No notifications for this invoice.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Add Payment Modal -->
<div class="modal fade" id="addPaymentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('payments.store', $invoice->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Payment Amount <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" name="payment_amount" 
                                   class="form-control" max="{{ $invoice->balance_amount }}" required>
                        </div>
                        <small class="text-muted">Maximum: ${{ number_format($invoice->balance_amount, 2) }}</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Payment Date <span class="text-danger">*</span></label>
                        <input type="date" name="payment_date" class="form-control" 
                               value="{{ date('Y-m-d') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notes</label>
                        <textarea name="notes" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Record Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection