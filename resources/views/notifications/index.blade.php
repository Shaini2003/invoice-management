@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <h2><i class="fas fa-bell"></i> Notifications</h2>
    </div>
    <div class="col-md-6 text-end">
        <form action="{{ route('notifications.read-all') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-check-double"></i> Mark All as Read
            </button>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">
        @if($notifications->count() > 0)
        <div class="list-group">
            @foreach($notifications as $notification)
            <div class="list-group-item {{ $notification->is_read ? '' : 'list-group-item-danger' }}">
                <div class="d-flex w-100 justify-content-between align-items-start">
                    <div class="grow">
                        <div class="d-flex align-items-center mb-2">
                            <i class="fas fa-exclamation-circle text-danger me-2"></i>
                            <h6 class="mb-0">
                                <a href="{{ route('invoices.show', $notification->invoice->id) }}" class="text-decoration-none">
                                    {{ $notification->invoice->invoice_number }}
                                </a>
                                - {{ $notification->invoice->client_name }}
                            </h6>
                            @if(!$notification->is_read)
                            <span class="badge bg-danger ms-2">New</span>
                            @endif
                        </div>
                        <p class="mb-1">{{ $notification->message }}</p>
                        <small class="text-muted">
                            <i class="fas fa-clock"></i> {{ $notification->created_at->diffForHumans() }}
                        </small>
                    </div>
                    <div class="ms-3">
                        @if(!$notification->is_read)
                        <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-check"></i> Mark Read
                            </button>
                        </form>
                        @else
                        <span class="badge bg-secondary">Read</span>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-3">
            {{ $notifications->links() }}
        </div>
        @else
        <div class="text-center py-5">
            <i class="fas fa-bell-slash fa-4x text-muted mb-3"></i>
            <h4 class="text-muted">No notifications</h4>
            <p class="text-muted">You're all caught up!</p>
        </div>
        @endif
    </div>
</div>
@endsection