<?php

namespace App\Http\Controllers\Admin\Investment;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin\Investment\Investor;

class InvestorPasswordController extends Controller
{
    public function showSetPasswordForm(Request $request, Investor $investor)
    {
        if ($investor->password) {
            return redirect()->route('login')->with('danger', 'This password setup link has already been used.');
        }
        return view('admin.investment.investor.set-password', compact('investor'));
    }

    public function setPassword(Request $request, Investor $investor)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $investor->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Password set successfully. You can now log in.');
    }
}
