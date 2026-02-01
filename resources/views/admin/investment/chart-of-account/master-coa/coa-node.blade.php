@if ($account->is_transaction_head)
    {{-- Render as list item --}}
    <li class="list-group-item ps-4 context-menu-trigger" data-id="{{ $account->id }}" data-name="{{ $account->account_name }}" data-code="{{ $account->account_code }}">
        <a href="#">
            <i class="bi bi-file-earmark-text me-2 text-secondary"></i>
            {{ $account->account_code }} - {{ $account->account_name }}
        </a>
    </li>

@else

    {{-- Render as collapsible accordion item --}}
    <div class="accordion-item border-0">
        <h2 class="accordion-header" id="heading-{{ $account->id }}">
            <button class="accordion-button collapsed py-2 mt-2 context-menu-trigger"
                type="button"
                data-id="{{ $account->id }}"
                data-name="{{ $account->account_name }}"
                data-code="{{ $account->account_code }}"
                data-bs-toggle="collapse"
                data-bs-target="#collapse-{{ $account->id }}"
                aria-expanded="false"
                style="border-bottom: 1px solid #ddd;"
                aria-controls="collapse-{{ $account->id }}">
                <i class="bi bi-folder2-open me-2 text-success"></i>
                {{ $account->account_code }} - {{ $account->account_name }}
            </button>

        </h2>

        <div id="collapse-{{ $account->id }}" class="accordion-collapse collapse"
            aria-labelledby="heading-{{ $account->id }}"
            data-bs-parent="#accordion-{{ $account->parent_id ?? 'root' }}">
            <div class="accordion-body ps-4">
                @php
                    $children = $account->childrenRecursive;
                    $hasTransactionHeads = $children->where('is_transaction_head', true);
                    $hasNonTransaction = $children->where('is_transaction_head', false);
                @endphp

                {{-- Transaction Head Children --}}
                @if ($hasTransactionHeads->count())
                    <ul class="list-group list-group-flush mb-2">
                        @foreach ($hasTransactionHeads as $child)
                            @include('admin.investment.chart-of-account.master-coa.coa-node', ['account' => $child])
                        @endforeach
                    </ul>
                @endif

                {{-- Non-Transaction (Nested) Children --}}
                @if ($hasNonTransaction->count())
                    <div class="accordion" id="accordion-{{ $account->id }}">
                        @foreach ($hasNonTransaction as $child)
                            @include('admin.investment.chart-of-account.master-coa.coa-node', ['account' => $child])
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endif


{{-- <h4 class="mb-4">Chart of Accounts Tree</h4>
    <div class="accordion" id="coaTree">

        <!-- Asset Group -->
        <div class="accordion-item">
            <h2 class="accordion-header" id="headingAsset">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAsset" aria-expanded="false" aria-controls="collapseAsset">
                <i class="bi bi-folder-fill me-2 text-primary"></i> 01 - Assets
            </button>
            </h2>
            <div id="collapseAsset" class="accordion-collapse collapse" aria-labelledby="headingAsset" data-bs-parent="#coaTree">
            <div class="accordion-body ps-4">

                <!-- Asset Subgroup 01 -->
                <div class="accordion" id="assetSubGroup1">
                    <div class="accordion-item border-0">
                        <h2 class="accordion-header" id="headingAsset01">
                        <button class="accordion-button collapsed py-2 mt-2" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAsset01">
                            <i class="bi bi-folder2-open me-2 text-success"></i> 0101 - Cash in Hand
                        </button>
                        </h2>
                        <div id="collapseAsset01" class="accordion-collapse collapse" data-bs-parent="#assetSubGroup1">
                            <div class="accordion-body ps-4">
                                <div class="accordion" id="assetSubGroup3">
                                    <div class="accordion-item border-0">
                                        <h2 class="accordion-header" id="headingAsset03">
                                        <button class="accordion-button collapsed py-1" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAsset03">
                                            <i class="bi bi-folder2-open me-2 text-success"></i> 0101 - Cash in Hand
                                        </button>
                                        </h2>
                                        <div id="collapseAsset03" class="accordion-collapse collapse" data-bs-parent="#assetSubGroup3">
                                        <div class="accordion-body ps-4">
                                            <ul class="list-group list-group-flush">
                                            <li class="list-group-item ps-4"><i class="bi bi-file-earmark-text me-2 text-secondary"></i>010101 - Main Cash</li>
                                            <li class="list-group-item ps-4"><i class="bi bi-file-earmark-text me-2 text-secondary"></i>010102 - Petty Cash</li>
                                            </ul>
                                        </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Asset Subgroup 02 -->
                <div class="accordion" id="assetSubGroup2">
                <div class="accordion-item border-0">
                    <h2 class="accordion-header" id="headingAsset02">
                    <button class="accordion-button collapsed py-2 my-2" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAsset02">
                        <i class="bi bi-folder2-open me-2 text-success"></i> 0102 - Cash at Bank
                    </button>
                    </h2>
                    <div id="collapseAsset02" class="accordion-collapse collapse" data-bs-parent="#assetSubGroup2">
                    <div class="accordion-body ps-4">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item ps-4"><i class="bi bi-file-earmark-text me-2 text-secondary"></i>010201 - Bank Asia</li>
                            <li class="list-group-item ps-4"><i class="bi bi-file-earmark-text me-2 text-secondary"></i>010202 - Dutch Bangla Bank</li>
                        </ul>
                    </div>
                    </div>
                </div>
                </div>

            </div>
            </div>
        </div>

    </div> --}}
