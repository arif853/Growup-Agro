<?php

namespace App\Http\Controllers\Admin\Investment;

use App\Models\Upazila;
use App\Models\District;
use Illuminate\Http\Request;
use App\Models\LoyaltyPoints;
use App\Services\PrefixService;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Admin\Investment\Investor;
use App\Models\Investment\GrowUp\Project;
use App\Notifications\InvestorSetPassword;
use Illuminate\Validation\ValidationException;
use App\Models\Admin\Investment\InvestorNominee;
use App\Models\Admin\SystemConfiguration\Prefix;
use App\Models\Admin\SystemConfiguration\Relation;
use App\Models\Investment\GrowUp\ProjectInvestment;
use App\Models\Investment\ChartOfAccount\ChartOfAccount;
use App\Models\Investment\ChartOfAccount\ChartOfAccountInvestor;

class InvestorController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:View Investors',['only'=>['index']]);
        $this->middleware('permission:Create Investors',['only'=>['store']]);
        $this->middleware('permission:Update Investors',['only'=>['update']]);
        $this->middleware('permission:Toggle Investors',['only'=>['toggleStatus']]);


        $this->middleware('permission:View InvestmentList',['only'=>['projectList']]);
    }
    public function getUpazilasByDistrict($districtId)
    {
        $upazilas = Upazila::where('district_id', $districtId)->get();
        return response()->json($upazilas);
    }
    public function index(Request $request)
    {
        $districts = District::all();
        $upazilas = Upazila::all();
        $relations = Relation::where('status', true)->get();

        return view('admin.investment.investor.index', compact(
            'districts', 'upazilas', 'relations'
        ));
    }

    /**
     * Get the data for datatables.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function getInvestorsData(Request $request)
    {
        if ($request->ajax()) {
            $query = Investor::with('wallet')->orderBy('id', 'desc');

            // === APPLY FILTERS BASED ON REQUEST INPUT ===

            // Filter by Name OR Investor Code
            $query->when($request->name, function ($q, $name) {
                return $q->where(function ($query) use ($name) {
                    $query->where('name', 'like', "%{$name}%")
                          ->orWhere('investor_code', 'like', "%{$name}%");
                });
            });

            // Filter by Phone
            $query->when($request->phone, function ($q, $phone) {
                return $q->where('phone', 'like', "%{$phone}%");
            });

            // Filter by Email
            $query->when($request->email, function ($q, $email) {
                return $q->where('email', 'like', "%{$email}%");
            });

            // Now, Yajra builds the response from the potentially filtered query
            return DataTables::of($query)
                ->addColumn('id', function($row) {
                    return $row->id;
                })
                ->addColumn('investor_name', function($row){
                    return view('admin.investment.investor.partials.investor_name', compact('row'))->render();
                })
                ->addColumn('wallet_info', function($row){
                    return view('admin.investment.investor.partials.wallet_info', compact('row'))->render();
                })
                ->addColumn('withdrawal', function($row){
                    return view('admin.investment.investor.partials.withdrawal', compact('row'))->render();
                })
                ->addColumn('action', function($row){
                    return view('admin.investment.investor.partials.action', compact('row'))->render();
                })
                ->rawColumns(['investor_name', 'wallet_info', 'withdrawal', 'action'])
                ->make(true);
        }
    }


    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'phone' => 'required|string|max:20|unique:investors,phone',
                'email' => 'nullable|email|unique:investors,email',
                'nid' => 'required|string|max:30',
                'district_id' => 'required|exists:districts,id',
                'upazila_id' => 'required|exists:upazilas,id',
                'address' => 'nullable|string',
                'image' => 'nullable|image|max:2048',
                'status' => 'required|boolean',
                'nominee_name' => 'required_if:has_nominee,on',
                'relation_id' => 'required_if:has_nominee,on',
                'nominee_contact' => 'nullable|string|max:20',
                'nominee_nid' => 'nullable|string|max:30',
                'nominee_address' => 'nullable|string',
            ]);
            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = uploadFile($request->file('image'), 'investor/image');
            }
            // generate code
            $prefix = Prefix::where('prefix_name', 'investor')->first();
            $latestInvestorId = Investor::latest('id')->first()?->id ?? 0;
            $prefixService = app(PrefixService::class);
            $investorCode = $prefixService->generatePrefixDynamic($prefix, $latestInvestorId);

            $investor = Investor::create([
                'name' => $request->name,
                'investor_code' => $investorCode,
                'phone' => $request->phone,
                'email' => $request->email,
                'nid' => $request->nid,
                'image' => $imagePath,
                'status' => $request->status,
                'district_id' => $request->district_id,
                'upazila_id' => $request->upazila_id,
                'address' => $request->address,
                'created_by' => auth()->id(),
            ]);

            $loyaltyPoint = LoyaltyPoints::create([
                'investor_id' => $investor->id,
                'total_points' => 10,
            ]);

            if ($request->has('has_nominee') && $request->has_nominee == 'on') {
                InvestorNominee::create([
                    'investor_id' => $investor->id,
                    'name' => $request->nominee_name,
                    'relation_id' => $request->relation_id,
                    'contact' => $request->nominee_contact,
                    'nid' => $request->nominee_nid,
                    'address' => $request->nominee_address,
                ]);
            }
            // $chartOfAccountName = $investor->name.'('.$investor->investor_code.')';
            // $chartofaccount = ChartOfAccount::create([
            //     'account_name' => $chartOfAccountName,
            //     'account_group' => 2,
            //     'parent_id' => 1,
            //     'account_type' => 5,
            //     'is_transaction_head' => 1,
            //     'status' => 1,
            //     'created_by' => auth()->user()->id,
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
                $investor->notify(new InvestorSetPassword($investor, 'admin'));
            }

            DB::commit();
            return redirect()->route('investor.index')->with('success', 'Investor created successfully');

        } catch (ValidationException $e) {
            DB::rollBack();
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput()
                ->with('show_modal',$request->modal_id);
        } catch (\Exception $e) {
            DB::rollBack();
            if (isset($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            return back()->withInput()->with('error', 'Error creating investor: ' . $e->getMessage());
        }
    }

    public function edit(Investor $investor)
    {
        $investor->load('nomineeinfo');
        return response()->json([
            'investor' => $investor,
            'districts' => District::all(),
            'relations' => Relation::all()
        ]);
    }

    public function update(Request $request, Investor $investor)
    {
        DB::beginTransaction();

        try {
            // Validation
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'phone' => 'required|string|max:20|unique:investors,phone,' . $investor->id,
                'email' => 'nullable|email|unique:investors,email,' . $investor->id,
                'nid' => 'required|string|max:30',
                'district_id' => 'required|exists:districts,id',
                'upazila_id' => 'required|exists:upazilas,id',
                'address' => 'nullable|string',
                'image' => 'nullable|image|max:2048',
                'status' => 'required|boolean',
                'nominee_name' => 'required_if:has_nominee,on',
                'relation_id' => 'required_if:has_nominee,on',
                'nominee_contact' => 'nullable|string|max:20',
                'nominee_nid' => 'nullable|string|max:30',
                'nominee_address' => 'nullable|string',
            ]);

            // Image handling
            $imagePath = $investor->image;
            if ($request->hasFile('image')) {
                // Delete old image if exists
                deleteFile($investor->image);
                // Upload new image
                $imagePath = uploadFile($request->file('image'), 'investor/image');
            }

            // Update investor
            $investor->update([
                'name' => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
                'nid' => $request->nid,
                'image' => $imagePath,
                'status' => $request->status,
                'district_id' => $request->district_id,
                'upazila_id' => $request->upazila_id,
                'address' => $request->address,
            ]);

            // Nominee handling
            if ($request->has('has_nominee') && $request->has_nominee === 'on') {
                $nomineeData = [
                    'name' => $request->nominee_name,
                    'relation_id' => $request->relation_id,
                    'contact' => $request->nominee_contact,
                    'nid' => $request->nominee_nid,
                    'address' => $request->nominee_address,
                ];

                if ($investor->nomineeinfo) {
                    // Update existing nominee
                    $investor->nomineeinfo->update($nomineeData);
                } else {
                    // Create new nominee
                    $investor->nomineeinfo()->create($nomineeData);
                }
            } else {
                // If "has nominee" is unchecked, delete existing nominee
                if ($investor->nomineeinfo) {
                    $investor->nomineeinfo->delete();
                }
            }

            DB::commit();

            return redirect()->route('investor.index')->with('success', 'Investor updated successfully');

        } catch (ValidationException $e) {
            DB::rollBack();
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput()
                ->with('show_modal',$request->modal_id);
        } catch (\Exception $e) {
            DB::rollBack();

            // Optionally delete uploaded image if something failed after upload
            if (isset($imagePath) && $imagePath !== $investor->image && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }

            return redirect()->back()->with('error', 'Error updating investor: ' . $e->getMessage());
        }
    }

    public function toggleStatus($id)
    {
        $investor = Investor::findOrFail($id);
        $investor->status = $investor->status == 1 ? 0 : 1;
        $investor->save();

        return response()->json(['success' => true, 'status' => $investor->status]);
    }

    public function details($id)
    {
        $investor = Investor::findOrFail($id);

        $investor_id = $investor->id;
        $projectIds = ProjectInvestment::where('investor_id', $investor_id)
            ->distinct()
            ->pluck('project_id');

        $projects = Project::whereIn('id', $projectIds)->orderBy('id', 'desc')->get();
        return view('admin.investment.investor.view-profile', compact('investor', 'projects'));
    }

    public function bankInformationUpdate(Request $request, Investor $investor)
    {
        try {
            // Validate the request
            $validated = $request->validate([
                'money_method' => 'required|in:bank,bkash,rocket,nagad',
                'bank_account_name' => 'required_if:money_method,bank',
                'bank_name' => 'required_if:money_method,bank',
                'branch_name' => 'nullable',
                'account_number' => 'nullable',
                'routing_no' => 'nullable',
                'bkash_number' => 'nullable',
                'rocket_number' => 'nullable',
                'nagad_number' => 'nullable',
            ]);
            // Prepare data for updateOrCreate
            $bankData = [
                'investor_id' => $investor->id,
                'bank_account_name' => $validated['bank_account_name'] ?? null,
                'bank_name' => $validated['bank_name'] ?? null,
                'branch_name' => $validated['branch_name'] ?? null,
                'account_number' => $validated['account_number'] ?? null,
                'routing_no' => $validated['routing_no'] ?? null,
                'bkash_number' => $validated['bkash_number'] ?? null,
                'rocket_number' => $validated['rocket_number'] ?? null,
                'nagad_number' => $validated['nagad_number'] ?? null,
            ];
            // Update or create the bank info
            $investor->bankinginfo()->updateOrCreate(
                ['investor_id' => $investor->id],
                $bankData
            );
            return redirect()->back()->with('success', 'Bank information saved successfully!');

        } catch (ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput()
                ->with('show_modal',$request->modal_id);
        }

    }

    public function projectList(Request $request)
    {
        // dd($request->search);
        if ($request->ajax()) {
            $projectIds = ProjectInvestment::distinct()->pluck('project_id');

            $query = Project::whereIn('id', $projectIds)->orderBy('id', 'desc');
            // Add filtering here
            if ($request->filled('project_category_id')) {
                $query->where('project_category_id', $request->project_category_id);
            }

            if ($request->filled('project_name')) {
                $query->where('project_name', 'like', '%' . $request->project_name . '%');
            }

            if ($request->filled('project_id')) {
                $query->where('project_code', $request->project_id); // or 'like' if partial match needed
            }

            return DataTables::of($query)
                ->addColumn('id', function($row) {
                    return $row->id;
                })
                ->addColumn('project_info', function ($row) {
                    return view('admin.investment.investment-list.partials.project_info', compact('row'))->render();
                })
                ->addColumn('project_date', function ($row) {
                    return view('admin.investment.investment-list.partials.project_date', compact('row'))->render();
                })
                ->addColumn('project_investment_goal', function ($row) {
                    return view('admin.investment.investment-list.partials.project_investment_goal', compact('row'))->render();
                })
                ->addColumn('project_inside', function ($row) {
                    return view('admin.investment.investment-list.partials.project_inside', compact('row'))->render();
                })
                ->addColumn('project_investors', function ($row) {
                    return view('admin.investment.investment-list.partials.project_investors', compact('row'))->render();
                })
                ->rawColumns(['project_info','project_date', 'project_investment_goal','project_inside', 'project_investors'])
                ->make(true);
        }

        return view('admin.investment.investment-list.index');
    }

    public function investorList( $projectSlug){
        $projectId = Project::where('slug', $projectSlug)->first()->id;
        $investments = ProjectInvestment::where('project_id', $projectId)->orderBy('id', 'desc')->get();
        return view('admin.investment.investment-list.project-invetors',compact('investments'));
    }

}
