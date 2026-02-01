<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use ShurjopayPlugin\Shurjopay;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Admin\Investment\Wallet;
use App\Models\Admin\Investment\Investor;
use App\Models\Investment\GrowUp\Project;
use App\Http\Controllers\Investor\DepositRequestController;
use App\Http\Controllers\Investor\ProjectInvestmentController;

class ShurjoPayAPiController extends Controller
{
    //
    public function handleCallback(Request $request, Shurjopay $shurjopay)
    {
        $orderId = $request->query('order_id');
        if (!$orderId) {
            Log::warning('Shurjopay callback missing order_id');
                       return redirect()->route('cancel');

        }

        // Use the Shurjopay package to verify the payment
        // $shurjopay = new Shurjopay(); // Instantiating directly, ensure this works with your service container or adjust
        $paymentDetails = $shurjopay->verifyPayment($orderId);

        // Check if the verification was successful and we have data
        if (!$paymentDetails || !is_array($paymentDetails) || !isset($paymentDetails[0])) {
            Log::error("Shurjopay verification failed for order ID: {$orderId}. Invalid response from gateway.");
                         return redirect()->route('cancel');
        }

        $paymentData = $paymentDetails[0];
        $paymentStatus = $paymentData->sp_message ?? 'Failed';

        // ROUTE THE RESPONSE BASED ON STATUS
        if ($paymentStatus === 'Success') {
            return $this->handleSuccessfulPayment($paymentData, $orderId, $shurjopay);
        } elseif ($paymentStatus === 'Cancel') {
            Log::info("Shurjopay payment cancelled by user for Order ID: {$orderId}");
            // return redirect()->route('investor.dashboard')->with('error', '');
                       return redirect()->route('cancel')->with('error', 'Payment cancelled by user.');

        } else {
            // Handles 'Failed' and any other non-success status
            Log::warning("Shurjopay payment failed. Order ID: {$orderId}. Reason: {$paymentStatus}");
                return redirect()->route('cancel')->with('error', 'Payment Failed: ' . $paymentStatus);

        }
    }

    /**
     * Handles the business logic for a successfully verified payment.
     */
    private function handleSuccessfulPayment(object $paymentData, string $orderId, Shurjopay $shurjopay)
    {
        $transactionType = $paymentData->value3 ?? null;

        DB::beginTransaction();
        try {
            if ($transactionType === 'wallet_deposit') {
                if (\App\Models\Admin\Investment\DepositRequest::where('mobile_transaction_id', $orderId)->exists()) {
                    Log::info("Shurjopay Webhook: Received duplicate success notification for already processed Order ID: {$orderId}");

                    return redirect()->route('investor.dashboard')->with('success', 'Your investment has already been processed successfully!');
                }
                $investor = Investor::findOrFail($paymentData->value1);
                $wallet = Wallet::where('investor_id', $investor->id)->firstOrFail();

                $depositData = [
                    'order_id'       => $orderId,
                    'amount'         => $paymentData->amount,
                    'payment_method' => 'shurjopay',
                    'status'         => 'pending',
                ];

                (new DepositRequestController($shurjopay))->handleDepositRequest($depositData, $investor, $wallet);
                DB::commit();

                return redirect()->route('checkout.thank-you');

            } elseif ($transactionType === 'project_investment') {

                if (\App\Models\Investment\GrowUp\ProjectInvestment::where('gateway_order_id', $orderId)->exists() ) {
                    Log::info("Shurjopay Webhook: Received duplicate success notification for already processed Order ID: {$orderId}");
                    return redirect()->route('investor.dashboard')->with('success', 'Your investment has already been processed successfully!');
                }

                $investor = Investor::findOrFail($paymentData->value1);
                $project = Project::findOrFail($paymentData->value2);
                $wallet = Wallet::where('investor_id', $investor->id)->firstOrFail();

                (new ProjectInvestmentController($shurjopay))->createInvestmentRecords($investor, $project, $paymentData->amount, 'shurjopay', $wallet, $orderId);
                DB::commit();

                return redirect()->route('checkout.thank-you');

            } else {
                throw new \Exception("Unknown Shurjopay transaction type: " . $transactionType);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            Log::critical("CRITICAL: Shurjopay payment SUCCEEDED (Order ID: {$orderId}) but failed to process internally. Error: " . $e->getMessage());
            return redirect()->route('checkout.thank-you');

        }
    }
}
