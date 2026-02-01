<?php

namespace App\Http\Controllers\Investor;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin\Investment\Investor;

class InvestorWalletController extends Controller
{
    public function walletHistory()
    {
        $investor = Investor::find(auth()->id());
        $transactions = collect();
        if ($investor?->wallet) {
            $transactions = $investor->wallet->walletTransactions()->orderByDesc('id')->get();
        }
        return view('investor.wallet.wallet-history.index', compact('transactions'));
    }

    
}
