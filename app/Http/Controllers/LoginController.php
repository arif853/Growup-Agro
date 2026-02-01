<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LoginActivity;
use App\Models\Ecommerce\Customer;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function loginPage()
    {
        return view('auth.admin-login');
    }

    public function adminLogin(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::guard('admin')->attempt([
            'username' => $request->username,
            'password' => $request->password,
            'status' => 1
        ])) {
            $request->session()->regenerate();
            LoginActivity::create([
                'user_id'   => Auth::guard('admin')->id(),
                'guard'     => 'admin',
                'login_ip'  => $request->ip(),
                'date_time' => now(),
            ]);
            return redirect()->route('investment.dashboard');
        } elseif (Auth::guard('admin')->attempt([
            'username' => $request->username,
            'password' => $request->password,
            'status' => 0
        ])) {
            return back()->withErrors([
                'login' => 'User is not Active, Please Contact with Administrator.',
            ])->withInput();
        }

        return back()->withErrors([
            'login' => 'Invalid email/phone or password.',
        ])->withInput()->with('active_tab', 'admins');
    }

    public function investorLogin(Request $request)
    {
        $request->validate([
            'phone_email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'phone_email.required' => 'Email or phone number is required',
            'password.required' => 'Password is required',
        ]);

        $loginInput = $request->input('phone_email');
        $loginType = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        $credentials = [
            $loginType => $loginInput,
            'password' => $request->password,
            'status' => 1,
        ];

        if (Auth::guard('investor')->attempt($credentials)) {
            $request->session()->regenerate();

            LoginActivity::create([
                'user_id'   => Auth::guard('investor')->id(),
                'guard'     => 'investor',
                'login_ip'  => $request->ip(),
                'date_time' => now(),
            ]);

            $projectSlug = $request->input('project_slug');
            if ($projectSlug) {
                return redirect()->route('investor.project-details', ['slug' => $projectSlug]);
            }

            return redirect()->route('investor.dashboard');
        }

        // Check if user exists but is inactive
        $inactiveCheck = [
            $loginType => $loginInput,
            'password' => $request->password,
            'status' => 0,
        ];

        if (Auth::guard('investor')->attempt($inactiveCheck)) {
            return back()
                ->withInput()
                ->withErrors([
                    'login' => 'Your account is not active. Please contact the administrator.',
                ], 'investor-login')
                ->with('active_tab', 'investors')
                ->with('open_login_modal', true);
        }

        return back()
            ->withInput()
            ->withErrors([
                'login' => 'Invalid email/phone or password.',
            ], 'investor-login')
            ->with('active_tab', 'investors')
            ->with('open_login_modal', true);
    }

    public function customerLogin(Request $request)
    {
        $request->validate([
            'phone_email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'phone_email.required' => 'Email or phone number is required',
            'password.required' => 'Password is required',
        ]);

        $loginInput = $request->input('phone_email');
        $loginType = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        // First check if account exists and is inactive
        $customer = Customer::where($loginType, $loginInput)->first();

        if ($customer && $customer->status == 0) {
            return back()
                ->withInput()
                ->withErrors([
                    'login' => 'Your account is not active. Please contact the administrator.',
                ], 'customer-login')
                ->with('open_customer_login_modal', true);
        }

        // Regular login attempt
        $credentials = [
            $loginType => $loginInput,
            'password' => $request->password,
            'status' => 1,
        ];

        if (Auth::guard('customer')->attempt($credentials)) {
            $request->session()->regenerate();

            LoginActivity::create([
                'user_id'   => Auth::guard('customer')->id(),
                'guard'     => 'customer',
                'login_ip'  => $request->ip(),
                'date_time' => now(),
            ]);

            $productSlug = $request->input('product_slug');
            if ($productSlug) {
                return redirect()->route('product.details', ['slug' => $productSlug]);
            }

            return redirect()->back();
        }

        return back()
            ->withInput()
            ->withErrors([
                'login' => 'Invalid email/phone or password.',
            ], 'customer-login')
            ->with('open_customer_login_modal', true);
    }



    public function logout(Request $request)
    {
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        }
        return redirect()->route('login');
    }

    public function investorLogout(Request $request)
    {
        if (Auth::guard('investor')->check()) {
            Auth::guard('investor')->logout();
        }
        return redirect()->route('home.page');
    }

    public function customerLogout(Request $request)
    {
        if (Auth::guard('customer')->check()) {
            Auth::guard('customer')->logout();
        }
        return redirect()->route('home.page');
    }
}
