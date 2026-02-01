<?php

namespace App\Http\Controllers\Investor;

use Carbon\Carbon;

use App\Models\Invoice;
use App\Models\Upazila;
use App\Models\District;
use App\Models\Property;
use Illuminate\Http\Request;
use App\Models\PropertyPackage;
use App\Models\Ecommerce\Customer;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\LoyaltyPointsRecords;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Ecommerce\ProductOrder;
use Illuminate\Support\Facades\Storage;
use App\Models\Admin\Investment\Investor;
use App\Models\Ecommerce\Product\Product;
use App\Models\Investment\GrowUp\Project;
use Illuminate\Validation\Rules\Password;
use App\Services\ProfileCompletionService;
use App\Models\Admin\Investment\InvestorBank;
use App\Models\Admin\Investment\InvestorNominee;
use App\Models\Admin\Investment\InvestorNomineeBank;
use App\Models\Admin\Investment\WalletTransaction;
use App\Models\Admin\SystemConfiguration\Relation;
use App\Models\Investment\GrowUp\ProjectInvestment;
// use App\Models\Admin\Investment\InvestorNomineeBank;
use App\Models\Admin\Investment\ProjectInvestorRoiShowing;

class InvestorSectionController extends Controller
{

    public function dashboard()
    {
        $investor = Investor::find(auth()->id());
        $investor_id = auth()->id();
        $projectIds = ProjectInvestment::where('investor_id', $investor_id)
            ->distinct()
            ->pluck('project_id');

        $projects = Project::whereIn('id', $projectIds)->orderBy('id', 'desc')->get();
        return view('investor.dashboard', compact('projects', 'investor'));
    }

    public function profile()
    {
        $relations = Relation::where('status', 1)->get();
        $districts = District::all();
        $upazilas = Upazila::all();
        $bankinginformation = InvestorBank::where('investor_id', auth()->id())->first();
        $nomineeinformation = InvestorNominee::where('investor_id', auth()->id())->first();
        $nomineeBankInfo = InvestorNomineeBank::where('investor_nominee_id', $nomineeinformation->id ?? 0)->first();
        $investor = Investor::find(auth()->id());

        // In your controller method
        $profileCompletionService = new ProfileCompletionService($investor, $bankinginformation, $nomineeinformation);
        $completionPercentage = $profileCompletionService->calculateCompletionPercentage();
        $missingFields = $profileCompletionService->getMissingFields();

        $investor_id = auth()->id();
        $projectIds = ProjectInvestment::where('investor_id', $investor_id)
            ->distinct()
            ->pluck('project_id');

        $projects = Project::whereIn('id', $projectIds)->orderBy('id', 'desc')->get();


        return view('investor.profile', compact(
            'bankinginformation',
            'nomineeinformation',
            'nomineeBankInfo',
            'relations',
            'districts',
            'investor',
            'upazilas',
            'completionPercentage',
            'missingFields',
            'projects'
        ));
    }


    public function storeInformation(Request $request)
    {
        $request->validate([
            'phone' => 'nullable|string|max:15',
            'email' => 'nullable|email|max:255',
            'district_id' => 'nullable|exists:districts,id',
            'upazila_id' => 'nullable|exists:upazilas,id',
            'nid' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        Investor::create([
            'phone' => $request->phone,
            'email' => $request->email,
            'district_id' => $request->district_id,
            'upazila_id' => $request->upazila_id,
            'nid' => $request->nid,
            'address' => $request->address,
        ]);

        return redirect()->back()->with('success', 'Contact information saved successfully.');
    }

    public function updateInformation(Request $request, $id)
    {
        $request->validate([
            'phone' => 'nullable|string|max:15',
            'email' => 'nullable|email|max:255',
            'district_id' => 'nullable|exists:districts,id',
            'upazila_id' => 'nullable|exists:upazilas,id',
            'nid' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'nid_front' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
            'nid_back'  => 'nullable|image|mimes:jpeg,png,jpg,gif|max:10240',
        ]);

        $investor = Investor::findOrFail($id);

        $nid_front = $investor->nid_front;
        $nid_back = $investor->nid_back;

        if ($request->hasFile('nid_front')) {
            deleteFile($investor->nid_front);
            $nid_front = uploadFile($request->file('nid_front'), 'investor/nid');
        }
        if ($request->hasFile('nid_back')) {
            deleteFile($investor->nid_back);
            $nid_back = uploadFile($request->file('nid_back'), 'investor/nid');
        }

        $investor->update([
            'phone' => $request->phone,
            'email' => $request->email,
            'district_id' => $request->district_id,
            'upazila_id' => $request->upazila_id,
            'nid' => $request->nid,
            'address' => $request->address,
            'nid_front' => $nid_front,
            'nid_back' => $nid_back,
        ]);

        return redirect()->back()->with('success', 'Contact information updated successfully.');
    }


    public function storeBankingInformation(Request $request)
    {
        $request->validate([
            'bank_account_name' => 'nullable|string',
            'bank_name'         => 'nullable|string',
            'branch_name'       => 'nullable|string',
            'account_number'    => 'nullable|string',
            'routing_no'        => 'nullable|string',
            'bkash_number'      => 'nullable|string',
            'rocket_number'     => 'nullable|string',
            'nagad_number'      => 'nullable|string',
        ]);

        $bankInfo = new InvestorBank();
        $bankInfo->investor_id = Auth::id(); // or pass via form if not using auth
        $bankInfo->bank_account_name = $request->bank_account_name;
        $bankInfo->bank_name = $request->bank_name;
        $bankInfo->branch_name = $request->branch_name;
        $bankInfo->account_number = $request->account_number;
        $bankInfo->routing_no = $request->routing_no;
        $bankInfo->bkash_number = $request->bkash_number;
        $bankInfo->rocket_number = $request->rocket_number;
        $bankInfo->nagad_number = $request->nagad_number;

        $bankInfo->save();

        return back()->with('success', 'Bank information added successfully.');
    }

    public function updateBankingInformation(Request $request, $id)
    {
        $request->validate([
            'bank_account_name' => 'nullable|string',
            'bank_name'         => 'nullable|string',
            'branch_name'       => 'nullable|string',
            'account_number'    => 'nullable|string',
            'routing_no'        => 'nullable|string',
            'bkash_number'      => 'nullable|string',
            'rocket_number'     => 'nullable|string',
            'nagad_number'      => 'nullable|string',
        ]);

        $bankInfo = InvestorBank::findOrFail($id);
        $bankInfo->bank_account_name = $request->bank_account_name;
        $bankInfo->bank_name = $request->bank_name;
        $bankInfo->branch_name = $request->branch_name;
        $bankInfo->account_number = $request->account_number;
        $bankInfo->routing_no = $request->routing_no;
        $bankInfo->bkash_number = $request->bkash_number;
        $bankInfo->rocket_number = $request->rocket_number;
        $bankInfo->nagad_number = $request->nagad_number;
        $bankInfo->save();

        return back()->with('success', 'Bank information updated successfully.');
    }


    public function storeNomineeInformation(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'contact' => 'required|string|max:15',
            'nid' => 'required|string|max:50',
            'relation' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'nominee_bank_account_name' => 'nullable|string|max:255',
            'nominee_bank_name' => 'nullable|string|max:255',
            'nominee_branch_name' => 'nullable|string|max:255',
            'nominee_account_number' => 'nullable|string|max:255',

        ]);

        $nomineeInfo = new InvestorNominee();
        $nomineeInfo->investor_id = Auth::id(); // or pass via form if not using auth
        $nomineeInfo->name = $request->name;
        $nomineeInfo->contact = $request->contact;
        $nomineeInfo->nid = $request->nid;
        $nomineeInfo->relation_id = $request->relation;
        $nomineeInfo->address = $request->address;
        $nomineeInfo->save();

        $nomineeBankInfo = new InvestorNomineeBank();
        $nomineeBankInfo->investor_nominee_id = $nomineeInfo->id;
        $nomineeBankInfo->bank_account_name = $request->nominee_bank_account_name;
        $nomineeBankInfo->bank_name = $request->nominee_bank_name;
        $nomineeBankInfo->branch_name = $request->nominee_branch_name;
        $nomineeBankInfo->account_number = $request->nominee_account_number;
        $nomineeBankInfo->save();

        return redirect()->back()->with('success', 'Nominee information added successfully.');
    }

    public function updateNomineeInformation(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'contact' => 'required|string|max:15',
            'nid' => 'required|string|max:50',
            'relation' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'nominee_bank_account_name' => 'nullable|string|max:255',
            'nominee_bank_name' => 'nullable|string|max:255',
            'nominee_branch_name' => 'nullable|string|max:255',
            'nominee_account_number' => 'nullable|string|max:255',
        ]);

        $nominee = InvestorNominee::findOrFail($id);
        $nominee->name = $request->name;
        $nominee->contact = $request->contact;
        $nominee->nid = $request->nid;
        $nominee->relation_id = $request->relation;
        $nominee->address = $request->address;
        $nominee->save();

        $nomineeBankInfo =  InvestorNomineeBank::where('investor_nominee_id', $nominee->id)->first();
        $nomineeBankInfo->bank_account_name = $request->nominee_bank_account_name;
        $nomineeBankInfo->bank_name = $request->nominee_bank_name;
        $nomineeBankInfo->branch_name = $request->nominee_branch_name;
        $nomineeBankInfo->account_number = $request->nominee_account_number;
        $nomineeBankInfo->save();


        return redirect()->back()->with('success', 'Nominee information updated successfully.');
    }

    public function getUpazilasByDistrict($districtId)
    {
        $upazilas = Upazila::where('district_id', $districtId)->get();
        return response()->json($upazilas);
    }

    public function editProfile()
    {
        $investor = Auth::guard('investor')->user();
        return view('investor.edit-profile', compact('investor'));
    }
    public function updateProfile(Request $request)
    {
        $investor = Auth::guard('investor')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:investors,email,' . $investor->id,
            'phone' => 'nullable|string|max:20',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ];

        if ($request->hasFile('image')) {
            deleteFile($investor->image);
            $data['image'] = uploadFile($request->file('image'), 'investor/image');
        }

        $investor->update($data);

        return redirect()->back()->with('success', 'Profile updated successfully!');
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

        $investor = Auth::guard('investor')->user();

        if (!Hash::check($request->current_password, $investor->password)) {
            return back()->withErrors(['current_password' => 'The current password is incorrect.']);
        }

        $investor->update([
            'raw_password' => $request->new_password,
            'password' => Hash::make($request->new_password)
        ]);

        return redirect()->back()->with('success', 'Password changed successfully!');
    }

    public function projectList(Request $request)
    {
        $query = Project::where('can_invest', 1)->where('status', 1);

        if ($request->has('search') && $request->search != '') {
            $query->where('project_name', 'like', '%' . $request->search . '%');
        }

        // Order by latest first
        $query->orderBy('id', 'desc');

        $projects = $query->paginate(8)->appends(['search' => $request->search]);

        return view('investor.projects.allprojects.index', compact('projects'));
    }




    public function investedProject(Request $request)
    {
        $investor_id = auth()->id();

        // Step 1: Get unique project IDs the investor has invested in
        $projectIds = ProjectInvestment::where('investor_id', $investor_id)
            ->distinct()
            ->pluck('project_id');

        // Step 2: Build the query
        $query = Project::whereIn('id', $projectIds);

        if ($request->has('status') && $request->status != '') {
            if ($request->status == 'running') {
                $query->where('status', 1)->where('project_end_date', '>', now());
            } elseif ($request->status == 'matured') {
                $query->where('status', 0)->where('project_end_date', '<', now());
            }
        } else {
            $query->where('status', 1)->where('project_end_date', '>', now());
        }
        if ($request->has('search') && $request->search != '') {
            $query->where('project_name', 'like', '%' . $request->search . '%');
        }

        // Order and paginate
        $projects = $query->orderBy('id', 'desc')->paginate(8)->appends($request->except('page'));

        return view('investor.projects.investedprojects.index', compact('projects'));
    }


    public function projectDetails($slug)
    {
        $project = Project::where('slug', $slug)->firstOrFail();


        $investor = Auth::user();
        $investmentbtn = 0;
        $shurjopaybtn = 0;

        $amountStatus = 0;
        $startDate = \Carbon\Carbon::parse($project->project_start_date);
        $endDate = $startDate->copy()->addDays($project->investment_opportunity_days);
        if (
            $project->min_investment_amount <= $investor?->wallet?->balance &&
            $project->can_invest == 1 && $investor?->wallet?->balance > 0 &&
            now()->lte($endDate) && (($project->investment_goal ?? 0) - ($project->projectInvestment?->sum('amount') ?? 0) >= ($project->min_investment_amount ?? 0))
        ) {
            $investmentbtn = 1;
        }
        if (
            $project->can_invest == 1 &&
            now()->lte($endDate) && (($project->investment_goal ?? 0) - ($project->projectInvestment?->sum('amount') ?? 0) >= ($project->min_investment_amount ?? 0))
        ) {
            $shurjopaybtn = 2;
        }
        if ($project->min_investment_amount > $investor?->wallet?->balance) {
            $amountStatus = 1;
        }


        $otherProjects = Project::where('id', '!=', $project->id)
            ->where('can_invest', 1)->where('status', 1)
            ->inRandomOrder()
            ->take(3)
            ->get();

        return view('investor.projects.project-details', compact('project', 'otherProjects', 'investmentbtn', 'amountStatus', 'shurjopaybtn'));
    }




    public function profile_api(Request $request)
    {
        $investor = Investor::with(['district', 'upazila', 'wallet'])->where('investor_code', $request->investor_code)->first();
        if (!$investor) {
            return response()->json(['success' => false, 'message' => 'Investor not found'], 404);
        }
        $id = $investor->id;
        $bankinginformation = InvestorBank::where('investor_id', $id)->first();
        $nomineeinformation = InvestorNominee::with('relation')->where('investor_id', $id)->first();
        // $nomineebankinfo = InvestorNomineeBank::where('investor_nominee_id', $nomineeinformation->id)->first();

        // Profile completion
        $profileCompletionService = new ProfileCompletionService($investor, $bankinginformation, $nomineeinformation);
        $completionPercentage = $profileCompletionService->calculateCompletionPercentage();
        $missingFields = $profileCompletionService->getMissingFields();

        // Get invested projects
        $projectIds = ProjectInvestment::where('investor_id', $id)
            ->distinct()
            ->pluck('project_id')
            ->filter() // Remove null values
            ->values() // Reset array keys
            ->toArray();

        $projects = collect(); // Default empty collection

        if (!empty($projectIds)) {
            $projects = Project::with(['projectCategory', 'projectInvestment' => function ($q) use ($id) {
                $q->where('investor_id', $id);
            }])
                ->whereIn('id', $projectIds)
                ->orderBy('id', 'desc')
                ->get()
                ->map(function ($project) use ($id) {  // Note: Added use ($id) here too
                    return [
                        'id' => $project->id,
                        'project_code' => $project->project_code,
                        'project_name' => $project->project_name,
                        'image' => $project->image,
                        'project_category' => $project->projectCategory,
                        'start_date' => $project->project_start_date,
                        'status' => $project->status ? 'Running' : 'Inactive',
                        'total_invested' => $project->projectInvestment
                            ->where('investor_id', $id)  // Additional filtering
                            ->sum('amount')
                    ];
                });
        }
        $transactions = [
            'recharges' => [],
            'deposits' => []
        ];

        if ($investor->wallet) {
            $transactions['recharges'] = $investor->wallet->walletTransactions()
                ->with('recharge.rechargeBy')
                ->where('type', 'recharge')
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get()
                ->map(function ($transaction) {
                    return [
                        'trx_id' => $transaction->trx_id,
                        'amount' => $transaction->amount,
                        'date' => $transaction->created_at->timezone('Asia/Dhaka')->format('d M, Y'),
                        'time' => $transaction->created_at->timezone('Asia/Dhaka')->format('h:i A'),
                        'recharged_by' => $transaction->recharge->rechargeBy->name ?? null
                    ];
                });

            $transactions['deposits'] = $investor->wallet->walletTransactions()
                ->with('depositRequest')
                ->where('type', 'deposit')
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get()
                ->map(function ($transaction) {
                    return [
                        'trx_id' => $transaction->trx_id,
                        'amount' => $transaction->amount,
                        'date' => $transaction->created_at->timezone('Asia/Dhaka')->format('d M, Y'),
                        'time' => $transaction->created_at->timezone('Asia/Dhaka')->format('h:i A'),
                        'status' => $transaction->depositRequest->status ?? null
                    ];
                });
        }

        $baseUrl = url('/'); // Gets the base URL, like http://yourdomain.com

        // Dropdown data
        $dropdownData = [
            'relations' => Relation::where('status', 1)->get(),
            'districts' => District::all(),
            'upazilas' => Upazila::all()
        ];

        $projectInvestments = ProjectInvestment::where('investor_id',  $investor->id)
            ->with('project')
            ->get();
        $active = $projectInvestments->where('project.status', 1);
        $completed = $projectInvestments->where('project.status', 0);

        $data = [
            'active_investment_count' => $active->count(),
            'total_active_invested'   => ProjectInvestment::where('investor_id', $investor->id)->sum('amount'),
            'completed_investment_count' => $completed->count(),
            'total_completed_invested'   => $completed->sum('amount'),
            'investment_count_total'   => ($active->count() + $completed->count()),
        ];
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

        return response()->json([
            'success' => true,
            'data' => [
                'investor' => $investor,
                'profile_completion' => [
                    'percentage' => $completionPercentage,
                    'missing_fields' => $missingFields
                ],
                'banking_information' => $bankinginformation,
                'nominee_information' => $nomineeinformation,
                // 'nominee_bank' => $nomineebankinfo,
                'projects' => $projects,
                'transactions' => $transactions,
                'dropdown_data' => $dropdownData,
                'total_transation' => $investment,
                'wallet_balance' => $walletBalance,
                'total_income' => $total_income,
                'todays_income' => $todays_income,
                'total_projects' => $total_projects,
                'total_investment' => $data['total_active_invested'],
                'image_url' =>   $baseUrl . '/storage/' . $investor->image
            ]
        ]);
    }



    public function update_profile_api(Request $request)
    {
        // Validate investor code
        $investor = Investor::where('investor_code', $request->investor_code)->first();
        if (!$investor) {
            return response()->json(['success' => false, 'message' => 'Investor not found'], 404);
        }

        $id = $investor->id;

        try {
            DB::beginTransaction();

            // Update Investor basic info
            if ($request->has('investor')) {
                $investorData = $request->investor;
                $updatableInvestorFields = [
                    'name',
                    'email',
                    'phone',
                    'nid',
                    'address',
                    'district_id',
                    'upazila_id',
                    'image'
                ];

                foreach ($updatableInvestorFields as $field) {
                    if (isset($investorData[$field])) {
                        // Handle image upload separately
                        if ($field === 'image' && $request->hasFile('investor.image')) {
                            // Delete old image if exists
                            if ($investor->image) {
                                Storage::delete($investor->image);
                            }
                            $investor->image = $request->file('investor.image')->store('investor_images');
                        } else {
                            $investor->$field = $investorData[$field];
                        }
                    }
                }
                $investor->save();
            }

            // Update Banking Information
            if ($request->has('banking_information')) {
                $bankingInfo = InvestorBank::firstOrNew(['investor_id' => $id]);
                $bankingData = $request->banking_information;
                $updatableBankingFields = [
                    'bank_account_name',
                    'bank_name',
                    'branch_name',
                    'account_number',
                    'routing_no',
                    'bkash_number',
                    'nagad_number',
                    'rocket_number'
                ];

                foreach ($updatableBankingFields as $field) {
                    if (isset($bankingData[$field])) {
                        $bankingInfo->$field = $bankingData[$field];
                    }
                }
                $bankingInfo->save();
            }

            // Update Nominee Information
            if ($request->has('nominee_information')) {
                $nomineeInfo = InvestorNominee::firstOrNew(['investor_id' => $id]);
                $nomineeData = $request->nominee_information;
                $updatableNomineeFields = [
                    'name',
                    'contact',
                    'nid',
                    'address',
                    'relation_id'
                ];

                foreach ($updatableNomineeFields as $field) {
                    if (isset($nomineeData[$field])) {
                        $nomineeInfo->$field = $nomineeData[$field];
                    }
                }
                $nomineeInfo->save();
            }

            DB::commit();

            // Return updated profile data
            return $this->profile_api($request);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update profile',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function productList()
    {
        $products = Product::where('stock_quantity', '>', 0)->get();
        return view('investor.product-list.index', compact(
            'products'
        ));
    }
    public function productDetails($slug)
    {

        $product = Product::where('slug', $slug)->first();

        return view('investor.product-list.product-details', compact(
            'product'
        ));
    }


    public function storeOrder(Request $request)
    {
        DB::beginTransaction();

        try {
            // Validate order data
            $validated = $request->validate([
                'phone' => 'required|string|max:20',
                'email' => 'required|email|max:100',
                'total_price' => 'required|numeric',
                'product_id' => 'required|exists:products,id',
                'billing_address' => 'required|string',
                'comment' => 'nullable|string',
                'name' => (!auth('customer')->check() && !auth('investor')->check()) ? 'required|string|max:255' : 'nullable',
                'password' => (!auth('customer')->check() && !auth('investor')->check()) ? 'required|string|min:8' : 'nullable',
            ]);

            $customerId = null;

            // Create customer account if not logged in
            if (!auth('customer')->check() && !auth('investor')->check()) {
                // Validate customer registration data
                $customerValidated = $request->validate([
                    'name' => 'required|string|max:255',
                    'email' => 'required|email|max:255|unique:customers',
                    'phone' => 'required|string|max:20|unique:customers',
                    'password' => 'required|string|min:8',
                ], [
                    'email.unique' => 'This email is already registered',
                    'phone.unique' => 'This phone number is already registered',
                ]);

                $latestId = Customer::max('id') ?? 0;
                $customerCode = $latestId + 1;

                $customer = Customer::create([
                    'name' => $customerValidated['name'],
                    'customer_code' => $customerCode,
                    'email' => $customerValidated['email'],
                    'phone' => $customerValidated['phone'],
                    'address' => $validated['billing_address'],
                    'password' => Hash::make($customerValidated['password']),
                    'status' => true,
                ]);

                $customerId = $customer->id;

                // Optionally log in the customer immediately
                auth('customer')->attempt([
                    'email' => $customerValidated['email'],
                    'password' => $customerValidated['password']
                ]);
            } else {
                // Use logged in customer's ID if available
                $customerId = auth('customer')->check() ? auth('customer')->id() : null;
            }

            $orderData = [
                'customer_id' => $customerId,
                'product_id' => $request->product_id,
                'investor_id' => auth('investor')->check() ? auth('investor')->id() : null,
                'order_completed_at' => now(),
                'comment' => $request->comment ?? null,
                'delivery_address' => $validated['billing_address'],
                'contact_no' => $validated['phone'],
                'email' => $validated['email'],
                'total_order_price' => $validated['total_price'],
                'total_payable' => $validated['total_price'],
                'order_status' => 2,
                'payment_type' => 1,
            ];

            $order = ProductOrder::create($orderData);

            $invoice = Invoice::create([
                'product_order_id' => $order->id,
                'invoice_no' => (Invoice::max('invoice_no') ?? 0) + 1,
                'amount' => $order->total_order_price,
                'type' => 9
            ]);

            $order->update([
                'invoice_no' => $invoice->invoice_no
            ]);

            DB::commit();

            return redirect()->route('investor.product-orders')
                ->with([
                    'order_number' => $order->invoice_no,
                    'order_total' => $order->total_order_price,
                    'order_completed_at' => $order->order_completed_at,
                    'success' => 'Your order has been placed successfully!'
                ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            throw $e; // This will redirect back with errors
        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Order creation failed: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Order could not be placed. Please try again.')
                ->withInput();
        }
    }

    public function productOrders()
    {
        $orders = ProductOrder::where('investor_id', Auth::guard('investor')->id())->orderByDesc('id')->get();
        return view('investor.product-order.index', compact(
            'orders'
        ));
    }



    public function investorProjectShareLoyaltyPoints(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
        ]);

        $investor_id = auth()->id(); // make sure user is logged in
        $project_id = $request->project_id;

        // Log loyalty points or perform your action
        // Example:
        LoyaltyPointsRecords::firstOrCreate(
            [
                'investor_id' => $investor_id,
                'source_id' => $project_id,
                'source_type' => 'shareinvestedproject',
            ],
            [
                'points' => 10,
            ]
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Loyalty points updated'
        ]);
    }


    public function propertiesList()
    {
        $properties = Property::where('status', 1)
            ->whereHas('package', function ($query) {
                $query->where('status', true);
            })
            ->get();

        $propertypackages = PropertyPackage::with('property')
            ->where('status', true)
            ->whereHas('property', function ($query) {
                $query->where('status', 1);
            })
            ->get();
        return view('investor.properties.index', compact(
            'properties',
            'propertypackages'
        ));
    }
    public function propertiesDetails($slug)
    {

        $properties = Property::where('status', 1)->get();

        $propertypackage = PropertyPackage::where('slug', $slug)
            ->where('status', true)
            ->firstOrFail();

        $otherPackages = PropertyPackage::where('property_id', $propertypackage->property_id)
            ->where('id', '!=', $propertypackage->id)
            ->where('status', true)
            ->get();

        return view('investor.properties.properties-details', compact(
            'properties',
            'propertypackage',
            'otherPackages'
        ));
    }


    public function propertyOrderList()
    {


        return view('investor.properties.order-list');
    }
}
