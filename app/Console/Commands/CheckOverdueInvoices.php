<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Invoice;
use App\Models\InvoiceNotification;
use Carbon\Carbon;

class CheckOverdueInvoices extends Command
{
    protected $signature = 'invoices:check-overdue';
    protected $description = 'Check for overdue invoices and create notifications';

    public function handle()
    {
        $overdueDate = Carbon::now()->subDays(90);
        
        $overdueInvoices = Invoice::where('invoice_date', '<=', $overdueDate)
            ->where('balance_amount', '>', 0)
            ->where('overdue_alert_sent', false)
            ->get();

        foreach ($overdueInvoices as $invoice) {
            $daysOverdue = $invoice->getDaysOverdue();
            
            InvoiceNotification::create([
                'invoice_id' => $invoice->id,
                'type' => 'overdue',
                'message' => "Invoice {$invoice->invoice_number} for client {$invoice->client_name} is overdue by {$daysOverdue} days. Balance: $" . number_format($invoice->balance_amount, 2)
            ]);

            $invoice->overdue_alert_sent = true;
            $invoice->save();

            $this->info("Alert created for Invoice: {$invoice->invoice_number}");
        }

        $this->info("Checked " . $overdueInvoices->count() . " overdue invoices.");
        
        return 0;
    }
}