<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PrefixService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin\Investment\Investor;
use App\Notifications\InvestorSetPassword;
use Illuminate\Validation\ValidationException;
use App\Models\Admin\SystemConfiguration\Prefix;
use App\Models\Ecommerce\Customer;
use App\Models\Investment\ChartOfAccount\ChartOfAccount;
use App\Models\Investment\ChartOfAccount\ChartOfAccountInvestor;
use App\Models\LoyaltyPoints;

class RegistrationController extends Controller
{
    public function registrationPage() {
        return view('auth.register');
    }


public function investorRegistration(Request $request)
{
    // dd($request->all());
    DB::beginTransaction();

    try {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|string|email|max:255|unique:investors',
            'phone' => 'nullable|string|max:20|unique:investors',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.unique' => 'This email is already registered',
            'phone.unique' => 'This phone number is already registered',
            'password.confirmed' => 'Password confirmation does not match',
        ]);

        // Check if at least one of email or phone is provided
        if (empty($validatedData['email']) && empty($validatedData['phone'])) {
            throw ValidationException::withMessages([
                'email' => 'Either email or phone must be provided',
                'phone' => 'Either email or phone must be provided',
            ])->errorBag('registerModal');
        }

        // Generate code
        $prefix = Prefix::where('prefix_name', 'investor')->first();
        $latestInvestorId = Investor::latest('id')->first()?->id ?? 0;
        $prefixService = app(PrefixService::class);
        $investorCode = $prefixService->generatePrefixDynamic($prefix, $latestInvestorId);

        $investor = Investor::create([
            'name' => $validatedData['name'],
            'investor_code' => $investorCode,
            'email' => $validatedData['email'],
            'phone' => $validatedData['phone'],
            'password' => Hash::make($validatedData['password']),
            'raw_password' => $validatedData['password'],
            'status' => true,
        ]);

        // Registration Loyalty point

        $loyaltyPoint = LoyaltyPoints::create([
            'investor_id' => $investor->id,
            'total_points' => 10,
        ]);

        // $chartOfAccountName = $investor->name.'('.$investor->investor_code.')';
        // $chartofaccount = ChartOfAccount::create([
        //     'account_name' => $chartOfAccountName,
        //     'account_group' => 2,
        //     'parent_id' => 5,
        //     'account_type' => 5,
        //     'is_transaction_head' => 1,
        //     'status' => 1,
        //     'created_by' => auth()->check() ? auth()->id() : null,
        // ]);

        // if ($chartofaccount->account_type == 5) {
        //     $chartofaccount->party()->create([
        //         'type' => 'payable',
        //         'name' => $investor->name,
        //         'address' => $investor->address,
        //         'phone' => $investor->phone,
        //         'email' => $investor->email,
        //         'created_by' => auth()->check() ? auth()->id() : null,
        //     ]);
        // }

        // $chartofaccountInvestor = ChartOfAccountInvestor::create([
        //     'investor_id' => $investor->id,
        //     'chart_of_account_id' => $chartofaccount->id,
        // ]);

        $investor->wallet()->create([
            'balance' => 0,
            'last_updated_at' => now(),
        ]);

        if ($request->email) {
            $investor->notify(new InvestorSetPassword($investor, 'self'));
        }

        DB::commit();

        return redirect()->back() // Change to your actual home route
            ->with([
                'success' => 'Registration successful! Please login.',
                'open_login_modal' => true,
                // 'active_tab' => 'investors',
            ]);

    } catch (ValidationException $e) {
        DB::rollBack();
        return redirect()->back() // Change to your actual home route
            ->withErrors($e->validator, 'registerModal')
            ->withInput()
            ->with([
                'open_register_modal' => true,
                // 'active_tab' => 'investors'
            ]);

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error('Investor registration failed', [
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ]);

        return redirect()->back() // Change to your actual home route
            ->withInput()
            ->with([
                'error' => 'Registration failed. Please try again later.',
                'open_register_modal' => true,
                // 'active_tab' => 'investors'
            ]);
    }
}

    public function customerRegistration(Request $request)
    {
        DB::beginTransaction();

        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'nullable|string|email|max:255|unique:customers',
                'phone' => 'nullable|string|max:20|unique:customers',
                'password' => 'required|string|min:8|confirmed',
            ], [
                'email.unique' => 'This email is already registered',
                'phone.unique' => 'This phone number is already registered',
                'password.confirmed' => 'Password confirmation does not match',
            ]);

            // Check if at least one of email or phone is provided
            if (empty($validatedData['email']) && empty($validatedData['phone'])) {
                throw ValidationException::withMessages([
                    'email' => 'Either email or phone must be provided',
                    'phone' => 'Either email or phone must be provided',
                ])->errorBag('customerRegisterModal');
            }

            $latestId = Customer::max('id') ?? 0;
            $customerCode = $latestId + 1;
            $customer = Customer::create([
                'name' => $validatedData['name'],
                'customer_code' => $customerCode,
                'email' => $validatedData['email'],
                'phone' => $validatedData['phone'],
                'password' => Hash::make($validatedData['password']),
                'status' => true,
            ]);

            DB::commit();

            return redirect()->back()
                ->with([
                    'success' => 'Registration successful! Please login.',
                    'open_customer_login_modal' => true,
                ]);

        } catch (ValidationException $e) {
            DB::rollBack();
            return redirect()->back()
                ->withErrors($e->validator, 'customerRegisterModal')
                ->withInput()
                ->with([
                    'open_register_modal' => true,
                    // 'active_tab' => 'investors'
                ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Customer registration failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->back()
                ->withInput()
                ->with([
                    'error' => 'Registration failed. Please try again later.',
                    'open_register_modal' => true,
                ]);
        }
    }

}
