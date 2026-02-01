<?php

namespace App\Http\Controllers\Api;
use Carbon\Carbon;
use App\Models\User;
use App\Models\AppUser;
use App\Models\Invoice;
use Illuminate\Http\Request;
use App\Models\LoginActivity;
use App\Services\PrefixService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin\Investment\Investor;
use App\Notifications\InvestorSetPassword;
use Illuminate\Validation\ValidationException;
use App\Models\Admin\SystemConfiguration\Prefix;
use App\Models\Admin\Investment\WalletTransaction;
use App\Models\Investment\GrowUp\ProjectInvestment;
use App\Models\Investment\ChartOfAccount\ChartOfAccount;
use App\Models\Admin\Investment\ProjectInvestorRoiShowing;
use App\Models\Investment\ChartOfAccount\ChartOfAccountInvestor;

class AuthController extends Controller
{
     // POST /api/login
     public function login(Request $request)
     {
         $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
         ]);

         $user = User::with('investments')->where('username', $request->username)->first();

         if (! $user || ! Hash::check($request->password, $user->password)) {
             return response()->json(['message' => 'Invalid credentials'], 401);
         }

         $token = $user->createToken('mobile_token')->plainTextToken;
         return response()->json([
             'user' => $user,
             'message' => 'Login successful',
             'token' => $token
         ]);
     }

     // GET /api/user (Authenticated)
     public function user(Request $request)
     {
         return response()->json($request->user());
     }


    public function investorLogin(Request $request)
    {
        $request->validate([
            'phone_email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginInput = $request->input('phone_email');
        $loginType = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        $investor = Investor::where($loginType, $loginInput)->first();
        $investment = Invoice::where('investor_id', $investor->id)->sum('amount');
        $walletBalance = $investor->wallet->balance ?? 0;
        $todays_income = ProjectInvestorRoiShowing::where('investor_id', $investor->id)
                            ->whereDate('counting_date', Carbon::today())
                            ->sum('roi_amount');
        $total_income =Invoice::where('investor_id', $investor->id)
                                        ->where('type', 3)
                                        ->sum('amount');
        $total_projects = ProjectInvestment::where('investor_id', $investor->id)
                            ->distinct('project_id')
                            ->count('project_id');

        $investor->investments->count();
        if (! $investor || ! Hash::check($request->password, $investor->password)) {
            return response()->json(['message' => 'Invalid email/phone or password.'], 401);
        }

        if ($investor->status != 1) {
            return response()->json(['message' => 'Your account is not active. Please contact the administrator.'], 403);
        }
       //  'wallet_balance'=> $user->wallet->balance ?? 0,
        // Optional: login using guard if session-based features needed
        Auth::guard('investor')->login($investor);

        LoginActivity::create([
            'user_id'   => $investor->id,
            'guard'     => 'investor',
            'login_ip'  => $request->ip(),
            'date_time' => now(),

        ]);
        AppUser::updateOrCreate(
            ['investor_id' => $investor->id],
            [
                'investor_code'  => $investor->investor_code ?? ($investor->investor_code ?? null),
                'last_app_login' => now(),
            ]
        );
        $projectInvestments = ProjectInvestment::where('investor_id',  $investor->id)
        ->with('project')
        ->get();
        $active = $projectInvestments->where('project.status', 1);
        $completed = $projectInvestments->where('project.status', 0);

        $data = [
            'active_investment_count' => $active->count(),
            'total_active_invested'   => $active->sum('amount'),
            'completed_investment_count' => $completed->count(),
            'total_completed_invested'   => $completed->sum('amount'),
            'investment_count_total'   => ($active->count()+$completed->count()),
        ];

        $token = $investor->createToken('investor_token')->plainTextToken;

        return response()->json([
            'user' => $investor,
            'token' => $token,
             'total_transation' => $investment,
             'wallet_balance' => $walletBalance,
             'total_income' => $total_income,
             'todays_income' => $todays_income,
             'total_projects' => $total_projects,
             'total_investment' => ProjectInvestment::where('investor_id', $investor->id)->sum('amount'),

            ]);
    }

     public function logout(Request $request)
{
    $request->validate([
        'investor_code' => 'required|string|exists:investors,investor_code',
    ]);

    $investor = Investor::where('investor_code', $request->investor_code)->first();

    if (!$investor) {
        return response()->json([
            'success' => false,
            'message' => 'Investor not found.'
        ], 404);
    }

    // Delete all access tokens of this investor (you can limit to currentAccessToken if needed)
    $investor->tokens()->delete();

    return response()->json([
        'success' => true,
        'message' => 'Logged out successfully.'
    ]);
}


     public function investorLogout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => true,
            'message' => 'Logout successful'
        ]);

    }


    public function user_registration(Request $request)
    {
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

            if (empty($validatedData['email']) && empty($validatedData['phone'])) {
                return response()->json([
                    'errors' => [
                        'email' => ['Either email or phone must be provided'],
                        'phone' => ['Either email or phone must be provided'],
                    ]
                ], 422);
            }

            // Generate investor code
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
                'status' => true,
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

            // ChartOfAccountInvestor::create([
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

            return response()->json([
                'message' => 'Registration successful!',
                'investor' => $investor
            ], 201);

        } catch (ValidationException $e) {
            DB::rollBack();
            return response()->json([
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Investor registration failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'error' => 'Registration failed. Please try again later.'
            ], 500);
        }
    }
     public function forgot_password(Request $request)
     {
        $base_url=url('/');
        $redirect_url = $base_url . '/investor/forgot-password' ;
        return response()->json([
            'message' => 'Please check your email for the password reset link.',
            'redirect_url' => $redirect_url,
        ]);

     }

public function updatePassword(Request $request)
{
    $request->validate([
        'current_password' => 'required',
        'new_password' => [
            'required',
            'confirmed'
        ],
    ]);

    $investor = Investor::findOrFail($request->id);

    if (!Hash::check($request->current_password, $investor->password)) {
        return response()->json([
            'success' => false,
            'message' => 'Current password is incorrect.'
        ], 422);
    }

    $investor->update([
        'password' => Hash::make($request->new_password)
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Password updated successfully.'
    ]);
}

}
