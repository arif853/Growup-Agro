@extends('layouts.investor')
@section('title', 'Withdraw Funds')
@section('content')
    <div class="container">
        <div class="page-inner">
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Withdraw Funds</h4>
                            <p class="text-muted mb-0">Transfer money from your investment wallet</p>
                        </div>
                        <div class="card-body">
                            @if (!$canWithdraw)
                                <div class="alert alert-danger">
                                    <p class="mb-0 text-danger">One of your wallet withdraw request is in under process. You
                                        can place another request after completing the process.</p>
                                </div>
                            @endif
                            <form id="withdrawForm" method="POST" action="{{ route('investor.withdraw.store') }}" enctype="multipart/form-data">
                                @csrf
                                <div class="row">
                                    {{-- Amount and Method fields from your original code --}}
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="amount">Amount (BDT)</label>
                                            <input type="number" class="form-control" id="amount" name="amount"
                                                min="100" max="{{ $investorWallet?->balance ?? 0 }}"
                                                placeholder="Enter amount" required>
                                            <small class="text-danger">Available balance:
                                                {{ number_format($investorWallet?->balance ?? 0) }} BDT</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="method">Withdrawal Method</label>
                                            <select class="form-control" id="method" name="method" required>
                                                <option value="" disabled selected>Select Method</option>
                                                <option value="bank">Bank Transfer</option>
                                                <option value="bkash">bKash</option>
                                                <option value="nagad">Nagad</option>
                                                <option value="rocket">Rocket</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3 d-none payment-details" id="bank">
                                    <h5>Your Bank Details</h5>
                                    <p class="mb-1"><strong>Bank:</strong> {{ $investorBank?->bank_name ?? 'N/A' }}</p>
                                    <p class="mb-1"><strong>Account Holder:</strong> {{ $investorBank?->bank_account_name ?? 'N/A' }}</p>
                                    <p class="mb-1"><strong>Account No:</strong> {{ $investorBank?->account_number ?? 'N/A' }}</p>
                                    <p class="mb-1"><strong>Branch:</strong> {{ $investorBank?->branch_name ?? 'N/A' }}</p>
                                    <input type="hidden" id="bank_account_name" name="bank_account_name" value="{{$investorBank?->bank_account_name?? ''}}" readonly>
                                    <input type="hidden" id="bank_name" name="bank_name" value="{{$investorBank?->bank_name?? ''}}" readonly>
                                    <input type="hidden" id="account_number" name="account_number" value="{{$investorBank?->account_number?? ''}}" readonly>
                                    <input type="hidden" id="branch_name" name="branch_name" value="{{$investorBank?->branch_name?? ''}}" readonly>
                                    <input type="hidden" id="routing_number" name="routing_number"  value="{{$investorBank?->routing_no?? ''}}" readonly>

                                </div>

                                <div class="mt-3 d-none payment-details" id="bkash">
                                    <h5>Your bKash Details</h5>
                                    <p class="mb-1"><strong>Number:</strong> {{ $investorBank?->bkash_number ?? 'N/A' }}</p>
                                    <input type="hidden" id="bkash_number" name="bkash_number" value="{{$investorBank?->bkash_number?? ''}}" readonly>

                                </div>

                                <div class="mt-3 d-none payment-details" id="nagad">
                                    <h5>Your Nagad Details</h5>
                                    <p class="mb-1"><strong>Number:</strong> {{ $investorBank?->nagad_number ?? 'N/A' }}</p>
                                    <input type="hidden" id="rocket_number" name="rocket_number" value="{{$investorBank?->rocket_number?? ''}}" readonly>

                                </div>

                                <div class="mt-3 d-none payment-details" id="rocket">
                                    <h5>Your Rocket Details</h5>
                                    <p class="mb-1"><strong>Number:</strong> {{ $investorBank?->rocket_number ?? 'N/A' }}</p>
                                    <input type="hidden" id="nagad_number" name="nagad_number" value="{{$investorBank?->nagad_number?? ''}}" readonly>
                                </div>
                                @if ($canWithdraw)
                                    <div class="form-group mt-3">
                                        <button type="submit" class="btn btn-primary">Submit Withdrawal Request</button>
                                    </div>
                                @else
                                    <div class="form-group mt-3">
                                        <a href="#" class="btn btn-primary" disabled>Submit Withdrawal Request</a>
                                    </div>
                                @endif
                            </form>
                        </div>
                    </div>

                    <div class="card mt-4">
                        <div class="card-header">
                            <h4 class="card-title">Withdrawal History</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped basic-datatables">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Date</th>
                                            <th>Amount</th>
                                            <th class="w-30">Method</th>
                                            <th>Status</th>
                                            <th>Note</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($withdraws as $key => $withdraw)
                                            <tr>
                                                <td>{{ $key + 1 }}</td>
                                                <td>{{ $withdraw->created_at->format('d M Y') }}</td>
                                                <td>{{ number_format($withdraw->amount, 2) }} BDT</td>
                                                <td>
                                                    @if ($withdraw->send_money_mobile_media == 'bank')
                                                        Bank Transfer
                                                        <p class="fs-10">{{ $withdraw->send_money_bank_info }}</p>
                                                    @elseif($withdraw->send_money_mobile_media == 'bkash')
                                                        BKash
                                                        <p class="fs-10">{{ $withdraw->send_money_mob_number }}</p>
                                                    @elseif($withdraw->send_money_mobile_media == 'nagad')
                                                        Nagad
                                                        <p class="fs-10">{{ $withdraw->send_money_mob_number }}</p>
                                                    @elseif($withdraw->send_money_mobile_media == 'rocket')
                                                        Rocket
                                                        <p class="fs-10">{{ $withdraw->send_money_mob_number }}</p>
                                                    @endif
                                                </td>
                                                <td class="text-center">
                                                    @php
                                                        $status = strtolower($withdraw->status);
                                                        $statusBadge = [
                                                            'pending' => [
                                                                'icon' => 'bx bx-time',
                                                                'class' => 'badge bg-warning text-white',
                                                            ],
                                                            'approved' => [
                                                                'icon' => 'bx bx-check-circle',
                                                                'class' => 'badge bg-success text-white',
                                                            ],
                                                            'rejected' => [
                                                                'icon' => 'bx bx-x-circle',
                                                                'class' => 'badge bg-danger text-white',
                                                            ],
                                                        ][$status] ?? [
                                                            'icon' => 'bx bx-help-circle',
                                                            'class' => 'badge bg-secondary text-white',
                                                        ];
                                                    @endphp

                                                    <span
                                                        class="{{ $statusBadge['class'] }} d-inline-flex align-items-center gap-1 px-2 py-1 rounded-pill"
                                                        style="font-size: 13px;">
                                                        <i class="{{ $statusBadge['icon'] }}"></i>
                                                        <span class="text-capitalize">{{ $status }}</span>
                                                    </span>
                                                </td>

                                                <td>
                                                    @if ($withdraw->note)
                                                        {{ $withdraw->note }}
                                                    @else
                                                        ---
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($withdraw->walletTransaction->type == 'withdraw' && $withdraw->walletTransaction->withdrawRequest->old_db == 1)
                                                        {{-- <span class="text-danger">Invoice not available</span> --}}
                                                        @php continue; @endphp
                                                    @endif
                                                    <a href="{{ route('invoice.pdf', $withdraw?->walletTransaction?->invoice_no ?? 0) }}"
                                                        class="btn btn-info btn-link btn-md" title="View Invoice"><i
                                                            class='bx bx-printer'></i></a>
                                                    <a href="{{ route('invoice.pdf', $withdraw?->walletTransaction?->invoice_no ?? 0) }}"
                                                        download class="btn btn-success btn-link btn-md"
                                                        title="Download Invoice"><i class='bx bx-download'></i></a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center">No withdraw history found</td>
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
                            <h4 class="card-title">Withdrawal Policy</h4>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-warning">
                                <h5><i class="fas fa-exclamation-circle mr-2"></i> Important Notes</h5>
                                <ul class="mb-0 pl-3">
                                    <li>Minimum withdrawal amount: 100 BDT</li>
                                    <li>Processing time: 1-3 business days</li>
                                    <li>Bank withdrawals may take additional time</li>
                                    <li>Ensure account details are correct</li>
                                </ul>
                            </div>

                            <div class="alert alert-info mt-3">
                                <h5><i class="fas fa-percentage mr-2"></i> Fees</h5>
                                <ul class="mb-0 pl-3">
                                    <li>Bank Transfer: 15 BDT + VAT</li>
                                    <li>bKash/Nagad/Rocket: 10 BDT + VAT</li>
                                    <li>No fee for withdrawals above 50,000 BDT</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@push('scripts')
    <script>
        $(document).ready(function() {
            // Make investor's payment info available to JavaScript
            const investorBank = @json($investorBank);

            // IMPORTANT: Make sure you have a named route for the profile page
            const profileUpdateUrl = "{{ route('investor.profile') }}";

            function showRedirectAlert(methodName) {
                // Using SweetAlert2 for a nice-looking modal
                Swal.fire({
                    icon: 'warning',
                    title: 'Information Missing',
                    text: `Your ${methodName} information is not set. Please update your profile first.`,
                    confirmButtonText: 'Go to Profile'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = profileUpdateUrl;
                    }
                });
            }

            $('#method').change(function() {
                const method = $(this).val();

                // Hide all detail containers first
                $('.payment-details').addClass('d-none');

                if (!method) return;

                let infoExists = false;

                // Check if data exists before showing the relevant container
                switch (method) {
                    case 'bank':
                        // Adjust property names to match your database columns
                        infoExists = investorBank && investorBank.bank_name && investorBank.branch_name && investorBank.account_number && investorBank.bank_account_name;
                        if (!infoExists) showRedirectAlert('Bank Account');
                        break;

                    case 'bkash':
                        infoExists = investorBank && investorBank.bkash_number;
                        if (!infoExists) showRedirectAlert('bKash');
                        break;

                    case 'nagad':
                        infoExists = investorBank && investorBank.nagad_number;
                        if (!infoExists) showRedirectAlert('Nagad');
                        break;

                    case 'rocket':
                        infoExists = investorBank && investorBank.rocket_number;
                        if (!infoExists) showRedirectAlert('Rocket');
                        break;
                }

                if (infoExists) {
                    // If info exists, show the correct container
                    $('#' + method).removeClass('d-none');
                } else {
                    // If info is missing, reset the dropdown
                    $(this).val('');
                }
            });

            $('#withdrawForm').submit(function() {
                $(this).find('button[type="submit"]').prop('disabled', true).html(
                    '<i class="fas fa-spinner fa-spin"></i> Processing...');
            });
        });
    </script>
@endpush
@endsection
