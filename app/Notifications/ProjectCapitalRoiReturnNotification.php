<?php

namespace App\Notifications;

use Mpdf\Mpdf;
use Illuminate\Bus\Queueable;
use App\Models\Website\Setting;
use Xenon\LaravelBDSms\Facades\SMS;
use Illuminate\Support\Facades\View;
use App\Models\Admin\Investment\Recharge;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\Admin\Investment\DepositRequest;
use App\Models\Admin\Investment\WithdrawRequest;
use App\Models\Admin\Investment\WalletTransaction;
use Illuminate\Notifications\Messages\MailMessage;

class ProjectCapitalRoiReturnNotification extends Notification
{
    use Queueable;

    protected $investor;
    protected $deposit;
    protected $recharge;
    protected $withdraw;
    protected $walletTransaction;
    protected $notificationType;

    public function __construct($investor, ?DepositRequest $deposit, ?Recharge $recharge, ?WithdrawRequest $withdraw, WalletTransaction $walletTransaction, $notificationType)
    {
        $this->investor = $investor;
        $this->deposit = $deposit;
        $this->recharge = $recharge;
        $this->withdraw = $withdraw;
        $this->walletTransaction = $walletTransaction;
        $this->notificationType = $notificationType;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable)
    {
        $html = View::make('emails.pdfs.deposit_recharge_withdraw_pdf', [
            'investor' => $this->investor,
            'deposit' => $this->deposit,
            'recharge' => $this->recharge,
            'withdraw' => $this->withdraw,
            'walletTransaction' => $this->walletTransaction
        ])->render();

        // Generate PDF using mPDF
        $mpdf = new Mpdf();

            $setting = Setting::first();
            config([
                'pdf.watermark_image_path' => public_path('storage/' . ($setting?->favicon ?? 'default-logo.png')),
                'pdf.show_watermark_image' => true,
                'pdf.watermark_image_alpha'     => 0.1,
                'pdf.watermark_image_size'      => 'F', // 'D' = default size, or use [w, h]
                'pdf.watermark_image_position'  => 'P', // 'P' = behind page content
            ]);

        $mpdf->WriteHTML($html);
        $pdfContent = $mpdf->Output('', 'S');

        if ($this->notificationType === 'capital_return') {
            return (new MailMessage)
                ->subject('Project Capital Return Notification')
                ->markdown('emails.project_capital_roi_return', [
                    'investor' => $this->investor,
                    'walletTransaction' => $this->walletTransaction,
                    'type' => 'capital'
                ])
                ->attachData($pdfContent, 'capital-return-invoice.pdf', [
                    'mime' => 'application/pdf',
                ]);
            $message = "Capital Return Processed! {$this->investor->name}, Your capital return of amount Tk. {$this->walletTransaction->amount} has been processed and credited to your wallet.";
            if($this->investor->phone ) {
                SMS::shoot($this->investor->phone, $message);
            }
        } else {
            $message = "ROI Return Processed! {$this->investor->name}, Your ROI return of amount Tk. {$this->walletTransaction->amount} has been processed and credited to your wallet.";
            if($this->investor->phone ) {
                SMS::shoot($this->investor->phone, $message);
            }
            return (new MailMessage)
                ->subject('Project ROI Return Notification')
                ->markdown('emails.project_capital_roi_return', [
                    'investor' => $this->investor,
                    'walletTransaction' => $this->walletTransaction,
                    'type' => 'roi'
                ])
                ->attachData($pdfContent, 'roi-return-invoice.pdf', [
                    'mime' => 'application/pdf',
                ]);
        }
    }

    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
