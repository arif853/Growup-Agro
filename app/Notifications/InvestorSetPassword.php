<?php

namespace App\Notifications;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\URL;
use Xenon\LaravelBDSms\Facades\SMS;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class InvestorSetPassword extends Notification
{
    use Queueable;
    protected $investor;
    public $registrationType; // 'admin' or 'self'

    public function __construct($investor, $registrationType = 'self')
    {
        $this->investor = $investor;
        $this->registrationType = $registrationType;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via($notifiable)
    {
        return ['mail'];
    }


    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable)
    {
        if ($this->registrationType === 'admin') {
            // For admin-created accounts - send password setup link
            $url = URL::temporarySignedRoute(
                'investor.set-password.form',
                Carbon::now()->addMinutes(60),
                ['investor' => $this->investor->id]
            );

            $message = "Welcome to GrowUp Agro Tech! {$this->investor->name}, Your investment account has been created. Please click the link below to set a password. \n Set Password Link: {$url}";
            if($this->investor->phone ) {
                SMS::shoot($this->investor->phone, $message);
            }
            return (new MailMessage)
                ->subject('Your Investment Account Has Been Created')
                ->markdown('emails.investor_welcome', [
                    'investor' => $this->investor,
                    'url' => $url,
                    'registrationType' => 'admin',
                    'actionText' => 'Set Your Password',
                    'message' => 'Please set your password to access your new investment account.'
                ]);
        } else {
            // For self-registered accounts - send login link
            $url = route('login');
            $message = "Welcome to GrowUp Agro Tech! {$this->investor->name}, Your account has been successfully created. You can now log in. \n Login Link: {$url}";
            if($this->investor->phone ) {
                SMS::shoot($this->investor->phone, $message);
            }
            return (new MailMessage)
                ->subject('Welcome to ' . config('app.name'))
                ->markdown('emails.investor_welcome', [
                    'investor' => $this->investor,
                    'url' => $url,
                    'registrationType' => 'self',
                    'actionText' => 'Login to Your Account',
                    'message' => 'You can now login to your investment account using your credentials.'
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
