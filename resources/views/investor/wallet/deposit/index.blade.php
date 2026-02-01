@extends('layouts.investor')
@section('title','Deposit Funds')
@push('styles')
<link rel="stylesheet" href="{{ asset('admin') }}/assets/css/investor-responsive.css">
@endpush
@section('content')
<div class="container">
   <div class="page-inner">
      <div class="row">
         <div class="col-md-8">
            <div class="card">
               <div class="card-header">
                  <h4 class="card-title">Deposit Funds</h4>
                  <p class="text-muted mb-0">Add money to your investment wallet</p>
               </div>
               <div class="card-body">

                  <form id="depositForm" method="POST" action="{{ route('investor.deposit.store') }}" enctype="multipart/form-data">
                     @csrf
                     <input type="hidden" name="investor_id" value="{{ $investor->id }}">
                     <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="payment_method">Payment Method <span class="text-danger">*</span></label>
                                <select class="form-control" id="payment_method" name="payment_method" required>
                                    <option value="">Select Method</option>
                                    <option value="cash">Cash Payment</option>
                                    <option value="bank">Bank Transfer</option>
                                    <option value="shurjopay">Online Payment (ShurjoPay)</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                           <div class="form-group" id="amountField">
                              <label for="amount">Amount (BDT) <span class="text-danger">*</span></label>
                              <input type="number" class="form-control" id="amount" name="amount" placeholder="Enter amount" required>
                              <small class="text-danger">Minimum deposit amount: 100 BDT</small>
                           </div>
                        </div>
                     </div>
                     <div id="bankFields" class="d-none row">
                         
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="bank_name">Bank Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="bank_name" name="bank_name" placeholder="Enter bank name">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="bank_payment_slip">Deposit Document (Screenshot/Receipt) <span class="text-danger">*</span></label>
                                <input type="file" class="form-control" id="bank_payment_slip" name="bank_payment_slip" accept="image/*,.pdf">
                                <small class="text-danger">Upload proof of bank transfer (Image or PDF)</small>
                                <div id="bankSlipPreview" class="mt-2"></div>
                            </div>
                        </div>
                     </div>
                     <div class="form-group" id="depositButtonContainer">
                        <a href="#" class="btn btn-primary" id="payWithShurjoPay" style="display: none;">Pay with ShurjoPay</a>
                        <button type="submit" class="btn btn-primary" id="depositButton">Deposit</button>
                     </div>
                     <div id="bankAccountDetails" class="d-none mt-3 p-3 border rounded bg-light">
                         <div class="card">
                             <div class="p-3">
                                 <h4>ব্যাংক ট্রান্সফার ও ডিপোজিটের মাধ্যমে ওয়ালেট রিচার্জ</h4>
                         <p>আপনার ব্যাংকের ইন্টারনেট ব্যাংকিং (iBanking), মোবাইল অ্যাপ ব্যাবহার করে  যেকোনো একটি (NPSB, BEFTN বা RTGS) পদ্ধতি ব্যবহার করে করে আপনার ব্যাংক অ্যাকাউন্ট থেকে সরাসরি আমাদের কোম্পানি / প্রতিষ্ঠানের নিন্মোক্ত যেকোনো ব্যাংক অ্যাকাউন্টে টাকা ট্রান্সফার করতে পারবেন। এছাড়াও, সরাসরি আমাদের তালিকাভুক্ত যেকোনো ব্যাংকের শাখায় গিয়ে ক্যাশ ডিপোজিট করেও আপনার ওয়ালেট রিচার্জ করার সুযোগ রয়েছে।</p>
                             <p>টাকা ট্রান্সফার বা ডিপোজিট করার পর, যাচাইকরণের জন্য অনুগ্রহ করে রশিদের ছবি আপলোড করুন।</p>
                             </div>
                         </div>
                        <h4>Our Bank Account Details:</h4>
                        <p>Please transfer your deposit amount to **ANY** of the following accounts:</p>

                        <div id="allBankDetailsList">

                            <div class="p-2 mb-2 border rounded bg-white">
                                <h6 class="mb-0 text-primary">BRAC Bank PLC.</h6>
                                <ul class="list-unstyled mb-0 small">
                                    <li><strong>Account Name:</strong> GROW UP TRADING</li>
                                    <li><strong>Account Number:</strong> 2062538240001</li>
                                    <li><strong>Branch Name:</strong> BOGURA BRANCH</li>
                                    <li><strong>Routing Number:</strong> 060100379</li>
                                    <li><strong>SWIFT Code:</strong> BRAKBDDH</li>
                                </ul>
                            </div>
                            <div class="p-2 mb-2 border rounded bg-white">
                                <h6 class="mb-0 text-primary">The City Bank PLC</h6>
                                <ul class="list-unstyled mb-0 small">
                                    <li><strong>Account Name:</strong> GROWUP AGROTECH LIMITED </li>
                                    <li><strong>Account Number:</strong> 1454253017001</li>
                                    <li><strong>Branch Name:</strong> HEAD OFFICE BRANCH, GULSHAN. </li>
                                    <li><strong>Routing Number:</strong> 225272684</li>
                                </ul>
                            </div>

                            <div class="p-2 mb-0 border rounded bg-white">
                                <h6 class="mb-0 text-primary">The City Bank PLC.</h6>
                                <ul class="list-unstyled mb-0 small">
                                    <li><strong>Account Name:</strong> Rural Organization For Social Affairs (ROSA)</li>
                                    <li><strong>Account Number:</strong> 1404041760001</li>
                                    <li><strong>Branch Name:</strong> Gulshan Branch</li>
                                    <li><strong>Routing Number:</strong> 225261729</li>
                                </ul>
                            </div>

                        </div>

                        <small class="text-info mt-3 d-block">⚠️ After transferring to any of the accounts above, please fill out the fields below and upload a screenshot or receipt of the transaction for verification.</small>
                    </div>
                    <div id="cashAccountDetails" class="d-none mt-3 p-3 border rounded bg-light">
                        <h4>ক্যাশ পেমেন্ট এর মাধ্যমে ওয়ালেট রিচার্জ</h4>
                        <p>এই পদ্ধতিতে আপনি সরাসরি অফিস গিয়ে টাকা জমা সাপেক্ষে আপনার ওয়ালেট রিচার্জ করতে পারবেন।</p>
                        <a href="https://maps.app.goo.gl/fJPRR2hx1FZQMXFj8"><small class="text-info mt-3 d-block">⚠️Find us here</small></a>
                    </div>
                     <!-- Bank Transfer Fields (Initially Hidden) -->
                     

                    <div id="shurjopayDetails" class="d-none mt-3 p-3 border rounded bg-light d-none">
                        <h4>সুরক্ষিত অনলাইন পেমেন্ট এর মাধ্যমে ওয়ালেট রিচার্জ</h4>
                        <p>আমাদের সুরক্ষিত পেমেন্ট গেটওয়ে (ShurjoPay)-এর মাধ্যমে যেকোনো মোবাইল ওয়ালেট (MFS) যেমন: (বিকাশ, নগদ, রকেট), ব্যাংক কার্ড (ডেবিট, ক্রেডিট, প্রিপেইড) ব্যবহার করে সহজেই আপনার ওয়ালেট রিচার্জ করতে পারবেন। এছাড়াও, নির্দিষ্ট ব্যাংকের ক্রেডিট কার্ড ব্যবহারকারীরা সহজ মাসিক কিস্তি (EMI) সুবিধা ব্যবহার  করে ওয়ালেট রিচার্জের করতে পারবেন।</p>
                    </div>

                     <!-- Mobile Banking Fields (Initially Hidden) -->
                     <div id="mobileFields" class="d-none row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="mobile_transaction_id">Transaction ID <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="mobile_transaction_id" name="mobile_transaction_id" placeholder="Enter transaction ID">
                                <small class="text-danger">Transaction ID from payment confirmation message</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="mobile_number">Mobile Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="mobile_number" name="mobile_number" placeholder="Enter mobile number">
                            </div>
                        </div>
                     </div>

                     
                  </form>
               </div>
            </div>

            <div class="card mt-4">
               <div class="card-header">
                  <h4 class="card-title">Deposit History</h4>
               </div>
               <div class="card-body">
                  <div class="table-responsive">
                     <table class="table table-striped basic-datatables responsive-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Status</th>
                                <th>Note</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($deposits as $key => $deposit)
                                <tr>
                                    {{-- 2. Add a 'data-label' to each cell corresponding to its header --}}
                                    <td data-label="#">{{$key+1}}</td>
                                    <td data-label="Date">{{ $deposit->created_at->format('d M Y') }}</td>
                                    <td data-label="Amount">{{ number_format($deposit->amount, 2) }} BDT</td>
                                    <td data-label="Method">
                                        @if($deposit->payment_method == 'bank')
                                            Bank Transfer
                                        @elseif($deposit->payment_method == 'bkash')
                                            BKash
                                        @elseif($deposit->payment_method == 'nagad')
                                            Nagad
                                        @elseif($deposit->payment_method == 'rocket')
                                            Rocket
                                        @elseif($deposit->payment_method == 'shurjopay')
                                            Shurjo Pay
                                        @endif
                                    </td>
                                    <td data-label="Status" class="text-center">
                                        @php
                                            $status = strtolower($deposit->status);
                                            $statusBadge = [
                                                'pending'  => ['icon' => 'bx bx-time',         'class' => 'badge bg-warning text-white'],
                                                'approved' => ['icon' => 'bx bx-check-circle', 'class' => 'badge bg-success text-white'],
                                                'rejected' => ['icon' => 'bx bx-x-circle',     'class' => 'badge bg-danger text-white'],
                                            ][$status] ?? ['icon' => 'bx bx-help-circle', 'class' => 'badge bg-secondary text-white'];
                                        @endphp

                                        <span class="{{ $statusBadge['class'] }} d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill" style="font-size: 13px;">
                                            <i class="{{ $statusBadge['icon'] }}"></i>
                                            <span class="text-capitalize">{{ $status }}</span>
                                        </span>
                                    </td>

                                    <td data-label="Note">
                                        @if($deposit->note)
                                            {{ $deposit->note }}
                                        @else
                                            ---
                                        @endif
                                    </td>
                                    <td data-label="Action">
                                        <a href="{{ $deposit?->walletTransaction?->invoice_no ? route('invoice.pdf', $deposit->walletTransaction->invoice_no) : 'javascript:void(0)' }}" class="btn btn-info btn-link btn-md" title="View Invoice"><i class='bx bx-printer'></i></a>
                                        <a href="{{ $deposit?->walletTransaction?->invoice_no ? route('invoice.pdf', $deposit->walletTransaction->invoice_no) : 'javascript:void(0)' }}" download class="btn btn-success btn-link btn-md" title="Download Invoice"><i class='bx bx-download'></i></a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center">No deposit history found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                  </div>
               </div>
            </div>
         </div>

         <div class="col-md-4">
            <div class="card">
               <div class="card-header">
                  <h4 class="card-title">Your Banking Informations</h4>
               </div>
               <div class="card-body">
                  <div class="alert alert-info">
                     <h5><i class="fas fa-university mr-2"></i> Bank Transfer</h5>
                     <p class="mb-1 d-flex justify-content-between"><strong>Bank Name:</strong> <span>{{ $investor->bankinginfo->bank_name ?? 'N/A' }}</span></p>
                     <p class="mb-1 d-flex justify-content-between"><strong>Account Name:</strong> <span>{{ $investor->bankinginfo->bank_account_name ?? 'N/A' }}</span></p>
                     <p class="mb-1 d-flex justify-content-between"><strong>Account Number:</strong> <span>{{ $investor->bankinginfo->account_number ?? 'N/A' }}</span></p>
                     <p class="mb-1 d-flex justify-content-between"><strong>Branch:</strong> <span>{{ $investor->bankinginfo->branch_name ?? 'N/A' }}</span></p>
                     <p class="mb-1 d-flex justify-content-between"><strong>Routing No:</strong> <span>{{ $investor->bankinginfo->routing_no ?? 'N/A' }}</span></p>
                  </div>

                  <div class="alert alert-success mt-3">
                     <h5><i class="fas fa-mobile-alt mr-2"></i> Mobile Banking Information</h5>
                     <p class="mb-1 d-flex justify-content-between"><strong>bKash:</strong> <span>{{ $investor->bankinginfo->bkash_number ?? 'N/A' }}</span></p>
                     <p class="mb-1 d-flex justify-content-between"><strong>Nagad:</strong> <span>{{ $investor->bankinginfo->nagad_number ?? 'N/A' }}</span></p>
                     <p class="mb-0 d-flex justify-content-between"><strong>Rocket:</strong> <span>{{ $investor->bankinginfo->rocket_number ?? 'N/A' }}</span></p>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>

@endsection

@push('scripts')
<script>
    $(document).ready(function() {
    // Show/hide fields based on payment method selection
    $('#payment_method').change(function() {
        const method = $(this).val();

        // 1. Initially hide all conditional sections
        $('#bankAccountDetails').addClass('d-none'); // <-- NEW: Hide Bank Details
        $('#cashAccountDetails').addClass('d-none');
        $('#bankFields').addClass('d-none');
        $('#mobileFields').addClass('d-none');
        $('#shurjopayDetails').addClass('d-none');

        // Ensure buttons are in a known state
        $('#payWithShurjoPay').hide();
        $('#depositButton').show();

        // 2. Remove 'required' attributes from all conditional fields
        $('#bank_name, #bank_payment_slip').removeAttr('required');
        $('#mobile_transaction_id, #mobile_number').removeAttr('required');

        // 3. Show relevant fields and set required attributes
        if (method === 'bank') {
            $('#bankAccountDetails').removeClass('d-none'); // <-- NEW: Show Bank Details
            $('#bankFields').removeClass('d-none');
            $('#bank_name, #bank_payment_slip').attr('required', 'required');
            $('#depositButtonContainer').show(); // Show both buttons
            $('#amountField').show();
            // Buttons are already set to hide ShurjoPay and show Deposit above
        } else if (method === 'cash') {
            $('#cashAccountDetails').removeClass('d-none');
            $('#depositButtonContainer').hide(); // Hide both buttons
            $('#amountField').hide();
        } else if (method === 'shurjopay') {
            $('#payWithShurjoPay').show();
            $('#depositButton').hide();
            $('#depositButtonContainer').show(); // Show both buttons
            $('#amountField').show();
            $('#shurjopayDetails').removeClass('d-none');
            // Conditional fields are already hidden and not required
        }
    });

    // Run on load to set initial state (important if the page is reloaded or if there's an old value)
    $('#payment_method').trigger('change');

    // PayWithShurjoPay click handler
    $('#payWithShurjoPay').on('click', function (e) {
        e.preventDefault();
        const amount = $('#amount').val();
        // Updated check to match your form's minimum of 100 BDT
        if (!amount || amount < 100) {
            alert("Minimum amount is 100 BDT.");
            return;
        }

        const form = $('<form>', {
            action: '{{ route("shurjopay.initiate") }}',
            method: 'POST'
        });

        // The following lines assume you are in a Blade file for Laravel
        // and that @csrf and the variables are correctly parsed.
        form.append('@csrf');
        form.append($('<input>').attr({ type: 'hidden', name: 'amount', value: amount }));
        form.append($('<input>').attr({ type: 'hidden', name: 'investor_id', value: '{{ $investor->id }}' }));

        $('body').append(form);
        form.submit();
    });

    // Preview bank slip
    $('#bank_payment_slip').change(function() {
        const file = this.files[0];
        const preview = $('#bankSlipPreview');
        preview.empty();

        if (file) {
            if (file.type.match('image.*')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                // Corrected image preview CSS for better responsiveness
                preview.html(`<img src="${e.target.result}" class="img-thumbnail" style="max-height: 200px; max-width: 100%;">`);
            }
            reader.readAsDataURL(file);
            } else if (file.type === 'application/pdf') {
            preview.html(`
                <div class="alert alert-info p-2">
                    <i class="fas fa-file-pdf fa-3x text-danger"></i>
                    <p class="mb-0">${file.name}</p>
                </div>
            `);
            }
        }
    });


    // Form submission
    $('#depositForm').submit(function() {
        $(this).find('button[type="submit"]').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Processing...');
    });
});
</script>
@endpush
