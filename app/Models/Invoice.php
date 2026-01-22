<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'invoice_date',
        'client_name',
        'amount',
        'advance_payment',
        'balance_amount',
        'status',
        'overdue_alert_sent'
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'amount' => 'decimal:2',
        'advance_payment' => 'decimal:2',
        'balance_amount' => 'decimal:2',
    ];

    // Relationships
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function notifications()
    {
        return $this->hasMany(InvoiceNotification::class);
    }

    // Helper methods
    public function isOverdue()
    {
        return Carbon::parse($this->invoice_date)->addDays(90)->isPast() 
               && $this->balance_amount > 0;
    }

    public function getDaysOverdue()
    {
        if (!$this->isOverdue()) {
            return 0;
        }
        
        $dueDate = Carbon::parse($this->invoice_date)->addDays(90);
        return $dueDate->diffInDays(Carbon::now());
    }

    public function updateBalanceAmount()
    {
        $totalPaid = $this->advance_payment + $this->payments->sum('payment_amount');
        $this->balance_amount = $this->amount - $totalPaid;
        
        if ($this->balance_amount <= 0) {
            $this->status = 'paid';
            $this->balance_amount = 0;
        } elseif ($totalPaid > 0) {
            $this->status = 'partial';
        } else {
            $this->status = 'pending';
        }
        
        $this->save();
    }
}