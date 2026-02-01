<?php

namespace App\Notifications;

use Mpdf\Mpdf;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\View;
use App\Models\Admin\Investment\Investor;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\Admin\Investment\WalletTransaction;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Investment\GrowUp\ProjectInvestment;

class InvestmentConfirmation extends Notification
{
        use Queueable;

    public ProjectInvestment $investment;
    public WalletTransaction $walletTransaction;
    public Investor $investor;

    /**
     * Create a new notification instance.
     *
     * @param ProjectInvestment $investment The newly created investment record.
     * @param WalletTransaction $walletTransaction The associated wallet transaction record.
     */
    public function __construct(ProjectInvestment $investment, WalletTransaction $walletTransaction)
    {
        $this->investment = $investment;
        $this->walletTransaction = $walletTransaction;
        $this->investor = $investment->investor; // Eager load the investor from the relationship
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        // 1. Generate the HTML for the PDF invoice from a Blade view.
        // You can create a specific view or reuse an existing one.
        $html = View::make('emails.pdfs.investment_invoice', [
            'investor' => $this->investor,
            'investment' => $this->investment,
            'walletTransaction' => $this->walletTransaction,
        ])->render();

        // 2. Generate PDF content using mPDF.
        $mpdf = new Mpdf();
        $mpdf->WriteHTML($html);
        $pdfContent = $mpdf->Output('', 'S'); // 'S' returns the PDF as a string

        // 3. Create a unique file name for the invoice.
        $invoiceFileName = "investment-invoice-{$this->investment->invoice_no}.pdf";

        // 4. Build and return the MailMessage.
        return (new MailMessage)
            ->subject('Investment Confirmation - ' . config('app.name'))
            ->greeting('Hello ' . $this->investor->name . ',')
            ->line('Thank you for your investment! Your transaction has been successfully processed.')
            ->line('A PDF copy of your investment invoice is attached to this email for your records.')
            ->action('View My Investments', route('wallet.history')) // Example route
            ->line('We appreciate your partnership.')
            ->attachData($pdfContent, $invoiceFileName, [
                'mime' => 'application/pdf',
            ]);

            
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            // Define data for database notifications if needed in the future
        ];
    }
}
