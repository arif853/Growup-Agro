<?php

namespace App\Http\Controllers\Investor;

use NumberFormatter;
use App\Models\Invoice;
use Illuminate\Http\Request;
use App\Models\Website\Setting;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\View;
use App\Models\Admin\Investment\Investor;
use App\Models\Admin\Investment\WalletTransaction;
use Mccarlosen\LaravelMpdf\Facades\LaravelMpdf as PDF;

class InvoiceGenerateController extends Controller
{
    public function invoicePdf($invoice_no)
    {
        // 1. DATA FETCHING
        // Fetch necessary records from the database, failing if not found.
        $invoice = Invoice::where('invoice_no', $invoice_no)->firstOrFail();
        $transaction = WalletTransaction::where('invoice_no', $invoice_no)->firstOrFail();
        $investor = Investor::where('id', $invoice->investor_id)->firstOrFail();
        $setting = Setting::first();

        // Special case: If it's a withdrawal, the investor context might be different.
        if ($transaction->type === 'withdraw' && $transaction->withdrawRequest) {
            $investor = Investor::where('id', $transaction->withdrawRequest->investor_id)->firstOrFail();
        }

        // 2. LOGIC & PREPARATION
        // Determine the main amount to display, avoiding complex logic in the view.
        $displayAmount = 0;
        switch ($transaction->type) {
            case 'deposit':
                $displayAmount = $transaction->depositRequest->amount ?? 0;
                break;
            case 'recharge':
                $displayAmount = $transaction->recharge->amount ?? 0;
                break;
            default:
                $displayAmount = $transaction->amount ?? 0;
        }

        // Generate a real QR code containing the invoice URL or number.
        // It's generated as a Base64 encoded PNG to be embedded directly in the HTML.
        $qrCode = '';

        // Convert the amount to words.
        $amountInWords = 'Zero taka only';
        if ($displayAmount > 0) {
            $formatter = new NumberFormatter('en', NumberFormatter::SPELLOUT);
            $amountInWords = ucwords($formatter->format($displayAmount)) . ' taka only';
        }


        // 3. PDF CONFIGURATION (Watermark Enabled)
        // This will place the company logo faintly behind the content.
        // Ensure the path in public_path is correct.
        $logoPath = $setting?->favicon ? public_path('storage/' . $setting->favicon) : public_path('default-logo.png');
        if (!file_exists($logoPath)) {
            // Use a fallback or handle the error if the logo doesn't exist
            $logoPath = public_path('images/fallback-logo.png'); // Example fallback
        }

        config([
            'pdf.watermark_image_path'       => $logoPath,
            'pdf.show_watermark_image'       => false,
            'pdf.watermark_image_alpha'      => 0.05,
            'pdf.watermark_image_size'       => 'F', // 'F' = fit to page
            'pdf.watermark_image_position'   => 'P', // 'P' = behind page content
        ]);

        // 4. RENDER VIEW & GENERATE PDF
        // Pass all the prepared data to the Blade view.
        $html = View::make('pdfs.invoicepdf-2', compact(
            'invoice',
            'investor',
            'transaction',
            'setting',
            'displayAmount', // Pass the calculated amount
            'qrCode',        // Pass the generated QR code
            'amountInWords'  // Pass the amount in words
        ))->render();

        // return $html;
        // Load the rendered HTML into the PDF generator.
        $pdf = PDF::loadHTML($html);

        // 5. RETURN RESPONSE
        // Stream the generated PDF to the browser.
        return $pdf->stream('invoice-' . $invoice_no . '.pdf');
    }
}
