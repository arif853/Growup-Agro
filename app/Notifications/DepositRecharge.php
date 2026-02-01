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
use App\Models\Investment\GrowUp\ProjectInvestment;

class DepositRecharge extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */

    protected $investor;
    protected $deposit;
    protected $recharge;
    protected $investment;
    protected $withdraw;
    protected $walletTransaction;

    public function __construct($investor, ?DepositRequest $deposit, ?Recharge $recharge,?ProjectInvestment $investment, ?WithdrawRequest $withdraw, WalletTransaction $walletTransaction)
    {
        $this->investor = $investor;
        if($deposit){
            $this->deposit = $deposit;
        }
        if($recharge){
            $this->recharge = $recharge;
        }
        if($investment){
            $this->investment = $investment;
        }
        if($withdraw){
            $this->withdraw = $withdraw;
        }
        $this->walletTransaction = $walletTransaction;
    }

    // dd($investor);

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
    public function toMail(object $notifiable)
    {
        // Set watermark image
        $setting = Setting::first();
        $image_path = public_path('storage/' . ($setting?->favicon ?? 'default-logo.png'));

        if($this->walletTransaction->type == 'deposit'){

            $html = View::make('emails.pdfs.deposit_recharge_withdraw_pdf', [
                    'investor' => $this->investor,
                    'deposit' => $this->deposit,
                    'recharge' => $this->recharge,
                    'investment' => $this->investment,
                    'withdraw' => $this->withdraw,
                    'walletTransaction' => $this->walletTransaction
                ])->render();

            // Generate PDF using mPDF
            $mpdf = new Mpdf();

            $mpdf->SetWatermarkImage($image_path, 0.1, 'P', 'F', true);
            $mpdf->showWatermarkImage = true;

            $mpdf->WriteHTML($html);
            $pdfContent = $mpdf->Output('', 'S');

            if($this->deposit->status == 'approved'){
                $message = "Deposit Successful! {$this->investor->name}, Your deposit of amount Tk. {$this->deposit->amount} has been received and approved. Your wallet has been credited.";
            }else{
                $message = "Deposit Request Received! {$this->investor->name}, Your deposit request of amount Tk. {$this->deposit->amount} has been received and is pending for approval.";
            }

            if($this->investor->phone ) {
                SMS::shoot($this->investor->phone, $message);
            }

            return (new MailMessage)
                    ->subject('Deposit Request To Wallet')
                    ->markdown('emails.deposit_recharge_withdraw', [
                        'investor' => $this->investor,
                        'deposit' => $this->deposit,
                        'recharge' => $this->recharge,
                        'investment' => $this->investment,
                        'withdraw' => $this->withdraw,
                        'walletTransaction' => $this->walletTransaction
                    ])
                    ->attachData($pdfContent, 'deposit-invoice.pdf', [
                        'mime' => 'application/pdf',
                    ]);

        }elseif($this->walletTransaction->type == 'recharge'){
            $html = View::make('emails.pdfs.deposit_recharge_withdraw_pdf', [
                    'investor' => $this->investor,
                    'deposit' => $this->deposit,
                    'recharge' => $this->recharge,
                    'investment' => $this->investment,
                    'withdraw' => $this->withdraw,
                    'walletTransaction' => $this->walletTransaction
                ])->render();

            // Generate PDF using mPDF
            $mpdf = new Mpdf();

            $mpdf->SetWatermarkImage($image_path, 0.1, 'P', 'F', true);
            $mpdf->showWatermarkImage = true;

            $mpdf->WriteHTML($html);
            $pdfContent = $mpdf->Output('', 'S');

            $message = "Recharge Successful! {$this->investor->name}, Your recharge of amount Tk. {$this->recharge->amount} has been credited to your wallet.";

            if($this->investor->phone ) {
                SMS::shoot($this->investor->phone, $message);
            }

            return (new MailMessage)
                    ->subject('Recharge To Wallet')
                    ->markdown('emails.deposit_recharge_withdraw', [
                        'investor' => $this->investor,
                        'deposit' => $this->deposit,
                        'recharge' => $this->recharge,
                        'investment' => $this->investment,
                        'withdraw' => $this->withdraw,
                        'walletTransaction' => $this->walletTransaction
                    ])
                    ->attachData($pdfContent, 'recharge-invoice.pdf', [
                        'mime' => 'application/pdf',
                    ]);
        }elseif($this->walletTransaction->type == 'withdraw'){
            $html = View::make('emails.pdfs.deposit_recharge_withdraw_pdf', [
                    'investor' => $this->investor,
                    'deposit' => $this->deposit,
                    'recharge' => $this->recharge,
                    'investment' => $this->investment,
                    'withdraw' => $this->withdraw,
                    'walletTransaction' => $this->walletTransaction
                ])->render();

            // Generate PDF using mPDF
            $mpdf = new Mpdf();

            $mpdf->SetWatermarkImage($image_path, 0.1, 'P', 'F', true);
            $mpdf->showWatermarkImage = true;

            $mpdf->WriteHTML($html);
            $pdfContent = $mpdf->Output('', 'S');

            if($this->withdraw->status == 'approved'){
                $message = "Withdraw Successful! {$this->investor->name}, Your withdraw of amount Tk. {$this->withdraw->amount} has been processed and approved.";
            }else{
                $message = "Withdraw Request Received! {$this->investor->name}, Your withdraw request of amount Tk. {$this->withdraw->amount} has been received and is pending for approval.";
            }
            if($this->investor->phone ) {
                SMS::shoot($this->investor->phone, $message);
            }

            return (new MailMessage)
                    ->subject('Withdraw From Wallet')
                    ->markdown('emails.deposit_recharge_withdraw', [
                        'investor' => $this->investor,
                        'deposit' => $this->deposit,
                        'recharge' => $this->recharge,
                        'investment' => $this->investment,
                        'withdraw' => $this->withdraw,
                        'walletTransaction' => $this->walletTransaction
                    ])
                    ->attachData($pdfContent, 'withdraw-invoice.pdf', [
                        'mime' => 'application/pdf',
                    ]);
        }elseif($this->walletTransaction->type == 'investment'){
            $html = View::make('emails.pdfs.deposit_recharge_withdraw_pdf', [
                    'investor' => $this->investor,
                    'deposit' => $this->deposit,
                    'recharge' => $this->recharge,
                    'investment' => $this->investment,
                    'withdraw' => $this->withdraw,
                    'walletTransaction' => $this->walletTransaction
                ])->render();

            // Generate PDF using mPDF
            $mpdf = new Mpdf();

            $mpdf->SetWatermarkImage($image_path, 0.1, 'P', 'F', true);
            $mpdf->showWatermarkImage = true;

            $mpdf->WriteHTML($html);
            $pdfContent = $mpdf->Output('', 'S');

            $message = "Investment Successful! {$this->investor->name}, Your investment of amount Tk. {$this->investment->amount} in project {$this->investment->project->title} has been processed.";

            if($this->investor->phone ) {
                SMS::shoot($this->investor->phone, $message);
            }

            return (new MailMessage)
                    ->subject('Investment In Project')
                    ->markdown('emails.deposit_recharge_withdraw', [
                        'investor' => $this->investor,
                        'deposit' => $this->deposit,
                        'recharge' => $this->recharge,
                        'investment' => $this->investment,
                        'withdraw' => $this->withdraw,
                        'walletTransaction' => $this->walletTransaction
                    ])
                    ->attachData($pdfContent, 'investment-invoice.pdf', [
                        'mime' => 'application/pdf',
                    ]);
        }
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
