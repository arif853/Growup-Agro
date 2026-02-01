<div class="row">
    @foreach($accounts as $account)
        <div class="col-xxl-4 col-xl-6 col-lg-12 col-sm-6">
            <div class="card bank-box shadow-sm">
                <div class="card-body">
                    <!-- Header -->
                    <div class="mb-3">
                        <div class="d-flex align-items-baseline justify-content-between">
                            <h5 class="title-lg fs-17 m-0">{{ $account->cash_or_bank_account_name }}</h5>
                            <div class="pt-0 pb-0 form-check form-switch">
                                <input class="p-0 m-0 form-check-input toggle-status"
                                    type="checkbox"
                                    role="switch"
                                    data-id="{{ $account->id }}"
                                    {{ $account->status == 1 ? 'checked' : '' }}>
                            </div>

                        </div>

                        <!-- Account type details -->
                        @if($account->account_type=="Bank Account")
                            <p class="title-lg text-dark mt-2">Bank Name: {{ $account->bank_name }}</p>
                            <p class="sub-title-lg">A/C: {{ $account->account_number ?? 'N/A' }}</p>
                        @elseif($account->account_type=="Mobile Wallet")
                            <p class="title-lg text-dark mt-2">Wallet Type: {{ $account->wallet_type }}</p>
                            <p class="sub-title-lg">Number: {{ $account->wallet_number }}</p>
                        @elseif($account->account_type=="Cash Account")
                            <p class="title-lg text-dark mt-2">Type: Cash Account</p>
                            <p class="sub-title-lg">A/C: N/A</p>
                        @endif
                    </div>

                    <!-- Stats Boxes -->
                    <div class="d-flex justify-content-between gap-2 mb-2">
                        <div class="custom-counter-inner shadow-sm bg-white d-flex align-items-center gap-2 p-3 w-48 rounded">
                            <svg class="h--50 bottom-svg" width="70" height="50" viewBox="0 0 135 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M74.7692 35C27.8769 35 5.38462 65 0 80H135.692V0C134.923 11.6667 121.662 35 74.7692 35Z" fill="#9FD369"/>
                            </svg>
                            <div class="leave-info">
                                <div class="left-content">
                                    <p class="title-xxs pb-3 m-0 fw-400 text-dark lh-0">Current Balance</p>
                                    <p class="title-md fw-600 lh-0 m-0 pt-2">{{ number_format($account->current_balance) }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="custom-counter-inner shadow-sm bg-white d-flex align-items-center gap-2 p-3 w-48 rounded">
                            <svg class="h--50 bottom-svg" width="70" height="50" viewBox="0 0 135 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M74.7692 35C27.8769 35 5.38462 65 0 80H135.692V0C134.923 11.6667 121.662 35 74.7692 35Z" fill="#9FD369"/>
                            </svg>
                            <div class="leave-info">
                                <div class="left-content">
                                    <p class="title-xxs pb-3 m-0 fw-400 text-dark lh-0">Total Transaction</p>
                                    <p class="title-md fw-600 lh-0 m-0 pt-2">{{ number_format($account->total_transaction ?? 0) }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <span class="sub-title-md">Holder Name</span>
                            <h6 class="title-lg">{{ $account->account_holder_name }}</h6>
                        </div>
                        <div class="hstack gap-2 fs-15 align-items-end">
                            <a href="#" class="action-btn-info me-2 edit-account-btn" title="Edit"  data-id="{{ $account->id }}">
                                <i class='bx bxs-edit'></i>
                            </a>
                            <a href="#" class="action-btn-danger delete-account-btn" title="Delete" data-id="{{ $account->id }}">
                                <i class='bx bxs-trash'></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
